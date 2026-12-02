<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    /** Form pendaftaran untuk satu kategori. */
    public function create(Category $category)
    {
        $category->load('event');
        $category->loadCount([
            'registrations as taken' => fn ($q) => $q->where('status', '!=', 'cancelled'),
        ]);

        return view('public.register', [
            'category' => $category,
            'event' => $category->event,
            'sizes' => Registration::JERSEY_SIZES,
            'me' => Participant::current(),
        ]);
    }

    /** Simpan pendaftaran baru, dengan pengecekan kuota yang aman dari "rebutan". */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'full_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:120',
                Rule::unique('registrations')->where(fn ($q) => $q->where('category_id', $request->input('category_id'))),
            ],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['required', 'date', 'before:-12 years'],
            'jersey_size' => ['required', Rule::in(Registration::JERSEY_SIZES)],
            'emergency_name' => ['required', 'string', 'max:100'],
            'emergency_phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'agree' => ['accepted'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar di kategori yang sama.',
            'phone.regex' => 'Nomor HP tidak valid (contoh: 081234567890).',
            'emergency_phone.regex' => 'Nomor HP kontak darurat tidak valid.',
            'birth_date.before' => 'Usia minimal peserta 12 tahun.',
            'agree.accepted' => 'Kamu harus menyetujui syarat & ketentuan.',
        ]);

        $category = Category::with('event')->findOrFail($data['category_id']);

        if (! $category->event->isRegistrationOpen()) {
            return back()->withInput()->withErrors(['category_id' => 'Pendaftaran sedang ditutup.']);
        }

        unset($data['agree']);

        // Kunci baris kategori supaya dua orang tidak bisa mengambil slot terakhir bersamaan
        $registration = DB::transaction(function () use ($data) {
            $category = Category::whereKey($data['category_id'])->lockForUpdate()->first();
            $taken = $category->registrations()->where('status', '!=', 'cancelled')->count();

            if ($taken >= $category->quota) {
                return null;
            }

            return Registration::create($data + [
                'participant_id' => Participant::current()?->id,
                'code' => Registration::generateCode(),
                'unique_code' => random_int(101, 999),
                'status' => 'pending',
            ]);
        });

        if (! $registration) {
            return back()->withInput()->withErrors(['category_id' => 'Maaf, kuota kategori ini sudah penuh.']);
        }

        return redirect()
            ->route('registration.payment', $registration->code)
            ->with('success', 'Pendaftaran berhasil! Simpan kode pendaftaranmu: '.$registration->code);
    }

    /** Daftar pendaftaran milik peserta yang login dengan Google. */
    public function mine()
    {
        $me = Participant::current();
        if (! $me) {
            return Participant::googleEnabled()
                ? redirect()->route('auth.google')
                : redirect()->route('registration.check');
        }

        $registrations = $me->registrations()->with(['category.event', 'result'])->get();

        return view('public.mine', compact('me', 'registrations'));
    }

    public function check()
    {
        return view('public.check');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string']]);
        $code = strtoupper(trim($data['code']));
        if (! str_starts_with($code, 'SCR-')) {
            $code = 'SCR-'.$code;
        }

        if (! Registration::where('code', $code)->exists()) {
            return back()->withInput()->withErrors(['code' => 'Kode pendaftaran tidak ditemukan.']);
        }

        return redirect()->route('registration.status', $code);
    }

        /** Lupa kode: cari pendaftaran dengan email + nomor HP. */
    public function lookupByContact(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $phone = Registration::normalizePhone($data['phone']);
        $registrations = Registration::with('category.event')
            ->where('email', $data['email'])
            ->latest()
            ->get()
            ->filter(fn ($r) => Registration::normalizePhone($r->phone) === $phone)
            ->values();

        if ($registrations->isEmpty()) {
            return back()->withInput()->withErrors(['contact' => 'Tidak ada pendaftaran dengan email dan nomor HP tersebut.']);
        }

        if ($registrations->count() === 1) {
            return redirect()->route('registration.status', $registrations->first()->code);
        }

        return view('public.found', compact('registrations'));
    }

    public function status(string $code)
    {
        $registration = Registration::with(['category.event', 'payments', 'result'])
            ->where('code', $code)
            ->firstOrFail();

        return view('public.status', [
            'registration' => $registration,
            'bank' => config('race.bank'),
        ]);
    }

    /** Halaman pembayaran (QRIS / transfer) setelah mendaftar. */
    public function payment(string $code)
    {
        $registration = Registration::with(['category.event', 'payments'])
            ->where('code', $code)
            ->firstOrFail();

        if (! $registration->canUploadProof()) {
            return redirect()->route('registration.status', $code);
        }

        return view('public.payment', [
            'registration' => $registration,
            'bank' => config('race.bank'),
        ]);
    }

    /** Peserta mengunggah bukti pembayaran. */
    public function pay(Request $request, string $code)
    {
        $registration = Registration::with('category')->where('code', $code)->firstOrFail();
        abort_unless($registration->canUploadProof(), 403, 'Pembayaran untuk pendaftaran ini tidak bisa diunggah lagi.');

        $data = $request->validate([
            'method' => ['required', 'in:qris,transfer'],
            'bank_name' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:100'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.max' => 'Ukuran file maksimal 2 MB.',
            'proof.mimes' => 'Format file harus JPG, PNG, atau PDF.',
        ]);

        // Isi file disimpan di database (base64) supaya tetap ada di hosting serverless seperti Vercel
        $file = $request->file('proof');
        $proof = [
            'proof_name' => $file->getClientOriginalName(),
            'proof_mime' => $file->getMimeType(),
            'proof_data' => base64_encode(file_get_contents($file->getRealPath())),
        ];

        DB::transaction(function () use ($registration, $data, $proof) {
            $registration->payments()->create([
                'amount' => $registration->totalAmount(),
                'method' => $data['method'],
                'bank_name' => $data['bank_name'],
                'account_name' => $data['account_name'],
                'status' => 'pending',
            ] + $proof);
            $registration->update(['status' => 'waiting']);
        });

        return redirect()
            ->route('registration.status', $registration->code)
            ->with('success', 'Bukti pembayaran terkirim. Panitia akan memverifikasi maksimal 1x24 jam.');
    }
}
