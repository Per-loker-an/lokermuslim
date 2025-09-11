<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Kode Verifikasi OTP</title>

    <style>
        :root {
            --primary-blue: #36a2d0;
            --teal-accent: #68d54f;
            --blue-secondary: #207a95;
            --green-accent: #4abb2a;
            --sage-green: #5da241;
            --muted-teal: #45848e;
            --light-green: #85c06c;
            --pale-green: #68c08c;
            --soft-blue: #76a8c0;
            --deep-teal: #0c7cac;
        }

        /* Reset styles */
        body, table, td, p, a, li, blockquote {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        /* Base styles */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: linear-gradient(135deg, #ffffff 0%, #f8fffe 25%, #eefaf8 50%, #e8f8f5 75%, #ffffff 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #374151;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(54, 162, 208, 0.08);
        }

        .header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--deep-teal) 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .header h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .header-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin: 10px 0 0;
            font-weight: 400;
        }

        .content {
            padding: 50px 30px;
            background: #ffffff;
        }

        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 25px;
            text-align: center;
        }

        .message {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 35px;
            line-height: 1.7;
            text-align: center;
        }

        .otp-container {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid transparent;
            background-clip: padding-box;
            border-radius: 16px;
            padding: 40px 30px;
            text-align: center;
            margin: 40px 0;
            position: relative;
            overflow: hidden;
        }

        .otp-container::before {
            content: '';
            position: absolute;
            inset: 0;
            padding: 2px;
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
            border-radius: 16px;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: xor;
            -webkit-mask-composite: xor;
            pointer-events: none;
        }

        .otp-label {
            font-size: 14px;
            color: var(--muted-teal);
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .otp-code {
            font-size: 42px;
            font-weight: 800;
            color: var(--primary-blue);
            font-family: 'SF Mono', Monaco, 'Roboto Mono', monospace;
            letter-spacing: 12px;
            margin: 15px 0;
            display: inline-block;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            padding: 20px 30px;
            border-radius: 12px;
            border: 1px solid rgba(54, 162, 208, 0.2);
            box-shadow: 0 8px 25px rgba(54, 162, 208, 0.15);
            position: relative;
        }

        .otp-code::after {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
            border-radius: 14px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .validity {
            font-size: 14px;
            color: #ef4444;
            font-weight: 600;
            margin-top: 20px;
            padding: 8px 16px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 20px;
            display: inline-block;
        }

        .instructions {
            background: linear-gradient(135deg, rgba(54, 162, 208, 0.05) 0%, rgba(104, 213, 79, 0.05) 100%);
            border-left: 4px solid var(--primary-blue);
            padding: 25px;
            margin: 35px 0;
            border-radius: 0 12px 12px 0;
            position: relative;
        }

        .instructions::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
        }

        .instructions h3 {
            color: var(--primary-blue);
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
        }

        .instructions h3::before {
            content: '✓';
            display: inline-block;
            width: 24px;
            height: 24px;
            background: var(--green-accent);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            font-size: 14px;
            margin-right: 10px;
            font-weight: bold;
        }

        .instructions p {
            color: var(--muted-teal);
            font-size: 15px;
            margin: 8px 0;
            padding-left: 34px;
        }

        .security-note {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.05) 0%, rgba(252, 165, 165, 0.05) 100%);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 12px;
            padding: 25px;
            margin: 35px 0;
            position: relative;
        }

        .security-note::before {
            content: '🔒';
            position: absolute;
            top: -15px;
            left: 20px;
            background: #ffffff;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 16px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .security-note h4 {
            color: #dc2626;
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
        }

        .security-note h4::before {
            content: '⚠️';
            margin-right: 10px;
            font-size: 18px;
        }

        .security-note p {
            color: #7f1d1d;
            font-size: 14px;
            margin: 8px 0;
            display: flex;
            align-items: flex-start;
        }

        .security-note p::before {
            content: '•';
            color: #dc2626;
            font-weight: bold;
            margin-right: 8px;
            margin-top: 2px;
        }

        .footer {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            padding: 40px 30px;
            text-align: center;
            border-top: 1px solid rgba(54, 162, 208, 0.1);
        }

        .footer p {
            color: var(--muted-teal);
            font-size: 14px;
            margin: 8px 0;
        }

        .app-name {
            color: var(--primary-blue);
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-blue), var(--teal-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .social-links {
            margin: 20px 0 10px;
        }

        .social-link {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-blue);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin: 0 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--deep-teal);
            transform: translateY(-2px);
        }

        /* Mobile responsive */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                margin: 10px;
                border-radius: 12px;
            }

            .header {
                padding: 30px 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .content {
                padding: 40px 20px;
            }

            .otp-code {
                font-size: 36px;
                letter-spacing: 8px;
                padding: 16px 24px;
            }

            .greeting {
                font-size: 18px;
            }

            .message {
                font-size: 15px;
            }

            .instructions, .security-note {
                padding: 20px;
            }
        }

        @media only screen and (max-width: 480px) {
            .otp-code {
                font-size: 28px;
                letter-spacing: 6px;
                padding: 14px 20px;
            }

            .otp-container {
                padding: 30px 20px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .email-container {
                background-color: #1f2937;
            }

            .content {
                background: #1f2937;
                color: #e5e7eb;
            }

            .message {
                color: #9ca3af;
            }

            .instructions {
                background: rgba(54, 162, 208, 0.1);
            }

            .instructions p {
                color: #9ca3af;
            }

            .otp-code {
                background: linear-gradient(135deg, #374151 0%, #4b5563 100%);
                color: var(--teal-accent);
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="logo">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: white;">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1>{{ config('app.name', 'Laravel') }}</h1>
                <div class="header-subtitle">Verifikasi Email Anda</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <div class="greeting">
                Selamat datang! 👋
            </div>

            <div class="message">
                Terima kasih telah bergabung dengan platform kami. Untuk melengkapi proses pendaftaran,
                silakan gunakan kode verifikasi di bawah ini untuk mengkonfirmasi alamat email Anda.
            </div>

            <!-- OTP Code Section -->
            <div class="otp-container">
                <div class="otp-label">
                    Kode Verifikasi Anda
                </div>
                <div class="otp-code">
                    {{ $otp }}
                </div>
                <div class="validity">
                    ⏰ Berlaku selama 10 menit
                </div>
            </div>

            <!-- Instructions -->
            <div class="instructions">
                <h3>Cara Menggunakan Kode</h3>
                <p>Masukkan kode 6 digit di atas pada halaman verifikasi</p>
                <p>Kode hanya dapat digunakan satu kali</p>
                <p>Jika kode kedaluwarsa, Anda dapat meminta kode baru</p>
            </div>

            <!-- Security Note -->
            <div class="security-note">
                <h4>Penting untuk Keamanan</h4>
                <p>Jangan bagikan kode ini kepada siapa pun, termasuk tim dukungan kami</p>
                <p>Tim {{ config('app.name', 'Laravel') }} tidak akan pernah meminta kode OTP melalui telepon</p>
                <p>Jika Anda tidak meminta kode ini, abaikan email ini atau hubungi dukungan pelanggan</p>
            </div>

            <div class="message">
                Jika Anda mengalami kesulitan dalam proses verifikasi, jangan ragu untuk menghubungi
                tim dukungan kami. Kami siap membantu Anda 24/7.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="social-links">
                <a href="#" class="social-link">📧</a>
                <a href="#" class="social-link">🌐</a>
                <a href="#" class="social-link">📱</a>
            </div>

            <p>
                Email ini dikirim oleh <span class="app-name">{{ config('app.name', 'Laravel') }}</span>
            </p>
            <p>
                © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Semua hak dilindungi.
            </p>
            <p style="margin-top: 20px; font-size: 12px; opacity: 0.8;">
                Email ini dibuat secara otomatis. Mohon tidak membalas email ini secara langsung.
                <br>
                Untuk bantuan, kunjungi pusat bantuan kami atau hubungi dukungan pelanggan.
            </p>
        </div>
    </div>
</body>
</html>
