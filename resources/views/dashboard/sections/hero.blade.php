<!-- Hero Section -->
            <section id="overview" class="hero hero-premium relative overflow-hidden rounded-[26px] p-6 md:p-9 min-h-[250px] text-white">

                <!-- Video latar hero: simpan file di public/videos/bawangcerdas-farmer-hero.mp4 -->
                <video
                    class="hero-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    aria-hidden="true"
                >
                    <source
                        src="{{ asset('videos/bawangcerdas-farmer-hero.mp4') }}"
                        type="video/mp4"
                    >
                </video>

                <div class="hero-video-overlay" aria-hidden="true"></div>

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

        