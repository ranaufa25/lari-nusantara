<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /** Arahkan peserta ke halaman login Google. */
    public function redirect(Request $request)
    {
        abort_unless(Participant::googleEnabled(), 404, 'Login Google belum dikonfigurasi.');

        // Setelah login, kembali ke halaman sebelumnya (misalnya formulir pendaftaran)
        $back = url()->previous();
        $request->session()->put('participant_intended', str_starts_with($back, url('/')) ? $back : route('my.registrations'));

        return Socialite::driver('google')->redirect();
    }

    /** Google mengembalikan peserta ke sini setelah login. */
    public function callback(Request $request)
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('home')->with('error', 'Login Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $participant = Participant::updateOrCreate(
            ['google_id' => $google->getId()],
            [
                'name' => $google->getName() ?: $google->getEmail(),
                'email' => strtolower($google->getEmail()),
                'avatar' => $google->getAvatar(),
            ]
        );

        // Pendaftaran lama dengan email yang sama otomatis masuk ke akun ini (email Google sudah terverifikasi)
        Registration::whereNull('participant_id')
            ->where('email', $participant->email)
            ->update(['participant_id' => $participant->id]);

        $intended = $request->session()->pull('participant_intended', route('my.registrations'));
        $request->session()->regenerate();
        $request->session()->put('participant_id', $participant->id);

        return redirect($intended)->with('success', 'Halo, '.$participant->name.'! Kamu sudah masuk dengan Google.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('participant_id');
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu sudah keluar.');
    }
}
