
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAWANGCERDAS AI — Smart Farming Nganjuk</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        }
    </script>

    <style>
        * { box-sizing: border-box; }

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

        .sidebar {
            background: #173F32;
            transition: transform .3s ease;
        }

        .nav-item {
            color: #B8C9BD;
            transition: all .2s ease;
        }

        .nav-item:hover,
        .nav-item.active {
            color: #fff;
            background: rgba(255,255,255,.12);
        }

        .nav-item.active {
            box-shadow: inset 3px 0 #C8DD91;
        }

        .panel {
            background: #fff;
            border: 1px solid #EAECE4;
            border-radius: 20px;
        }

        .hero {
            background:
                radial-gradient(circle at 85% 20%, rgba(200,221,145,.23), transparent 25%),
                linear-gradient(115deg, #173F32 0%, #285C43 65%, #397653 100%);
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.12);
            animation: orbFloat 7s ease-in-out infinite alternate;
        }

        .stat-card {
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 14px 30px rgba(32,60,42,.08);
        }

        .chart-wrap {
            height: 260px;
            position: relative;
        }

        .weather-card {
            background: linear-gradient(135deg,#F1F5E8,#E9F1E4);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .panel:hover,
        .weather-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 35px rgba(32,60,42,.09);
        }

        .soft-scroll::-webkit-scrollbar {
            height: 5px;
            width: 5px;
        }

        .soft-scroll::-webkit-scrollbar-thumb {
            background: #D5DED3;
            border-radius: 20px;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s ease,
                        transform .7s cubic-bezier(.2,.7,.2,1);
            transition-delay: var(--delay, 0ms);
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes orbFloat {
            from { transform: translateY(0) rotate(0deg); }
            to { transform: translateY(-14px) rotate(12deg); }
        }

        @keyframes onionFloat {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-9px) rotate(3deg); }
        }

        .hero .drop-shadow-xl {
            display: inline-block;
            animation: onionFloat 3.5s ease-in-out infinite;
        }

        .nav-item i {
            transition: transform .25s ease;
        }

        .nav-item:hover i,
        .nav-item.active i {
            transform: translateX(3px);
        }

        #monitoring tbody tr {
            transition: background-color .25s ease, transform .25s ease;
        }

        #monitoring tbody tr:hover {
            transform: translateX(3px);
        }

        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .overlay.show { display: block; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }

        /* FLOATING CUSTOMER SERVICE BAWANGCERDAS AI */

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
            background: #FFFFFF;
            padding: 13px 17px;
            border-radius: 15px;
            border: 1px solid #EAECE4;
            box-shadow: 0 8px 28px rgba(23, 63, 50, .14);
            transition: all .3s ease;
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
            box-shadow: 0 8px 25px rgba(23, 63, 50, .28);
            transition: all .3s ease;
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
            border: 2px solid rgba(57, 118, 83, .35);
            border-radius: 27px;
            animation: aiPulse 2s ease-out infinite;
        }

        .ai-floating:hover .ai-floating-icon {
            transform: scale(1.08) rotate(-5deg);
            box-shadow: 0 12px 30px rgba(23, 63, 50, .35);
        }

        .ai-floating:hover .ai-floating-content {
            transform: translateX(-5px);
            border-color: #C8DD91;
        }

        @keyframes aiFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        @keyframes aiPulse {
            0% {
                transform: scale(.9);
                opacity: .8;
            }
            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        @media(max-width: 640px) {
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

        @media(prefers-reduced-motion: reduce) {
            .ai-floating,
            .ai-floating-icon::before {
                animation: none;
            }
        }
    </style>
</head>

<body>

<div id="overlay" class="overlay hidden fixed inset-0 bg-black/40 z-40 lg:hidden"></div>

<!-- SIDEBAR -->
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
            Monitoring Tanaman
        </a>

        <a href="#weather" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
            <i data-lucide="cloud-sun" class="w-[18px] h-[18px]"></i>
            Kondisi Cuaca
        </a>

        <a href="#risk" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
            <i data-lucide="shield-check" class="w-[18px] h-[18px]"></i>
            Analisis Risiko
        </a>

        <a href="#analytics" class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium">
            <i data-lucide="chart-no-axes-combined" class="w-[18px] h-[18px]"></i>
            Analitik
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
                <span class="text-xs font-bold">Smart Farming</span>
            </div>

            <p class="text-xs text-green-100 leading-relaxed">
                Teknologi untuk pertanian bawang merah yang lebih cerdas dan berkelanjutan.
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

<!-- MAIN -->
<main class="lg:ml-[260px] min-h-screen">

    <!-- TOPBAR -->
    <header class="sticky top-0 z-30 bg-cream/90 backdrop-blur-xl border-b border-[#E8E9E0]">

        <div class="px-5 md:px-8 h-[76px] flex items-center justify-between">

            <div class="flex items-center gap-3">

                <button id="menuButton" class="lg:hidden w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center">
                    <i data-lucide="menu"></i>
                </button>

                <div>
                    <p class="text-xs text-muted">Platform Smart Farming</p>
                    <h2 class="font-display font-bold text-sm md:text-base">
                        Agriculture Dashboard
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

    <div class="p-5 md:p-8 max-w-[1500px] mx-auto space-y-7">

        <!-- HERO -->
        <section id="overview" class="hero relative overflow-hidden rounded-[26px] p-6 md:p-9 min-h-[250px] text-white">

            <div class="hero-orb w-64 h-64 -right-12 -top-20"></div>
            <div class="hero-orb w-44 h-44 right-24 -bottom-28"></div>

            <div class="relative z-10 max-w-2xl">

                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] tracking-wide mb-5">
                    <span class="w-2 h-2 rounded-full bg-limeleaf"></span>
                    SMART AGRICULTURE • 2026
                </div>

                <h1 class="font-display font-extrabold text-2xl md:text-[34px] leading-tight">
                    Pertanian Cerdas,<br>
                    <span class="text-limeleaf">Panen Lebih Berkualitas.</span>
                </h1>

                <p class="text-green-100 text-sm leading-relaxed mt-3 max-w-lg">
                    Pusat informasi monitoring, cuaca, dan analisis risiko
                    budidaya bawang merah di Kabupaten Nganjuk.
                </p>

                <a href="#monitoring" class="inline-flex items-center gap-2 mt-6 bg-limeleaf text-forest font-bold text-xs px-5 py-3 rounded-xl hover:bg-white transition">
                    Lihat Monitoring
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>

            </div>

            <div class="hidden md:flex absolute right-10 bottom-0 top-0 items-center justify-center w-[280px]">

                <div class="relative w-52 h-52 rounded-full bg-white/10 border border-white/10 flex items-center justify-center">

                    <div class="absolute inset-5 rounded-full border border-dashed border-white/30"></div>

                    <div class="text-[100px] drop-shadow-xl select-none">🧅</div>

                    <div class="absolute top-4 right-0 bg-white text-forest rounded-xl px-3 py-2 shadow-lg">
                        <p class="text-[9px] text-gray-500">Fokus Komoditas</p>
                        <p class="text-xs font-extrabold">Bawang Merah</p>
                    </div>

                    <div class="absolute bottom-5 -left-5 bg-limeleaf text-forest rounded-xl px-3 py-2 shadow-lg">
                        <p class="text-[9px] font-medium">Smart Agriculture</p>
                        <p class="text-xs font-extrabold">Powered by AI</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- SECTION TITLE -->
        <section class="flex items-end justify-between">

            <div>
                <p class="text-[10px] font-bold tracking-[2px] uppercase text-leaf">
                    Overview
                </p>

                <h2 class="font-display font-extrabold text-xl mt-1">
                    Ringkasan Pertanian
                </h2>

                <p class="text-xs text-muted mt-1">
                    Ringkasan berdasarkan data resmi yang tersedia.
                </p>
            </div>

            <span class="text-[10px] bg-[#F3E9D5] text-[#946C32] px-3 py-2 rounded-full font-bold">
                DATA RESMI
            </span>

        </section>

        <!-- STAT CARDS -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- LAHAN TERPANTAU -->
            <div class="panel stat-card p-5">

                <div class="flex justify-between items-start">
                    <div class="w-11 h-11 rounded-2xl bg-[#E8F2E8] text-leaf flex items-center justify-center">
                        <i data-lucide="map-pinned" class="w-5 h-5"></i>
                    </div>

                    <span class="text-[9px] font-bold tracking-wide text-muted">
                        DATA LAPANGAN
                    </span>
                </div>

                <p class="text-xs text-muted mt-5">Lahan Terpantau</p>

                <div class="flex items-end gap-2 mt-1">
                    <h3 class="font-display text-2xl font-extrabold" id="monitoredCount">
                        Belum tersedia
                    </h3>
                </div>

                <p class="text-[10px] text-muted mt-4">
                    Menunggu data lokasi pertanian terverifikasi.
                </p>

            </div>

            <!-- LUAS PANEN BPS -->
            <div class="panel stat-card p-5">

                <div class="flex justify-between items-start">
                    <div class="w-11 h-11 rounded-2xl bg-[#EAF0FA] text-blue-600 flex items-center justify-center">
                        <i data-lucide="land-plot" class="w-5 h-5"></i>
                    </div>

                    <span class="text-[9px] font-bold tracking-wide text-muted">
                        BPS
                    </span>
                </div>

                <p class="text-xs text-muted mt-5">
                    Luas Panen Bawang Merah
                </p>

                <div class="flex items-end gap-2 mt-1">
                    <h3 class="font-display text-2xl font-extrabold" id="harvestArea">
                        Memuat...
                    </h3>
                </div>

                <p class="text-[10px] text-muted mt-4" id="harvestAreaCaption">
                    Statistik luas panen berdasarkan data BPS.
                </p>

            </div>

            <!-- RISIKO RENDAH -->
            <div class="panel stat-card p-5">

                <div class="flex justify-between items-start">
                    <div class="w-11 h-11 rounded-2xl bg-[#E8F4E9] text-green-600 flex items-center justify-center">
                        <i data-lucide="circle-check" class="w-5 h-5"></i>
                    </div>

                    <span class="text-[9px] font-bold tracking-wide text-muted">
                        ANALISIS
                    </span>
                </div>

                <p class="text-xs text-muted mt-5">Risiko Rendah</p>

                <div class="flex items-end gap-2 mt-1">
                    <h3 class="font-display text-2xl font-extrabold" id="lowRiskCount">
                        Belum tersedia
                    </h3>
                </div>

                <p class="text-[10px] text-muted mt-4">
                    Belum ada data risiko terverifikasi.
                </p>

            </div>

            <!-- RISIKO TINGGI -->
            <div class="panel stat-card p-5">

                <div class="flex justify-between items-start">
                    <div class="w-11 h-11 rounded-2xl bg-[#FBECE5] text-onion flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>

                    <span class="text-[9px] font-bold tracking-wide text-muted">
                        ANALISIS
                    </span>
                </div>

                <p class="text-xs text-muted mt-5">Risiko Tinggi</p>

                <div class="flex items-end gap-2 mt-1">
                    <h3 class="font-display text-2xl font-extrabold" id="highRiskCount">
                        Belum tersedia
                    </h3>
                </div>

                <p class="text-[10px] text-muted mt-4">
                    Belum ada data risiko terverifikasi.
                </p>

            </div>

        </section>

        <!-- WEATHER + RISK -->
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

            <!-- WEATHER NGANJUK -->
            <div id="weather" class="weather-card rounded-[22px] p-6 xl:col-span-2 border border-[#E1E9D9]">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-[10px] tracking-[2px] uppercase font-bold text-leaf">
                            Environment
                        </p>

                        <h3 class="font-display font-extrabold text-lg mt-1">
                            Kondisi Cuaca Kabupaten Nganjuk
                        </h3>

                        <p class="text-xs text-muted mt-1">
                            Titik representatif sekitar Kabupaten Nganjuk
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
                            <p class="text-[10px] text-muted">Hujan saat ini (mm)</p>
                        </div>

                        <div class="bg-white/80 rounded-2xl p-3">
                            <i data-lucide="wind" class="w-4 h-4 text-leaf"></i>
                            <p class="text-lg font-extrabold mt-2" id="weatherWind">--</p>
                            <p class="text-[10px] text-muted">Angin km/j</p>
                        </div>

                    </div>
                </div>

                <!-- SUHU LOKASI PENGGUNA -->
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

                    <div class="mt-3 flex flex-wrap gap-2">

                        <button
                            type="button"
                            id="retryLocationButton"
                            class="rounded-xl bg-forest text-white text-[10px] font-bold px-4 py-2 hover:bg-leaf transition">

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

            <!-- RISK SUMMARY -->
            <div id="risk" class="panel p-6">

                <div>
                    <p class="text-[10px] tracking-[2px] uppercase font-bold text-leaf">
                        Risk Overview
                    </p>

                    <h3 class="font-display font-extrabold text-lg mt-1">
                        Tingkat Risiko
                    </h3>

                    <p class="text-[10px] text-muted mt-1">
                        Menunggu data analisis terverifikasi.
                    </p>
                </div>

                <div class="chart-wrap mt-3 flex items-center justify-center">
                    <p class="text-xs text-muted text-center">
                        Data risiko belum tersedia.
                    </p>
                </div>

                <div class="space-y-3 mt-3 text-xs">

                    <div class="flex justify-between">
                        <span>Risiko rendah</span>
                        <b>Belum tersedia</b>
                    </div>

                    <div class="flex justify-between">
                        <span>Risiko sedang</span>
                        <b>Belum tersedia</b>
                    </div>

                    <div class="flex justify-between">
                        <span>Risiko tinggi</span>
                        <b>Belum tersedia</b>
                    </div>

                </div>
            </div>

        </section>

        <!-- ANALYTICS BPS -->
        <section id="analytics" class="space-y-4">

            <!-- JUDUL DAN FILTER TAHUN -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">

                <div>
                    <p class="text-[10px] tracking-[2px] uppercase font-bold text-leaf">
                        Data Intelligence
                    </p>

                    <h2 class="font-display font-extrabold text-xl mt-1">
                        Analitik Pertanian
                    </h2>

                    <p class="text-xs text-muted mt-1">
                        Statistik luas panen dan produksi bawang merah berdasarkan data BPS.
                    </p>
                </div>

                <div class="flex items-center gap-2">

                    <label for="bpsYear" class="text-xs font-semibold text-muted">
                        Tahun data
                    </label>

                    <select
                        id="bpsYear"
                        class="bg-white border border-[#EAECE4] rounded-xl px-4 py-2 text-xs font-bold text-forest outline-none focus:ring-2 focus:ring-leaf">

                        <option value="2023">2023</option>
                        <option value="2024" selected>2024</option>
                        <option value="2025">2025</option>

                    </select>

                </div>

            </div>

            <!-- STATUS BPS -->
            <div class="flex items-center gap-2">
                <span id="bpsStatusDot" class="w-2 h-2 rounded-full bg-amber-400"></span>

                <p id="bpsStatus" class="text-[10px] text-muted">
                    Menghubungkan ke data statistik BPS...
                </p>
            </div>

            <!-- GRAFIK -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

                <!-- LUAS PANEN -->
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

                <!-- PERBANDINGAN RISIKO -->
                <div class="panel p-5 md:p-6">

                    <div class="flex justify-between items-start mb-5">

                        <div>
                            <h3 class="font-bold text-sm">
                                Perbandingan Risiko
                            </h3>

                            <p class="text-[10px] text-muted mt-1">
                                Berdasarkan hasil analisis
                            </p>
                        </div>

                        <div class="w-9 h-9 bg-[#FBECE5] text-onion rounded-xl flex items-center justify-center">
                            <i data-lucide="chart-no-axes-combined" class="w-4 h-4"></i>
                        </div>

                    </div>

                    <div class="chart-wrap flex items-center justify-center">
                        <p class="text-xs text-muted text-center">
                            Data risiko belum tersedia.
                        </p>
                    </div>

                </div>

            </div>

            <!-- TABEL STATISTIK BPS -->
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

                    <span
                        id="bpsTableYear"
                        class="text-[10px] font-bold bg-[#E8F2E8] text-leaf px-3 py-2 rounded-full">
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
                </div>

            </div>

        </section>

        <!-- MONITORING TABLE -->
        <section id="monitoring" class="space-y-4">

            <div class="flex items-end justify-between gap-3">

                <div>
                    <p class="text-[10px] tracking-[2px] uppercase font-bold text-leaf">
                        Field Monitoring
                    </p>

                    <h2 class="font-display font-extrabold text-xl mt-1">
                        Monitoring Tanaman
                    </h2>

                    <p class="text-xs text-muted mt-1">
                        Data pengamatan lapangan yang telah terverifikasi.
                    </p>
                </div>

                <span class="text-[10px] bg-[#F3E9D5] text-[#946C32] px-3 py-2 rounded-full font-bold whitespace-nowrap">
                    BELUM TERSEDIA
                </span>

            </div>

            <div class="panel overflow-hidden">

                <div class="overflow-x-auto soft-scroll">

                    <table class="w-full min-w-[650px] text-left">

                        <thead class="bg-[#F8F9F5] text-[10px] uppercase tracking-wider text-muted">

                            <tr>
                                <th class="px-5 py-4">Lokasi</th>
                                <th class="px-5 py-4">Luas Lahan</th>
                                <th class="px-5 py-4">Kondisi</th>
                                <th class="px-5 py-4">Tingkat Risiko</th>
                                <th class="px-5 py-4">Status</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-[#EFF0EB] text-xs">

                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-muted">
                                    Belum ada data monitoring lapangan yang terverifikasi.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="px-5 py-4 border-t border-[#EFF0EB] text-[10px] text-muted">
                    Data monitoring tanaman membutuhkan pengamatan lapangan atau sumber data pertanian yang terverifikasi.
                </div>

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

                    <span class="text-[10px] rounded-full bg-white/10 border border-white/15 px-3 py-2 text-green-100">
                        MENUNGGU DATA ANALISIS
                    </span>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-7 mt-7">

                    <div>
                        <h3 class="font-bold text-sm text-limeleaf mb-3">
                            Hasil Analisis
                        </h3>

                        <p class="text-sm leading-7 text-green-100" id="aiInsightText">
                            Analisis belum dapat ditampilkan karena data pendukung
                            yang diperlukan belum tersedia. Sistem akan menampilkan
                            insight setelah data cuaca dan data pertanian yang
                            relevan berhasil diperoleh.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/10 p-5">

                        <p class="text-xs font-bold text-limeleaf mb-4">
                            Informasi Data
                        </p>

                        <div class="space-y-4 text-xs text-green-50">

                            <div class="flex gap-3">
                                <i data-lucide="cloud-sun" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                <span id="aiWeatherStatus">
                                    Data cuaca: sedang dimuat.
                                </span>
                            </div>

                            <div class="flex gap-3">
                                <i data-lucide="database" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                <span id="aiBpsStatus">
                                    Data statistik pertanian: sedang dimuat.
                                </span>
                            </div>

                            <div class="flex gap-3">
                                <i data-lucide="scan-eye" class="w-4 h-4 text-limeleaf shrink-0"></i>
                                <span>
                                    Data kondisi tanaman: memerlukan pengamatan lapangan.
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="flex flex-col sm:flex-row justify-between gap-2 py-4 text-[10px] text-muted">

            <p>© 2026 BAWANGCERDAS AI — Smart Farming Platform</p>

            <p>
                Sumber cuaca: Open-Meteo. Statistik pertanian: BPS Kabupaten Nganjuk.
            </p>

        </footer>

    </div>
</main>

<!-- FLOATING CUSTOMER SERVICE AI -->
<a href="{{ route('chat-ai') }}"
   class="ai-floating"
   aria-label="Chat dengan BAWANGCERDAS AI">

    <div class="ai-floating-content">

        <p class="ai-floating-title">
            Butuh Bantuan Pertanian?
        </p>

        <p class="ai-floating-subtitle">
            Chat dengan BAWANGCERDAS AI →
        </p>

    </div>

    <div class="ai-floating-icon">
        <i data-lucide="message-circle"></i>
        <span class="ai-online-dot"></span>
    </div>

</a>

<script>
    // ============================================
    // TANGGAL
    // ============================================

    document.getElementById('todayDate').textContent =
        new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date());

    // ============================================
    // ICON
    // ============================================

    lucide.createIcons();

    // ============================================
    // SIDEBAR MOBILE
    // ============================================

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuButton = document.getElementById('menuButton');

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        overlay.classList.add('hidden');
    }

    menuButton.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('hidden');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', closeSidebar);

    // ============================================
    // NAVIGATION
    // ============================================

    const navLinks = document.querySelectorAll('.nav-item');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {

            navLinks.forEach(item => item.classList.remove('active'));

            link.classList.add('active');

            if (window.innerWidth < 1024) {
                closeSidebar();
            }
        });
    });

    // ============================================
    // INFORMASI KODE CUACA
    // ============================================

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

    // ============================================
    // CUACA KABUPATEN NGANJUK
    // ============================================

    async function loadWeather() {

        const temp = document.getElementById('weatherTemp');
        const humidity = document.getElementById('weatherHumidity');
        const rain = document.getElementById('weatherRain');
        const wind = document.getElementById('weatherWind');
        const description = document.getElementById('weatherDescription');
        const emoji = document.getElementById('weatherEmoji');
        const updated = document.getElementById('weatherUpdated');
        const aiStatus = document.getElementById('aiWeatherStatus');

        try {

            const response = await fetch('/api/weather', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data cuaca Nganjuk.');
            }

            const result = await response.json();

            if (!result.success || !result.data || !result.data.current) {
                throw new Error('Format data cuaca tidak sesuai.');
            }

            const current = result.data.current;

            const code = Number(current.weather_code);

            const info = weatherInfo[code] || [
                'Kondisi tidak diketahui',
                '🌥️'
            ];

            temp.textContent =
                Number(current.temperature_2m).toLocaleString('id-ID') + '°C';

            humidity.textContent =
                current.relative_humidity_2m + '%';

            rain.textContent =
                current.precipitation + ' mm';

            wind.textContent =
                Number(current.wind_speed_10m).toLocaleString('id-ID');

            description.textContent = info[0];
            emoji.textContent = info[1];

            updated.textContent =
                'Open-Meteo • Data waktu ' +
                String(current.time).replace('T', ' ') +
                ' WIB';

            aiStatus.textContent =
                'Cuaca Kabupaten Nganjuk berhasil diperoleh dari Open-Meteo.';

        } catch (error) {

            console.error('Weather Nganjuk error:', error);

            temp.textContent = '--°C';
            humidity.textContent = '--';
            rain.textContent = '--';
            wind.textContent = '--';

            description.textContent = 'Data cuaca tidak tersedia';
            emoji.textContent = '🌥️';

            updated.textContent =
                'Gagal mengambil data cuaca Nganjuk. Coba muat ulang halaman.';

            aiStatus.textContent =
                'Data cuaca Kabupaten Nganjuk belum berhasil diperoleh.';
        }
    }

    // ============================================
    // CUACA LOKASI PENGGUNA BERDASARKAN GPS
    // ============================================

    async function loadCurrentLocationWeather() {

        const temperatureElement =
            document.getElementById('currentLocationTemp');

        const statusElement =
            document.getElementById('currentLocationStatus');

        const sourceElement =
            document.getElementById('currentLocationSource');

        temperatureElement.textContent = '--°C';

        if (!navigator.geolocation) {

            statusElement.textContent =
                'Browser tidak mendukung fitur lokasi.';

            return;
        }

        statusElement.textContent =
            'Meminta izin lokasi perangkat...';

        navigator.geolocation.getCurrentPosition(

            async function(position) {

                try {

                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    statusElement.textContent =
                        'Mengambil data cuaca berdasarkan koordinat GPS...';

                    const params = new URLSearchParams({
                        latitude: latitude,
                        longitude: longitude
                    });

                    const response = await fetch(
                        `/api/weather/current-location?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.message || 'Data cuaca lokasi tidak tersedia.'
                        );
                    }

                    if (!result.data || !result.data.current) {
                        throw new Error('Data suhu lokasi tidak ditemukan.');
                    }

                    const current = result.data.current;

                    temperatureElement.textContent =
                        Number(current.temperature_2m).toLocaleString('id-ID') + '°C';

                    statusElement.textContent =
                        'Koordinat GPS berhasil dibaca.';

                    sourceElement.textContent =
                        'Open-Meteo • Suhu udara';

                } catch (error) {

                    console.error('Current location weather error:', error);

                    temperatureElement.textContent = '--°C';

                    statusElement.textContent =
                        'Gagal mengambil cuaca lokasi saat ini.';

                    sourceElement.textContent =
                        'Data tidak tersedia';
                }
            },

            function(error) {

                temperatureElement.textContent = '--°C';

                if (error.code === 1) {

                    statusElement.textContent =
                        'Izin lokasi ditolak. Izinkan akses lokasi di browser.';

                } else if (error.code === 2) {

                    statusElement.textContent =
                        'Lokasi perangkat tidak dapat ditemukan.';

                } else if (error.code === 3) {

                    statusElement.textContent =
                        'Permintaan lokasi melewati batas waktu.';

                } else {

                    statusElement.textContent =
                        'Lokasi saat ini belum tersedia.';
                }

                sourceElement.textContent =
                    'Menunggu izin lokasi';
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 300000
            }
        );
    }

    // ============================================
    // TOMBOL LOKASI ULANG
    // ============================================

    document.getElementById('retryLocationButton')
        .addEventListener('click', function() {
            loadCurrentLocationWeather();
        });

    // ============================================
    // INTEGRASI DATA BPS BAWANG MERAH
    // ============================================

    let bpsHarvestChart = null;

    const bpsYearSelect = document.getElementById('bpsYear');
    const bpsStatus = document.getElementById('bpsStatus');
    const bpsStatusDot = document.getElementById('bpsStatusDot');
    const bpsTableBody = document.getElementById('bpsTableBody');
    const bpsTableYear = document.getElementById('bpsTableYear');

    // Format angka Indonesia
    function formatBpsNumber(value, digits = 2) {

        if (
            value === null ||
            value === undefined ||
            value === ''
        ) {
            return '-';
        }

        const number = Number(value);

        if (!Number.isFinite(number)) {
            return '-';
        }

        return number.toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: digits
        });
    }

    // Mencegah HTML dari data API dimasukkan langsung
    function escapeBpsHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    // Mengambil array kecamatan dari beberapa kemungkinan struktur respons
    function extractBpsDistricts(result) {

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

    // Status loading
    function setBpsLoading(year) {

        bpsStatus.textContent =
            `Mengambil statistik BPS tahun ${year}...`;

        bpsStatusDot.className =
            'w-2 h-2 rounded-full bg-amber-400';

        bpsTableYear.textContent =
            `TAHUN ${year}`;

        bpsTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-muted">
                    Memuat data statistik BPS...
                </td>
            </tr>
        `;
    }

    // Status gagal atau data kosong
    function showBpsEmptyState(message) {

        bpsTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="px-5 py-10 text-center text-muted">
                    ${escapeBpsHtml(message)}
                </td>
            </tr>
        `;

        document.getElementById('harvestArea').textContent = '-';

        document.getElementById('harvestAreaCaption').textContent =
            'Data luas panen belum tersedia.';

        if (bpsHarvestChart) {
            bpsHarvestChart.destroy();
            bpsHarvestChart = null;
        }
    }

    // Menampilkan tabel BPS
    function renderBpsTable(districts) {

        if (!districts.length) {
            showBpsEmptyState('Data kecamatan belum tersedia.');
            return;
        }

        bpsTableBody.innerHTML = districts.map(item => {

            return `
                <tr class="hover:bg-[#F8F9F5] transition">

                    <td class="px-5 py-4 font-bold text-forest">
                        ${escapeBpsHtml(item.district_name)}
                    </td>

                    <td class="px-5 py-4">
                        ${formatBpsNumber(item.harvest_area_ha)}
                    </td>

                    <td class="px-5 py-4">
                        ${formatBpsNumber(item.production_quintal)}
                    </td>

                    <td class="px-5 py-4">
                        ${formatBpsNumber(item.production_ton)}
                    </td>

                    <td class="px-5 py-4">
                        ${formatBpsNumber(item.productivity_quintal_per_ha)}
                    </td>

                </tr>
            `;
        }).join('');
    }

    // Membuat grafik luas panen
    function renderBpsChart(districts) {

        const canvas = document.getElementById('bpsHarvestChart');

        if (!canvas) return;

        const availableDistricts = districts.filter(item => {

            const value = item.harvest_area_ha;

            return (
                value !== null &&
                value !== undefined &&
                value !== '' &&
                Number.isFinite(Number(value))
            );
        });

        if (bpsHarvestChart) {
            bpsHarvestChart.destroy();
            bpsHarvestChart = null;
        }

        if (!availableDistricts.length) {

            canvas.parentElement.innerHTML = `
                <p class="text-xs text-muted text-center">
                    Data luas panen belum tersedia.
                </p>
            `;

            return;
        }

        bpsHarvestChart = new Chart(canvas, {

            type: 'bar',

            data: {

                labels: availableDistricts.map(item =>
                    item.district_name
                ),

                datasets: [{

                    label: 'Luas Panen (Ha)',

                    data: availableDistricts.map(item =>
                        Number(item.harvest_area_ha)
                    ),

                    backgroundColor: '#397653',

                    borderRadius: 7,

                    maxBarThickness: 35
                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        callbacks: {

                            label: context => {

                                return (
                                    context.parsed.y.toLocaleString('id-ID') +
                                    ' Ha'
                                );
                            }
                        }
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
                            }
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
            }
        });
    }

    // Memuat data BPS berdasarkan tahun
    async function loadBpsStatistics(year = 2024) {

        setBpsLoading(year);

        try {

            const response = await fetch(
                `/api/bps/shallot-statistics?year=${encodeURIComponent(year)}`,
                {
                    headers: {
                        'Accept': 'application/json'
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

            const districts = extractBpsDistricts(result);

            if (districts.length === 0) {

                showBpsEmptyState(
                    'Data BPS untuk tahun ini belum tersedia.'
                );

                bpsStatus.textContent =
                    `Data BPS tahun ${year} belum tersedia atau format respons belum sesuai.`;

                bpsStatusDot.className =
                    'w-2 h-2 rounded-full bg-amber-400';

                document.getElementById('aiBpsStatus').textContent =
                    `Data BPS tahun ${year} belum tersedia.`;

                return;
            }

            // Tampilkan tabel
            renderBpsTable(districts);

            // Tampilkan grafik
            renderBpsChart(districts);

            // Hitung luas panen dari nilai yang tersedia
            const totalArea = districts.reduce((total, item) => {

                const value = item.harvest_area_ha;

                if (
                    value === null ||
                    value === undefined ||
                    value === '' ||
                    !Number.isFinite(Number(value))
                ) {
                    return total;
                }

                return total + Number(value);

            }, 0);

            // Hitung jumlah kecamatan yang mempunyai data luas panen
            const availableAreaCount = districts.filter(item => {

                const value = item.harvest_area_ha;

                return (
                    value !== null &&
                    value !== undefined &&
                    value !== '' &&
                    Number.isFinite(Number(value))
                );

            }).length;

            // Update kartu dashboard
            document.getElementById('harvestArea').textContent =
                formatBpsNumber(totalArea) + ' Ha';

            document.getElementById('harvestAreaCaption').textContent =
                `Data tahun ${year} dari ${availableAreaCount} kecamatan.`;

            // Update status
            bpsStatus.textContent =
                `Data tahun ${year} berhasil dimuat. Luas panen tersedia untuk ${availableAreaCount} dari ${districts.length} kecamatan.`;

            bpsStatusDot.className =
                'w-2 h-2 rounded-full bg-leaf';

            document.getElementById('aiBpsStatus').textContent =
                `Statistik BPS tahun ${year} berhasil dimuat untuk ${districts.length} kecamatan.`;

        } catch (error) {

            console.error('BPS statistics error:', error);

            showBpsEmptyState(
                'Gagal memuat data statistik BPS.'
            );

            bpsStatus.textContent =
                error.message ||
                'Terjadi kesalahan saat menghubungkan ke BPS.';

            bpsStatusDot.className =
                'w-2 h-2 rounded-full bg-red-500';

            document.getElementById('aiBpsStatus').textContent =
                'Data statistik BPS gagal dimuat.';
        }
    }

    // Ganti tahun ketika dropdown dipilih
    bpsYearSelect.addEventListener('change', function() {
        loadBpsStatistics(this.value);
    });

    // Muat data awal tahun 2024
    loadBpsStatistics(bpsYearSelect.value);

    // ============================================
    // JALANKAN KEDUA SUMBER CUACA
    // ============================================

    loadWeather();
    loadCurrentLocationWeather();

    // ============================================
    // ANIMASI MUNCUL SAAT BAGIAN DI-SCROLL
    // ============================================

    const animatedElements = document.querySelectorAll(
        '.hero, .stat-card, .weather-card, #risk, ' +
        '#analytics .panel, #monitoring .panel, #insight'
    );

    animatedElements.forEach((element, index) => {

        element.classList.add('reveal');

        element.style.setProperty(
            '--delay',
            `${(index % 4) * 100}ms`
        );
    });

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('show');

                        observer.unobserve(entry.target);
                    }
                });

            },
            {
                threshold: 0.12
            }
        );

        animatedElements.forEach(element => {
            revealObserver.observe(element);
        });

    } else {

        animatedElements.forEach(element => {
            element.classList.add('show');
        });
    }

</script>

</body>
</html>
