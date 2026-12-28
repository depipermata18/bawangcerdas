<script>
        // ==========================================
        // PETA INTERAKTIF KABUPATEN NGANJUK
        // ==========================================
        (function initNganjukMap() {
            const mapElement = document.getElementById('nganjukMap');
            if (!mapElement || typeof L === 'undefined') return;

            const nganjukCenter = [-7.6029, 111.9045];
            const map = L.map(mapElement, {
                scrollWheelZoom: false, zoomControl: true
            }).setView(nganjukCenter, 11);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
            }).addTo(map);

            const markerIcon = L.divIcon({
                className: 'nganjuk-map-marker', html: '<span></span>', iconSize: [22,22], iconAnchor: [11,11]
            });
            let activeMarker = L.marker(nganjukCenter, {
                icon: markerIcon
            }).addTo(map)
            .bindPopup('<strong>Kabupaten Nganjuk</strong><br>Jawa Timur, Indonesia');
            activeMarker.openPopup();
            const info = document.getElementById('mapLocationInfo');
            const geocodeCache = new Map();
            let locationRequest = 0;

            window.focusNganjukDistrict = async function(districtName) {
                if (!districtName) return;
                const request = ++locationRequest;
                const query = `Kecamatan ${districtName}, Kabupaten Nganjuk, Jawa Timur, Indonesia`;
                if (info) info.textContent = `Mencari lokasi ${query}…`;
                document.querySelectorAll('[data-map-district]').forEach(el => {
                    el.classList.toggle('is-map-active', (el.dataset.mapDistrict || '').toLowerCase() === districtName.toLowerCase());
                });
                try {
                    let place = geocodeCache.get(districtName.toLowerCase());
                    if (!place) {
                        const url = 'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=id&q=' + encodeURIComponent(query);
                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        if (!response.ok) throw new Error('Layanan pencarian lokasi tidak merespons.');
                        const results = await response.json();
                        if (!results.length) throw new Error('Lokasi kecamatan belum ditemukan pada layanan peta.');
                        place = results[0];
                        geocodeCache.set(districtName.toLowerCase(), place);
                    }
                    if (request !== locationRequest) return;
                    const latlng = [Number(place.lat), Number(place.lon)];
                    map.flyTo(latlng, 13, {
                        duration: 1.1
                    });
                    if (activeMarker) map.removeLayer(activeMarker);
                    activeMarker = L.marker(latlng, {
                        icon: markerIcon
                    }).addTo(map);
                    const address = place.display_name || query;
                    activeMarker.bindPopup(`<strong>Kecamatan ${districtName}</strong><br><span>${address}</span>`).openPopup();
                    if (info) info.innerHTML = `<strong class="text-ink">Kecamatan ${districtName}</strong><br>${address}<br><span class="text-muted">Lokasi perkiraan wilayah kecamatan dari OpenStreetMap.</span>`;
                } catch (error) {
                    if (request !== locationRequest) return;
                    if (info) info.textContent = `${error.message} Silakan coba kembali beberapa saat lagi.`;
                }
            };

            setTimeout(() => map.invalidateSize(), 250);
            window.addEventListener('resize', () => map.invalidateSize());
        })();

        // ==========================================
        // 1. TANGGAL DAN INISIALISASI IKON
        // ==========================================

        document.getElementById('todayDate').textContent =
        new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date());

        lucide.createIcons();


        // ==========================================
        // 2. SIDEBAR RESPONSIF
        // ==========================================

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuButton = document.getElementById('menuButton');

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            overlay.classList.add('hidden');
            menuButton?.setAttribute('aria-expanded', 'false');
        }

        menuButton?.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden', !isOpen);
            overlay.classList.toggle('show', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });

        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.nav-item').forEach(link => {

            link.addEventListener('click', () => {

                document.querySelectorAll('.nav-item').forEach(item => {
                    item.classList.remove('active');
                });

                link.classList.add('active');

                if (window.innerWidth < 1024) {
                    closeSidebar();
                }

            });

        });


        // 3. EKSPOR PDF dipindah ke dashboard/js/kesimpulan-pdf.blade.php


        // ==========================================
        // 4. KONFIGURASI KODE CUACA OPEN-METEO
        // ==========================================

        const weatherInfo = {
            0: ['Cerah', '☀️'],
            1: ['Cerah sebagian besar', '🌤️'],
            2: ['Cerah berawan', '🌤️'],
            3: ['Berawan', '☁️'],
            45: ['Kabut', '🌫️'],
            48: ['Kabut tebal', '🌫️'],
            51: ['Gerimis ringan', '🌦️'],
            53: ['Gerimis', '🌦️'],
            55: ['Gerimis lebat', '🌧️'],
            56: ['Gerimis beku ringan', '🌧️'],
            57: ['Gerimis beku lebat', '🌧️'],
            61: ['Hujan ringan', '🌧️'],
            63: ['Hujan sedang', '🌧️'],
            65: ['Hujan lebat', '🌧️'],
            66: ['Hujan beku ringan', '🌧️'],
            67: ['Hujan beku lebat', '🌧️'],
            71: ['Salju ringan', '🌨️'],
            73: ['Salju sedang', '🌨️'],
            75: ['Salju lebat', '🌨️'],
            77: ['Butiran salju', '🌨️'],
            80: ['Hujan lokal ringan', '🌦️'],
            81: ['Hujan lokal sedang', '🌧️'],
            82: ['Hujan lokal lebat', '⛈️'],
            85: ['Hujan salju ringan', '🌨️'],
            86: ['Hujan salju lebat', '🌨️'],
            95: ['Hujan petir', '⛈️'],
            96: ['Hujan petir dengan hujan es ringan', '⛈️'],
            99: ['Hujan petir dengan hujan es lebat', '⛈️']
        };


        // ==========================================
        // 5. MENGAMBIL DATA CUACA KABUPATEN NGANJUK
        // ==========================================

        async function loadWeather() {

            const el = id => document.getElementById(id);

            try {

                const response = await fetch('/api/weather', {
                    headers: {
                        Accept: 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data cuaca Nganjuk.');
                }

                const result = await response.json();

                if (!result.success || !result.data?.current) {
                    throw new Error('Format data cuaca tidak sesuai.');
                }

                const current = result.data.current;

                const info = weatherInfo[
                    Number(current.weather_code)
                ] || ['Kondisi tidak diketahui', '🌥️'];

                el('weatherTemp').textContent =
                Number(current.temperature_2m).toLocaleString('id-ID') + '°C';

                el('weatherHumidity').textContent =
                (current.relative_humidity_2m ?? '--') + '%';

                el('weatherRain').textContent =
                (current.precipitation ?? '--') + ' mm';

                el('weatherWind').textContent =
                Number(current.wind_speed_10m).toLocaleString('id-ID');

                el('weatherDescription').textContent = info[0];
                el('weatherEmoji').textContent = info[1];

                el('weatherUpdated').textContent =
                'Open-Meteo • Data waktu ' +
                String(current.time ?? '').replace('T', ' ') +
                ' WIB';

                el('aiWeatherStatus').textContent =
                'Cuaca Kabupaten Nganjuk berhasil diperoleh dari Open-Meteo.';

            } catch (error) {

                console.error(error);

                el('weatherTemp').textContent = '--°C';
                el('weatherHumidity').textContent = '--';
                el('weatherRain').textContent = '--';
                el('weatherWind').textContent = '--';

                el('weatherDescription').textContent =
                'Data cuaca tidak tersedia';

                el('weatherEmoji').textContent = '🌥️';

                el('weatherUpdated').textContent =
                'Gagal mengambil data cuaca. Coba muat ulang halaman.';

                el('aiWeatherStatus').textContent =
                'Data cuaca Kabupaten Nganjuk belum berhasil diperoleh.';

            }

        }


        // ==========================================
        // 6. CUACA BERDASARKAN LOKASI GPS PENGGUNA
        // ==========================================

        async function loadCurrentLocationWeather() {

            const temp = document.getElementById('currentLocationTemp');

            const status = document.getElementById('currentLocationStatus');

            const source = document.getElementById('currentLocationSource');

            temp.textContent = '--°C';

            if (!navigator.geolocation) {

                status.textContent =
                'Browser tidak mendukung fitur lokasi.';

                return;

            }

            status.textContent =
            'Meminta izin lokasi perangkat...';

            navigator.geolocation.getCurrentPosition(

                async position => {

                    try {

                        status.textContent =
                        'Mengambil data cuaca berdasarkan koordinat GPS...';

                        const params = new URLSearchParams({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude
                        });

                        const response = await fetch(
                            `/api/weather/current-location?${params}`,
                            {
                                headers: {
                                    Accept: 'application/json'
                                }
                            }
                        );

                        const result = await response.json();

                        if (
                            !response.ok ||
                            !result.success ||
                            !result.data?.current
                        ) {
                            throw new Error(
                                result.message || 'Data cuaca lokasi tidak tersedia.'
                            );
                        }

                        temp.textContent =
                        Number(
                            result.data.current.temperature_2m
                        ).toLocaleString('id-ID') + '°C';

                        status.textContent =
                        'Koordinat GPS berhasil dibaca.';

                        source.textContent =
                        'Open-Meteo • Suhu udara';

                    } catch (error) {

                        console.error(error);

                        temp.textContent = '--°C';

                        status.textContent =
                        'Gagal mengambil cuaca lokasi saat ini.';

                        source.textContent = 'Data tidak tersedia';

                    }

                },

                error => {

                    temp.textContent = '--°C';

                    status.textContent =
                    error.code === 1
                    ? 'Izin lokasi ditolak. Izinkan akses lokasi di browser.'
                    : error.code === 2
                    ? 'Lokasi perangkat tidak dapat ditemukan.'
                    : error.code === 3
                    ? 'Permintaan lokasi melewati batas waktu.'
                    : 'Lokasi saat ini belum tersedia.';

                    source.textContent = 'Menunggu izin lokasi';

                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 300000
                }

            );

        }

        document
        .getElementById('retryLocationButton')
        .addEventListener('click', loadCurrentLocationWeather);


        // ==========================================
        // 7. VARIABEL DAN KONFIGURASI DATA BPS
        // ==========================================

        let charts = {
            harvest: null,
            production: null,
            productivity: null,
            share: null
        };

        let currentDistricts = [];
        let comparisonData = null;
        let requestSequence = 0;

        const yearSelect = document.getElementById('bpsYear');

        const statusText = document.getElementById('bpsStatus');

        const statusDot = document.getElementById('bpsStatusDot');

        const tableBody = document.getElementById('bpsTableBody');


        // ==========================================
        // 8. FORMAT ANGKA
        // ==========================================

        const fmt = (value, digits = 2) => {

            if (
                value === null ||
                value === undefined ||
                value === '' ||
                !Number.isFinite(Number(value))
            ) {
                return '-';
            }

            return Number(value).toLocaleString('id-ID', {
                maximumFractionDigits: digits
            });

        };


        // ==========================================
        // 9. MENGAMANKAN TEKS SEBELUM DITAMPILKAN
        // ==========================================

        const safe = value => {

            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
                }[c]));

        };


        // ==========================================
        // 10. MEMBACA FORMAT RESPONSE API BPS
        // ==========================================

        function getDistricts(result) {

            if (Array.isArray(result.data)) {
                return result.data;
            }

            if (Array.isArray(result.data?.districts)) {
                return result.data.districts;
            }

            if (Array.isArray(result.districts)) {
                return result.districts;
            }

            return [];

        }


        // ==========================================
        // 11. VALIDASI DATA ANGKA
        // ==========================================

        function validNumber(value) {

            return (
                value !== null &&
                value !== undefined &&
                value !== '' &&
                Number.isFinite(Number(value))
            );

        }


        // ==========================================
        // 12. MENJUMLAHKAN DATA BERDASARKAN FIELD
        // ==========================================

        function sumField(data, field) {

            return data.reduce((sum, item) => {

                return sum + (
                    validNumber(item[field])
                    ? Number(item[field])
                    : 0
                );

                }, 0);

        }


        // ==========================================
        // 13. MENGHAPUS GRAFIK SEBELUM DIPERBARUI
        // ==========================================

        function destroyCharts() {

            Object.keys(charts).forEach(key => {

                if (charts[key]) {

                    charts[key].destroy();

                    charts[key] = null;

                }

            });

        }


        // ==========================================
        // 14. STATUS LOADING DATA BPS
        // ==========================================

        function setLoading(year) {

            statusText.textContent =
            `Mengambil statistik BPS tahun ${year}...`;

            statusDot.className =
            'w-2 h-2 rounded-full bg-amber-400';

            document.getElementById('bpsTableYear').textContent =
            `TAHUN ${year}`;

            document.getElementById('monitoringYear').textContent =
            year;

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-muted">
                        Memuat data statistik BPS...
                    </td>
                </tr>
            `;

        }


        // ==========================================
        // 15. TAMPILAN JIKA DATA BPS TIDAK TERSEDIA
        // ==========================================

        function emptyState(message) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-muted">
                        ${safe(message)}
                    </td>
                </tr>
            `;

            [
                'harvestArea',
                'totalProduction',
                'averageProductivity',
                'producingDistricts'
            ].forEach(id => {

                document.getElementById(id).textContent = '-';

            });

            document.getElementById('harvestAreaCaption').textContent =
            'Data tidak tersedia.';

            document.getElementById('productionCaption').textContent =
            'Data tidak tersedia.';

            document.getElementById('topDistrictList').innerHTML = `
                <p class="text-xs text-muted">
                    Data belum tersedia.
                </p>
            `;

            document.getElementById('districtDistribution').innerHTML = `
                <p class="text-xs text-muted">
                    Data belum tersedia.
                </p>
            `;

            destroyCharts();

        }


        // ==========================================
        // 16. MENAMPILKAN TABEL STATISTIK BPS
        // ==========================================

        function renderTable(data) {

            tableBody.innerHTML = data.map(item => `

                <tr class="table-row">

                    <td class="px-5 py-4 font-bold text-forest">
                        ${safe(item.district_name)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.harvest_area_ha)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.production_quintal)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.production_ton)}
                    </td>

                    <td class="px-5 py-4">
                        ${fmt(item.productivity_quintal_per_ha)}
                    </td>

                </tr>

            `).join('');

        }


        // ==========================================
        // 17. KONFIGURASI DASAR CHART
        // ==========================================

        function baseChartOptions() {

            return {

                responsive: true,

                maintainAspectRatio: false,

                animation: {
                    duration: 1400,
                    easing: 'easeOutQuart'
                },

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }

                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            font: {
                                size: 10
                            },

                            maxRotation: 55,
                            minRotation: 0
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: '#EFF0EB'
                        },

                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }

                }

            };

        }


        // ==========================================
        // 18. MEMBUAT GRAFIK STATISTIK BPS
        // ==========================================

        function renderCharts(data) {

            destroyCharts();

            const usable = field => {

                return data.filter(item => validNumber(item[field]));

            };


            // Fungsi membuat grafik batang
            const makeBar = (canvasId, field, label) => {

                const rows = usable(field);

                if (!rows.length) {
                    return null;
                }

                return new Chart(
                    document.getElementById(canvasId),
                    {
                        type: 'bar',

                        data: {

                            labels: rows.map(item => item.district_name),

                            datasets: [
                                {
                                    label: label,

                                    data: rows.map(item => Number(item[field])),

                                    backgroundColor: '#397653',

                                    borderRadius: 7,

                                    maxBarThickness: 32
                                }
                            ]

                        },

                        options: baseChartOptions()

                    }
                );

            };


            // Grafik luas panen
            charts.harvest = makeBar(
                'bpsHarvestChart',
                'harvest_area_ha',
                'Luas Panen (Ha)'
            );


            // Grafik produksi
            charts.production = makeBar(
                'bpsProductionChart',
                'production_quintal',
                'Produksi (Kuintal)'
            );


            // Grafik produktivitas
            charts.productivity = makeBar(
                'bpsProductivityChart',
                'productivity_quintal_per_ha',
                'Produktivitas (Kuintal/Ha)'
            );


            // Grafik komposisi luas panen
            const shares = usable('harvest_area_ha')
            .filter(item => Number(item.harvest_area_ha) > 0)
            .sort((a, b) => {
                return Number(b.harvest_area_ha) - Number(a.harvest_area_ha);
            })
            .slice(0, 8);


            if (shares.length) {

                charts.share = new Chart(
                    document.getElementById('bpsShareChart'),
                    {
                        type: 'doughnut',

                        data: {

                            labels: shares.map(item => item.district_name),

                            datasets: [
                                {
                                    data: shares.map(item => Number(item.harvest_area_ha)),

                                    backgroundColor: [
                                        '#173F32',
                                        '#397653',
                                        '#789B69',
                                        '#C8DD91',
                                        '#C66A4B',
                                        '#D5B77A',
                                        '#8AA7A0',
                                        '#A9B8A2'
                                    ],

                                    borderWidth: 2,
                                    borderColor: '#fff'
                                }
                            ]

                        },

                        options: {
                            animation: {
                                animateRotate: true,
                                animateScale: true,
                                duration: 1600,
                                easing: 'easeOutQuart'
                            },

                            responsive: true,

                            maintainAspectRatio: false,

                            plugins: {

                                legend: {

                                    position: 'bottom',

                                    labels: {
                                        boxWidth: 10,

                                        font: {
                                            size: 10
                                        }
                                    }

                                }

                            }

                        }

                    }
                );

            }

        }


        // ==========================================
        // 19. PERINGKAT KECAMATAN
        // ==========================================

        window.districtMapPage = window.districtMapPage || 0;

        function changeDistrictPage(direction) {
            const rows = window.districtRankingData || [];
            const pageCount = Math.max(1, Math.ceil(rows.length / 5));
            window.districtMapPage = Math.max(0, Math.min(pageCount - 1, (window.districtMapPage || 0) + direction));
            renderDistrictRankingPage();
        }

        function renderDistrictRankingPage() {
            const rows = window.districtRankingData || [];
            const max = window.districtRankingMax || 1;
            const pageSize = 5;
            const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
            const page = Math.min(window.districtMapPage || 0, pageCount - 1);
            const visibleRows = rows.slice(page * pageSize, (page + 1) * pageSize);
            const target = document.getElementById('districtDistribution');
            if (!target) return;
            target.innerHTML = visibleRows.length ? visibleRows.map((item, index) => `
                <button type="button" data-map-district="${safe(item.district_name)}" onclick="window.focusNganjukDistrict && window.focusNganjukDistrict(this.dataset.mapDistrict)" class="district-map-link w-full text-left rounded-xl p-2 -mx-2">
                    <div class="flex justify-between gap-3 text-[11px] mb-1">
                        <span class="font-semibold"><span class="district-rank-number">${page * pageSize + index + 1}.</span> ${safe(item.district_name)} <span class="district-map-hint">· lihat peta</span></span>
                        <span class="text-muted">${fmt(item.harvest_area_ha)} Ha</span>
                    </div>
                    <div class="h-2 rounded-full bg-[#EFF2EA] overflow-hidden"><div class="h-full rounded-full bg-leaf" style="width:${Math.max(1, Number(item.harvest_area_ha) / max * 100)}%"></div></div>
                </button>
            `).join('') : '<p class="text-xs text-muted">Data luas panen belum tersedia.</p>';
            const info = document.getElementById('districtPageInfo');
            const prev = document.getElementById('districtPrev');
            const next = document.getElementById('districtNext');
            if (info) info.textContent = `Halaman ${page + 1} dari ${pageCount} · ${rows.length} kecamatan`;
            if (prev) prev.disabled = page <= 0;
            if (next) next.disabled = page >= pageCount - 1;
        }

        function renderRankings(data) {

            const ranked = data
            .filter(item => validNumber(item.harvest_area_ha))
            .sort((a, b) => {
                return Number(b.harvest_area_ha) - Number(a.harvest_area_ha);
            });

            const top = ranked.slice(0, 5);

            const max = Number(top[0]?.harvest_area_ha) || 1;


            // Lima kecamatan dengan luas panen terbesar
            document.getElementById('topDistrictList').innerHTML = top.length

            ? top.map((item, index) => `

                    <button type="button" data-map-district="${safe(item.district_name)}" onclick="window.focusNganjukDistrict && window.focusNganjukDistrict(this.dataset.mapDistrict)" class="district-map-link w-full text-left rounded-xl p-2 -mx-2">

                        <div class="flex justify-between gap-3 text-xs mb-2">

                            <span class="font-semibold text-ink">
                                <span class="district-rank-number">${index + 1}.</span> ${safe(item.district_name)} <span class="district-map-hint">· lihat peta</span>
                            </span>

                            <b>${fmt(item.harvest_area_ha)} Ha</b>

                        </div>

                        <div class="h-2 rounded-full bg-[#EFF2EA] overflow-hidden">

                            <div
                                class="h-full rounded-full bg-leaf"
                                style="width: ${Math.max(2, Number(item.harvest_area_ha) / max * 100)}%">
                            </div>

                        </div>

                    </button>

                `).join('')

            : `
                    <p class="text-xs text-muted">
                        Data luas panen belum tersedia.
                    </p>
                `;


            // Sebaran statistik kecamatan dengan pagination Prev / Next.
            window.districtRankingData = ranked;
            window.districtRankingMax = Number(ranked[0]?.harvest_area_ha) || 1;
            window.districtMapPage = Math.min(window.districtMapPage || 0, Math.max(0, Math.ceil(ranked.length / 5) - 1));
            renderDistrictRankingPage();

        }


        // ==========================================
        // 20. MEMPERBARUI RINGKASAN DASHBOARD
        // ==========================================

        function updateSummary(data, year) {

            const area = sumField(data, 'harvest_area_ha');

            const production = sumField(data, 'production_quintal');

            const productivity = area > 0
            ? production / area
            : null;

            const areaCount = data.filter(item => {
                return validNumber(item.harvest_area_ha);
            }).length;

            const producers = data.filter(item => {
                return (
                    validNumber(item.production_quintal) &&
                    Number(item.production_quintal) > 0
                );
            }).length;


            // Luas panen
            document.getElementById('harvestArea').textContent =
            fmt(area) + ' Ha';

            document.getElementById('harvestAreaCaption').textContent =
            `Data tahun ${year} • ${areaCount} kecamatan memiliki data luas panen.`;


            // Produksi
            document.getElementById('totalProduction').textContent =
            fmt(production) + ' Kw';

            document.getElementById('productionCaption').textContent =
            `Setara ${fmt(production / 10)} ton pada tahun ${year}.`;


            // Produktivitas
            document.getElementById('averageProductivity').textContent =
            productivity === null
            ? '-'
            : fmt(productivity) + ' Kw/Ha';


            // Kecamatan penghasil
            document.getElementById('producingDistricts').textContent =
            String(producers);

        }



        // ==========================================
        // 21. MENGHITUNG PERUBAHAN DATA TAHUNAN
        // ==========================================

        function setChange(
            current,
            previous,
            valueId,
            captionId,
            label,
            currentYear,
            previousYear
        ) {

            const valueEl = document.getElementById(valueId);
            const caption = document.getElementById(captionId);

            if (
                !validNumber(current) ||
                !validNumber(previous) ||
                Number(previous) === 0
            ) {

                valueEl.textContent = '--';

                caption.textContent =
                    `Data pembanding tahun ${previousYear} tidak tersedia.`;

                return;

            }

            const pct =
                (Number(current) - Number(previous)) /
                Number(previous) * 100;

            valueEl.textContent =
                (pct > 0 ? '+' : '') + fmt(pct, 1) + '%';

            valueEl.className =
                'font-display text-xl font-extrabold mt-1 ' +
                (
                    pct > 0
                        ? 'text-leaf'
                        : pct < 0
                            ? 'text-onion'
                            : 'text-ink'
                );

            caption.textContent =
                `${label}: ${currentYear} dibanding ${previousYear}.`;

        }


        // ==========================================
        // 22. MEMPERBARUI PERBANDINGAN TAHUN
        // ==========================================

        function updateComparison(current, previous, year) {

            const currentYear = Number(year);
            const previousYear = currentYear - 1;

            if (!previous) {

                setChange(
                    null,
                    null,
                    'areaChange',
                    'areaChangeCaption',
                    'Luas panen',
                    currentYear,
                    previousYear
                );

                setChange(
                    null,
                    null,
                    'productionChange',
                    'productionChangeCaption',
                    'Produksi',
                    currentYear,
                    previousYear
                );

                return;

            }

            setChange(
                sumField(current, 'harvest_area_ha'),
                sumField(previous, 'harvest_area_ha'),
                'areaChange',
                'areaChangeCaption',
                'Luas panen',
                currentYear,
                previousYear
            );

            setChange(
                sumField(current, 'production_quintal'),
                sumField(previous, 'production_quintal'),
                'productionChange',
                'productionChangeCaption',
                'Produksi',
                currentYear,
                previousYear
            );

        }



        // ==========================================
        // 23. MENGAMBIL DATA DARI API BPS LARAVEL
        // ==========================================

        async function fetchBps(year) {

            const response = await fetch(
                `/api/bps/shallot-statistics?year=${encodeURIComponent(year)}`,
                {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || result.success === false) {

                throw new Error(
                    result.message ||
                    `Gagal mengambil data BPS (${response.status}).`
                );

            }

            return getDistricts(result);

        }


 
        // ==========================================
        // 24. MEMUAT SELURUH STATISTIK BPS
        // ==========================================

        async function loadBpsStatistics(year = 2024) {

            const seq = ++requestSequence;

            setLoading(year);

            try {

                const districts = await fetchBps(year);

                if (seq !== requestSequence) {
                    return;
                }

                if (!districts.length) {

                    throw new Error(
                        'Data BPS untuk tahun ini belum tersedia.'
                    );

                }

                currentDistricts = districts;

                // Tampilkan tabel
                renderTable(districts);

                // Tampilkan grafik
                renderCharts(districts);

                // Tampilkan peringkat kecamatan
                renderRankings(districts);

                // Perbarui ringkasan
                updateSummary(districts, year);

                // Status data
                statusText.textContent =
                    `Data tahun ${year} berhasil dimuat • ${districts.length} kecamatan.`;

                statusDot.className =
                    'w-2 h-2 rounded-full bg-leaf';

                // Status AI
                document.getElementById('aiBpsStatus').textContent =
                    `Statistik BPS tahun ${year} berhasil dimuat untuk ${districts.length} kecamatan.`;

                document.getElementById('aiInsightBadge').textContent =
                    'STATISTIK BPS TERSEDIA';

                // ==================================
                // RINGKASAN INSIGHT BERDASARKAN BPS
                // ==================================

                const totalArea = sumField(
                    districts,
                    'harvest_area_ha'
                );

                const totalProduction = sumField(
                    districts,
                    'production_quintal'
                );

                const top = [...districts]
                    .filter(item => validNumber(item.production_quintal))
                    .sort((a, b) => {
                        return Number(b.production_quintal) -
                            Number(a.production_quintal);
                    })[0];

                document.getElementById('aiInsightText').textContent =
                    `Pada tahun ${year}, total luas panen yang terakumulasi ` +
                    `dari data kecamatan adalah ${fmt(totalArea)} hektare ` +
                    `dengan produksi ${fmt(totalProduction)} kuintal ` +
                    `(${fmt(totalProduction / 10)} ton). ` +
                    `Kecamatan dengan produksi tertinggi pada data yang tersedia ` +
                    `adalah ${top?.district_name || 'belum dapat ditentukan'}` +
                    (top ? ` dengan ${fmt(top.production_quintal)} kuintal.` : '.') +
                    ` Ringkasan ini merupakan deskripsi statistik BPS, ` +
                    `bukan prediksi hasil panen atau diagnosis kondisi tanaman.`;

                // ==================================
                // PERBANDINGAN DENGAN TAHUN SEBELUMNYA
                // ==================================

                const previousYear = Number(year) - 1;

                try {

                    const previous = await fetchBps(previousYear);

                    if (seq === requestSequence) {
                        updateComparison(districts, previous, year);
                    }

                } catch (error) {

                    if (seq === requestSequence) {
                        updateComparison(districts, null, year);
                    }

                }

            } catch (error) {

                if (seq !== requestSequence) {
                    return;
                }

                console.error('BPS statistics error:', error);

                emptyState(
                    error.message || 'Gagal memuat data statistik BPS.'
                );

                statusText.textContent =
                    error.message ||
                    'Terjadi kesalahan saat menghubungkan ke BPS.';

                statusDot.className =
                    'w-2 h-2 rounded-full bg-red-500';

                document.getElementById('aiBpsStatus').textContent =
                    'Data statistik BPS gagal dimuat.';

                document.getElementById('aiInsightBadge').textContent =
                    'DATA BELUM TERSEDIA';

                document.getElementById('aiInsightText').textContent =
                    'Insight belum dapat disusun karena data statistik BPS tidak berhasil dimuat.';

                updateComparison([], null, year);

            }

        }


        // ==========================================
        // 25. EVENT FILTER TAHUN BPS
        // ==========================================

        yearSelect.addEventListener('change', () => {

            loadBpsStatistics(yearSelect.value);

        });

        // Sinkronkan pemilih tahun tambahan di bawah header dengan filter BPS asli.
        const topYearSelect = document.getElementById('topBpsYear');
        const topYearNotice = document.getElementById('topYearSelectionNotice');
        if (topYearSelect) {
            topYearSelect.value = yearSelect.value;
            topYearSelect.addEventListener('change', () => {
                yearSelect.value = topYearSelect.value;
                yearSelect.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
                if (topYearNotice) {
                    topYearNotice.className = 'mt-3 flex items-start gap-2 rounded-xl border border-[#CFE5D2] bg-[#EFF8EF] px-3 py-3 text-xs text-[#286443]';
                    topYearNotice.innerHTML = '<i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 mt-0.5"></i><span><strong>Tahun ' + topYearSelect.value + ' dipilih.</strong> Data statistik sedang diperbarui.</span>';
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }


        // ==========================================
        // 26. INISIALISASI DATA DASHBOARD
        // ==========================================

        loadBpsStatistics(yearSelect.value);

        loadWeather();

        loadCurrentLocationWeather();


        // ==========================================
        // 27. ANIMASI SAAT ELEMEN MASUK VIEWPORT
        // ==========================================

        const animatedElements = document.querySelectorAll(
            '.hero, .stat-card, .weather-card, #risk, ' +
            '#analytics .panel, #monitoring .panel, ' +
            '#distribution, #insight, #consultation'
        );

        animatedElements.forEach((element, index) => {

            element.classList.add('reveal');

            element.style.setProperty(
                '--delay',
                `${(index % 4) * 80}ms`
            );

        });


        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(

                (entries, obs) => {

                    entries.forEach(entry => {

                        if (entry.isIntersecting) {

                            entry.target.classList.add('show');

                            obs.unobserve(entry.target);

                        }

                    });

                },

                {
                    threshold: 0.1
                }

            );

            animatedElements.forEach(element => {
                observer.observe(element);
            });

        } else {

            animatedElements.forEach(element => {
                element.classList.add('show');
            });

        }



        // ==========================================
        // 28. MOTION ENHANCEMENTS — FRONTEND ONLY
        // ==========================================
        (function initPremiumMotion() {
            const progress = document.createElement('div');
            progress.id = 'pageProgress';
            document.body.appendChild(progress);

            const updateProgress = () => {
                const scrollable = document.documentElement.scrollHeight - window.innerHeight;
                const percent = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
                progress.style.width = `${Math.min(100, Math.max(0, percent))}%`;
            };
            window.addEventListener('scroll', updateProgress, {
                passive: true
            });
            window.addEventListener('resize', updateProgress, {
                passive: true
            });
            updateProgress();

            // Animate newly-rendered rows/cards without changing their data or handlers.
            if ('IntersectionObserver' in window) {
                const dynamicObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        entry.target.animate(
                            [
                                {
                                    opacity: 0, transform: 'translateY(10px)'
                                },
                                {
                                    opacity: 1, transform: 'translateY(0)'
                                }
                            ],
                            {
                                duration: 520, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'both'
                            }
                        );
                        observer.unobserve(entry.target);
                    });
                    }, {
                        threshold: .08
                });

                const observeDynamicContent = () => {
                    document.querySelectorAll('#bpsTableBody tr, #topDistrictList > *, #districtDistribution > *')
                    .forEach(node => {
                        if (!node.dataset.motionObserved) {
                            node.dataset.motionObserved = 'true';
                            dynamicObserver.observe(node);
                        }
                    });
                };
                observeDynamicContent();
                const contentObserver = new MutationObserver(observeDynamicContent);
                ['bpsTableBody', 'topDistrictList', 'districtDistribution'].forEach(id => {
                    const target = document.getElementById(id);
                    if (target) contentObserver.observe(target, {
                        childList: true, subtree: false
                    });
                });
            }

            // Gentle chart entrance on first render and when the year filter changes.
            const animateCharts = () => {
                document.querySelectorAll('.chart-wrap').forEach(chart => {
                    chart.animate(
                        [
                            {
                                opacity: .35, transform: 'translateY(10px) scale(.985)'
                            },
                            {
                                opacity: 1, transform: 'translateY(0) scale(1)'
                            }
                        ],
                        {
                            duration: 650, easing: 'cubic-bezier(.22,1,.36,1)'
                        }
                    );
                });
            };
            const yearFilter = document.getElementById('bpsYear');
            yearFilter?.addEventListener('change', () => requestAnimationFrame(animateCharts));

            const floatingAI = document.querySelector('.ai-floating');
            floatingAI?.addEventListener('mouseenter', () => {
                floatingAI.animate(
                    [{
                        transform: 'scale(1)'
                        }, {
                            transform: 'scale(1.045)'
                        }, {
                            transform: 'scale(1)'
                    }],
                    {
                        duration: 420, easing: 'ease-out'
                    }
                );
            });

            console.log('%cBAWANGCERDAS AI', 'font-size:20px;font-weight:bold;color:#397653');
            console.log('Premium frontend motion initialized.');
        })();
    </script>