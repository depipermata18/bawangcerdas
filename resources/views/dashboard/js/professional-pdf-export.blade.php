<script id="professional-pdf-export">
        (() => {
            const button=document.getElementById('exportReportButton');
            const content=document.querySelector('main > div');
            if(!button||!content)return;
            let heading=content.querySelector('.print-report-heading');
            if(!heading){
                heading=document.createElement('div');
                heading.className='print-report-heading';
                heading.innerHTML='<h1>Laporan Dashboard BAWANGCERDAS AI</h1><p>Smart Farming • Kabupaten Nganjuk, Jawa Timur</p><p class="print-report-date"></p>';
                content.insertBefore(heading,content.firstElementChild);
            }
            let footer=content.querySelector('.print-report-footer');
            if(!footer){
                footer=document.createElement('div');
                footer.className='print-report-footer';
                footer.textContent='BAWANGCERDAS AI — Laporan informasi pertanian Kabupaten Nganjuk. Dicetak melalui dashboard.';
                content.appendChild(footer);
            }
            const updateDate=()=>{
                const date=heading.querySelector('.print-report-date');
                if(date)date.textContent='Tanggal cetak: '+new Intl.DateTimeFormat('id-ID',{
                    dateStyle:'long',timeStyle:'short'
                }).format(new Date());
            };
            window.addEventListener('beforeprint',updateDate);
        })();
    </script>