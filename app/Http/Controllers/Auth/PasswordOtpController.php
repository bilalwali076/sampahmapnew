<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordOtpController extends Controller
{
    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Masukkan alamat email Anda.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'email' => 'Email tersebut tidak terdaftar di SampahMap.',
            ]);
        }

        if (config('mail.default') === 'log' || empty(config('mail.mailers.smtp.username')) || empty(config('mail.mailers.smtp.password'))) {
            return back()->withInput()->withErrors([
                'email' => 'Server email Gmail belum aktif. Admin perlu mengisi MAIL_MAILER=smtp, MAIL_HOST=smtp.gmail.com, MAIL_PORT=587, MAIL_USERNAME, dan MAIL_PASSWORD (App Password Google) di Environment Variables Vercel.',
            ]);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($code),
                'created_at' => now(),
            ]
        );

        try {
            Mail::raw(
                "Halo {$user->name},\n\n" .
                "Kode verifikasi SampahMap Anda adalah:\n\n" .
                "    {$code}\n\n" .
                "Kode ini berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.\n\n" .
                "Terima kasih,\nTim SampahMap Palembang",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Kode Verifikasi SampahMap (' . config('app.name', 'SampahMap') . ')');
                }
            );
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors([
                'email' => 'Gagal mengirim email verifikasi. Pastikan pengaturan SMTP Gmail di server sudah aktif.',
            ]);
        }

        return redirect()
            ->route('password.otp.verify.form', ['email' => $user->email])
            ->with('status', 'Kode verifikasi 6 digit telah dikirim ke ' . $user->email . '. Cek kotak masuk atau folder Spam.');
    }

    public function showVerifyForm(Request $request): View
    {
        return view('auth.verify-otp', [
            'email' => $request->query('email', old('email', '')),
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Masukkan kode verifikasi 6 digit.',
            'code.digits' => 'Kode verifikasi harus berupa 6 angka.',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return back()->withInput()->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $record = DB::table('password_reset_tokens')->where('email', $user->email)->first();

        if (!$record || Carbon::parse($record->created_at)->addMinutes(10)->isPast()) {
            return back()->withInput()->withErrors([
                'code' => 'Kode verifikasi sudah kedaluwarsa. Silakan minta kode baru.',
            ]);
        }

        if (!Hash::check($request->code, $record->token)) {
            return back()->withInput()->withErrors([
                'code' => 'Kode verifikasi salah. Periksa kembali email Anda.',
            ]);
        }

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        Auth::login($user);
        $request->session()->regenerate();
        session(['otp_verified_reset' => true]);

        return redirect()->route('password.otp.choice');
    }

    public function showChoiceForm(): View|RedirectResponse
    {
        if (!session('otp_verified_reset')) {
            return redirect()->route('dashboard');
        }

        return view('auth.otp-choice');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'password.required' => 'Masukkan password baru.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget('otp_verified_reset');

        return redirect()->route('dashboard')->with('success', 'Password baru berhasil disimpan! Anda sudah masuk.');
    }

    public function keepPassword(): RedirectResponse
    {
        session()->forget('otp_verified_reset');

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk menggunakan password sebelumnya.');
    }
}
