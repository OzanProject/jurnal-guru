<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setting;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('auth.passwords.email');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar dalam sistem.']);
        }

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(30);
        $user->save();

        // Ambil setting untuk branding email
        $appSettings = Setting::pluck('value', 'key')->all();

        try {
            Mail::to($user->email)->send(new OtpMail($otp, $appSettings));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Pastikan konfigurasi SMTP benar di dashboard admin.']);
        }

        return redirect()->route('password.reset.form', ['email' => $user->email])
            ->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }
}
