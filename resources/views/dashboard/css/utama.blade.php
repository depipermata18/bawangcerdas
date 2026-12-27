<!-- Custom Styles -->
    <style>
        :root {
            --f: #06382b;
            --f2:#0f6045;
            --g: #efb43d;
            --l: #c8dd91;
            --bg: #f2f5ef;
            --line: #e1e9df;
            --ease: cubic-bezier(.2,.8,.2,1)
        }
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 96px
        }
        body {
            margin: 0;
            background: radial-gradient(circle at 90% 0,#e4efd2,transparent 35%),var(--bg);
            color: #1c2e26;
            font-family: 'DM Sans',sans-serif;
            overflow-x: clip
        }
        h1,h2,h3,h4 {
            font-family: 'Plus Jakarta Sans',sans-serif
        }
        #pageProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg,var(--g),var(--l));
            z-index: 300
        }
        #sidebar {
            position: sticky;
            top: 12px;
            z-index: 100;
            width: min(calc(100% - 24px),1400px);
            height: auto;
            margin: 12px auto 0;
            padding: 10px 18px;
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 16px;
            border-radius: 20px;
            background: rgba(6,56,43,.9);
            backdrop-filter: blur(18px);
            box-shadow: 0 14px 34px rgba(6,56,43,.22)
        }
        #sidebar>div:first-of-type {
            padding: 0
        }
        #sidebar>div:first-of-type p,#sidebar>div:nth-of-type(n+2),#overlay,main>header,.hero-orb {
            display: none
        }
        #navigation {
            display: flex;
            flex: 1;
            justify-content: flex-end;
            gap: 2px
        }
        #navigation>* {
            margin: 0
        }
        #sidebar .nav-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 9px 12px;
            border-radius: 12px;
            font-size: 12px;
            color: #d6e8dc;
            white-space: nowrap;
            transition: .25s
        }
        #sidebar .nav-item i,#sidebar .nav-item svg {
            display: none
        }
        #sidebar .nav-item:hover {
            background: rgba(255,255,255,.1)
        }
        #sidebar .nav-item.active {
            background: var(--g);
            color: #2c2004;
            font-weight: 800
        }
        #menuButton {
            display: none
        }
        main {
            margin-left: 0!important
        }
        main>div {
            max-width: 1400px
        }
        #overview {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 460px;
            display: flex;
            align-items: center;
            padding: clamp(24px,5vw,68px);
            border-radius: 32px;
            background: linear-gradient(120deg,#052b21,var(--f) 45%,var(--f2));
            background-size: 180% 180%;
            animation: aurora 14s ease infinite alternate
        }
        #overview::before {
            content: "";
            position: absolute;
            z-index: -1;
            left: -30%;
            right: -30%;
            bottom: -55%;
            height: 100%;
            opacity: .3;
            background: repeating-linear-gradient(90deg,var(--l) 0 3px,transparent 3px 56px);
            transform: perspective(320px) rotateX(58deg);
            animation: ladang 3s linear infinite
        }
        #overview .hero-video {
            position: absolute;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .2
        }
        #overview .hero-video-overlay {
            display: none
        }
        #overview h1 {
            font-size: clamp(34px,5vw,62px);
            line-height: 1.08;
            letter-spacing: -.04em;
            animation: naik .8s var(--ease) both
        }
        #overview h1 span {
            color: var(--g)
        }
        #overview p,#overview h1~div {
            animation: naik .8s .15s var(--ease) both
        }
        #overview a {
            border-radius: 999px;
            background: var(--g);
            transition: .25s
        }
        #overview a:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(239,180,61,.35)
        }
        #overview>.hidden {
            color: #fff
        }
        #overview .text-\[100px\] {
            animation: apung 4s ease-in-out infinite alternate
        }
        .panel,.weather-card,#distribution {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(20,60,40,.06);
            transition: transform .35s var(--ease),box-shadow .35s
        }
        .panel:hover,.weather-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(20,60,40,.12)
        }
        #overviewStatCards .stat-card {
            position: relative;
            overflow: hidden
        }
        #overviewStatCards .stat-card::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 4px;
            background: linear-gradient(90deg,var(--f2),var(--g));
            transform: scaleX(.25);
            transform-origin: left;
            transition: transform .5s var(--ease)
        }
        #overviewStatCards .stat-card:hover::after {
            transform: scaleX(1)
        }
        .weather-card {
            background: linear-gradient(145deg,#e7f3f1,#fbfdf6)
        }
        #weatherEmoji {
            display: inline-block;
            animation: apung 3s ease-in-out infinite alternate
        }
        .metric-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--f2)
        }
        .status-pill {
            display: inline-flex;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700
        }
        .chart-wrap {
            position: relative;
            height: 270px
        }
        #analytics thead {
            background: var(--f);
            color: #fff
        }
        .table-row {
            transition: background .2s
        }
        .table-row:hover {
            background: #f1f7e8
        }
        .district-map-link {
            display: block;
            cursor: pointer;
            border: 1px solid transparent;
            border-radius: 12px;
            transition: .2s
        }
        .district-map-link:hover {
            background: #f1f7e8;
            transform: translateX(3px)
        }
        .district-map-hint {
            font-size: 9px;
            opacity: .6
        }
        .location-chip {
            padding: 9px;
            font-size: 12px;
            border-color: var(--line)
        }
        .district-map-link.is-map-active {
            background: #e6f1d5;
            border-color: var(--f2)
        }
        .district-page-btn {
            padding: 8px 13px;
            border-radius: 10px;
            border: 1px solid var(--line);
            font-size: 11px;
            font-weight: 700
        }
        .district-page-btn:disabled {
            opacity: .35
        }
        #nganjukMap {
            z-index: 1
        }
        #insight,#topYearSelection {
            border-radius: 26px;
            color: #fff;
            background: radial-gradient(circle at 90% 0,rgba(239,180,61,.35),transparent 40%),linear-gradient(120deg,var(--f),var(--f2));
            box-shadow: 0 18px 40px rgba(6,56,43,.22)
        }
        #topYearSelection {
            position: relative;
            z-index: 30;
            padding: 22px 26px
        }
        #topYearSelection p,#topYearSelection label {
            color: #dcebe2
        }
        #topYearSelection .w-10 {
            background: var(--g);
            color: var(--f)
        }
        #topYearSelectionNotice {
            display: none
        }
        .ai-single-cta,#lokasiToggle,.jd-btn {
            background: linear-gradient(110deg,#ffe8a3,var(--g));
            color: #35260a!important;
            box-shadow: 0 8px 20px rgba(216,154,43,.3)
        }
        .ai-single-cta:hover {
            transform: translateY(-2px)
        }
        .jd {
            position: relative;
            width: 100%;
            min-width: 190px
        }
        .jd select {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 1px;
            height: 1px
        }
        .jd-btn {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 13px 18px;
            border-radius: 14px;
            font-weight: 800
        }
        .jd-btn::after {
            content: "▾"
        }
        .jd-list,#lokasiPanel {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            z-index: 2000;
            padding: 10px;
            border-radius: 18px;
            box-shadow: 0 22px 45px rgba(3,28,21,.3);
            animation: naik .25s var(--ease)
        }
        .jd-list {
            left: 0;
            background: var(--f);
            color: #fff
        }
        .jd-list[hidden],#lokasiPanel[hidden] {
            display: none
        }
        .jd-opt {
            display: block;
            width: 100%;
            padding: 11px;
            text-align: left;
            border-radius: 10px
        }
        .jd-opt:hover,.jd-opt[aria-selected="true"] {
            background: rgba(255,255,255,.15)
        }
        #lokasiMenu {
            position: relative
        }
        #lokasiToggle {
            padding: 9px 13px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800
        }
        #lokasiPanel {
            width: min(320px,78vw);
            max-height: 60vh;
            overflow: auto;
            background: #fff
        }
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .7s var(--ease),transform .7s var(--ease)
        }
        .reveal.show {
            opacity: 1;
            transform: none
        }
        #distribution.reveal.show {
            position: relative;
            z-index: 5
        }
        button:focus-visible,a:focus-visible {
            outline: 3px solid var(--g);
            outline-offset: 2px
        }
        .print-report-heading,.print-report-footer {
            display: none
        }
        @keyframes aurora {
            to {
                background-position: 100% 100%
            }
        }
        @keyframes ladang {
            to {
                background-position: 56px 0
            }
        }
        @keyframes naik {
            from {
                opacity: 0;
                transform: translateY(18px)
            }
        }
        @keyframes apung {
            to {
                transform: translateY(-10px) rotate(6deg)
            }
        }
        @media(max-width:1023px) {
            #sidebar {
                top: 8px;
                flex-wrap: wrap
            }
            #menuButton.mobile-menu-button {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                width: 40px;
                height: 40px;
                background: transparent;
                border: 1px solid rgba(255,255,255,.3);
                border-radius: 12px
            }
            #menuButton span {
                width: 18px;
                height: 2px;
                background: #fff
            }
            #navigation {
                display: none;
                flex-basis: 100%;
                flex-direction: column;
                max-height: 65vh;
                overflow: auto
            }
            #sidebar.open #navigation {
                display: flex
            }
            #overview {
                min-height: 400px
            }
        }
        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after {
                animation: none!important;
                transition: none!important;
                scroll-behavior: auto!important
            }
            .reveal {
                opacity: 1;
                transform: none
            }
        }
    </style>
    <style>
        /* Animasi tambahan */
        #sidebar { animation: turun .7s var(--ease) both; }
        #sidebar>div:first-of-type>div:first-child { animation: goyang 3s ease-in-out infinite; }
        main svg.lucide { animation: denyut 2.8s ease-in-out infinite; }
        .status-pill, #bpsStatusDot { animation: kedip 2s ease-in-out infinite; }
        .panel, .weather-card { position: relative; }
        .panel::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: linear-gradient(115deg, transparent 35%, rgba(239, 180, 61, .18) 50%, transparent 65%) 200% 0 / 250% 100% no-repeat;
            transition: background-position .9s;
        }
        .panel:hover::before { background-position: -100% 0; }
        #weather::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: .12;
            background: repeating-linear-gradient(105deg, transparent 0 22px, #2878a8 22px 23px, transparent 23px 46px);
            animation: rintik 2s linear infinite;
        }
        #topDistrictList .h-full, #districtDistribution .h-full { animation: isi 1.2s var(--ease) both; }
        #bpsTableBody tr, #saranDaftar li { animation: naik .5s var(--ease) both; }
        .location-chip:hover { transform: scale(1.06); }
        .ai-single-cta, #lokasiToggle { animation: cahaya 2.2s ease-in-out infinite; }
        .daun {
            position: fixed;
            bottom: -30px;
            z-index: 0;
            pointer-events: none;
            opacity: .35;
            animation: terbang linear infinite;
        }
        @keyframes turun { from { opacity: 0; transform: translateY(-30px); } }
        @keyframes goyang { 50% { transform: rotate(12deg) scale(1.08); } }
        @keyframes denyut { 50% { transform: translateY(-3px) scale(1.1); } }
        @keyframes kedip { 50% { opacity: .55; } }
        @keyframes rintik { to { background-position: -24px 90px; } }
        @keyframes isi { from { width: 0; } }
        @keyframes cahaya { 50% { box-shadow: 0 0 0 8px rgba(239, 180, 61, .18), 0 10px 26px rgba(216, 154, 43, .45); } }
        @keyframes terbang { to { transform: translate(60px, -110vh) rotate(360deg); } }
        @media print { .daun { display: none; } }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            // daun melayang di latar
            ['🌱', '🍃', '🌿', '🧅', '🍃', '🌱'].forEach((simbol, i) => {
                const daun = document.createElement('span');
                daun.className = 'daun';
                daun.textContent = simbol;
                daun.setAttribute('aria-hidden', 'true');
                daun.style.left = (5 + i * 17) + 'vw';
                daun.style.animationDuration = (14 + i * 2) + 's';
                daun.style.animationDelay = (-i * 3) + 's';
                document.body.appendChild(daun);
            });

            // angka statistik menghitung naik
            ['harvestArea', 'totalProduction', 'averageProductivity', 'producingDistricts'].forEach(id => {
                const el = document.getElementById(id);
                let tulisan = '';
                new MutationObserver(() => {
                    const asli = el.textContent.trim();
                    if (el.textContent === tulisan) return;
                    const cocok = asli.match(/^([\d.,]+)(.*)$/);
                    if (!cocok) return;
                    const target = Number(cocok[1].replace(/\./g, '').replace(',', '.'));
                    const mulai = performance.now();
                    const tulis = teks => { tulisan = teks; el.textContent = teks; };
                    tulis('0' + cocok[2]);
                    const langkah = waktu => {
                        if (el.textContent !== tulisan) return;
                        const p = Math.max(0, Math.min(1, (waktu - mulai) / 1200));
                        if (p === 1) return tulis(asli);
                        tulis(Math.round(target * p).toLocaleString('id-ID') + cocok[2]);
                        requestAnimationFrame(langkah);
                    };
                    requestAnimationFrame(langkah);
                }).observe(el, { childList: true });
            });
        });
    </script>
