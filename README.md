# BAWANGCERDAS AI

### Inovasi Teknologi Berbasis Data dan Kecerdasan Buatan untuk Memberdayakan Petani Bawang Merah Nganjuk Menuju Ketahanan Pangan

**IT Competition 2026 — Web Development**

Tema: *Empowering Innovation Through Technology*  
Subtema: Pertanian dan Ketahanan Pangan

---

## 1. Tentang BAWANGCERDAS AI

BAWANGCERDAS AI merupakan platform pertanian digital yang dikembangkan untuk mendukung pengelolaan informasi dan pengambilan keputusan di sektor pertanian bawang merah, khususnya di Kabupaten Nganjuk, Jawa Timur.

Platform ini mengintegrasikan data statistik pertanian dari Badan Pusat Statistik (BPS), informasi cuaca dari Open-Meteo, visualisasi data geografis, analisis perubahan statistik tahunan, serta layanan konsultasi pertanian berbasis kecerdasan buatan.

BAWANGCERDAS AI dirancang sebagai sarana penyedia informasi yang membantu pengguna memahami kondisi statistik pertanian dan memperoleh informasi pendukung dalam kegiatan budidaya bawang merah.

## 2. Latar Belakang

Kabupaten Nganjuk merupakan salah satu wilayah penghasil bawang merah di Jawa Timur. Dalam kegiatan pertanian, informasi mengenai luas panen, produksi, produktivitas, kondisi cuaca, dan teknik budidaya menjadi bagian penting dalam mendukung pengambilan keputusan.

Namun, informasi pertanian dapat tersebar pada berbagai sumber sehingga tidak selalu mudah diakses dan dipahami dalam satu tempat.

BAWANGCERDAS AI dikembangkan sebagai solusi digital yang mengintegrasikan beberapa sumber informasi tersebut ke dalam satu platform berbasis web.

## 3. Solusi dan Nilai Inovasi

BAWANGCERDAS AI menawarkan beberapa pendekatan:

- **Integrasi data resmi:** Mengambil statistik pertanian dari API BPS.
- **Informasi cuaca:** Menampilkan kondisi cuaca dan prakiraan beberapa hari ke depan melalui Open-Meteo.
- **Visualisasi geografis:** Menampilkan peta Kabupaten Nganjuk dan pencarian lokasi kecamatan.
- **Analisis statistik:** Membandingkan perubahan luas panen dan produksi antartahun.
- **Konsultasi AI:** Menyediakan konsultasi informasi budidaya bawang merah melalui OpenRouter.
- **Informasi pendukung keputusan:** Menyajikan ringkasan statistik dan saran berbasis aturan dari data prakiraan cuaca.

## 4. Fitur Utama

### A. Dashboard Statistik Pertanian

Menampilkan ringkasan statistik bawang merah Kabupaten Nganjuk, meliputi:

- Total luas panen (hektare).
- Total produksi (kuintal dan ton).
- Produktivitas rata-rata (kuintal/hektare).
- Jumlah kecamatan penghasil.
- Ringkasan statistik berdasarkan tahun yang dipilih.

### B. Integrasi Data BPS

Mengambil data statistik melalui API Badan Pusat Statistik.

Data yang digunakan meliputi:

- Luas panen bawang merah.
- Produksi bawang merah.
- Produktivitas yang dihitung berdasarkan produksi dan luas panen.
- Statistik berdasarkan kecamatan.

Pemilihan tahun tersedia untuk periode 2023, 2024, dan 2025 sesuai konfigurasi periode API pada aplikasi.

### C. Visualisasi Data dan Grafik

Menyajikan data statistik melalui:

- Grafik luas panen per kecamatan.
- Grafik produksi per kecamatan.
- Grafik produktivitas.
- Grafik distribusi luas panen.
- Peringkat kecamatan berdasarkan luas panen.

Visualisasi dibuat agar informasi statistik lebih mudah dipahami.

### D. Peta Interaktif Kabupaten Nganjuk

Menggunakan Leaflet dan OpenStreetMap untuk menampilkan peta interaktif.

Fitur meliputi:

- Tampilan lokasi Kabupaten Nganjuk.
- Pencarian lokasi kecamatan.
- Penanda lokasi pada peta.
- Perpindahan tampilan peta menuju kecamatan yang dipilih.

Pencarian lokasi menggunakan layanan Nominatim dari OpenStreetMap.

### E. Analisis Perubahan Statistik Tahunan

Menyediakan perbandingan statistik antara tahun yang dipilih dengan tahun sebelumnya.

Indikator yang dibandingkan:

- Perubahan luas panen.
- Perubahan produksi.

Persentase perubahan dihitung menggunakan rumus:

`((Nilai tahun berjalan - Nilai tahun sebelumnya) / Nilai tahun sebelumnya) × 100%`

Keterangan perbandingan menampilkan kedua tahun, misalnya 2025 dibanding 2024.

Jika data tahun sebelumnya tidak tersedia atau bernilai nol, aplikasi menampilkan informasi bahwa data pembanding tidak tersedia.

### F. Informasi Cuaca

Menggunakan Open-Meteo untuk menyediakan informasi cuaca Kabupaten Nganjuk.

Informasi yang ditampilkan meliputi:

- Suhu udara.
- Kelembapan udara.
- Curah hujan.
- Kecepatan angin.
- Kondisi cuaca saat ini.
- Prakiraan cuaca selama tiga hari.

Aplikasi juga menyediakan fitur pengambilan lokasi perangkat melalui GPS untuk menampilkan suhu berdasarkan koordinat pengguna.

### G. Saran Hari Ini Berbasis Aturan

Menyediakan saran awal berdasarkan data prakiraan cuaca selama tiga hari.

Analisis menggunakan parameter seperti:

- Akumulasi curah hujan.
- Rata-rata kelembapan udara.
- Jumlah hari dengan curah hujan minimal 1 mm.
- Kondisi cuaca panas dan kering.

Contoh aturan yang digunakan:

- Curah hujan lebih dari 50 mm selama tiga hari menjadi indikator kewaspadaan terhadap genangan.
- Kelembapan rata-rata lebih dari 85% dan hujan pada minimal dua hari menjadi indikator kondisi yang mendukung perkembangan penyakit jamur.
- Curah hujan kurang dari 2 mm dan suhu maksimum lebih dari 33°C menjadi indikator kondisi kering dan panas.

**Catatan:** Parameter tersebut merupakan aturan awal aplikasi dan belum divalidasi oleh penyuluh pertanian. Hasilnya bukan diagnosis penyakit tanaman maupun prediksi risiko pada lahan individual.

Analisis ini menggunakan pendekatan berbasis aturan (*rule-based*), bukan model machine learning.

### H. Konsultasi AI Pertanian

Mengintegrasikan OpenRouter untuk menyediakan konsultasi berbasis AI mengenai budidaya bawang merah.

Topik konsultasi meliputi:

- Persiapan lahan.
- Pemilihan benih.
- Penanaman.
- Pengairan dan pemupukan.
- Hama dan penyakit.
- Pemeliharaan tanaman.
- Panen.
- Informasi pendukung berdasarkan kondisi cuaca.

Jawaban AI merupakan informasi konsultatif dan bukan pengganti diagnosis langsung oleh ahli pertanian.

### I. Ekspor PDF

Menyediakan fitur ekspor atau cetak PDF melalui fasilitas cetak pada browser (`window.print()`).

Fitur ini membantu pengguna menyimpan hasil ringkasan atau kesimpulan dashboard dalam format PDF.

---

## 5. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| Blade | Template antarmuka |
| JavaScript | Interaksi dan pengolahan data frontend |
| Tailwind CSS | Styling antarmuka |
| Chart.js | Visualisasi grafik |
| Leaflet | Peta interaktif |
| OpenStreetMap | Data peta dasar |
| Lucide Icons | Ikon antarmuka |
| BPS API | Sumber statistik pertanian |
| Open-Meteo API | Sumber informasi cuaca |
| OpenRouter API | Integrasi konsultasi AI |
| Nominatim | Pencarian lokasi geografis |

## 6. Arsitektur Sistem

Secara umum, sistem BAWANGCERDAS AI terdiri dari tiga bagian:

**1. Frontend**
- Dashboard berbasis Blade.
- JavaScript untuk interaksi pengguna.
- Chart.js untuk visualisasi statistik.
- Leaflet untuk peta interaktif.

**2. Backend**
- Laravel sebagai framework utama.
- Controller untuk menangani permintaan aplikasi.
- Service untuk mengintegrasikan layanan eksternal.
- Cache untuk membantu mengurangi permintaan API berulang.

**3. Sumber Data dan Layanan Eksternal**
- BPS API untuk statistik pertanian.
- Open-Meteo untuk informasi cuaca.
- OpenRouter untuk konsultasi AI.
- OpenStreetMap dan Nominatim untuk informasi geografis.

Alur sistem:

`Pengguna → Dashboard Laravel → Controller/Service → API Eksternal → Pengolahan Data → Dashboard`

## 7. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP minimal 8.3.
- Composer.
- Node.js dan NPM.
- Git.
- Browser modern.
- Koneksi internet.

## 8. Cara Instalasi

### A. Clone Repository

```bash
git clone https://github.com/depipermata18/bawangcerdas.git
```

Masuk ke direktori proyek:

```bash
cd bawangcerdas
```

### B. Instalasi Dependensi Backend

```bash
composer install
```

### C. Konfigurasi Environment

Salin file konfigurasi:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### D. Instalasi Dependensi Frontend

```bash
npm install
```

Bangun aset frontend:

```bash
npm run build
```

### E. Konfigurasi API

Buka file `.env`, kemudian isi konfigurasi API yang diperlukan:

```env
APP_NAME=BAWANGCERDAS_AI
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

BPS_API_KEY=ISI_API_KEY_BPS
BPS_DOMAIN_ID=3518
BPS_ENDPOINT=https://webapi.bps.go.id/v1/api/

OPENROUTER_API_KEY=ISI_API_KEY_OPENROUTER
OPENROUTER_MODEL=nvidia/nemotron-3.5-lightning:free

NGANJUK_LATITUDE=-7.60
NGANJUK_LONGITUDE=111.90
```

Keterangan:

- `BPS_API_KEY`: API key untuk mengakses layanan data BPS.
- `BPS_DOMAIN_ID`: Identitas domain Kabupaten Nganjuk.
- `BPS_ENDPOINT`: Alamat endpoint API BPS.
- `OPENROUTER_API_KEY`: API key untuk layanan konsultasi AI.
- `OPENROUTER_MODEL`: Model AI yang digunakan.
- `NGANJUK_LATITUDE` dan `NGANJUK_LONGITUDE`: Koordinat referensi cuaca Kabupaten Nganjuk.

API Open-Meteo digunakan untuk informasi cuaca dan tidak memerlukan API key pada konfigurasi yang digunakan aplikasi.

**Penting:** Jangan membagikan API key atau mengunggah file `.env` ke repository publik.

### F. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```
### G. Pengelolaan API Key dan Konfigurasi Layanan

BAWANGCERDAS AI menggunakan mekanisme Environment Variables (`.env`) untuk menyimpan konfigurasi dan kredensial layanan eksternal.

API key tidak ditanamkan langsung pada kode frontend maupun repository GitHub publik untuk menjaga keamanan aplikasi.

**Daftar konfigurasi API:**

| Layanan | Environment Variable | Fungsi |
|---|---|---|
| BPS API | `BPS_API_KEY` | Mengakses statistik pertanian resmi |
| OpenRouter | `OPENROUTER_API_KEY` | Menghubungkan layanan konsultasi AI |
| Open-Meteo | Tidak memerlukan API key | Mengambil informasi cuaca |
| OpenStreetMap | Tidak memerlukan API key untuk tile standar | Menampilkan peta interaktif |
| Nominatim | Tidak menggunakan API key pada konfigurasi yang digunakan | Pencarian lokasi geografis |

**Lokasi konfigurasi:**

- Pengembangan lokal: file `.env`.
- Deployment online: Environment Variables pada dashboard hosting Rimbra.
- Template konfigurasi: `.env.example`.

**Transparansi integrasi:**

Untuk keperluan penilaian dan verifikasi, juri dapat memeriksa integrasi layanan melalui source code pada repository GitHub, khususnya bagian Service, Controller, dan konfigurasi API.

API key merupakan kredensial privat dan tidak dibagikan kepada publik. Pengujian integrasi dilakukan melalui aplikasi yang telah dikonfigurasi menggunakan kredensial layanan masing-masing.
---

## 9. Sumber Data

| Sumber | Data atau layanan |
|---|---|
| Badan Pusat Statistik (BPS) | Statistik luas panen dan produksi bawang merah |
| Open-Meteo | Cuaca saat ini dan prakiraan cuaca |
| OpenRouter | Layanan konsultasi AI |
| OpenStreetMap | Peta dasar |
| Nominatim | Pencarian lokasi geografis |

Data statistik dan cuaca diperoleh dari layanan eksternal. Ketersediaan informasi mengikuti respons dan periode data dari masing-masing penyedia.

## 10. Batasan Sistem

Beberapa batasan implementasi saat ini:

1. Data statistik bergantung pada ketersediaan layanan API BPS.
2. Informasi cuaca bergantung pada layanan Open-Meteo dan koneksi internet.
3. Konsultasi AI bergantung pada ketersediaan layanan OpenRouter dan konfigurasi API key.
4. Analisis saran cuaca menggunakan aturan awal dan belum divalidasi secara agronomis.
5. Analisis statistik tahunan bukan prediksi produksi masa depan.
6. Sistem belum melakukan diagnosis penyakit tanaman berbasis citra.
7. Sistem belum melakukan pelatihan model machine learning untuk memprediksi hasil panen.

## 11. Pengembangan Selanjutnya

Pengembangan BAWANGCERDAS AI dapat diarahkan pada:

- Integrasi data monitoring tanaman dari petani.
- Pencatatan kondisi lahan dan dokumentasi tanaman.
- Integrasi data sensor pertanian.
- Pengembangan model machine learning dengan dataset pertanian yang tervalidasi.
- Deteksi penyakit bawang merah berbasis citra.
- Pengembangan rekomendasi budidaya berdasarkan kondisi lahan.
- Pengembangan akses pengguna dan pengelolaan data petani.

Pengembangan tersebut merupakan rencana lanjutan dan bukan klaim fitur yang sudah tersedia pada versi saat ini.

## 12. Demo Aplikasi

**Video demonstrasi BAWANGCERDAS AI:**

https://youtu.be/laCeN3c38Y4

**Repository GitHub:**

https://github.com/depipermata18/bawangcerdas

## 13. Kompetisi

Proyek ini dikembangkan untuk mengikuti:

**IT Competition 2026 — Web Development**

Himpunan Mahasiswa Teknik Informatika (HIMATIF)  
Politeknik Negeri Indramayu

Tema: *Empowering Innovation Through Technology*

Subtema: Pertanian dan Ketahanan Pangan

## 14. Tim Pengembang

**Tim: Bismillah, Aamiin**

Dikembangkan sebagai inovasi teknologi digital untuk mendukung sektor pertanian bawang merah dan ketahanan pangan di Kabupaten Nganjuk, Jawa Timur.

---

**BAWANGCERDAS AI**  
*Teknologi untuk Pertanian Bawang Merah yang Lebih Cerdas dan Berkelanjutan.*