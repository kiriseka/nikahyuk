<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — TemanHidup</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #faf9f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #292524;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 540px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f0ede6;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }
        .header {
            background: linear-gradient(135deg, #1c1917 0%, #292524 100%);
            padding: 36px 30px;
            text-align: center;
        }
        .brand-title {
            color: #e6ca65;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 0;
        }
        .brand-sub {
            color: #a8a29e;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 6px;
        }
        .content {
            padding: 40px 36px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 600;
            color: #1c1917;
            margin-bottom: 12px;
        }
        .message {
            font-size: 14px;
            line-height: 1.6;
            color: #57534e;
            margin-bottom: 24px;
        }
        .otp-box {
            background: #fdfbf7;
            border: 2px dashed #e6ca65;
            border-radius: 10px;
            padding: 22px 20px;
            text-align: center;
            margin-bottom: 24px;
        }
        .otp-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #8b6f47;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .otp-code {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 8px;
            color: #1c1917;
            font-family: 'Courier New', Courier, monospace;
            display: inline-block;
            margin: 0 auto;
        }
        .btn-wrapper {
            text-align: center;
            margin: 28px 0;
        }
        .btn-reset {
            display: inline-block;
            background: #1c1917;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
        }
        .divider span {
            background: #fff;
            padding: 0 12px;
            font-size: 11px;
            color: #a8a29e;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .notice {
            background: #f5f5f4;
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 12px;
            line-height: 1.5;
            color: #78716c;
            margin-bottom: 24px;
        }
        .notice strong {
            color: #44403c;
        }
        .footer {
            background: #fbfaf8;
            border-top: 1px solid #f0ede6;
            padding: 24px 30px;
            text-align: center;
            font-size: 11px;
            color: #a8a29e;
            line-height: 1.6;
        }
        .footer a {
            color: #8b6f47;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="brand-title">TemanHidup</h1>
            <p class="brand-sub">Platform Undangan Pernikahan Digital</p>
        </div>

        <div class="content">
            <div class="greeting">Halo, {{ $recipientName }}!</div>
            <p class="message">
                Kami menerima permintaan untuk mengatur ulang kata sandi (password) akun TemanHidup Anda. Anda dapat menggunakan kode verifikasi di bawah ini atau klik tombol konfirmasi langsung:
            </p>

            <div class="otp-box">
                <div class="otp-label">Kode Verifikasi Reset Password</div>
                <div class="otp-code">{{ $otp }}</div>
            </div>

            <div class="btn-wrapper">
                <a href="{{ $resetUrl }}" target="_blank" class="btn-reset">
                    Ganti Password Sekarang &rarr;
                </a>
            </div>

            <div class="notice">
                ⏱️ Kode dan tautan ini hanya berlaku selama <strong>10 menit</strong>.<br>
                🔒 <strong>Peringatan Keamanan:</strong> Jangan pernah memberikan kode ini kepada siapa pun. Jika Anda tidak meminta reset password, Anda dapat mengabaikan email ini dan akun Anda tetap aman.
            </div>
        </div>

        <div class="footer">
            © {{ date('Y') }} <strong>TemanHidup</strong> · <a href="https://temanhidup.my.id" target="_blank">temanhidup.my.id</a><br>
            Solusi undangan pernikahan digital modern, elegan &amp; berkesan.
        </div>
    </div>
</body>
</html>
