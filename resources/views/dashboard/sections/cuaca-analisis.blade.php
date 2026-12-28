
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
                    <p class="text-[10px] text-muted">Hujan saat ini (mm)</p>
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
                <button
                    type="button"
                    id="retryLocationButton"
                    class="rounded-xl bg-forest text-white text-[10px] font-bold px-4 py-2 hover:bg-leaf transition"
                >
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
            Perbandingan data statistik dengan tahun sebelumnya.
        </p>

        <div class="mt-5 space-y-4">

            <div class="rounded-xl bg-[#F8F9F5] p-4">
                <p class="text-[10px] text-muted">Perubahan luas panen</p>

                <p class="font-display text-xl font-extrabold mt-1" id="areaChange">
                    --
                </p>

                <p class="text-[10px] text-muted mt-1" id="areaChangeCaption">
                    Menunggu data pembanding.
                </p>
            </div>

            <div class="rounded-xl bg-[#F8F9F5] p-4">
                <p class="text-[10px] text-muted">Perubahan produksi</p>

                <p class="font-display text-xl font-extrabold mt-1" id="productionChange">
                    --
                </p>

                <p class="text-[10px] text-muted mt-1" id="productionChangeCaption">
                    Menunggu data pembanding.
                </p>
            </div>

            <p class="text-[10px] text-muted leading-relaxed">
                Perubahan statistik bukan diagnosis penyakit tanaman
                atau penilaian risiko pada lahan individual.
            </p>

        </div>
    </div>

</section>


<!-- Rule-Based Weather Analysis -->

<section id="saranHariIni" class="no-print">

    <div class="flex items-center gap-2 flex-wrap">
        <i data-lucide="cloud-sun" class="w-5 h-5"></i>

        <h2>Analisis Risiko dan Saran Hari Ini</h2>
    </div>

    <p id="saranRingkas" role="status" aria-live="polite">
        Memuat prakiraan cuaca 3 hari...
    </p>

    <ul id="saranDaftar"></ul>

    <!-- Threshold Information -->
    <div class="saran-parameter">

        <p class="font-bold mb-2">
            Parameter Analisis
        </p>

        <ul>
            <li>
                Hujan tinggi: total curah hujan lebih dari 50 mm selama 3 hari.
            </li>
            <li>
                Kelembapan tinggi: rata-rata kelembapan lebih dari 85%.
            </li>
            <li>
                Hari hujan: curah hujan harian minimal 1 mm.
            </li>
            <li>
                Kondisi kering dan panas: total hujan kurang dari 2 mm
                dan suhu maksimum lebih dari 33°C.
            </li>
        </ul>

    </div>

    <!-- Transparency and Source -->
    <div class="saran-catatan">

        <p>
            <strong>Sumber data:</strong>
            Open-Meteo melalui endpoint cuaca BAWANGCERDAS AI.
            Lokasi analisis mengikuti koordinat Kabupaten Nganjuk
            yang diatur pada konfigurasi aplikasi.
        </p>

        <p class="mt-2">
            <strong>Metode:</strong>
            Rekomendasi dihasilkan menggunakan aturan berbasis
            prakiraan cuaca (rule-based), bukan prediksi Machine Learning.
        </p>

        <p class="mt-2">
            <strong>Batasan:</strong>
            Parameter merupakan nilai awal yang belum divalidasi
            oleh penyuluh pertanian. Hasil analisis hanya berupa
            indikasi kondisi cuaca yang perlu diperhatikan,
            bukan diagnosis penyakit dan bukan penilaian risiko
            pada lahan individual.
        </p>

        <p class="mt-2">
            <strong>Konsultasi AI:</strong>
            Fitur konsultasi AI menggunakan OpenRouter dan merupakan
            layanan terpisah dari analisis risiko berbasis cuaca ini.
        </p>

    </div>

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
        margin-top: 8px;
        font-size: 13px;
        line-height: 1.7;
    }

    #saranDaftar {
        margin-top: 10px;
        padding: 0;
        list-style: none;
    }

    #saranDaftar li {
        margin-top: 12px;
        padding: 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .1);
        font-size: 13px;
        line-height: 1.7;
    }

    #saranDaftar strong {
        display: block;
        color: #ffe29a;
        margin-bottom: 3px;
    }

    .saran-parameter {
        margin-top: 16px;
        padding: 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .09);
        font-size: 11px;
        line-height: 1.8;
    }

    .saran-parameter ul {
        list-style: disc;
        padding-left: 18px;
    }

    .saran-catatan {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, .2);
        font-size: 11px;
        line-height: 1.7;
        opacity: .9;
    }

</style>


<script>

    (async () => {

        /*
         * PARAMETER AWAL ANALISIS CUACA
         *
         * Parameter ini merupakan aturan awal.
         * Belum divalidasi oleh penyuluh pertanian.
         */

        const AMBANG = {
            hujanMm: 50,
            lembapPersen: 85,
            hariHujan: 2,
            batasHujanHarian: 1,
            keringMm: 2,
            panasC: 33
        };

        const ringkas = document.getElementById('saranRingkas');
        const daftar = document.getElementById('saranDaftar');

        if (!ringkas || !daftar) return;

        /*
         * Membuat rekomendasi dengan aman.
         * Menggunakan textContent agar teks tidak diproses sebagai HTML.
         */

        const tambah = (judul, alasan) => {

            const li = document.createElement('li');
            const tebal = document.createElement('strong');
            const keterangan = document.createElement('span');

            tebal.textContent = judul;
            keterangan.textContent = alasan;

            li.append(tebal, keterangan);

            daftar.appendChild(li);
        };

        /*
         * Memastikan data prakiraan berisi
         * tepat tiga angka yang valid.
         */

        const validasiAngka = (data, namaData) => {

            if (
                !Array.isArray(data) ||
                data.length !== 3 ||
                data.some(nilai =>
                    nilai === null ||
                    nilai === undefined ||
                    nilai === '' ||
                    !Number.isFinite(Number(nilai))
                )
            ) {
                throw new Error(
                    `Data ${namaData} tidak lengkap untuk 3 hari.`
                );
            }

            const hasil = data.map(Number);

            if (
                hasil.some(nilai =>
                    !Number.isFinite(nilai) || nilai < 0
                )
            ) {
                throw new Error(
                    `Data ${namaData} tidak valid.`
                );
            }

            return hasil;
        };

        const formatAngka = (nilai) => {

            return nilai.toLocaleString('id-ID', {
                maximumFractionDigits: 1
            });

        };

        try {

            /*
             * Mengambil data melalui endpoint Laravel.
             * Koordinat mengikuti konfigurasi WeatherController.
             */

            const response = await fetch('/api/weather', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(
                    `Gagal mengambil data cuaca. HTTP ${response.status}`
                );
            }

            const hasil = await response.json();

            if (
                !hasil.success ||
                !hasil.data ||
                !hasil.data.daily
            ) {
                throw new Error(
                    'Data prakiraan cuaca tidak tersedia.'
                );
            }

            const daily = hasil.data.daily;

            /*
             * Validasi tanggal dan seluruh variabel cuaca.
             */

            if (
                !Array.isArray(daily.time) ||
                daily.time.length !== 3 ||
                daily.time.some(tanggal =>
                    typeof tanggal !== 'string' ||
                    Number.isNaN(Date.parse(tanggal))
                )
            ) {
                throw new Error(
                    'Tanggal prakiraan tidak lengkap.'
                );
            }

            const hujan = validasiAngka(
                daily.precipitation_sum,
                'curah hujan'
            );

            const kelembapan = validasiAngka(
                daily.relative_humidity_2m_mean,
                'kelembapan'
            );

            const suhu = validasiAngka(
                daily.temperature_2m_max,
                'suhu maksimum'
            );

            /*
             * PERHITUNGAN DATA CUACA
             */

            const totalHujan = hujan.reduce(
                (total, nilai) => total + nilai,
                0
            );

            const rataKelembapan = kelembapan.reduce(
                (total, nilai) => total + nilai,
                0
            ) / kelembapan.length;

            const suhuMaksimum = Math.max(...suhu);

            /*
             * Satu hari dihitung sebagai hari hujan
             * apabila curah hujan minimal 1 mm.
             */

            const hariHujan = hujan.filter(
                nilai => nilai >= AMBANG.batasHujanHarian
            ).length;

            /*
             * RINGKASAN PRAKIRAAN
             */

            const tanggalAwal = new Date(
                daily.time[0] + 'T00:00:00'
            ).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            const tanggalAkhir = new Date(
                daily.time[2] + 'T00:00:00'
            ).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            ringkas.textContent =
                `Periode ${tanggalAwal} – ${tanggalAkhir}: ` +
                `total hujan ${formatAngka(totalHujan)} mm, ` +
                `kelembapan rata-rata ${formatAngka(rataKelembapan)}%, ` +
                `suhu tertinggi ${formatAngka(suhuMaksimum)}°C, ` +
                `dan ${hariHujan} hari hujan.`;

            daftar.replaceChildren();

            let jumlahPeringatan = 0;

            /*
             * ATURAN 1: HUJAN TINGGI
             */

            if (totalHujan > AMBANG.hujanMm) {

                tambah(
                    'Periksa drainase bedengan',

                    `Total curah hujan diperkirakan ${formatAngka(totalHujan)} mm, ` +
                    `melebihi ambang awal ${AMBANG.hujanMm} mm selama 3 hari. ` +
                    `Perhatikan kemungkinan genangan air di lahan.`
                );

                jumlahPeringatan++;
            }

            /*
             * ATURAN 2: KELEMBAPAN TINGGI DAN HUJAN
             */

            if (
                rataKelembapan > AMBANG.lembapPersen &&
                hariHujan >= AMBANG.hariHujan
            ) {

                tambah(
                    'Waspadai kondisi yang mendukung penyakit jamur',

                    `Kelembapan rata-rata ${formatAngka(rataKelembapan)}% ` +
                    `melebihi ambang ${AMBANG.lembapPersen}% dan hujan ` +
                    `diperkirakan terjadi selama ${hariHujan} hari. ` +
                    `Periksa kondisi daun secara berkala.`
                );

                jumlahPeringatan++;
            }

            /*
             * ATURAN 3: CUACA KERING DAN PANAS
             */

            if (
                totalHujan < AMBANG.keringMm &&
                suhuMaksimum > AMBANG.panasC
            ) {

                tambah(
                    'Periksa kelembapan tanah dan jadwal penyiraman',

                    `Total hujan diperkirakan ${formatAngka(totalHujan)} mm ` +
                    `dan suhu maksimum mencapai ${formatAngka(suhuMaksimum)}°C. ` +
                    `Periksa kelembapan tanah sebelum menentukan penyiraman.`
                );

                jumlahPeringatan++;
            }

            /*
             * TIDAK ADA PERINGATAN
             */

            if (jumlahPeringatan === 0) {

                tambah(
                    'Tidak ada peringatan khusus berdasarkan parameter awal',

                    'Tetap lakukan pemantauan kondisi lahan dan tanaman secara berkala. ' +
                    'Tidak adanya peringatan bukan berarti tanaman bebas dari risiko.'
                );

            }

        } catch (error) {

            console.error(
                'Kesalahan Analisis Risiko:',
                error
            );

            daftar.replaceChildren();

            ringkas.textContent =
                'Prakiraan cuaca belum dapat dianalisis karena data tidak lengkap ' +
                'atau layanan sedang tidak tersedia.';

            tambah(
                'Analisis belum tersedia',

                'Silakan muat ulang halaman atau coba kembali beberapa saat lagi. ' +
                'Tidak ada rekomendasi yang dibuat ketika data tidak valid.'
            );

        }

    })();

</script>
