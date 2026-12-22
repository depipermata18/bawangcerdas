<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#173F32">
    <title>BAWANGCERDAS AI — Smart Farming Nganjuk</title>

    <!-- Library -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#173F32',
                        leaf: '#397653',
                        limeleaf: '#C8DD91',
                        cream: '#F7F6EF',
                        onion: '#C66A4B',
                        ink: '#25352D',
                        muted: '#849087'
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <!-- Custom Styles -->
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            background: #F7F6EF;
            color: #25352D;
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            background: #173F32;
            transition: transform 0.3s ease;
        }

        .nav-item {
            color: #B8C9BD;
            transition: all 0.2s ease;
        }

        .nav-item:hover,
        .nav-item.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }

        .nav-item.active {
            box-shadow: inset 3px 0 #C8DD91;
        }

        /* Panel */
        .panel {
            background: #fff;
            border: 1px solid #EAECE4;
            border-radius: 20px;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .panel:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(32, 60, 42, 0.07);
        }

        /* Hero */
        .hero {
            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(200, 221, 145, 0.23),
                    transparent 25%
                ),
                linear-gradient(
                    115deg,
                    #173F32 0%,
                    #285C43 65%,
                    #397653 100%
                );
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            animation: orbFloat 7s ease-in-out infinite alternate;
        }


        /* Statistic Cards */
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(32, 60, 42, 0.08);
        }

        /* Charts */
        .chart-wrap {
            height: 270px;
            position: relative;
        }

        /* Weather */
        .weather-card {
            background: linear-gradient(135deg, #F1F5E8, #E9F1E4);
            border: 1px solid #E1E9D9;
        }

        /* Scrollbar */
        .soft-scroll::-webkit-scrollbar {
            height: 5px;
            width: 5px;
        }

        .soft-scroll::-webkit-scrollbar-thumb {
            background: #D5DED3;
            border-radius: 20px;
        }

        /* Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition:
                opacity 0.65s ease,
                transform 0.65s ease;
            transition-delay: var(--delay, 0ms);
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Floating AI Button */
        .ai-floating {
            position: fixed;
            right: 28px;
            bottom: 28px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            animation: aiFloat 3s ease-in-out infinite;
        }

        .ai-floating-content {
            background: #fff;
            padding: 13px 17px;
            border-radius: 15px;
            border: 1px solid #EAECE4;
            box-shadow: 0 8px 28px rgba(23, 63, 50, 0.14);
            transition: all 0.3s ease;
        }

        .ai-floating-title {
            margin: 0 0 4px;
            color: #849087;
            font-size: 11px;
            font-weight: 500;
        }

        .ai-floating-subtitle {
            margin: 0;
            color: #173F32;
            font-size: 12px;
            font-weight: 800;
        }

        .ai-floating-icon {
            width: 62px;
            height: 62px;
            border-radius: 21px;
            background: linear-gradient(145deg, #397653, #173F32);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            box-shadow: 0 8px 25px rgba(23, 63, 50, 0.28);
            transition: all 0.3s ease;
        }

        .ai-floating-icon svg {
            width: 27px;
            height: 27px;
            stroke-width: 2.2;
        }

        .ai-online-dot {
            position: absolute;
            top: 3px;
            right: 3px;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #C8DD91;
            border: 2px solid white;
        }

        .ai-floating-icon::before {
            content: "";
            position: absolute;
            inset: -7px;
            border: 2px solid rgba(57, 118, 83, 0.35);
            border-radius: 27px;
            animation: aiPulse 2s ease-out infinite;
        }

        .ai-floating:hover .ai-floating-icon {
            transform: scale(1.08) rotate(-5deg);
        }

        .ai-floating:hover .ai-floating-content {
            transform: translateX(-5px);
            border-color: #C8DD91;
        }

        /* Labels */
        .metric-label {
            font-size: 10px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            font-weight: 700;
            color: #849087;
        }

        .table-row:hover {
            background: #F8F9F5;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
        }

        /* Animations */
        @keyframes orbFloat {
            from {
                transform: translateY(0) rotate(0);
            }

            to {
                transform: translateY(-14px) rotate(12deg);
            }
        }

        @keyframes aiFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        @keyframes aiPulse {
            0% {
                transform: scale(0.9);
                opacity: 0.8;
            }

            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 1023px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .overlay.show {
                display: block;
            }
        }

        @media (max-width: 640px) {
            .ai-floating {
                right: 16px;
                bottom: 18px;
                gap: 10px;
            }

            .ai-floating-content {
                padding: 10px 12px;
            }

            .ai-floating-title {
                font-size: 9px;
            }

            .ai-floating-subtitle {
                font-size: 10px;
            }

            .ai-floating-icon {
                width: 54px;
                height: 54px;
                border-radius: 18px;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }

        /* Print */
        @media print {
            body {
                background: #fff;
            }

            .sidebar,
            header,
            .ai-floating,
            .no-print,
            #overlay {
                display: none !important;
            }

            main {
                margin: 0 !important;
            }

            .panel {
                break-inside: avoid;
                box-shadow: none !important;
            }

            .reveal {
                opacity: 1 !important;
                transform: none !important;
            }

            .hero {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        /* Background Hero BawangCerdas AI */
        .hero-section {
        background:
            linear-gradient(
                90deg,
                rgba(23, 63, 50, 0.15),
                rgba(23, 63, 50, 0.05)
            ),
            url("/images/bawangcerdas-background.png") center / cover no-repeat !important;

        min-height: 280px;
        border-radius: 24px;
        overflow: hidden;
    }


        /* ================================================
           BAWANGCERDAS AI — PREMIUM FRONTEND MOTION
           Animasi tambahan; layout, warna, dan komponen tetap.
        ================================================ */
        :root { --motion-ease: cubic-bezier(.22, 1, .36, 1); }

        body { animation: pageFadeIn .75s ease both; }
        @keyframes pageFadeIn { from { opacity: 0; } to { opacity: 1; } }

        .sidebar { animation: sidebarIn .8s var(--motion-ease) both; }
        @keyframes sidebarIn {
            from { opacity: 0; transform: translateX(-28px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .nav-item { animation: navIn .55s var(--motion-ease) both; }
        .nav-item:nth-child(1) { animation-delay: .10s; }
        .nav-item:nth-child(2) { animation-delay: .15s; }
        .nav-item:nth-child(3) { animation-delay: .20s; }
        .nav-item:nth-child(4) { animation-delay: .25s; }
        .nav-item:nth-child(5) { animation-delay: .30s; }
        .nav-item:nth-child(6) { animation-delay: .35s; }
        .nav-item:nth-child(7) { animation-delay: .40s; }
        @keyframes navIn {
            from { opacity: 0; transform: translateX(-12px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .hero {
            isolation: isolate;
            background-size: 200% 200%;
            animation: heroGradient 14s ease-in-out infinite, heroIn .95s var(--motion-ease) both;
        }
        @keyframes heroGradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes heroIn {
            from { opacity: 0; transform: translateY(24px) scale(.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .hero-orb { animation: orbFloat 7s ease-in-out infinite alternate, orbRotate 24s linear infinite; }
        @keyframes orbRotate { to { rotate: 360deg; } }
        .hero .text-\[100px\] {
            display: inline-block;
            animation: onionFloat 4s ease-in-out infinite;
            filter: drop-shadow(0 14px 18px rgba(0,0,0,.20));
        }
        @keyframes onionFloat {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-12px) rotate(5deg); }
        }
        .hero .absolute.bg-white, .hero .absolute.bg-limeleaf {
            animation: badgeFloat 4.5s ease-in-out infinite alternate;
        }
        @keyframes badgeFloat { to { translate: 0 -7px; } }

        /* Reveal saat scroll: kelas .reveal/.show tetap kompatibel dengan JS asli. */
        .reveal { will-change: opacity, transform; backface-visibility: hidden; }
        .reveal.show { animation: revealSettle .65s var(--motion-ease) both; }
        @keyframes revealSettle {
            from { opacity: .72; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .panel, .stat-card, .weather-card {
            transition: transform .38s var(--motion-ease), box-shadow .38s ease, border-color .38s ease;
        }
        .panel:hover, .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 38px rgba(23,63,50,.10);
            border-color: rgba(57,118,83,.25);
        }
        .stat-card:hover { transform: translateY(-7px) scale(1.012); }
        .stat-card .w-11, .panel .w-9, .panel .w-11, .weather-card .w-12 {
            transition: transform .4s var(--motion-ease);
        }
        .stat-card:hover .w-11, .panel:hover .w-9, .panel:hover .w-11 {
            transform: rotate(-7deg) scale(1.08);
        }
        .nav-item, button, a { -webkit-tap-highlight-color: transparent; }
        button, .hero a, #insight a { transition: transform .25s var(--motion-ease), box-shadow .25s ease, background-color .25s ease; }
        button:hover, .hero a:hover, #insight a:hover { transform: translateY(-2px); }
        button:active, a:active { transform: scale(.97); }
        .chart-wrap canvas { transform-origin: center bottom; }
        .status-pill { animation: statusBreathe 3s ease-in-out infinite; }
        @keyframes statusBreathe { 0%,100% { box-shadow: 0 0 0 0 rgba(57,118,83,0); } 50% { box-shadow: 0 0 0 5px rgba(57,118,83,.055); } }

        .ai-floating { transform-origin: right bottom; }
        .ai-floating-icon { animation: aiIconFloat 3.2s ease-in-out infinite; }
        @keyframes aiIconFloat { 0%,100% { translate: 0 0; } 50% { translate: 0 -7px; } }
        .ai-floating-icon::before { animation: aiPulse 2.1s ease-out infinite; }
        .ai-floating:hover { animation-play-state: paused; }

        /* Progress indicator di bagian atas halaman. */
        #pageProgress {
            position: fixed; top: 0; left: 0; height: 3px; width: 0;
            z-index: 120; pointer-events: none;
            background: linear-gradient(90deg, #C8DD91, #397653);
            box-shadow: 0 0 10px rgba(57,118,83,.35);
        }
        .table-row, #bpsTableBody tr { transition: background-color .25s ease, transform .25s ease; }
        #bpsTableBody tr:hover { transform: translateX(3px); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
            .reveal { opacity: 1; transform: none; }
        }



        /* =============================================
           CINEMATIC FARM MOTION PACK — FRONTEND ONLY
           ============================================= */
        :root { --motion-green:#397653; --motion-lime:#C8DD91; }
        body { overflow-x:hidden; }
        body::before {
            content:""; position:fixed; inset:0; pointer-events:none; z-index:-1;
            background: radial-gradient(ellipse at 12% 18%,rgba(200,221,145,.19),transparent 32%),
                        radial-gradient(ellipse at 88% 72%,rgba(57,118,83,.10),transparent 30%);
            animation: ambientDrift 18s ease-in-out infinite alternate;
        }
        @keyframes ambientDrift { from{transform:scale(1) translate3d(-1%,0,0)} to{transform:scale(1.08) translate3d(1%,1%,0)} }
        #pageProgress { height:4px!important; background:linear-gradient(90deg,#C8DD91,#5AA878,#E6F2B7)!important; box-shadow:0 0 14px #8ebd78; border-radius:0 8px 8px 0; z-index:9999; }
        .hero, #insight { isolation:isolate; }
        .hero::before {
            content:""; position:absolute; inset:-30%; z-index:0; pointer-events:none;
            background:linear-gradient(112deg,transparent 35%,rgba(255,255,255,.10) 48%,transparent 60%);
            transform:translateX(-65%) rotate(8deg); animation:heroShine 9s ease-in-out infinite;
        }
        @keyframes heroShine { 0%,35%{transform:translateX(-75%) rotate(8deg)} 70%,100%{transform:translateX(75%) rotate(8deg)} }
        .hero-orb { filter:drop-shadow(0 0 18px rgba(200,221,145,.12)); }
        .hero-orb:first-child { animation:orbFloat 8s ease-in-out infinite alternate, orbBreathe 5s ease-in-out infinite; }
        @keyframes orbBreathe { 0%,100%{opacity:.45} 50%{opacity:1} }
        .hero-farm-scene { position:absolute; inset:0; overflow:hidden; pointer-events:none; z-index:1; opacity:.8; }
        .farm-sun { position:absolute; right:10%; top:12%; width:74px;height:74px;border-radius:50%;background:radial-gradient(circle,#fff7c9 0 25%,rgba(255,239,168,.45) 48%,transparent 72%);filter:blur(1px);animation:sunPulse 4s ease-in-out infinite; }
        @keyframes sunPulse { 0%,100%{transform:scale(.92);opacity:.65}50%{transform:scale(1.12);opacity:1} }
        .farm-cloud { position:absolute; font-size:34px; opacity:.2; filter:blur(.2px); animation:cloudTravel 26s linear infinite; }
        .farm-cloud.c1{top:15%;left:-10%;animation-duration:34s}.farm-cloud.c2{top:38%;left:-15%;font-size:25px;animation-duration:42s;animation-delay:-16s}
        @keyframes cloudTravel { from{transform:translateX(0)}to{transform:translateX(125vw)} }
        .farm-hill { position:absolute;bottom:-70px;width:75%;height:150px;border-radius:50% 50% 0 0;filter:blur(1px); }
        .farm-hill.back{right:-10%;background:linear-gradient(160deg,rgba(200,221,145,.24),rgba(18,66,43,.15));transform:rotate(-7deg)}
        .farm-hill.front{left:25%;bottom:-95px;background:linear-gradient(160deg,rgba(200,221,145,.20),rgba(9,49,31,.3));transform:rotate(7deg)}
        .farm-row { position:absolute;bottom:-35px;right:0;width:53%;height:110px;opacity:.25;background:repeating-linear-gradient(168deg,transparent 0 13px,rgba(218,239,175,.75) 14px 16px,transparent 17px 28px);transform:perspective(100px) rotateX(13deg);animation:fieldWave 5s ease-in-out infinite alternate; }
        @keyframes fieldWave { to{transform:perspective(100px) rotateX(13deg) translateY(-7px)} }
        .farm-bird { position:absolute;right:-10%;top:24%;font-size:17px;opacity:.5;animation:birdFly 16s linear infinite; }
        @keyframes birdFly { 0%{transform:translate(0,0) scale(.7)}50%{transform:translate(-55vw,-16px) scale(1)}100%{transform:translate(-115vw,8px) scale(.7)} }
        .hero > .relative { z-index:3; }
        .hero .text-\[100px\] { animation:onionBob 4s ease-in-out infinite; transform-origin:50% 70%; filter:drop-shadow(0 12px 18px rgba(0,0,0,.18)); }
        @keyframes onionBob { 0%,100%{transform:translateY(0) rotate(-5deg)}50%{transform:translateY(-13px) rotate(5deg)} }
        .panel,.stat-card,.weather-card { position:relative; overflow:hidden; }
        .panel::after,.stat-card::after { content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;background:linear-gradient(115deg,transparent 25%,rgba(200,221,145,.20) 50%,transparent 72%);transform:translateX(-130%);transition:transform .8s ease; }
        .panel:hover::after,.stat-card:hover::after { transform:translateX(130%); }
        .panel:hover,.stat-card:hover { box-shadow:0 18px 42px rgba(23,63,50,.13),0 0 0 1px rgba(200,221,145,.35); }
        .nav-item { position:relative;overflow:hidden; }
        .nav-item::after { content:"";position:absolute;left:-100%;top:0;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.12),transparent);transform:skewX(-20deg);transition:left .55s; }
        .nav-item:hover::after { left:140%; }
        .nav-item i,.panel i[data-lucide],.weather-card i[data-lucide] { transition:transform .35s cubic-bezier(.2,.8,.2,1),filter .35s; }
        .nav-item:hover i,.panel:hover i[data-lucide],.weather-card:hover i[data-lucide] { transform:translateY(-3px) rotate(-8deg) scale(1.12);filter:drop-shadow(0 4px 5px rgba(57,118,83,.2)); }
        .metric-label { animation:labelGlow 4s ease-in-out infinite; }
        @keyframes labelGlow { 0%,100%{letter-spacing:1.4px}50%{letter-spacing:1.8px} }
        .status-pill,#bpsStatusDot,.ai-online-dot { animation:statusBeat 2s ease-in-out infinite; }
        @keyframes statusBeat { 0%,100%{box-shadow:0 0 0 0 rgba(200,221,145,.0)}50%{box-shadow:0 0 0 5px rgba(200,221,145,.14)} }
        .chart-wrap { overflow:visible; }
        .chart-wrap canvas { filter:drop-shadow(0 8px 12px rgba(23,63,50,.06)); }
        .weather-card { background-size:180% 180%;animation:weatherGradient 12s ease infinite alternate; }
        @keyframes weatherGradient { from{background-position:0% 30%}to{background-position:100% 70%} }
        #weatherEmoji { display:inline-block;animation:weatherFloat 3s ease-in-out infinite;filter:drop-shadow(0 8px 8px rgba(35,70,50,.12)); }
        @keyframes weatherFloat { 0%,100%{transform:translateY(0) rotate(-5deg)}50%{transform:translateY(-10px) rotate(5deg)} }
        #insight { background-image:radial-gradient(circle at 85% 15%,rgba(200,221,145,.16),transparent 30%),linear-gradient(130deg,#173F32,#20563D 60%,#173F32);background-size:150% 150%;animation:insightFlow 16s ease infinite alternate; }
        @keyframes insightFlow { to{background-position:100% 70%} }
        .ai-floating-icon { animation:aiFloat 2.8s ease-in-out infinite,aiColor 7s ease-in-out infinite; }
        @keyframes aiColor { 0%,100%{filter:hue-rotate(0deg)}50%{filter:hue-rotate(12deg)} }
        .ai-floating-content { animation:chatGlow 3s ease-in-out infinite; }
        @keyframes chatGlow { 0%,100%{box-shadow:0 8px 28px rgba(23,63,50,.14)}50%{box-shadow:0 10px 35px rgba(57,118,83,.25)} }
        .motion-spark { position:fixed;z-index:2;pointer-events:none;font-size:19px;opacity:0;filter:drop-shadow(0 3px 5px rgba(23,63,50,.15));animation:sparkRise var(--duration,12s) linear infinite;animation-delay:var(--delay,0s); }
        @keyframes sparkRise { 0%{transform:translate3d(0,25px,0) rotate(-25deg) scale(.65);opacity:0}12%{opacity:.34}75%{opacity:.22}100%{transform:translate3d(var(--drift,35px),-110vh,0) rotate(30deg) scale(1.12);opacity:0} }
        .motion-ring { position:absolute;inset:-5px;border:1px solid rgba(200,221,145,.38);border-radius:inherit;pointer-events:none;animation:ringExpand 3s ease-out infinite; }
        @keyframes ringExpand { 0%{transform:scale(.92);opacity:.8}100%{transform:scale(1.22);opacity:0} }
        .motion-cursor-glow { position:fixed;width:240px;height:240px;border-radius:50%;pointer-events:none;z-index:0;background:radial-gradient(circle,rgba(200,221,145,.12),transparent 68%);transform:translate(-50%,-50%);opacity:0;transition:opacity .3s; }
        @media (pointer:fine) { body:hover .motion-cursor-glow{opacity:1} }
        @media (prefers-reduced-motion:reduce) { .farm-cloud,.farm-bird,.farm-sun,.farm-row,.motion-spark,.motion-ring,.motion-cursor-glow{display:none!important} }

    </style>
</head>

<body>

    <!-- Mobile Overlay -->
    <div id="overlay" class="overlay hidden fixed inset-0 bg-black/40 z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar fixed z-50 left-0 top-0 h-screen w-[260px] text-white flex flex-col p-5">

        <div class="flex items-center gap-3 px-2 pt-2 pb-9">
            <div class="w-11 h-11 rounded-2xl bg-limeleaf flex items-center justify-center text-forest">
                <i data-lucide="sprout" class="w-6 h-6"></i>
            </div>

            <div>
                <h1 class="font-display font-extrabold tracking-tight text-[16px]">
                    BAWANG<span class="text-limeleaf">CERDAS</span>
                </h1>
                <p class="text-[10px] tracking-[2px] text-green-200 uppercase mt-1">
                    AI Agriculture Platform
                </p>
            </div>
        </div>

        <div class="text-[10px] uppercase tracking-[2px] text-green-300/70 px-3 mb-3">
            Workspace
        </div>

        <nav class="space-y-1" id="navigation">

            <a href="#overview" class="nav-item active flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold">
                <i data-lucide="layout-dashboard" class="w-[18px] h-[18px]"></i>
                Overview
            </a>

            <a href="#monitoring" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="sprout" class="w-[18px] h-[18px]"></i>
                Monitoring Statistik
            </a>

            <a href="#weather" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="cloud-sun" class="w-[18px] h-[18px]"></i>
                Kondisi Cuaca
            </a>

            <a href="#risk" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
                Analisis Perubahan
            </a>

            <a href="#analytics" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="chart-no-axes-combined" class="w-[18px] h-[18px]"></i>
                Analitik BPS
            </a>

            <a href="#distribution" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="map" class="w-[18px] h-[18px]"></i>
                Sebaran Kecamatan
            </a>

            <a href="#insight" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
                <i data-lucide="brain-circuit" class="w-[18px] h-[18px]"></i>
                AI Insight
            </a>


        </nav>

        <div class="mt-auto">

            <div class="rounded-2xl bg-white/10 p-4 mb-5">
                <div class="flex items-center gap-2 text-limeleaf mb-2">
                    <i data-lucide="lightbulb" class="w-4 h-4"></i>
                    <span class="text-xs font-bold">Data-Driven Agriculture</span>
                </div>

                <p class="text-xs text-green-100 leading-relaxed">
                    Informasi pertanian bawang merah melalui statistik resmi dan dukungan kecerdasan buatan.
                </p>
            </div>

            <div class="border-t border-white/10 pt-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-limeleaf/20 flex items-center justify-center text-limeleaf">
                    <i data-lucide="leaf" class="w-4 h-4"></i>
                </div>

                <div>
                    <p class="text-xs font-bold">BAWANGCERDAS AI</p>
                    <p class="text-[10px] text-green-300">Nganjuk, Jawa Timur</p>
                </div>
            </div>

        </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:ml-[260px] min-h-screen">

        <!-- Header -->
        <header class="sticky top-0 z-30 bg-cream/90 backdrop-blur-xl border-b border-[#E8E9E0] no-print">
            <div class="px-5 md:px-8 h-[76px] flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <button id="menuButton" type="button" aria-label="Buka navigasi" aria-controls="sidebar" aria-expanded="false" class="mobile-menu-button lg:hidden w-11 h-11 rounded-2xl bg-white border border-gray-200 flex flex-col items-center justify-center gap-[5px] shadow-sm">
                        <span></span><span></span><span></span>
                    </button>

                    <div>
                        <p class="text-xs text-muted">Platform Smart Farming</p>
                        <h2 class="font-display font-bold text-sm md:text-base">
                            Agriculture Intelligence Dashboard
                        </h2>
                    </div>

                </div>

                <div class="flex items-center gap-3">

                    <div class="hidden sm:block text-right">
                        <p id="todayDate" class="text-xs font-semibold"></p>
                        <p class="text-[10px] text-muted">Kabupaten Nganjuk</p>
                    </div>

                    <div class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-forest">
                        <i data-lucide="user-round" class="w-5 h-5"></i>
                    </div>

                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="p-5 md:p-8 max-w-[1500px] mx-auto space-y-7">

            <!-- Hero Section -->
            <section id="overview" class="hero relative overflow-hidden rounded-[26px] p-6 md:p-9 min-h-[250px] text-white">

                <div class="hero-orb w-64 h-64 -right-12 -top-20"></div>
                <div class="hero-orb w-44 h-44 right-24 -bottom-28"></div>

                <div class="relative z-10 max-w-2xl">

                    <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] tracking-wide mb-5">
                        <span class="w-2 h-2 rounded-full bg-limeleaf"></span>
                        BPS DATA • AI AGRICULTURE • NGANJUK
                    </div>

                    <h1 class="font-display font-extrabold text-2xl md:text-[34px] leading-tight">
                        Pertanian Cerdas,<br>
                        <span class="text-limeleaf">Berbasis Data dan AI.</span>
                    </h1>

                    <p class="text-green-100 text-sm leading-relaxed mt-3 max-w-lg">
                        Pusat informasi statistik bawang merah Kabupaten Nganjuk, dilengkapi analisis data, informasi cuaca, dan konsultasi pertanian berbasis AI.
                    </p>

                    <div class="flex flex-wrap gap-3 mt-6">

                        <a href="#analytics" class="inline-flex items-center gap-2 bg-limeleaf text-forest font-bold text-xs px-5 py-3 rounded-xl hover:bg-white transition">
                            Jelajahi Statistik
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </a>


                    </div>
                </div>

                <div class="hidden md:flex absolute right-10 bottom-0 top-0 items-center justify-center w-[280px]">

                    <div class="relative w-52 h-52 rounded-full bg-white/10 border border-white/10 flex items-center justify-center">

                        <div class="absolute inset-5 rounded-full border border-dashed border-white/30"></div>

                        <div class="text-[100px] drop-shadow-xl select-none">
                            🧅
                        </div>

                        <div class="absolute top-4 right-0 bg-white text-forest rounded-xl px-3 py-2 shadow-lg">
                            <p class="text-[9px] text-gray-500">Fokus Komoditas</p>
                            <p class="text-xs font-extrabold">Bawang Merah</p>
                        </div>

                        <div class="absolute bottom-5 -left-5 bg-limeleaf text-forest rounded-xl px-3 py-2 shadow-lg">
                            <p class="text-[9px] font-medium">Powered by</p>
                            <p class="text-xs font-extrabold">BPS + AI</p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Overview Heading -->
            <section class="flex items-end justify-between gap-3">
                <div>
                    <p class="metric-label text-leaf">Overview</p>
                    <h2 class="font-display font-extrabold text-xl mt-1">
                        Ringkasan Statistik Pertanian
                    </h2>
                    <p class="text-xs text-muted mt-1">
                        Indikator bawang merah berdasarkan data statistik BPS.
                    </p>
                </div>

                <span class="text-[10px] bg-[#F3E9D5] text-[#946C32] px-3 py-2 rounded-full font-bold">
                    SUMBER DATA BPS
                </span>
            </section>

            <!-- Statistic Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div class="panel stat-card p-5">
                    <div class="flex justify-between items-start">
                        <div class="w-11 h-11 rounded-2xl bg-[#E8F2E8] text-leaf flex items-center justify-center">
                            <i data-lucide="land-plot" class="w-5 h-5"></i>
                        </div>
                        <span class="metric-label">BPS</span>
                    </div>

                    <p class="text-xs text-muted mt-5">Total Luas Panen</p>
                    <h3 class="font-display text-2xl font-extrabold mt-1" id="harvestArea">
                        Memuat...
                    </h3>
                    <p class="text-[10px] text-muted mt-4" id="harvestAreaCaption">
                        Statistik luas panen bawang merah.
                    </p>
                </div>

                <div class="panel stat-card p-5">
                    <div class="flex justify-between items-start">
                        <div class="w-11 h-11 rounded-2xl bg-[#EAF0FA] text-blue-600 flex items-center justify-center">
                            <i data-lucide="wheat" class="w-5 h-5"></i>
                        </div>
                        <span class="metric-label">BPS</span>
                    </div>

                    <p class="text-xs text-muted mt-5">Total Produksi</p>
                    <h3 class="font-display text-2xl font-extrabold mt-1" id="totalProduction">
                        Memuat...
                    </h3>
                    <p class="text-[10px] text-muted mt-4" id="productionCaption">
                        Produksi dalam satuan kuintal.
                    </p>
                </div>

                <div class="panel stat-card p-5">
                    <div class="flex justify-between items-start">
                        <div class="w-11 h-11 rounded-2xl bg-[#F3EFE2] text-[#A47B36] flex items-center justify-center">
                            <i data-lucide="gauge" class="w-5 h-5"></i>
                        </div>
                        <span class="metric-label">Perhitungan</span>
                    </div>

                    <p class="text-xs text-muted mt-5">Produktivitas Rata-rata</p>
                    <h3 class="font-display text-2xl font-extrabold mt-1" id="averageProductivity">
                        Memuat...
                    </h3>
                    <p class="text-[10px] text-muted mt-4">
                        Produksi dibagi luas panen.
                    </p>
                </div>

                <div class="panel stat-card p-5">
                    <div class="flex justify-between items-start">
                        <div class="w-11 h-11 rounded-2xl bg-[#FBECE5] text-onion flex items-center justify-center">
                            <i data-lucide="map-pinned" class="w-5 h-5"></i>
                        </div>
                        <span class="metric-label">BPS</span>
                    </div>

                    <p class="text-xs text-muted mt-5">Kecamatan Penghasil</p>
                    <h3 class="font-display text-2xl font-extrabold mt-1" id="producingDistricts">
                        Memuat...
                    </h3>
                    <p class="text-[10px] text-muted mt-4">
                        Kecamatan dengan produksi tersedia.
                    </p>
                </div>

            </section>

            <!-- Weather and Statistical Changes -->
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

                <!-- Weather -->
                <div id="weather" class="weather-card rounded-[22px] p-6 xl:col-span-2">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="metric-label text-leaf">Environment</p>
                            <h3 class="font-display font-extrabold text-lg mt-1">
                                Kondisi Cuaca Kabupaten Nganjuk
                            </h3>
                            <p class="text-xs text-muted mt-1">
                                Informasi cuaca representatif, terpisah dari statistik BPS.
                            </p>
                        </div>

                        <div class="w-12 h-12 rounded-2xl bg-white/80 flex items-center justify-center text-[#C78A39]">
                            <i data-lucide="cloud-sun" class="w-7 h-7"></i>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col sm:flex-row sm:items-center gap-5">

                        <div class="flex items-center gap-4 sm:w-1/3">
                            <span class="text-5xl" id="weatherEmoji">🌥️</span>

                            <div>
                                <h3 class="font-display font-extrabold text-4xl" id="weatherTemp">
                                    --°
                                </h3>
                                <p class="text-xs text-muted" id="weatherDescription">
                                    Memuat data cuaca...
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3 flex-1">

                            <div class="bg-white/80 rounded-2xl p-3">
                                <i data-lucide="droplets" class="w-4 h-4 text-blue-500"></i>
                                <p class="text-lg font-extrabold mt-2" id="weatherHumidity">--</p>
                                <p class="text-[10px] text-muted">Kelembapan</p>
                            </div>

                            <div class="bg-white/80 rounded-2xl p-3">
                                <i data-lucide="cloud-rain" class="w-4 h-4 text-blue-500"></i>
                                <p class="text-lg font-extrabold mt-2" id="weatherRain">--</p>
                                <p class="text-[10px] text-muted">Hujan saat ini</p>
                            </div>

                            <div class="bg-white/80 rounded-2xl p-3">
                                <i data-lucide="wind" class="w-4 h-4 text-leaf"></i>
                                <p class="text-lg font-extrabold mt-2" id="weatherWind">--</p>
                                <p class="text-[10px] text-muted">Angin km/j</p>
                            </div>

                        </div>
                    </div>

                    <!-- Current Location Weather -->
                    <div class="mt-6 rounded-2xl bg-white/80 border border-[#DDE6D8] p-4">

                        <div class="flex items-center justify-between gap-3 flex-wrap">

                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#E8F2E8] text-leaf flex items-center justify-center">
                                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                                </div>

                                <div>
                                    <p class="text-xs font-bold">Suhu Lokasi Saat Ini</p>
                                    <p class="text-[10px] text-muted" id="currentLocationStatus">
                                        Menunggu izin lokasi perangkat...
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <h3 class="font-display font-extrabold text-3xl" id="currentLocationTemp">
                                    --°C
                                </h3>
                                <p class="text-[9px] text-muted" id="currentLocationSource">
                                    Open-Meteo
                                </p>
                            </div>

                        </div>

                        <div class="mt-3">
                            <button type="button" id="retryLocationButton" class="rounded-xl bg-forest text-white text-[10px] font-bold px-4 py-2 hover:bg-leaf transition">
                                <i data-lucide="map-pin" class="w-3 h-3 inline-block mr-1"></i>
                                Gunakan Lokasi Saya
                            </button>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#DDE6D8] pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <p class="text-[10px] text-muted" id="weatherUpdated">
                            Menghubungkan ke Open-Meteo...
                        </p>
                        <span class="text-[10px] font-bold text-leaf">
                            SUMBER: OPEN-METEO
                        </span>
                    </div>

                </div>

                <!-- Statistical Changes -->
                <div id="risk" class="panel p-6">

                    <p class="metric-label text-leaf">Statistical Movement</p>
                    <h3 class="font-display font-extrabold text-lg mt-1">
                        Analisis Perubahan
                    </h3>
                    <p class="text-[10px] text-muted mt-1">
                        Perbandingan data dengan tahun sebelumnya.
                    </p>

                    <div class="mt-5 space-y-4">

                        <div class="rounded-xl bg-[#F8F9F5] p-4">
                            <p class="text-[10px] text-muted">Perubahan luas panen</p>
                            <p class="font-display text-xl font-extrabold mt-1" id="areaChange">--</p>
                            <p class="text-[10px] text-muted mt-1" id="areaChangeCaption">
                                Menunggu data pembanding.
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F8F9F5] p-4">
                            <p class="text-[10px] text-muted">Perubahan produksi</p>
                            <p class="font-display text-xl font-extrabold mt-1" id="productionChange">--</p>
                            <p class="text-[10px] text-muted mt-1" id="productionChangeCaption">
                                Menunggu data pembanding.
                            </p>
                        </div>

                        <p class="text-[10px] text-muted leading-relaxed">
                            Perubahan statistik bukan diagnosis penyakit tanaman atau penilaian risiko pada lahan individual.
                        </p>

                    </div>
                </div>

            </section>
                        <!-- ANALITIK BPS -->
            <section id="analytics" class="space-y-4">

                <!-- Heading and Filter -->
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">

                    <div>
                        <p class="metric-label text-leaf">Data Intelligence</p>
                        <h2 class="font-display font-extrabold text-xl mt-1">
                            Analitik Pertanian
                        </h2>
                        <p class="text-xs text-muted mt-1">
                            Statistik luas panen, produksi, dan produktivitas bawang merah.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">

                        <label for="bpsYear" class="text-xs font-semibold text-muted">
                            Tahun data
                        </label>

                        <select id="bpsYear" class="bg-white border border-[#EAECE4] rounded-xl px-4 py-2 text-xs font-bold text-forest outline-none focus:ring-2 focus:ring-leaf">
                            <option value="2023">2023</option>
                            <option value="2024" selected>2024</option>
                            <option value="2025">2025</option>
                        </select>

                        <button id="exportReportButton" type="button" class="no-print inline-flex items-center gap-2 bg-forest text-white rounded-xl px-4 py-2 text-xs font-bold hover:bg-leaf">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            Ekspor PDF
                        </button>

                    </div>
                </div>

                <!-- BPS Status -->
                <div class="flex items-center gap-2">
                    <span id="bpsStatusDot" class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <p id="bpsStatus" class="text-[10px] text-muted">
                        Menghubungkan ke data statistik BPS...
                    </p>
                </div>

                <!-- Chart Grid -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

                    <!-- Harvest Area Chart -->
                    <div class="panel p-5 md:p-6">

                        <div class="flex justify-between items-start mb-5">
                            <div>
                                <h3 class="font-bold text-sm">
                                    Luas Panen per Kecamatan
                                </h3>
                                <p class="text-[10px] text-muted mt-1">
                                    Satuan hektare • sumber BPS
                                </p>
                            </div>

                            <div class="w-9 h-9 bg-[#E8F2E8] text-leaf rounded-xl flex items-center justify-center">
                                <i data-lucide="chart-column" class="w-4 h-4"></i>
                            </div>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="bpsHarvestChart"></canvas>
                        </div>

                    </div>

                    <!-- Production Chart -->
                    <div class="panel p-5 md:p-6">

                        <div class="flex justify-between items-start mb-5">
                            <div>
                                <h3 class="font-bold text-sm">
                                    Produksi per Kecamatan
                                </h3>
                                <p class="text-[10px] text-muted mt-1">
                                    Satuan kuintal • sumber BPS
                                </p>
                            </div>

                            <div class="w-9 h-9 bg-[#EAF0FA] text-blue-600 rounded-xl flex items-center justify-center">
                                <i data-lucide="wheat" class="w-4 h-4"></i>
                            </div>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="bpsProductionChart"></canvas>
                        </div>

                    </div>

                    <!-- Productivity Chart -->
                    <div class="panel p-5 md:p-6">

                        <div class="flex justify-between items-start mb-5">
                            <div>
                                <h3 class="font-bold text-sm">
                                    Produktivitas per Kecamatan
                                </h3>
                                <p class="text-[10px] text-muted mt-1">
                                    Kuintal per hektare • hasil perhitungan
                                </p>
                            </div>

                            <div class="w-9 h-9 bg-[#F3EFE2] text-[#A47B36] rounded-xl flex items-center justify-center">
                                <i data-lucide="gauge" class="w-4 h-4"></i>
                            </div>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="bpsProductivityChart"></canvas>
                        </div>

                    </div>

                    <!-- Harvest Share Chart -->
                    <div class="panel p-5 md:p-6">

                        <div class="flex justify-between items-start mb-5">
                            <div>
                                <h3 class="font-bold text-sm">
                                    Komposisi Luas Panen
                                </h3>
                                <p class="text-[10px] text-muted mt-1">
                                    Proporsi luas panen kecamatan yang memiliki data
                                </p>
                            </div>

                            <div class="w-9 h-9 bg-[#FBECE5] text-onion rounded-xl flex items-center justify-center">
                                <i data-lucide="chart-pie" class="w-4 h-4"></i>
                            </div>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="bpsShareChart"></canvas>
                        </div>

                    </div>

                </div>

                <!-- BPS Data Table -->
                <div class="panel overflow-hidden">

                    <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                        <div>
                            <h3 class="font-display font-bold text-sm">
                                Statistik Bawang Merah per Kecamatan
                            </h3>
                            <p class="text-[10px] text-muted mt-1">
                                Sumber: Badan Pusat Statistik Kabupaten Nganjuk
                            </p>
                        </div>

                        <span id="bpsTableYear" class="text-[10px] font-bold bg-[#E8F2E8] text-leaf px-3 py-2 rounded-full">
                            TAHUN 2024
                        </span>

                    </div>

                    <div class="overflow-x-auto soft-scroll">

                        <table class="w-full min-w-[750px] text-left">

                            <thead class="bg-[#F8F9F5] text-[10px] uppercase tracking-wider text-muted">
                                <tr>
                                    <th class="px-5 py-4">Kecamatan</th>
                                    <th class="px-5 py-4">Luas Panen (Ha)</th>
                                    <th class="px-5 py-4">Produksi (Kuintal)</th>
                                    <th class="px-5 py-4">Produksi (Ton)</th>
                                    <th class="px-5 py-4">Produktivitas (Kuintal/Ha)</th>
                                </tr>
                            </thead>

                            <tbody id="bpsTableBody" class="divide-y divide-[#EFF0EB] text-xs">
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-muted">
                                        Memuat data statistik BPS...
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                    <div class="px-5 py-4 border-t border-[#EFF0EB] text-[10px] text-muted">
                        Data yang tidak tersedia ditampilkan sebagai tanda "-".
                        Produktivitas dihitung dari produksi dibagi luas panen.
                        Nilai total hanya menjumlahkan data yang tersedia.
                    </div>

                </div>

            </section>

            <!-- MONITORING STATISTIK -->
            <section id="monitoring" class="space-y-4">

                <div class="flex items-end justify-between gap-3">

                    <div>
                        <p class="metric-label text-leaf">Official Statistics</p>
                        <h2 class="font-display font-extrabold text-xl mt-1">
                            Monitoring Statistik
                        </h2>
                        <p class="text-xs text-muted mt-1">
                            Pemantauan perkembangan statistik bawang merah berdasarkan kecamatan.
                        </p>
                    </div>

                    <span class="status-pill bg-[#E8F2E8] text-leaf">
                        DATA BPS
                    </span>

                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

                    <!-- Top District -->
                    <div class="panel p-5 xl:col-span-2">

                        <div class="flex items-center justify-between gap-3">

                            <div>
                                <h3 class="font-bold text-sm">
                                    Kecamatan dengan Luas Panen Terbesar
                                </h3>
                                <p class="text-[10px] text-muted mt-1">
                                    Peringkat dihitung dari data tahun yang dipilih.
                                </p>
                            </div>

                            <i data-lucide="award" class="w-5 h-5 text-[#A47B36]"></i>

                        </div>

                        <div id="topDistrictList" class="mt-5 space-y-4">
                            <p class="text-xs text-muted">
                                Menunggu data BPS...
                            </p>
                        </div>

                    </div>

                    <!-- Data Transparency -->
                    <div class="panel p-5">

                        <div class="w-11 h-11 rounded-2xl bg-[#E8F2E8] text-leaf flex items-center justify-center">
                            <i data-lucide="database" class="w-5 h-5"></i>
                        </div>

                        <h3 class="font-display font-extrabold text-base mt-4">
                            Transparansi Data
                        </h3>

                        <p class="text-xs text-muted leading-relaxed mt-2">
                            Informasi yang ditampilkan berasal dari statistik BPS.
                            Dashboard ini tidak menyatakan kondisi aktual tanaman
                            atau lahan milik petani secara individual.
                        </p>

                        <div class="mt-4 pt-4 border-t border-[#EFF0EB]">
                            <p class="text-[10px] text-muted">
                                Tahun data aktif
                            </p>
                            <p id="monitoringYear" class="font-display font-extrabold text-2xl mt-1">
                                2024
                            </p>
                        </div>

                    </div>

                </div>

            </section>

            <!-- SEBARAN STATISTIK KECAMATAN -->
            <section id="distribution" class="panel p-5 md:p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                    <div>
                        <p class="metric-label text-leaf">Regional Insight</p>
                        <h2 class="font-display font-extrabold text-lg mt-1">
                            Sebaran Statistik per Kecamatan
                        </h2>
                        <p class="text-[10px] text-muted mt-1">
                            Peringkat visual berdasarkan luas panen, bukan peta batas administratif.
                        </p>
                    </div>

                    <span class="status-pill bg-[#E8F2E8] text-leaf">
                        DATA BPS
                    </span>

                </div>

                <div id="districtDistribution" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    <p class="text-xs text-muted">
                        Memuat sebaran statistik...
                    </p>
                </div>

            </section>

            <!-- AI INSIGHT -->
            <section id="insight" class="relative overflow-hidden rounded-[24px] bg-[#173F32] p-6 md:p-8 text-white">

                <div class="absolute -right-12 -top-20 w-64 h-64 border border-white/10 rounded-full"></div>
                <div class="absolute right-10 -bottom-32 w-64 h-64 border border-white/10 rounded-full"></div>

                <div class="relative z-10">

                    <div class="flex flex-wrap items-center justify-between gap-4">

                        <div class="flex items-center gap-3">

                            <div class="w-12 h-12 bg-limeleaf/15 rounded-2xl flex items-center justify-center text-limeleaf">
                                <i data-lucide="brain-circuit" class="w-6 h-6"></i>
                            </div>

                            <div>
                                <p class="text-[10px] uppercase tracking-[2px] text-limeleaf font-bold">
                                    Artificial Intelligence
                                </p>
                                <h2 class="font-display font-extrabold text-xl mt-1">
                                    AI Agricultural Insight
                                </h2>
                            </div>

                        </div>

                        <span id="aiInsightBadge" class="text-[10px] rounded-full bg-white/10 border border-white/15 px-3 py-2 text-green-100">
                            MENUNGGU DATA BPS
                        </span>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-7 mt-7">

                        <div>
                            <h3 class="font-bold text-sm text-limeleaf mb-3">
                                Ringkasan Statistik
                            </h3>

                            <p class="text-sm leading-7 text-green-100" id="aiInsightText">
                                Insight akan ditampilkan setelah data statistik BPS berhasil dimuat.
                                Ringkasan statistik ini bersifat deskriptif dan bukan diagnosis kondisi tanaman.
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5">

                            <p class="text-xs font-bold text-limeleaf mb-4">
                                Informasi Sumber Data
                            </p>

                            <div class="space-y-4 text-xs text-green-50">

                                <div class="flex gap-3">
                                    <i data-lucide="database" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                    <span id="aiBpsStatus">
                                        Data statistik pertanian: sedang dimuat.
                                    </span>
                                </div>

                                <div class="flex gap-3">
                                    <i data-lucide="cloud-sun" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                    <span id="aiWeatherStatus">
                                        Data cuaca: sedang dimuat.
                                    </span>
                                </div>

                                <div class="flex gap-3">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                    <span>
                                        Rekomendasi AI harus dibedakan dari fakta statistik BPS
                                        dan mencantumkan sumber data pendukung.
                                    </span>
                                </div>

                            </div>

                            <a href="{{ route('chat-ai') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-limeleaf text-forest px-4 py-3 text-xs font-extrabold hover:bg-white transition">
                                Tanyakan kepada AI
                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            </a>

                        </div>

                    </div>
                </div>

            </section>

            <!-- KONSULTASI AI -->
            <section id="consultation" class="panel p-6 md:p-7">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">

                    <div class="flex items-start gap-4">

                        <div class="w-12 h-12 rounded-2xl bg-[#E8F2E8] text-leaf flex items-center justify-center shrink-0">
                            <i data-lucide="messages-square" class="w-6 h-6"></i>
                        </div>

                        <div>
                            <p class="metric-label text-leaf">AI Consultation</p>
                            <h2 class="font-display font-extrabold text-lg mt-1">
                                Konsultasi Pertanian dengan AI
                            </h2>
                            <p class="text-xs text-muted leading-relaxed mt-2 max-w-2xl">
                                Ajukan pertanyaan seputar bawang merah. AI dapat menggunakan
                                statistik BPS yang tersedia sebagai konteks jawaban dan
                                menjelaskan apabila informasi yang diminta tidak tercakup dalam data.
                            </p>
                        </div>

                    </div>

                    <a href="{{ route('chat-ai') }}" class="inline-flex items-center justify-center gap-2 bg-forest text-white rounded-xl px-5 py-3 text-xs font-bold hover:bg-leaf transition whitespace-nowrap">
                        Buka Chat AI
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">

                    <div class="rounded-xl bg-[#F8F9F5] p-4">
                        <i data-lucide="message-circle-question" class="w-5 h-5 text-leaf"></i>
                        <p class="text-xs font-bold mt-2">Tanya Pertanian</p>
                        <p class="text-[10px] text-muted mt-1">
                            Ajukan pertanyaan secara langsung.
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#F8F9F5] p-4">
                        <i data-lucide="book-open-check" class="w-5 h-5 text-leaf"></i>
                        <p class="text-xs font-bold mt-2">Jawaban Berbasis Data</p>
                        <p class="text-[10px] text-muted mt-1">
                            Gunakan statistik BPS sebagai konteks.
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#F8F9F5] p-4">
                        <i data-lucide="history" class="w-5 h-5 text-leaf"></i>
                        <p class="text-xs font-bold mt-2">Riwayat Konsultasi</p>
                        <p class="text-[10px] text-muted mt-1">
                            Riwayat disimpan melalui sistem Chat AI.
                        </p>
                    </div>

                </div>

            </section>

            <!-- FOOTER -->
            <footer class="flex flex-col sm:flex-row justify-between gap-2 py-4 text-[10px] text-muted">
                <p>© 2026 BAWANGCERDAS AI — Smart Farming Platform</p>
                <p>Sumber cuaca: Open-Meteo. Statistik pertanian: BPS Kabupaten Nganjuk.</p>
            </footer>

        </div>
    </main>

    <!-- Floating AI Chat Button -->
    <a href="{{ route('chat-ai') }}" class="ai-floating no-print" aria-label="Chat dengan BAWANGCERDAS AI">

        <div class="ai-floating-content">
            <p class="ai-floating-title">Butuh Informasi Pertanian?</p>
            <p class="ai-floating-subtitle">Chat dengan BAWANGCERDAS AI →</p>
        </div>

        <div class="ai-floating-icon">
            <i data-lucide="message-circle"></i>
            <span class="ai-online-dot"></span>
        </div>

    </a>
        <!-- JAVASCRIPT -->
    <script>

        // ==========================================
        // 1. TANGGAL DAN INISIALISASI IKON
        // ==========================================

        document.getElementById('todayDate').textContent =
            new Intl.DateTimeFormat('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }).format(new Date());

        lucide.createIcons();


        // ==========================================
        // 2. SIDEBAR RESPONSIF
        // ==========================================

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuButton = document.getElementById('menuButton');

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            overlay.classList.add('hidden');
            menuButton?.setAttribute('aria-expanded', 'false');
        }

        menuButton?.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden', !isOpen);
            overlay.classList.toggle('show', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });

        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.nav-item').forEach(link => {

            link.addEventListener('click', () => {

                document.querySelectorAll('.nav-item').forEach(item => {
                    item.classList.remove('active');
                });

                link.classList.add('active');

                if (window.innerWidth < 1024) {
                    closeSidebar();
                }

            });

        });


        // ==========================================
        // 3. EKSPOR DASHBOARD KE PDF
        // ==========================================

        const exportButton = document.getElementById('exportReportButton');
        exportButton?.addEventListener('click', () => {
            // Pastikan grafik selesai dirender sebelum dialog cetak dibuka.
            if (window.Chart && Chart.instances) {
                Object.values(Chart.instances).forEach(chart => {
                    try { chart.resize(); chart.update('none'); } catch (error) {}
                });
            }
            document.body.classList.add('is-printing');
            requestAnimationFrame(() => setTimeout(() => window.print(), 300));
        });

        window.addEventListener('afterprint', () => {
            document.body.classList.remove('is-printing');
        });


        // ==========================================
        // 4. KONFIGURASI KODE CUACA OPEN-METEO
        // ==========================================

        const weatherInfo = {
            0: ['Cerah', '☀️'],
            1: ['Cerah sebagian besar', '🌤️'],
            2: ['Cerah berawan', '🌤️'],
            3: ['Berawan', '☁️'],
            45: ['Kabut', '🌫️'],
            48: ['Kabut tebal', '🌫️'],
            51: ['Gerimis ringan', '🌦️'],
            53: ['Gerimis', '🌦️'],
            55: ['Gerimis lebat', '🌧️'],
            56: ['Gerimis beku ringan', '🌧️'],
            57: ['Gerimis beku lebat', '🌧️'],
            61: ['Hujan ringan', '🌧️'],
            63: ['Hujan sedang', '🌧️'],
            65: ['Hujan lebat', '🌧️'],
            66: ['Hujan beku ringan', '🌧️'],
            67: ['Hujan beku lebat', '🌧️'],
            71: ['Salju ringan', '🌨️'],
            73: ['Salju sedang', '🌨️'],
            75: ['Salju lebat', '🌨️'],
            77: ['Butiran salju', '🌨️'],
            80: ['Hujan lokal ringan', '🌦️'],
            81: ['Hujan lokal sedang', '🌧️'],
            82: ['Hujan lokal lebat', '⛈️'],
            85: ['Hujan salju ringan', '🌨️'],
            86: ['Hujan salju lebat', '🌨️'],
            95: ['Hujan petir', '⛈️'],
            96: ['Hujan petir dengan hujan es ringan', '⛈️'],
            99: ['Hujan petir dengan hujan es lebat', '⛈️']
        };


        // ==========================================
        // 5. MENGAMBIL DATA CUACA KABUPATEN NGANJUK
        // ==========================================

        async function loadWeather() {

            const el = id => document.getElementById(id);

            try {

                const response = await fetch('/api/weather', {
                    headers: {
                        Accept: 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data cuaca Nganjuk.');
                }

                const result = await response.json();

                if (!result.success || !result.data?.current) {
                    throw new Error('Format data cuaca tidak sesuai.');
                }

                const current = result.data.current;

                const info = weatherInfo[
                    Number(current.weather_code)
                ] || ['Kondisi tidak diketahui', '🌥️'];

                el('weatherTemp').textContent =
                    Number(current.temperature_2m).toLocaleString('id-ID') + '°C';

                el('weatherHumidity').textContent =
                    (current.relative_humidity_2m ?? '--') + '%';

                el('weatherRain').textContent =
                    (current.precipitation ?? '--') + ' mm';

                el('weatherWind').textContent =
                    Number(current.wind_speed_10m).toLocaleString('id-ID');

                el('weatherDescription').textContent = info[0];
                el('weatherEmoji').textContent = info[1];

                el('weatherUpdated').textContent =
                    'Open-Meteo • Data waktu ' +
                    String(current.time ?? '').replace('T', ' ') +
                    ' WIB';

                el('aiWeatherStatus').textContent =
                    'Cuaca Kabupaten Nganjuk berhasil diperoleh dari Open-Meteo.';

            } catch (error) {

                console.error(error);

                el('weatherTemp').textContent = '--°C';
                el('weatherHumidity').textContent = '--';
                el('weatherRain').textContent = '--';
                el('weatherWind').textContent = '--';

                el('weatherDescription').textContent =
                    'Data cuaca tidak tersedia';

                el('weatherEmoji').textContent = '🌥️';

                el('weatherUpdated').textContent =
                    'Gagal mengambil data cuaca. Coba muat ulang halaman.';

                el('aiWeatherStatus').textContent =
                    'Data cuaca Kabupaten Nganjuk belum berhasil diperoleh.';

            }

        }


        // ==========================================
        // 6. CUACA BERDASARKAN LOKASI GPS PENGGUNA
        // ==========================================

        async function loadCurrentLocationWeather() {

            const temp = document.getElementById('currentLocationTemp');

            const status = document.getElementById('currentLocationStatus');

            const source = document.getElementById('currentLocationSource');

            temp.textContent = '--°C';

            if (!navigator.geolocation) {

                status.textContent =
                    'Browser tidak mendukung fitur lokasi.';

                return;

            }

            status.textContent =
                'Meminta izin lokasi perangkat...';

            navigator.geolocation.getCurrentPosition(

                async position => {

                    try {

                        status.textContent =
                            'Mengambil data cuaca berdasarkan koordinat GPS...';

                        const params = new URLSearchParams({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude
                        });

                        const response = await fetch(
                            `/api/weather/current-location?${params}`,
                            {
                                headers: {
                                    Accept: 'application/json'
                                }
                            }
                        );

                        const result = await response.json();

                        if (
                            !response.ok ||
                            !result.success ||
                            !result.data?.current
                        ) {
                            throw new Error(
                                result.message || 'Data cuaca lokasi tidak tersedia.'
                            );
                        }

                        temp.textContent =
                            Number(
                                result.data.current.temperature_2m
                            ).toLocaleString('id-ID') + '°C';

                        status.textContent =
                            'Koordinat GPS berhasil dibaca.';

                        source.textContent =
                            'Open-Meteo • Suhu udara';

                    } catch (error) {

                        console.error(error);

                        temp.textContent = '--°C';

                        status.textContent =
                            'Gagal mengambil cuaca lokasi saat ini.';

                        source.textContent = 'Data tidak tersedia';

                    }

                },

                error => {

                    temp.textContent = '--°C';

                    status.textContent =
                        error.code === 1
                            ? 'Izin lokasi ditolak. Izinkan akses lokasi di browser.'
                            : error.code === 2
                                ? 'Lokasi perangkat tidak dapat ditemukan.'
                                : error.code === 3
                                    ? 'Permintaan lokasi melewati batas waktu.'
                                    : 'Lokasi saat ini belum tersedia.';

                    source.textContent = 'Menunggu izin lokasi';

                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 300000
                }

            );

        }

        document
            .getElementById('retryLocationButton')
            .addEventListener('click', loadCurrentLocationWeather);


        // ==========================================
        // 7. VARIABEL DAN KONFIGURASI DATA BPS
        // ==========================================

        let charts = {
            harvest: null,
            production: null,
            productivity: null,
            share: null
        };

        let currentDistricts = [];
        let comparisonData = null;
        let requestSequence = 0;

        const yearSelect = document.getElementById('bpsYear');

        const statusText = document.getElementById('bpsStatus');

        const statusDot = document.getElementById('bpsStatusDot');

        const tableBody = document.getElementById('bpsTableBody');


        // ==========================================
        // 8. FORMAT ANGKA
        // ==========================================

        const fmt = (value, digits = 2) => {

            if (
                value === null ||
                value === undefined ||
                value === '' ||
                !Number.isFinite(Number(value))
            ) {
                return '-';
            }

            return Number(value).toLocaleString('id-ID', {
                maximumFractionDigits: digits
            });

        };


        // ==========================================
        // 9. MENGAMANKAN TEKS SEBELUM DITAMPILKAN
        // ==========================================

        const safe = value => {

            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[c]));

        };


        // ==========================================
        // 10. MEMBACA FORMAT RESPONSE API BPS
        // ==========================================

        function getDistricts(result) {

            if (Array.isArray(result.data)) {
                return result.data;
            }

            if (Array.isArray(result.data?.districts)) {
                return result.data.districts;
            }

            if (Array.isArray(result.districts)) {
                return result.districts;
            }

            return [];

        }


        // ==========================================
        // 11. VALIDASI DATA ANGKA
        // ==========================================

        function validNumber(value) {

            return (
                value !== null &&
                value !== undefined &&
                value !== '' &&
                Number.isFinite(Number(value))
            );

        }


        // ==========================================
        // 12. MENJUMLAHKAN DATA BERDASARKAN FIELD
        // ==========================================

        function sumField(data, field) {

            return data.reduce((sum, item) => {

                return sum + (
                    validNumber(item[field])
                        ? Number(item[field])
                        : 0
                );

            }, 0);

        }


        // ==========================================
        // 13. MENGHAPUS GRAFIK SEBELUM DIPERBARUI
        // ==========================================

        function destroyCharts() {

            Object.keys(charts).forEach(key => {

                if (charts[key]) {

                    charts[key].destroy();

                    charts[key] = null;

                }

            });

        }


        // ==========================================
        // 14. STATUS LOADING DATA BPS
        // ==========================================

        function setLoading(year) {

            statusText.textContent =
                `Mengambil statistik BPS tahun ${year}...`;

            statusDot.className =
                'w-2 h-2 rounded-full bg-amber-400';

            document.getElementById('bpsTableYear').textContent =
                `TAHUN ${year}`;

            document.getElementById('monitoringYear').textContent =
                year;

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-muted">
                        Memuat data statistik BPS...
                    </td>
                </tr>
            `;

        }


        // ==========================================
        // 15. TAMPILAN JIKA DATA BPS TIDAK TERSEDIA
        // ==========================================

        function emptyState(message) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-muted">
                        ${safe(message)}
                    </td>
                </tr>
            `;

            [
                'harvestArea',
                'totalProduction',
                'averageProductivity',
                'producingDistricts'
            ].forEach(id => {

                document.getElementById(id).textContent = '-';

            });

            document.getElementById('harvestAreaCaption').textContent =
                'Data tidak tersedia.';

            document.getElementById('productionCaption').textContent =
                'Data tidak tersedia.';

            document.getElementById('topDistrictList').innerHTML = `
                <p class="text-xs text-muted">
                    Data belum tersedia.
                </p>
            `;

            document.getElementById('districtDistribution').innerHTML = `
                <p class="text-xs text-muted">
                    Data belum tersedia.
                </p>
            `;

            destroyCharts();

        }


        // ==========================================
        // 16. MENAMPILKAN TABEL STATISTIK BPS
        // ==========================================

        function renderTable(data) {

            tableBody.innerHTML = data.map(item => `

                <tr class="table-row">

                    <td class="px-5 py-4 font-bold text-forest">
                        ${safe(item.district_name)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.harvest_area_ha)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.production_quintal)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.production_ton)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.productivity_quintal_per_ha)}
                    </td>

                </tr>

            `).join('');

        }


        // ==========================================
        // 17. KONFIGURASI DASAR CHART
        // ==========================================

        function baseChartOptions() {

            return {

                responsive: true,

                maintainAspectRatio: false,

                animation: {
                    duration: 1400,
                    easing: 'easeOutQuart'
                },

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }

                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            font: {
                                size: 10
                            },

                            maxRotation: 55,
                            minRotation: 0
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: '#EFF0EB'
                        },

                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }

                }

            };

        }


        // ==========================================
        // 18. MEMBUAT GRAFIK STATISTIK BPS
        // ==========================================

        function renderCharts(data) {

            destroyCharts();

            const usable = field => {

                return data.filter(item => validNumber(item[field]));

            };


            // Fungsi membuat grafik batang
            const makeBar = (canvasId, field, label) => {

                const rows = usable(field);

                if (!rows.length) {
                    return null;
                }

                return new Chart(
                    document.getElementById(canvasId),
                    {
                        type: 'bar',

                        data: {

                            labels: rows.map(item => item.district_name),

                            datasets: [
                                {
                                    label: label,

                                    data: rows.map(item => Number(item[field])),

                                    backgroundColor: '#397653',

                                    borderRadius: 7,

                                    maxBarThickness: 32
                                }
                            ]

                        },

                        options: baseChartOptions()

                    }
                );

            };


            // Grafik luas panen
            charts.harvest = makeBar(
                'bpsHarvestChart',
                'harvest_area_ha',
                'Luas Panen (Ha)'
            );


            // Grafik produksi
            charts.production = makeBar(
                'bpsProductionChart',
                'production_quintal',
                'Produksi (Kuintal)'
            );


            // Grafik produktivitas
            charts.productivity = makeBar(
                'bpsProductivityChart',
                'productivity_quintal_per_ha',
                'Produktivitas (Kuintal/Ha)'
            );


            // Grafik komposisi luas panen
            const shares = usable('harvest_area_ha')
                .filter(item => Number(item.harvest_area_ha) > 0)
                .sort((a, b) => {
                    return Number(b.harvest_area_ha) - Number(a.harvest_area_ha);
                })
                .slice(0, 8);


            if (shares.length) {

                charts.share = new Chart(
                    document.getElementById('bpsShareChart'),
                    {
                        type: 'doughnut',

                        data: {

                            labels: shares.map(item => item.district_name),

                            datasets: [
                                {
                                    data: shares.map(item => Number(item.harvest_area_ha)),

                                    backgroundColor: [
                                        '#173F32',
                                        '#397653',
                                        '#789B69',
                                        '#C8DD91',
                                        '#C66A4B',
                                        '#D5B77A',
                                        '#8AA7A0',
                                        '#A9B8A2'
                                    ],

                                    borderWidth: 2,
                                    borderColor: '#fff'
                                }
                            ]

                        },

                        options: {
                            animation: {
                                animateRotate: true,
                                animateScale: true,
                                duration: 1600,
                                easing: 'easeOutQuart'
                            },

                            responsive: true,

                            maintainAspectRatio: false,

                            plugins: {

                                legend: {

                                    position: 'bottom',

                                    labels: {
                                        boxWidth: 10,

                                        font: {
                                            size: 10
                                        }
                                    }

                                }

                            }

                        }

                    }
                );

            }

        }


        // ==========================================
        // 19. PERINGKAT KECAMATAN
        // ==========================================

        function renderRankings(data) {

            const ranked = data
                .filter(item => validNumber(item.harvest_area_ha))
                .sort((a, b) => {
                    return Number(b.harvest_area_ha) - Number(a.harvest_area_ha);
                });

            const top = ranked.slice(0, 5);

            const max = Number(top[0]?.harvest_area_ha) || 1;


            // Lima kecamatan dengan luas panen terbesar
            document.getElementById('topDistrictList').innerHTML = top.length

                ? top.map((item, index) => `

                    <div>

                        <div class="flex justify-between gap-3 text-xs mb-2">

                            <span class="font-semibold text-ink">
                                ${index + 1}. ${safe(item.district_name)}
                            </span>

                            <b>${fmt(item.harvest_area_ha)} Ha</b>

                        </div>

                        <div class="h-2 rounded-full bg-[#EFF2EA] overflow-hidden">

                            <div
                                class="h-full rounded-full bg-leaf"
                                style="width: ${Math.max(2, Number(item.harvest_area_ha) / max * 100)}%">
                            </div>

                        </div>

                    </div>

                `).join('')

                : `
                    <p class="text-xs text-muted">
                        Data luas panen belum tersedia.
                    </p>
                `;


            // Sebaran statistik seluruh kecamatan
            document.getElementById('districtDistribution').innerHTML = ranked.length

                ? ranked.map(item => `

                    <div>

                        <div class="flex justify-between gap-3 text-[11px] mb-1">

                            <span class="font-semibold">
                                ${safe(item.district_name)}
                            </span>

                            <span class="text-muted">
                                ${fmt(item.harvest_area_ha)} Ha
                            </span>

                        </div>

                        <div class="h-2 rounded-full bg-[#EFF2EA] overflow-hidden">

                            <div
                                class="h-full rounded-full bg-leaf"
                                style="width: ${Math.max(1, Number(item.harvest_area_ha) / max * 100)}%">
                            </div>

                        </div>

                    </div>

                `).join('')

                : `
                    <p class="text-xs text-muted">
                        Data luas panen belum tersedia.
                    </p>
                `;

        }


        // ==========================================
        // 20. MEMPERBARUI RINGKASAN DASHBOARD
        // ==========================================

        function updateSummary(data, year) {

            const area = sumField(data, 'harvest_area_ha');

            const production = sumField(data, 'production_quintal');

            const productivity = area > 0
                ? production / area
                : null;

            const areaCount = data.filter(item => {
                return validNumber(item.harvest_area_ha);
            }).length;

            const producers = data.filter(item => {
                return (
                    validNumber(item.production_quintal) &&
                    Number(item.production_quintal) > 0
                );
            }).length;


            // Luas panen
            document.getElementById('harvestArea').textContent =
                fmt(area) + ' Ha';

            document.getElementById('harvestAreaCaption').textContent =
                `Data tahun ${year} • ${areaCount} kecamatan memiliki data luas panen.`;


            // Produksi
            document.getElementById('totalProduction').textContent =
                fmt(production) + ' Kw';

            document.getElementById('productionCaption').textContent =
                `Setara ${fmt(production / 10)} ton pada tahun ${year}.`;


            // Produktivitas
            document.getElementById('averageProductivity').textContent =
                productivity === null
                    ? '-'
                    : fmt(productivity) + ' Kw/Ha';


            // Kecamatan penghasil
            document.getElementById('producingDistricts').textContent =
                String(producers);

        }


        // ==========================================
        // 21. MENGHITUNG PERUBAHAN DATA TAHUNAN
        // ==========================================

        function setChange(
            current,
            previous,
            valueId,
            captionId,
            label
        ) {

            const valueEl = document.getElementById(valueId);

            const caption = document.getElementById(captionId);

            if (
                !validNumber(current) ||
                !validNumber(previous) ||
                Number(previous) === 0
            ) {

                valueEl.textContent = '--';

                caption.textContent =
                    'Data pembanding tidak tersedia atau bernilai nol.';

                return;

            }

            const pct =
                (Number(current) - Number(previous)) /
                Number(previous) * 100;

            valueEl.textContent =
                (pct > 0 ? '+' : '') + fmt(pct, 1) + '%';

            valueEl.className =
                'font-display text-xl font-extrabold mt-1 ' +
                (
                    pct > 0
                        ? 'text-leaf'
                        : pct < 0
                            ? 'text-onion'
                            : 'text-ink'
                );

            caption.textContent =
                `${label} dibanding tahun sebelumnya.`;

        }


        // ==========================================
        // 22. MEMPERBARUI PERBANDINGAN TAHUN
        // ==========================================

        function updateComparison(current, previous) {

            if (!previous) {

                setChange(
                    null,
                    null,
                    'areaChange',
                    'areaChangeCaption',
                    'Perubahan luas panen'
                );

                setChange(
                    null,
                    null,
                    'productionChange',
                    'productionChangeCaption',
                    'Perubahan produksi'
                );

                return;

            }

            setChange(
                sumField(current, 'harvest_area_ha'),
                sumField(previous, 'harvest_area_ha'),
                'areaChange',
                'areaChangeCaption',
                'Perubahan luas panen'
            );

            setChange(
                sumField(current, 'production_quintal'),
                sumField(previous, 'production_quintal'),
                'productionChange',
                'productionChangeCaption',
                'Perubahan produksi'
            );

        }


        // ==========================================
        // 23. MENGAMBIL DATA DARI API BPS LARAVEL
        // ==========================================

        async function fetchBps(year) {

            const response = await fetch(
                `/api/bps/shallot-statistics?year=${encodeURIComponent(year)}`,
                {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || result.success === false) {

                throw new Error(
                    result.message ||
                    `Gagal mengambil data BPS (${response.status}).`
                );

            }

            return getDistricts(result);

        }


        // ==========================================
        // 24. MEMUAT SELURUH STATISTIK BPS
        // ==========================================

        async function loadBpsStatistics(year = 2024) {

            const seq = ++requestSequence;

            setLoading(year);

            try {

                const districts = await fetchBps(year);

                if (seq !== requestSequence) {
                    return;
                }

                if (!districts.length) {

                    throw new Error(
                        'Data BPS untuk tahun ini belum tersedia.'
                    );

                }

                currentDistricts = districts;


                // Tampilkan tabel
                renderTable(districts);


                // Tampilkan grafik
                renderCharts(districts);


                // Tampilkan peringkat kecamatan
                renderRankings(districts);


                // Perbarui ringkasan
                updateSummary(districts, year);


                // Status data
                statusText.textContent =
                    `Data tahun ${year} berhasil dimuat • ${districts.length} kecamatan.`;

                statusDot.className =
                    'w-2 h-2 rounded-full bg-leaf';


                // Status AI
                document.getElementById('aiBpsStatus').textContent =
                    `Statistik BPS tahun ${year} berhasil dimuat untuk ${districts.length} kecamatan.`;

                document.getElementById('aiInsightBadge').textContent =
                    'STATISTIK BPS TERSEDIA';


                // ==================================
                // RINGKASAN INSIGHT BERDASARKAN BPS
                // ==================================

                const totalArea = sumField(
                    districts,
                    'harvest_area_ha'
                );

                const totalProduction = sumField(
                    districts,
                    'production_quintal'
                );

                const top = [...districts]
                    .filter(item => validNumber(item.production_quintal))
                    .sort((a, b) => {
                        return Number(b.production_quintal) -
                            Number(a.production_quintal);
                    })[0];


                document.getElementById('aiInsightText').textContent =
                    `Pada tahun ${year}, total luas panen yang terakumulasi ` +
                    `dari data kecamatan adalah ${fmt(totalArea)} hektare ` +
                    `dengan produksi ${fmt(totalProduction)} kuintal ` +
                    `(${fmt(totalProduction / 10)} ton). ` +
                    `Kecamatan dengan produksi tertinggi pada data yang tersedia ` +
                    `adalah ${top?.district_name || 'belum dapat ditentukan'}` +
                    (top ? ` dengan ${fmt(top.production_quintal)} kuintal.` : '.') +
                    ` Ringkasan ini merupakan deskripsi statistik BPS, ` +
                    `bukan prediksi hasil panen atau diagnosis kondisi tanaman.`;


                // ==================================
                // PERBANDINGAN DENGAN TAHUN SEBELUMNYA
                // ==================================

                const previousYear = Number(year) - 1;

                try {

                    const previous = await fetchBps(previousYear);

                    if (seq === requestSequence) {
                        updateComparison(districts, previous);
                    }

                } catch (error) {

                    if (seq === requestSequence) {
                        updateComparison(districts, null);
                    }

                }

            } catch (error) {

                if (seq !== requestSequence) {
                    return;
                }

                console.error('BPS statistics error:', error);

                emptyState(
                    error.message || 'Gagal memuat data statistik BPS.'
                );

                statusText.textContent =
                    error.message ||
                    'Terjadi kesalahan saat menghubungkan ke BPS.';

                statusDot.className =
                    'w-2 h-2 rounded-full bg-red-500';

                document.getElementById('aiBpsStatus').textContent =
                    'Data statistik BPS gagal dimuat.';

                document.getElementById('aiInsightBadge').textContent =
                    'DATA BELUM TERSEDIA';

                document.getElementById('aiInsightText').textContent =
                    'Insight belum dapat disusun karena data statistik BPS tidak berhasil dimuat.';

                updateComparison([], null);

            }

        }


        // ==========================================
        // 25. EVENT FILTER TAHUN BPS
        // ==========================================

        yearSelect.addEventListener('change', () => {

            loadBpsStatistics(yearSelect.value);

        });


        // ==========================================
        // 26. INISIALISASI DATA DASHBOARD
        // ==========================================

        loadBpsStatistics(yearSelect.value);

        loadWeather();

        loadCurrentLocationWeather();


        // ==========================================
        // 27. ANIMASI SAAT ELEMEN MASUK VIEWPORT
        // ==========================================

        const animatedElements = document.querySelectorAll(
            '.hero, .stat-card, .weather-card, #risk, ' +
            '#analytics .panel, #monitoring .panel, ' +
            '#distribution, #insight, #consultation'
        );

        animatedElements.forEach((element, index) => {

            element.classList.add('reveal');

            element.style.setProperty(
                '--delay',
                `${(index % 4) * 80}ms`
            );

        });


        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(

                (entries, obs) => {

                    entries.forEach(entry => {

                        if (entry.isIntersecting) {

                            entry.target.classList.add('show');

                            obs.unobserve(entry.target);

                        }

                    });

                },

                {
                    threshold: 0.1
                }

            );

            animatedElements.forEach(element => {
                observer.observe(element);
            });

        } else {

            animatedElements.forEach(element => {
                element.classList.add('show');
            });

        }



        // ==========================================
        // 28. MOTION ENHANCEMENTS — FRONTEND ONLY
        // ==========================================
        (function initPremiumMotion() {
            const progress = document.createElement('div');
            progress.id = 'pageProgress';
            document.body.appendChild(progress);

            const updateProgress = () => {
                const scrollable = document.documentElement.scrollHeight - window.innerHeight;
                const percent = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
                progress.style.width = `${Math.min(100, Math.max(0, percent))}%`;
            };
            window.addEventListener('scroll', updateProgress, { passive: true });
            window.addEventListener('resize', updateProgress, { passive: true });
            updateProgress();

            // Animate newly-rendered rows/cards without changing their data or handlers.
            if ('IntersectionObserver' in window) {
                const dynamicObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        entry.target.animate(
                            [
                                { opacity: 0, transform: 'translateY(10px)' },
                                { opacity: 1, transform: 'translateY(0)' }
                            ],
                            { duration: 520, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'both' }
                        );
                        observer.unobserve(entry.target);
                    });
                }, { threshold: .08 });

                const observeDynamicContent = () => {
                    document.querySelectorAll('#bpsTableBody tr, #topDistrictList > *, #districtDistribution > *')
                        .forEach(node => {
                            if (!node.dataset.motionObserved) {
                                node.dataset.motionObserved = 'true';
                                dynamicObserver.observe(node);
                            }
                        });
                };
                observeDynamicContent();
                const contentObserver = new MutationObserver(observeDynamicContent);
                ['bpsTableBody', 'topDistrictList', 'districtDistribution'].forEach(id => {
                    const target = document.getElementById(id);
                    if (target) contentObserver.observe(target, { childList: true, subtree: false });
                });
            }

            // Gentle chart entrance on first render and when the year filter changes.
            const animateCharts = () => {
                document.querySelectorAll('.chart-wrap').forEach(chart => {
                    chart.animate(
                        [
                            { opacity: .35, transform: 'translateY(10px) scale(.985)' },
                            { opacity: 1, transform: 'translateY(0) scale(1)' }
                        ],
                        { duration: 650, easing: 'cubic-bezier(.22,1,.36,1)' }
                    );
                });
            };
            const yearFilter = document.getElementById('bpsYear');
            yearFilter?.addEventListener('change', () => requestAnimationFrame(animateCharts));

            const floatingAI = document.querySelector('.ai-floating');
            floatingAI?.addEventListener('mouseenter', () => {
                floatingAI.animate(
                    [{ transform: 'scale(1)' }, { transform: 'scale(1.045)' }, { transform: 'scale(1)' }],
                    { duration: 420, easing: 'ease-out' }
                );
            });

            console.log('%cBAWANGCERDAS AI', 'font-size:20px;font-weight:bold;color:#397653');
            console.log('Premium frontend motion initialized.');
        })();

    </script>


    <!-- Cinematic motion layer: visual-only, existing app logic remains intact -->
    <script>
    (() => {
      const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduce) return;
      const hero = document.querySelector('.hero');
      if (hero && !hero.querySelector('.hero-farm-scene')) {
        const scene = document.createElement('div');
        scene.className = 'hero-farm-scene';
        scene.innerHTML = '<div class="farm-sun"></div><div class="farm-cloud c1">☁</div><div class="farm-cloud c2">☁</div><div class="farm-bird">⌁　⌁</div><div class="farm-hill back"></div><div class="farm-hill front"></div><div class="farm-row"></div>';
        hero.prepend(scene);
      }
      // A few floating agricultural symbols create a living dashboard atmosphere.
      ['🌱','✦','🍃','🧅','✧','🌿','✨','☘'].forEach((symbol, i) => {
        const node = document.createElement('span');
        node.className = 'motion-spark'; node.textContent = symbol;
        node.style.left = (4 + ((i * 13) % 92)) + 'vw';
        node.style.bottom = (-20 - (i * 17)) + 'px';
        node.style.setProperty('--duration', (13 + (i % 5) * 3) + 's');
        node.style.setProperty('--delay', (-i * 2.1) + 's');
        node.style.setProperty('--drift', ((i % 2 ? 1 : -1) * (20 + i * 5)) + 'px');
        document.body.appendChild(node);
      });
      // Soft cursor light on desktop; no pointer interception.
      const glow = document.createElement('div'); glow.className = 'motion-cursor-glow'; document.body.appendChild(glow);
      window.addEventListener('pointermove', e => {
        glow.style.left = e.clientX + 'px'; glow.style.top = e.clientY + 'px';
      }, {passive:true});
      // Animated icon micro-interactions: staggered entrances and gentle idle motion.
      const iconSelector = '[data-lucide], .ai-floating-icon > svg';
      const animateIcons = root => root.querySelectorAll(iconSelector).forEach((icon, i) => {
        if (icon.dataset.cinematicIcon) return;
        icon.dataset.cinematicIcon = '1';
        icon.animate([{transform:'translateY(8px) scale(.75)',opacity:.25},{transform:'translateY(0) scale(1)',opacity:1}],
          {duration:520 + (i % 4) * 90,delay:(i % 7) * 45,easing:'cubic-bezier(.2,.8,.2,1)',fill:'both'});
      });
      animateIcons(document);
      // Add subtle animated halo to key AI and brand icons.
      document.querySelectorAll('.ai-floating-icon,.hero .rounded-full.bg-white\\/10,.sidebar .bg-limeleaf').forEach(el => {
        if (!el.querySelector('.motion-ring')) { const ring=document.createElement('span');ring.className='motion-ring';el.appendChild(ring); }
      });
      // Cards tilt very slightly toward the pointer, reset smoothly on exit.
      if (window.matchMedia('(pointer:fine)').matches) {
        document.querySelectorAll('.stat-card,.panel').forEach(card => {
          card.addEventListener('pointermove', e => {
            if (e.pointerType !== 'mouse') return;
            const r=card.getBoundingClientRect(), x=(e.clientX-r.left)/r.width-.5, y=(e.clientY-r.top)/r.height-.5;
            card.style.transform=`perspective(900px) translateY(-4px) rotateX(${(-y*2.4).toFixed(2)}deg) rotateY(${(x*2.4).toFixed(2)}deg)`;
          });
          card.addEventListener('pointerleave', () => { card.style.transform=''; });
        });
      }
      // Keep motion enhancements attached to icons inserted later by existing scripts.
      const iconObserver = new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(node => {
        if (node.nodeType === 1) { if (node.matches?.(iconSelector)) animateIcons(node.parentElement || document); else animateIcons(node); }
      })));
      iconObserver.observe(document.body,{childList:true,subtree:true});
      // Gentle magnetic response for primary calls-to-action.
      document.querySelectorAll('.hero a,.ai-floating,.panel a,button').forEach(btn => {
        btn.addEventListener('pointerenter',()=>{btn.style.transition='transform .25s cubic-bezier(.2,.8,.2,1), box-shadow .25s';});
        btn.addEventListener('pointermove',e=>{
          if(e.pointerType!=='mouse')return; const r=btn.getBoundingClientRect();
          const dx=(e.clientX-r.left-r.width/2)/r.width*5,dy=(e.clientY-r.top-r.height/2)/r.height*5;
          btn.style.transform=`translate(${dx}px,${dy}px)`;
        });
        btn.addEventListener('pointerleave',()=>{btn.style.transform='';});
      });
      console.log('BAWANGCERDAS AI — cinematic farm motion active');
    })();
    </script>


<style id="premium-responsive-simulation">
/* Premium responsive layer — visual only */
:root{--lux-green:#174b38;--lux-lime:#b8e36b;--lux-gold:#e5bd72}
html{scroll-behavior:smooth;scroll-padding-top:88px}
body{overflow-x:hidden}
.panel,.stat-card,.weather-card,.hero,#insight{isolation:isolate;transition:box-shadow .35s ease,border-color .35s ease,background .35s ease}
.panel,.stat-card{position:relative;overflow:hidden;border:1px solid rgba(30,76,53,.09);box-shadow:0 8px 24px rgba(25,55,37,.045)}
.panel:before,.stat-card:before{content:"";position:absolute;inset:0;pointer-events:none;z-index:0;background:linear-gradient(115deg,transparent 20%,rgba(255,255,255,.42) 48%,transparent 72%);transform:translateX(-130%);transition:transform .85s ease}
.panel:hover:before,.stat-card:hover:before{transform:translateX(130%)}
.panel:hover,.stat-card:hover{box-shadow:0 18px 42px rgba(25,65,42,.13);border-color:rgba(111,160,91,.28)}
.panel>* ,.stat-card>*{position:relative;z-index:1}
.stat-card{min-height:148px;border-radius:22px;background:linear-gradient(145deg,#fff 0%,#fbfdf9 70%,#f0f7eb 100%)}
.stat-card>div:first-child>div:first-child{position:relative;overflow:visible}
.stat-card>div:first-child>div:first-child:after{content:"";position:absolute;inset:-5px;border:1px solid currentColor;border-radius:19px;opacity:.18;animation:iconOrbit 5s linear infinite}
.stat-card:nth-child(2)>div:first-child>div:first-child:after{animation-direction:reverse}
@keyframes iconOrbit{to{transform:rotate(360deg)}}
.feature-sim{position:absolute;right:17px;bottom:12px;width:58px;height:38px;opacity:.65;pointer-events:none;z-index:0}
.feature-sim i{position:absolute;display:block;border-radius:99px;background:linear-gradient(90deg,rgba(122,169,93,.12),rgba(122,169,93,.75),rgba(122,169,93,.12));height:3px;animation:simWave 2.8s ease-in-out infinite}
.feature-sim i:nth-child(1){width:40px;top:8px;left:7px}
.feature-sim i:nth-child(2){width:28px;top:18px;left:17px;animation-delay:-.8s}
.feature-sim i:nth-child(3){width:18px;top:28px;left:3px;animation-delay:-1.5s}
@keyframes simWave{0%,100%{transform:scaleX(.45);opacity:.35}50%{transform:scaleX(1);opacity:1}}
.feature-orbit{position:absolute;inset:-7px;border:1px dashed currentColor;border-radius:24px;opacity:.25;animation:orbitSpin 12s linear infinite;pointer-events:none}
@keyframes orbitSpin{to{transform:rotate(360deg)}}
.feature-spark{position:absolute;font-style:normal;font-size:10px;animation:sparkFloat 2.4s ease-in-out infinite;pointer-events:none}
.feature-spark.s1{right:-4px;top:-8px}.feature-spark.s2{left:-6px;bottom:-5px;animation-delay:-1.2s}
@keyframes sparkFloat{0%,100%{transform:translateY(3px) scale(.75);opacity:.35}50%{transform:translateY(-5px) scale(1.15);opacity:1}}
.panel h3 svg,.panel h2 svg,.stat-card svg{transition:transform .5s cubic-bezier(.2,.8,.2,1),filter .5s}
.panel:hover h3 svg,.panel:hover h2 svg,.stat-card:hover svg{transform:translateY(-3px) rotate(-8deg) scale(1.13);filter:drop-shadow(0 5px 5px rgba(70,120,70,.2))}
.weather-card{position:relative;overflow:hidden}
.weather-card:after{content:"";position:absolute;width:220px;height:220px;right:-80px;top:-105px;border-radius:50%;border:1px solid rgba(255,255,255,.45);box-shadow:0 0 0 16px rgba(255,255,255,.07),0 0 0 34px rgba(255,255,255,.05);animation:weatherOrbit 18s linear infinite;pointer-events:none}
@keyframes weatherOrbit{to{transform:rotate(360deg)}}
.chart-wrap{min-width:0;position:relative}
.chart-wrap canvas{max-width:100%!important}
button,a,[role=button]{-webkit-tap-highlight-color:transparent}
button:focus-visible,a:focus-visible{outline:3px solid rgba(163,205,101,.7);outline-offset:3px}
@media(max-width:1023px){
  .panel,.stat-card{border-radius:19px}
  .hero{min-height:230px}
  .chart-wrap{overflow:hidden}
  .chart-wrap canvas{height:auto}
}
@media(max-width:640px){
  html{scroll-padding-top:72px}
  main,.main-content{min-width:0}
  .hero{padding:22px!important;border-radius:21px!important;min-height:220px}
  .hero h1{font-size:clamp(1.55rem,7vw,2.2rem);line-height:1.12}
  .stat-card{min-height:132px;padding:16px!important}
  .panel{padding:17px!important}
  #weather{padding:18px!important}
  #weather .grid.grid-cols-3{gap:7px}
  #weather .grid.grid-cols-3>div{padding:9px!important;min-width:0}
  .chart-wrap{height:245px;max-height:245px}
  .chart-wrap canvas{max-height:245px}
  table{font-size:11px}
  th,td{white-space:nowrap}
  .feature-sim{transform:scale(.78);transform-origin:right bottom}
  .motion-cursor-glow{display:none!important}
}
@media(prefers-reduced-motion:reduce){
  .feature-orbit,.feature-spark,.feature-sim i,.weather-card:after,.stat-card>div:first-child>div:first-child:after{animation:none!important}
  *,*:before,*:after{scroll-behavior:auto!important;transition-duration:.01ms!important}
}
</style>
<script id="premium-feature-simulations">
(() => {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const decorate = () => {
    document.querySelectorAll('.stat-card,.panel').forEach((card,index) => {
      if(card.dataset.featureSimReady) return;
      card.dataset.featureSimReady='1';
      const visual=document.createElement('span');
      visual.className='feature-sim';
      visual.setAttribute('aria-hidden','true');
      visual.innerHTML='<i></i><i></i><i></i>';
      card.appendChild(visual);
      const icon=card.querySelector('[data-lucide],svg');
      if(icon && icon.parentElement && !icon.parentElement.querySelector('.feature-orbit')){
        const wrap=icon.parentElement;
        if(getComputedStyle(wrap).position==='static')wrap.style.position='relative';
        const orbit=document.createElement('span');orbit.className='feature-orbit';orbit.setAttribute('aria-hidden','true');wrap.appendChild(orbit);
        const a=document.createElement('i');a.className='feature-spark s1';a.textContent=['✦','✧','•','✦'][index%4];wrap.appendChild(a);
        const b=document.createElement('i');b.className='feature-spark s2';b.textContent='✧';wrap.appendChild(b);
      }
      if(!reduce && 'IntersectionObserver' in window){
        card.style.opacity='0';card.style.transform='translateY(15px) scale(.985)';
      }
    });
    if(!reduce && 'IntersectionObserver' in window){
      const io=new IntersectionObserver(entries=>entries.forEach(entry=>{
        if(entry.isIntersecting){
          const el=entry.target;
          el.animate([{opacity:0,transform:'translateY(15px) scale(.985)'},{opacity:1,transform:'translateY(0) scale(1)'}],
            {duration:650,easing:'cubic-bezier(.2,.75,.25,1)',fill:'both'});
          io.unobserve(el);
        }
      }),{threshold:.08});
      document.querySelectorAll('.stat-card,.panel').forEach(el=>io.observe(el));
    } else document.querySelectorAll('.stat-card,.panel').forEach(el=>{el.style.opacity='1';el.style.transform='none'});
  };
  decorate();
  const observer=new MutationObserver(()=>decorate());
  observer.observe(document.body,{childList:true,subtree:true});
  // Small feature-specific icon motion on hover, without changing click behavior.
  document.querySelectorAll('.stat-card,.panel').forEach(card=>{
    card.addEventListener('pointerenter',()=>{
      const svg=card.querySelector('svg');
      if(svg && !reduce) svg.animate([{transform:'scale(1)'},{transform:'scale(1.16) rotate(-9deg)'},{transform:'scale(1.06) rotate(4deg)'}],
        {duration:520,easing:'cubic-bezier(.2,.8,.2,1)'});
    });
  });
})();
</script>


<style id="mobile-scrollspy-refinement">
  html{scroll-behavior:smooth;scroll-padding-top:88px}
  body{overflow-x:hidden}
  #sidebar{overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:rgba(205,226,160,.35) transparent}
  #sidebar #navigation{padding-bottom:14px}
  #sidebar .nav-item{min-height:46px}
  .nav-item.active{position:relative;background:linear-gradient(100deg,rgba(200,221,145,.2),rgba(255,255,255,.08));box-shadow:inset 3px 0 #C8DD91,0 5px 18px rgba(0,0,0,.08)}
  .nav-item.active:before{content:"";position:absolute;right:12px;top:50%;width:6px;height:6px;border-radius:50%;background:#C8DD91;box-shadow:0 0 0 5px rgba(200,221,145,.12);transform:translateY(-50%);animation:navDotPulse 1.8s ease-in-out infinite}
  @keyframes navDotPulse{50%{box-shadow:0 0 0 9px rgba(200,221,145,0)}}
  main>header{padding-top:env(safe-area-inset-top)}
  main>header>div{min-height:68px}
  main>div{min-width:0}
  main section[id],main div[id="weather"]{scroll-margin-top:92px}
  @media(max-width:1023px){
    #sidebar{width:min(86vw,300px);max-width:300px;padding:calc(18px + env(safe-area-inset-top)) 18px calc(18px + env(safe-area-inset-bottom))}
    #sidebar>div:first-child{padding-bottom:24px}
    #sidebar .mt-auto{margin-top:20px}
    #overlay{backdrop-filter:blur(3px)}
    main{margin-left:0!important;width:100%;min-width:0}
    main>header>div{padding-left:15px;padding-right:15px}
    main .px-5{padding-left:15px;padding-right:15px}
    main section,main .panel,main .weather-card{min-width:0}
    main canvas{max-width:100%}
  }
  @media(max-width:640px){
    html{scroll-padding-top:76px}
    main section[id],main div[id="weather"]{scroll-margin-top:78px}
    main>header{z-index:35}
    #menuButton{flex:0 0 42px;width:42px;height:42px;border-radius:14px}
    #sidebar .nav-item{padding:12px 13px;font-size:13px}
    #sidebar .nav-item.active:before{right:10px}
    main .hero{margin-top:4px}
    main .chart-wrap{min-width:0}
    main .overflow-x-auto{max-width:100%;overscroll-behavior-x:contain}
  }
  @media(prefers-reduced-motion:reduce){.nav-item.active:before{animation:none}html{scroll-behavior:auto}}
</style>
<script id="sidebar-scrollspy-mobile">
(() => {
  const sidebar=document.getElementById('sidebar');
  const overlay=document.getElementById('overlay');
  const menu=document.getElementById('menuButton');
  const links=[...document.querySelectorAll('#navigation .nav-item')];
  const targets=links.map(link=>document.querySelector(link.getAttribute('href'))).filter(Boolean);
  if(!sidebar||!links.length||!targets.length)return;
  const setActive=(id)=>{
    let activeLink=null;
    links.forEach(link=>{
      const active=link.getAttribute('href')==='#'+id;
      link.classList.toggle('active',active);
      if(active)activeLink=link;
    });
    if(activeLink && window.innerWidth>=1024){
      const nav=activeLink.closest('#navigation');
      if(nav){
        const navRect=nav.getBoundingClientRect(), linkRect=activeLink.getBoundingClientRect();
        if(linkRect.top<navRect.top || linkRect.bottom>navRect.bottom)activeLink.scrollIntoView({block:'nearest',behavior:'smooth'});
      }
    }
  };
  const close=()=>{
    sidebar.classList.remove('open');
    overlay?.classList.remove('show');
    overlay?.classList.add('hidden');
    menu?.setAttribute('aria-expanded','false');
  };
  overlay?.addEventListener('click',close);
  links.forEach(link=>link.addEventListener('click',()=>{
    const id=link.getAttribute('href').slice(1);
    setActive(id);
    if(window.innerWidth<1024)close();
  }));
  // Scroll spy: nav mengikuti section yang paling dominan terlihat di layar.
  if('IntersectionObserver' in window){
    const ratios=new Map();
    const observer=new IntersectionObserver(entries=>{
      entries.forEach(entry=>ratios.set(entry.target.id,entry.isIntersecting?entry.intersectionRatio:0));
      let best=null,bestScore=0;
      targets.forEach(target=>{
        const score=ratios.get(target.id)||0;
        if(score>bestScore){best=target;bestScore=score;}
      });
      if(best)setActive(best.id);
    },{root:null,rootMargin:'-18% 0px -58% 0px',threshold:[0,.08,.2,.35,.5,.7]});
    targets.forEach(target=>observer.observe(target));
  }else{
    const update=()=>{
      let current=targets[0];
      targets.forEach(target=>{if(target.getBoundingClientRect().top<window.innerHeight*.42)current=target});
      if(current)setActive(current.id);
    };
    window.addEventListener('scroll',update,{passive:true});
  }
  window.addEventListener('resize',()=>{if(window.innerWidth>=1024)close()});
  // Close drawer on Escape and keep the menu button accessible.
  document.addEventListener('keydown',event=>{if(event.key==='Escape')close()});
  menu?.setAttribute('aria-controls','sidebar');
  menu?.setAttribute('aria-expanded','false');
})();
</script>


<style id="mobile-hamburger-navigation">
.mobile-menu-button{position:relative;z-index:60;flex:0 0 44px;transition:background .25s ease,box-shadow .25s ease,transform .25s ease}
.mobile-menu-button span{display:block;width:19px;height:2px;border-radius:8px;background:#174b38;transform-origin:center;transition:transform .28s cubic-bezier(.2,.8,.2,1),opacity .2s ease,width .25s ease}
.mobile-menu-button span:nth-child(2){width:14px;margin-left:5px}
.mobile-menu-button:hover{background:#f1f7e9;box-shadow:0 8px 20px rgba(23,63,50,.12);transform:translateY(-1px)}
.mobile-menu-button[aria-expanded="true"] span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.mobile-menu-button[aria-expanded="true"] span:nth-child(2){opacity:0;transform:scaleX(0)}
.mobile-menu-button[aria-expanded="true"] span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
@media(max-width:1023px){
  #sidebar{position:fixed;inset:0 auto 0 0;height:100dvh;width:min(84vw,300px);max-width:300px;z-index:50;transform:translate3d(-105%,0,0);visibility:hidden;transition:transform .32s cubic-bezier(.2,.8,.2,1),visibility .32s;box-shadow:18px 0 50px rgba(10,35,24,.22)}
  #sidebar.open{transform:translate3d(0,0,0);visibility:visible}
  #overlay{z-index:45;opacity:0;visibility:hidden;transition:opacity .25s ease,visibility .25s ease}
  #overlay.show{display:block;opacity:1;visibility:visible}
  #menuButton{display:flex!important}
}
@media(min-width:1024px){#sidebar{transform:translate3d(0,0,0)!important;visibility:visible!important}#menuButton{display:none!important}}
@media(prefers-reduced-motion:reduce){.mobile-menu-button,.mobile-menu-button span,#sidebar,#overlay{transition:none!important}}
</style>


<style id="hamburger-button-visibility-fix">
@media (max-width:1023px){
  #menuButton.mobile-menu-button{
    display:flex!important;
    visibility:visible!important;
    opacity:1!important;
    position:relative!important;
    z-index:70!important;
    width:44px!important;
    min-width:44px!important;
    height:44px!important;
    flex-shrink:0!important;
    align-items:center!important;
    justify-content:center!important;
    background:#fff!important;
    border:1px solid rgba(23,75,56,.18)!important;
    box-shadow:0 5px 16px rgba(23,75,56,.12)!important;
    cursor:pointer!important;
  }
  #menuButton.mobile-menu-button span{background:#174b38!important}
  main>header{position:sticky;top:0;z-index:65!important}
  #sidebar{z-index:80!important}
  #overlay{z-index:75!important}
}
@media(min-width:1024px){#menuButton{display:none!important}}
</style>


<style id="professional-pdf-print">
@page{size:A4 portrait;margin:14mm 12mm 16mm}
@media print{
  html,body{width:100%!important;height:auto!important;background:#fff!important;color:#17251d!important;overflow:visible!important}
  body{font-family:Arial,Helvetica,sans-serif!important;font-size:10pt!important;animation:none!important}
  *{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important;animation:none!important;transition:none!important;text-shadow:none!important}
  #sidebar,#overlay,body>header,main>header,.ai-floating,.no-print,#menuButton,
  .feature-sim,.feature-orbit,.feature-spark,.motion-cursor-glow{display:none!important}
  main{display:block!important;width:100%!important;max-width:none!important;margin:0!important;padding:0!important}
  main>div{width:100%!important;max-width:none!important;margin:0!important;padding:0!important}
  .print-report-heading{display:block!important;margin:0 0 16pt!important;padding:0 0 10pt!important;border-bottom:2px solid #174b38!important}
  .print-report-heading h1{font-size:19pt!important;font-weight:800!important;color:#174b38!important;margin:0 0 4pt!important}
  .print-report-heading p{font-size:8.5pt!important;color:#52645a!important;margin:2pt 0!important}
  section{display:block!important;visibility:visible!important;opacity:1!important;transform:none!important;margin:0 0 14pt!important}
  section>div, .panel,.stat-card,.weather-card{break-inside:avoid!important;page-break-inside:avoid!important}
  .panel,.stat-card,.weather-card{box-shadow:none!important;border:1px solid #dce5dc!important;background:#fff!important}
  .hero{min-height:0!important;padding:16pt!important;margin-bottom:12pt!important;background:#174b38!important;color:#fff!important;break-inside:avoid!important}
  .hero-orb,.farm-sun,.farm-cloud,.farm-bird,.farm-row{display:none!important}
  h1,h2,h3,h4{color:#174b38!important;break-after:avoid!important;page-break-after:avoid!important}
  .hero h1,.hero h1 span,.hero p,.hero .text-green-100{color:#fff!important}
  p,li,td,th{orphans:3;widows:3}
  .chart-wrap{height:auto!important;max-height:none!important;overflow:visible!important;break-inside:avoid!important}
  canvas{max-width:100%!important;height:auto!important;break-inside:avoid!important}
  table{width:100%!important;border-collapse:collapse!important;font-size:8pt!important}
  thead{display:table-header-group!important}
  tr{break-inside:avoid!important;page-break-inside:avoid!important}
  th,td{border:1px solid #dce5dc!important;padding:5pt!important;white-space:normal!important}
  .overflow-x-auto{overflow:visible!important}
  .reveal{opacity:1!important;transform:none!important}
  a{color:inherit!important;text-decoration:none!important}
  .print-report-footer{display:block!important;margin-top:18pt!important;padding-top:7pt!important;border-top:1px solid #dce5dc!important;font-size:8pt!important;color:#66756b!important}
}
.print-report-heading,.print-report-footer{display:none}
</style>
<script id="professional-pdf-export">
(() => {
  const button=document.getElementById('exportReportButton');
  const content=document.querySelector('main > div');
  if(!button||!content)return;
  let heading=content.querySelector('.print-report-heading');
  if(!heading){
    heading=document.createElement('div');
    heading.className='print-report-heading';
    heading.innerHTML='<h1>Laporan Dashboard BAWANGCERDAS AI</h1><p>Smart Farming • Kabupaten Nganjuk, Jawa Timur</p><p class="print-report-date"></p>';
    content.insertBefore(heading,content.firstElementChild);
  }
  let footer=content.querySelector('.print-report-footer');
  if(!footer){
    footer=document.createElement('div');
    footer.className='print-report-footer';
    footer.textContent='BAWANGCERDAS AI — Laporan informasi pertanian Kabupaten Nganjuk. Dicetak melalui dashboard.';
    content.appendChild(footer);
  }
  const updateDate=()=>{
    const date=heading.querySelector('.print-report-date');
    if(date)date.textContent='Tanggal cetak: '+new Intl.DateTimeFormat('id-ID',{dateStyle:'long',timeStyle:'short'}).format(new Date());
  };
  window.addEventListener('beforeprint',updateDate);
})();
</script>

</body>
</html>