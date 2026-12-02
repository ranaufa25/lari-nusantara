<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Payment;
use App\Models\RaceEvent;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = $this->filtered($request)
            ->with('category')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'events' => RaceEvent::orderByDesc('event_date')->get(),
            'event' => $this->selectedEvent($request),
            'categories' => Category::whereIn('id', $this->selectedEvent($request)?->categoryIds() ?? [])->orderBy('distance_km')->get(),
            'statuses' => Registration::STATUSES,
            'counts' => Registration::forEvent($this->selectedEvent($request))->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Registration $registration)
    {
        $registration->load(['category.event', 'payments.verifier', 'result', 'participant']);

        return view('admin.registrations.show', compact('registration'));
    }

    /** Setujui pembayaran lalu terbitkan nomor BIB berurutan per kategori. */
    public function approve(Payment $payment)
    {
        abort_unless($payment->status === 'pending', 422, 'Pembayaran ini sudah diproses.');

        DB::transaction(function () use ($payment) {
            $registration = Registration::whereKey($payment->registration_id)->lockForUpdate()->first();
            $category = Category::whereKey($registration->category_id)->lockForUpdate()->first();

            $lastBib = (int) Registration::where('category_id', $category->id)->max('bib_number');
            $nextBib = max($lastBib + 1, $category->bib_start);

            $payment->update([
                'status' => 'approved',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'note' => null,
            ]);

            $registration->update([
                'status' => 'paid',
                'paid_at' => now(),
                'bib_number' => $registration->bib_number ?? $nextBib,
            ]);
        });

        return back()->with('success', 'Pembayaran disetujui dan nomor BIB sudah terbit.');
    }

    public function reject(Request $request, Payment $payment)
    {
        abort_unless($payment->status === 'pending', 422, 'Pembayaran ini sudah diproses.');
        $data = $request->validate(['note' => ['required', 'string', 'max:200']], [
            'note.required' => 'Tulis alasan penolakan supaya peserta tahu apa yang harus diperbaiki.',
        ]);

        DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'status' => 'rejected',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'note' => $data['note'],
            ]);
            $payment->registration->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Pembayaran ditolak. Peserta bisa mengunggah ulang bukti transfer.');
    }

    public function cancel(Registration $registration)
    {
        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Pendaftaran dibatalkan dan kuota dikembalikan.');
    }

    /** Batalkan semua pendaftar yang tidak membayar sampai batas waktu, supaya slotnya bisa dipakai orang lain. */
    public function releaseOverdue()
    {
        $count = Registration::overdue()->update(['status' => 'cancelled']);

        return back()->with('success', "$count slot dari pendaftar yang tidak membayar sudah dilepas.");
    }

    /** Tampilkan file bukti transfer dari database (hanya untuk admin). */
    public function proof(Payment $payment)
    {
        $content = base64_decode((string) $payment->proof_data, true);
        abort_if($content === false || $content === '', 404, 'File bukti tidak ditemukan.');

        return response($content, 200, [
            'Content-Type' => $payment->proof_mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($payment->proof_name).'"',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /** Unduh data peserta ke CSV (bisa dibuka di Excel). */
    public function export(Request $request)
    {
        $rows = $this->filtered($request)->with(['category', 'result'])->orderBy('category_id')->orderBy('bib_number')->get();
        $filename = 'peserta-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Kode', 'BIB', 'Kategori', 'Nama', 'Email', 'HP', 'Gender', 'Tgl Lahir',
                'Jersey', 'Kontak Darurat', 'HP Darurat', 'Status', 'Waktu Finish', 'Tgl Daftar'], ';');

            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->code, $r->bib_number, $r->category->name, $r->full_name, $r->email, $r->phone,
                    $r->gender, $r->birth_date->format('Y-m-d'), $r->jersey_size, $r->emergency_name,
                    $r->emergency_phone, $r->statusLabel(), $r->result?->finishTime(),
                    $r->created_at->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

        /** Event yang dipilih lewat dropdown tahun (default: event yang sedang berjalan). */
    private function selectedEvent(Request $request): ?RaceEvent
    {
        return RaceEvent::whereYear('event_date', $request->query('tahun'))->first() ?? RaceEvent::current();
    }

    private function filtered(Request $request): Builder
    {
        return Registration::query()
            ->forEvent($this->selectedEvent($request))
            ->when($request->filled('kategori'), fn ($q) => $q->where('category_id', $request->integer('kategori')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('full_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('bib_number', 'like', $term));
            });
    }
}
