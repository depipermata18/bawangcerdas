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

                        <label for="bpsYear" hidden class="sr-only">
                            Tahun data
                        </label>

                        <select id="bpsYear" aria-hidden="true" tabindex="-1" hidden class="hidden bg-white border border-[#EAECE4] rounded-xl px-4 py-2 text-xs font-bold text-forest outline-none focus:ring-2 focus:ring-leaf">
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

            