# BAWANGCERDAS AI

Inovasi teknologi berbasis data dan kecerdasan buatan untuk memberdayakan petani bawang merah Nganjuk menuju ketahanan pangan.

Karya cabang Web Development, IT Competition 2026 (HIMATIF Politeknik Negeri Indramayu).
Tema: *Empowering Innovation Through Technology*. Subtema: Pertanian dan Ketahanan Pangan.

## Fitur
- Ringkasan statistik bawang merah per tahun (data BPS Kabupaten Nganjuk)
- Grafik dan tabel luas panen, produksi, dan produktivitas per kecamatan
- Peta sebaran kecamatan (Leaflet dan OpenStreetMap)
- Analisis perubahan terhadap tahun sebelumnya
- Cuaca Nganjuk dan suhu lokasi pengguna (Open-Meteo)
- Saran Hari Ini berdasarkan prakiraan cuaca 3 hari
- Chat AI untuk konsultasi budidaya
- Ekspor PDF

## Teknologi
Laravel (Blade), JavaScript, Tailwind CSS, Chart.js, Leaflet, Lucide.

## Prasyarat
PHP, Composer, dan basis data sesuai pengaturan di `.env`.

## Instalasi
```bash
git clone https://github.com/USERNAME/bawangcerdas-ai.git
cd bawangcerdas-ai
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Isi pengaturan basis data dan kunci API layanan AI di `.env` sebelum menjalankan migrasi.
Buka http://127.0.0.1:8000.

## Keterbatasan
- Statistik BPS bersifat deskriptif, bukan prediksi atau diagnosis.
- Ambang Saran Hari Ini masih contoh dan belum divalidasi penyuluh.
- Jawaban AI dapat keliru dan perlu diperiksa.

## Tim "Bismillah,Aamiin" (Politeknik Negeri Jember)
- Devi Permatasari (E41240249), ketua
- Ahmad Sururi Nur Haqi (E41240695)
