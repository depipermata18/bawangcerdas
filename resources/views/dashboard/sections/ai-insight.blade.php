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


                        </div>

                    </div>

                    <!-- SATU-SATUNYA TOMBOL KONSULTASI AI: MENYATU DI DALAM AI INSIGHT -->
                    <div class="flex justify-center mt-7">
                        <a href="{{ route('chat-ai') }}" class="ai-single-cta inline-flex items-center justify-center gap-2 rounded-xl px-7 py-3.5 text-sm font-extrabold text-white transition">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            Tanya Pertanian ke AI
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                </div>

            </section>

            