<!-- EKSPOR PDF: KESIMPULAN HARI INI -->
<dialog id="kesimpulanDialog" aria-labelledby="kesimpulanJudul">
    <h2 id="kesimpulanJudul">Kesimpulan Hari Ini</h2>
    <p class="kd-sub">Apa yang perlu dilakukan petani hari ini?</p>
    <p id="kesimpulanSumber" class="kd-sumber" role="status"></p>
    <div id="kesimpulanIsi" class="kd-isi"></div>
    <p class="kd-tanya">Unduh kesimpulan ini sebagai PDF?</p>
    <div class="kd-tombol">
        <button type="button" id="kesimpulanBatal">Batal</button>
        <button type="button" id="kesimpulanUlang" hidden>Coba lagi</button>
        <button type="button" id="kesimpulanUnduh" disabled>Ya, unduh PDF</button>
    </div>
</dialog>

<div id="laporanKesimpulan">
    <img src="{{ asset('images/logo-bawangcerdas.png') }}" alt="" style="height:48pt;margin-bottom:8pt">
    <h1>Kesimpulan Hari Ini — BAWANGCERDAS AI</h1>
    <p id="laporanTanggal"></p>
    <h2>Yang perlu dilakukan petani hari ini</h2>
    <p id="laporanSumber"></p>
    <div id="laporanIsi"></div>
    <h2>Dasar data: prakiraan cuaca Open-Meteo</h2>
    <p id="laporanCuaca"></p>
    <p class="laporan-catatan">
        Ini saran umum untuk wilayah Kabupaten Nganjuk, bukan diagnosis penyakit atau kondisi lahan tertentu.
        Jawaban AI bisa keliru. Periksa lahan dan konsultasikan dengan penyuluh sebelum bertindak.
    </p>
</div>

<style>
    #kesimpulanDialog {
        margin: auto;
        width: min(560px, calc(100vw - 32px));
        max-height: 85vh;
        overflow-y: auto;
        border: 0;
        border-radius: 20px;
        padding: 24px;
        color: #25352D;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
    }
    #kesimpulanDialog::backdrop { background: rgba(0, 0, 0, .55); }
    #kesimpulanDialog h2 { font-size: 20px; font-weight: 800; color: #173F32; }
    .kd-sub { font-size: 13px; color: #5d6b63; }
    .kd-sumber { margin-top: 14px; font-size: 11px; font-weight: 700; color: #397653; }
    .kd-isi {
        margin-top: 8px;
        padding: 14px;
        border-radius: 14px;
        background: #F7F6EF;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-wrap;
    }
    .kd-tanya { margin-top: 16px; font-size: 13px; font-weight: 700; }
    .kd-tombol { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; margin-top: 12px; }
    .kd-tombol button {
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #173F32;
    }
    #kesimpulanUnduh { background: #173F32; color: #fff; }
    #kesimpulanUnduh:disabled { opacity: .45; cursor: not-allowed; }

    #laporanKesimpulan { display: none; }

    @media print {
        body.print-kesimpulan > *:not(#laporanKesimpulan) { display: none !important; }
        body.print-kesimpulan > #laporanKesimpulan { display: block !important; color: #17251d; }
        #laporanKesimpulan h1 { font-size: 18pt; font-weight: 800; margin-bottom: 4pt; }
        #laporanKesimpulan h2 { font-size: 12pt; font-weight: 800; margin: 16pt 0 6pt; }
        #laporanIsi { white-space: pre-wrap; font-size: 11pt; line-height: 1.6; }
        #laporanSumber { font-size: 9pt; font-style: italic; margin-bottom: 6pt; }
        #laporanKesimpulan .laporan-catatan {
            margin-top: 18pt;
            padding-top: 8pt;
            border-top: 1px solid #ccc;
            font-size: 9pt;
        }
    }
</style>

<script>
    (() => {
        const el = id => document.getElementById(id);
        const tombolEkspor = el('exportReportButton');
        const dialog = el('kesimpulanDialog');
        const laporan = el('laporanKesimpulan');
        if (!tombolEkspor || !dialog) return;

        // Laporan harus anak langsung <body> supaya hanya bagian ini yang dicetak.
        document.body.appendChild(laporan);

        let nomor = 0;

        const tunggu = ms => new Promise(selesai => setTimeout(selesai, ms));

        // Ambil hasil kartu "Saran Hari Ini" (tunggu maksimal 10 detik).
        async function ambilCuaca() {
            for (let i = 0; i < 20; i++) {
                const butir = [...document.querySelectorAll('#saranDaftar li')];
                if (butir.length) {
                    return {
                        ringkas: el('saranRingkas').textContent.trim(),
                        saran: butir.map(li => {
                            const judul = li.querySelector('strong').textContent;
                            return `• ${judul}: ${li.textContent.slice(judul.length)}`;
                        })
                    };
                }
                await tunggu(500);
            }
            return null;
        }

        async function tanyaAi(cuaca) {
            const pesan = 'Kamu penasihat petani bawang merah di Nganjuk. '
                + `Prakiraan cuaca ${cuaca.ringkas} `
                + `Pengingat sistem: ${cuaca.saran.join(' ')} `
                + 'Buat kesimpulan: apa yang harus dilakukan petani HARI INI. '
                + 'Jawab dalam bahasa Indonesia sederhana, maksimal 4 langkah bernomor, tanpa markdown. '
                + 'Jangan mendiagnosis penyakit, jangan menyebut dosis pestisida, dan jangan mengarang data.';

            const batas = new AbortController();
            const timer = setTimeout(() => batas.abort(), 30000);
            try {
                const res = await fetch("{{ route('chat-ai.send') }}", {
                    method: 'POST',
                    signal: batas.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: pesan })
                });
                const data = await res.json();
                if (!res.ok || !data.success || !String(data.reply ?? '').trim()) {
                    throw new Error(data.message || `AI gagal (${res.status})`);
                }
                return String(data.reply).replace(/\*\*|^#+\s*/gm, '').trim();
            } finally {
                clearTimeout(timer);
            }
        }

        async function susun() {
            const saya = ++nomor;
            el('kesimpulanUnduh').disabled = true;
            el('kesimpulanUlang').hidden = true;
            el('kesimpulanSumber').textContent = 'Sedang disusun...';
            el('kesimpulanIsi').textContent = 'Mohon tunggu, AI sedang membaca prakiraan cuaca.';

            const cuaca = await ambilCuaca();
            if (saya !== nomor) return;

            if (!cuaca) {
                el('kesimpulanSumber').textContent = 'Belum tersedia';
                el('kesimpulanIsi').textContent = 'Prakiraan cuaca belum bisa diambil. Muat ulang halaman, lalu coba lagi.';
                el('kesimpulanUlang').hidden = false;
                return;
            }

            let isi, sumber;
            try {
                isi = await tanyaAi(cuaca);
                sumber = 'Disusun oleh AI dari prakiraan cuaca 3 hari';
            } catch (error) {
                console.error(error);
                isi = cuaca.saran.join('\n');
                sumber = 'AI sedang tidak bisa dihubungi. Ini saran otomatis berbasis aturan, bukan dari AI.';
                if (saya === nomor) el('kesimpulanUlang').hidden = false;
            }
            if (saya !== nomor) return;

            el('kesimpulanSumber').textContent = el('laporanSumber').textContent = sumber;
            el('kesimpulanIsi').textContent = el('laporanIsi').textContent = isi;
            el('laporanCuaca').textContent = cuaca.ringkas;
            el('kesimpulanUnduh').disabled = false;
        }

        tombolEkspor.addEventListener('click', () => {
            dialog.showModal();
            susun();
        });

        el('kesimpulanUlang').addEventListener('click', susun);
        el('kesimpulanBatal').addEventListener('click', () => dialog.close());
        dialog.addEventListener('close', () => { nomor++; });

        el('kesimpulanUnduh').addEventListener('click', () => {
            el('laporanTanggal').textContent = 'Tanggal: ' + new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'long', timeStyle: 'short', timeZone: 'Asia/Jakarta'
            }).format(new Date()) + ' WIB';
            dialog.close();
            document.body.classList.add('print-kesimpulan');
            window.print();
        });

        window.addEventListener('afterprint', () => document.body.classList.remove('print-kesimpulan'));
    })();
</script>
