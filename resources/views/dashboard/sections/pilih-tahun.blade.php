<!-- TAMBAHAN: PILIH TAHUN DI BAWAH HEADER (kode dashboard lama tetap dipertahankan) -->
        <section id="topYearSelection" class="no-print" aria-labelledby="topYearSelectionTitle">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#E8F2E8] text-leaf flex items-center justify-center">
                        <i data-lucide="calendar-days" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="metric-label text-leaf">Pengaturan Data</p>
                        <h2 id="topYearSelectionTitle" class="font-display font-extrabold text-base mt-1">Pilih Tahun Statistik</h2>
                        <p class="text-xs text-muted mt-1">Pilih tahun terlebih dahulu untuk memperbarui statistik, monitoring, peringkat kecamatan, dan analitik BPS.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 md:min-w-[250px]">
                    <label for="topBpsYear" class="text-xs font-semibold text-muted whitespace-nowrap">Tahun data</label>
                    <select id="topBpsYear" class="w-full bg-white border border-[#DCE7DA] rounded-xl px-4 py-3 text-sm font-bold text-forest outline-none focus:ring-2 focus:ring-leaf">
                        <option value="2023">2023</option>
                        <option value="2024" selected>2024</option>
                        <option value="2025">2025</option>
                    </select>
                </div>
            </div>
            <div id="topYearSelectionNotice" class="mt-3 flex items-start gap-2 rounded-xl border border-[#F0DDAA] bg-[#FFF9E9] px-3 py-3 text-xs text-[#80621C]" role="status" aria-live="polite">
                <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <span><strong>Panduan:</strong> Klik pilihan tahun untuk memperbarui seluruh statistik dashboard.</span>
            </div>
        </section>

            