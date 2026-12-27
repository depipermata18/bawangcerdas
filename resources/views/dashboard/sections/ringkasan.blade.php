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
            <section id="overviewStatCards" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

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

            