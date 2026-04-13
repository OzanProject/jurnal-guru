<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #334155; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { height: 60px; margin-bottom: 10px; }
        .card { background: #ffffff; border-radius: 16px; padding: 40px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .otp-box { background: #f8fafc; border: 2px dashed #6366f1; border-radius: 12px; padding: 20px; text-align: center; margin: 30px 0; }
        .otp-code { font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #4338ca; margin: 0; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #94a3b8; }
        .brand-name { font-size: 18px; font-weight: 700; color: #1e293b; margin: 0; text-transform: uppercase; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #6366f1; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if(isset($appSettings['logo']) && $appSettings['logo'])
                <img src="{{ $message->embed(public_path($appSettings['logo'])) }}" class="logo">
            @endif
            <p class="brand-name">{{ $appSettings['site_name'] ?? 'E-JURNAL MONITORING' }}</p>
        </div>

        <div class="card">
            <h2 style="margin-top: 0; color: #1e293b;">Verifikasi Reset Password</h2>
            <p>Halo, <strong>{{ $appSettings['site_name'] ?? 'Pengguna' }}</strong> telah menerima permintaan untuk mereset password akun Anda. Silakan gunakan kode verifikasi di bawah ini untuk melanjutkan proses:</p>
            
            <div class="otp-box">
                <p style="margin-bottom: 10px; font-size: 12px; font-weight: bold; color: #64748b; text-transform: uppercase;">Kode OTP Anda</p>
                <h1 class="otp-code">{{ $otp }}</h1>
            </div>

            <p style="font-size: 14px; color: #64748b;">Kode ini berlaku selama <strong>30 menit</strong>. Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini atau hubungi administrator sekolah.</p>
            
            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 30px 0;">
            
            <p style="font-size: 13px;">Untuk keamanan, jangan pernah membagikan kode OTP ini kepada siapapun.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $appSettings['site_name'] ?? 'Sistem Monitoring Jurnal' }}.<br>
            {{ $appSettings['school_address'] ?? '' }}</p>
        </div>
    </div>
</body>
</html>
