<!-- SEBARAN STATISTIK KECAMATAN -->
            <section id="distribution" class="p-5 md:p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                    <div class="regional-heading">
                        <div class="regional-title-line">
                            <span class="metric-label text-leaf">Regional Insight</span>
                            <span class="regional-heading-separator">/</span>
                            <h2 class="font-display font-extrabold text-lg">Sebaran Statistik per Kecamatan</h2>
                        </div>
                        <p class="text-[10px] text-muted mt-1">Pilih nama kecamatan untuk melihat posisi dan alamat wilayah pada peta.</p>
                    </div>

                    <span class="status-pill bg-[#E8F2E8] text-leaf">
                        DATA BPS
                    </span>

                </div>

                <div class="grid grid-cols-1 xl:grid-cols-[1.45fr_.85fr] gap-5 mt-6 items-stretch">
                    <div class="rounded-2xl overflow-hidden border border-[#E6EBE2] bg-[#F4F7F1]">
                        <div class="flex items-center justify-between gap-3 px-4 py-3 bg-white border-b border-[#E6EBE2]">
                            <div>
                                <p class="text-xs font-extrabold text-ink">Peta Kabupaten Nganjuk</p>
                                <p class="text-[10px] text-muted mt-0.5">Klik kecamatan untuk membuka lokasinya</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-leaf"><span class="w-2 h-2 rounded-full bg-leaf"></span> Area Nganjuk</span>
                        </div>
                        <div id="nganjukMap" class="w-full" role="application" aria-label="Peta interaktif Kabupaten Nganjuk" style="height:390px;min-height:300px"></div>
                        <div id="mapLocationInfo" class="px-4 py-3 bg-white border-t border-[#E6EBE2] text-[11px] leading-relaxed text-muted" aria-live="polite">Pilih kecamatan pada daftar untuk menampilkan lokasi dan alamat wilayah di peta. Titik menunjukkan area pusat kecamatan, bukan lokasi lahan petani.</div>
                    </div>
                    <div class="rounded-2xl border border-[#E6EBE2] bg-white p-4 md:p-5">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div>
                                <p class="text-xs font-extrabold text-ink">Peringkat Luas Panen</p>
                                <p class="text-[10px] text-muted mt-0.5">Berdasarkan data BPS tahun aktif</p>
                            </div>
                            <div id="lokasiMenu">
                                <button type="button" id="lokasiToggle" aria-expanded="false" aria-controls="lokasiPanel">Jelajahi Semua Lokasi ▾</button>
                                <div id="lokasiPanel" hidden>
                                    <p class="text-[11px] text-muted mb-3">Pilih kecamatan untuk melihatnya di peta.</p>
                                    <div class="grid grid-cols-2 gap-2" id="allDistrictLocations">
                                @foreach (['Bagor','Baron','Berbek','Gondang','Jatikalen','Kertosono','Lengkong','Loceret','Nganjuk','Ngetos','Ngluyu','Ngronggot','Patianrowo','Pace','Prambon','Rejoso','Sawahan','Sukomoro','Tanjunganom','Wilangan'] as $district)
                                    <button type="button" class="district-map-link location-chip" data-map-district="{{ $district }}" onclick="window.focusNganjukDistrict && window.focusNganjukDistrict(this.dataset.mapDistrict)">{{ $district }}</button>
                                @endforeach
                            </div>
                                </div>
                            </div>
                        </div>
                        <div id="districtDistribution" class="grid grid-cols-1 gap-y-4">
                            <p class="text-xs text-muted">Memuat sebaran statistik...</p>
                        </div>
                        <div id="districtPagination" class="mt-5 pt-4 border-t border-[#E9EEE6] flex items-center justify-between gap-3" aria-label="Navigasi halaman peringkat kecamatan">
                            <button type="button" id="districtPrev" class="district-page-btn" onclick="changeDistrictPage(-1)" disabled>‹ Prev</button>
                            <span id="districtPageInfo" class="text-[10px] font-semibold text-muted">Halaman 1</span>
                            <button type="button" id="districtNext" class="district-page-btn" onclick="changeDistrictPage(1)" disabled>Next ›</button>
                        </div>
                        
                    </div>
                </div>

            </section>


                        