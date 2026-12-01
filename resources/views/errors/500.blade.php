<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Gangguan Server | SI SIDANG FTTM ITB</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/itb-logo.svg') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background: radial-gradient(ellipse at bottom, #1462ad 0%, #0d2b5c 55%, #07152e 100%);
            color: #ffffff;
            overflow: hidden;
        }
        .error-page {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }
        .error-copy {
            position: relative;
            z-index: 2;
            max-width: 620px;
            animation: fadeUpIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .server-scene {
            width: 240px;
            height: 185px;
            margin: 0 auto 8px;
            display: block;
            filter: drop-shadow(0 16px 32px rgba(4, 18, 45, 0.55));
        }
        .server-body {
            animation: serverFloat 4s ease-in-out infinite;
        }
        .led-red-1 {
            animation: ledBlink 1.1s ease-in-out infinite;
        }
        .led-red-2 {
            animation: ledBlink 1.1s ease-in-out infinite 0.55s;
        }
        .led-amber {
            animation: ledBlink 1.6s ease-in-out infinite 0.3s;
        }
        .plug-unplugged {
            transform-origin: 182px 128px;
            animation: plugSway 2.6s ease-in-out infinite;
        }
        .spark-bolt {
            transform-box: fill-box;
            transform-origin: center;
            animation: sparkPulse 1.3s ease-in-out infinite;
        }
        .smoke-puff-1 {
            animation: smokeRise 2.8s ease-out infinite;
        }
        .smoke-puff-2 {
            animation: smokeRise 2.8s ease-out infinite 1.2s;
        }
        .code-500 {
            font-size: clamp(4.5rem, 12vw, 7.5rem);
            font-weight: 800;
            line-height: 1;
            margin: 0 0 10px;
            letter-spacing: -0.04em;
            color: #ffffff;
            text-shadow: -5px 10px 0 rgba(7, 21, 46, 0.55);
            animation: serverFloat 4s ease-in-out infinite 0.2s;
        }
        .error-copy h1 {
            font-size: clamp(1.4rem, 3vw, 2.1rem);
            font-weight: 700;
            margin: 0 0 12px;
            color: #ffffff;
        }
        .error-desc {
            font-size: 1rem;
            line-height: 1.6;
            color: #dbeafe;
            margin: 0 0 28px;
        }
        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }
        .btn-primary-500 {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 9999px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .btn-primary-500:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        .btn-secondary-500 {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border: 1px solid rgba(255, 255, 255, 0.28);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .btn-secondary-500:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-2px);
        }
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 0.7) 0%, transparent 75%);
            pointer-events: none;
            z-index: 1;
        }
        @keyframes fadeUpIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes serverFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes ledBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.15; }
        }
        @keyframes plugSway {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(8deg); }
        }
        @keyframes sparkPulse {
            0%, 100% { opacity: 1; transform: scale(1.08); }
            50% { opacity: 0.25; transform: scale(0.75); }
        }
        @keyframes smokeRise {
            0% { opacity: 0.65; transform: translateY(0) scale(0.8); }
            100% { opacity: 0; transform: translateY(-28px) scale(1.6); }
        }
    </style>
</head>
<body>
    @php
        $backUrl = url('/');
        try {
            if (session('auth_user.role') === 'Mahasiswa') {
                $backUrl = route('mahasiswa.dashboard');
            } elseif (session('auth_user')) {
                $backUrl = route('dashboard');
            }
        } catch (\Throwable $e) {
            $backUrl = url('/');
        }
    @endphp
    <div class="error-page">
        <div class="bg-grid" aria-hidden="true"></div>

        <div class="error-copy">
            <svg class="server-scene" viewBox="0 0 240 185" fill="none" aria-hidden="true">
                <!-- Smoke puffs -->
                <circle class="smoke-puff-1" cx="118" cy="36" r="10" fill="rgba(219, 234, 254, 0.35)"/>
                <circle class="smoke-puff-2" cx="136" cy="28" r="7.5" fill="rgba(219, 234, 254, 0.28)"/>

                <!-- Server Rack -->
                <g class="server-body">
                    <!-- Main tower -->
                    <rect x="46" y="42" width="116" height="114" rx="12" fill="#0f2954" stroke="#60a5fa" stroke-width="2.5"/>

                    <!-- Rack slot 1 -->
                    <rect x="58" y="54" width="92" height="24" rx="6" fill="#173a73" stroke="#3b82f6" stroke-width="1.5"/>
                    <circle class="led-red-1" cx="72" cy="66" r="4.5" fill="#ef4444"/>
                    <circle cx="85" cy="66" r="3" fill="#93c5fd" opacity="0.45"/>
                    <rect x="104" y="63" width="36" height="6" rx="3" fill="#60a5fa" opacity="0.4"/>

                    <!-- Rack slot 2 -->
                    <rect x="58" y="86" width="92" height="24" rx="6" fill="#173a73" stroke="#3b82f6" stroke-width="1.5"/>
                    <circle class="led-amber" cx="72" cy="98" r="4.5" fill="#fbbf24"/>
                    <circle cx="85" cy="98" r="3" fill="#93c5fd" opacity="0.45"/>
                    <rect x="104" y="95" width="36" height="6" rx="3" fill="#60a5fa" opacity="0.4"/>

                    <!-- Rack slot 3 -->
                    <rect x="58" y="118" width="92" height="24" rx="6" fill="#173a73" stroke="#3b82f6" stroke-width="1.5"/>
                    <circle class="led-red-2" cx="72" cy="130" r="4.5" fill="#ef4444"/>
                    <circle cx="85" cy="130" r="3" fill="#93c5fd" opacity="0.45"/>
                    <rect x="104" y="127" width="36" height="6" rx="3" fill="#60a5fa" opacity="0.4"/>

                    <!-- Broken / X badge on server -->
                    <circle cx="156" cy="48" r="14" fill="#ef4444" stroke="#ffffff" stroke-width="2.5"/>
                    <path d="M150.5 42.5L161.5 53.5M161.5 42.5L150.5 53.5" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/>
                </g>

                <!-- Disconnected Power Cable & Plug -->
                <path d="M162 132 C176 132, 180 144, 184 152" stroke="#93c5fd" stroke-width="3.5" stroke-linecap="round"/>
                <g class="plug-unplugged">
                    <rect x="176" y="148" width="18" height="14" rx="3" fill="#e2e8f0" stroke="#60a5fa" stroke-width="1.5"/>
                    <line x1="194" y1="152" x2="203" y2="152" stroke="#f8fafc" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="194" y1="158" x2="203" y2="158" stroke="#f8fafc" stroke-width="2.5" stroke-linecap="round"/>
                </g>

                <!-- Electric spark -->
                <path class="spark-bolt" d="M208 122 L200 135 H207 L203 147 L216 132 H209 L213 122 Z" fill="#fbbf24" stroke="#fef3c7" stroke-width="1"/>
            </svg>

            <div class="code-500">500</div>
            <h1>Server Sedang Mengalami Gangguan</h1>
            <p class="error-desc">Terjadi kesalahan internal pada server atau koneksi sedang terputus. Silakan muat ulang halaman atau coba beberapa saat lagi.</p>
            <div class="error-actions">
                <button type="button" class="btn-primary-500" onclick="window.location.reload()">Muat Ulang Halaman</button>
                <a href="{{ $backUrl }}" class="btn-secondary-500">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
