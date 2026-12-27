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
            
            <!-- SARAN HARI INI (sistem berbasis aturan) -->
            <section id="saranHariIni" class="no-print">
                <h2>Saran Hari Ini</h2>
                <p id="saranRingkas" role="status">Memuat prakiraan 3 hari...</p>
                <ul id="saranDaftar"></ul>
                <p class="saran-catatan">
                    Berdasarkan prakiraan Open-Meteo untuk titik Kabupaten Nganjuk.
                    Ambang aturan masih contoh dan belum divalidasi penyuluh pertanian.
                </p>
            </section>

            <style>
                #saranHariIni {
                    padding: 24px;
                    border-radius: 20px;
                    color: #fff;
                    border: 1px solid rgba(239, 196, 95, .65);
                    background: linear-gradient(120deg, #052f25, #0d5540);
                }
                #saranHariIni h2 {
                    font-size: 20px;
                    font-weight: 800;
                    color: #f8dc8c;
                }
                #saranRingkas {
                    margin-top: 6px;
                    font-size: 13px;
                }
                #saranDaftar li {
                    margin-top: 12px;
                    padding: 14px;
                    border-radius: 14px;
                    background: rgba(255, 255, 255, .1);
                    font-size: 13px;
                }
                #saranDaftar strong {
                    display: block;
                    color: #ffe29a;
                }
                .saran-catatan {
                    margin-top: 14px;
                    font-size: 11px;
                    opacity: .75;
                }
            </style>

            <script>
                (async () => {
                    // Ubah angka ini sesuai arahan penyuluh
                    const AMBANG = { hujanMm: 50, lembapPersen: 85, hariHujan: 2, keringMm: 2, panasC: 33 };
                    const ringkas = document.getElementById('saranRingkas');
                    const daftar = document.getElementById('saranDaftar');
                    const tambah = (judul, alasan) => {
                        const li = document.createElement('li');
                        const tebal = document.createElement('strong');
                        tebal.textContent = judul;
                        li.append(tebal, alasan);
                        daftar.appendChild(li);
                    };
                    try {
                        const res = await fetch('https://api.open-meteo.com/v1/forecast?latitude=-7.6029&longitude=111.9045'
                            + '&daily=precipitation_sum,temperature_2m_max,relative_humidity_2m_mean'
                            + '&forecast_days=3&timezone=Asia%2FJakarta');
                        if (!res.ok) throw new Error(res.status);
                        const d = (await res.json()).daily;
                        const angka = list => {
                            if (list.length !== 3 || list.some(v => v === null)) throw new Error('data tidak lengkap');
                            return list;
                        };
                        const hujan = angka(d.precipitation_sum);
                        const total = hujan.reduce((a, b) => a + b, 0);
                        const lembap = angka(d.relative_humidity_2m_mean).reduce((a, b) => a + b, 0) / 3;
                        const panas = Math.max(...angka(d.temperature_2m_max));
                        const hariHujan = hujan.filter(v => v >= 1).length;
                        const f = v => v.toLocaleString('id-ID', { maximumFractionDigits: 1 });

                        ringkas.textContent = `3 hari (termasuk hari ini): hujan ${f(total)} mm, kelembapan rata-rata ${f(lembap)}%, suhu tertinggi ${f(panas)}°C.`;

                        if (total > AMBANG.hujanMm) {
                            tambah('Periksa drainase bedengan', `Total hujan diperkirakan di atas ${AMBANG.hujanMm} mm.`);
                        }
                        if (lembap > AMBANG.lembapPersen && hariHujan >= AMBANG.hariHujan) {
                            tambah('Waspadai penyakit jamur, periksa daun', `Kelembapan tinggi dan hujan pada ${hariHujan} hari.`);
                        }
                        if (total < AMBANG.keringMm && panas > AMBANG.panasC) {
                            tambah('Cek kelembapan tanah dan jadwal penyiraman', 'Cuaca diperkirakan kering dan panas.');
                        }
                        if (!daftar.children.length) {
                            tambah('Tidak ada peringatan khusus', 'Tetap periksa kondisi lahan seperti biasa.');
                        }
                    } catch (error) {
                        daftar.replaceChildren();
                        ringkas.textContent = 'Prakiraan belum bisa diambil, jadi saran belum tersedia. Muat ulang halaman.';
                    }
                })();
            </script>

