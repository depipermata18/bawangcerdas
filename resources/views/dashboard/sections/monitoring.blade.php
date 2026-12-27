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

                    <!-- Data Transparency: right column beside monitoring statistics -->
                    <div class="panel p-5 xl:col-span-1">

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

            