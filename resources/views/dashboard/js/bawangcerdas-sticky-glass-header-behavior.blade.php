<script id="bawangcerdas-sticky-glass-header-behavior">
        (() => {
            const sidebar=document.getElementById('sidebar');
            const brand=sidebar?.firstElementChild;
            const menu=document.getElementById('menuButton');
            if(!sidebar||!brand||!menu)return;
            // Keep hamburger as a direct grid item immediately before the brand on mobile.
            if(menu.parentElement!==sidebar || menu.nextElementSibling!==brand) brand.insertAdjacentElement('beforebegin',menu);
            const close=()=>{
                sidebar.classList.remove('open');
                menu.setAttribute('aria-expanded','false');
                menu.setAttribute('aria-label','Buka navigasi');
            };
            // Reuse the existing sidebar click handler; do not register a second toggle.
            sidebar.querySelectorAll('#navigation a').forEach(a=>a.addEventListener('click',close));
            window.addEventListener('resize',()=>{
                if(window.innerWidth>1023)close()
                },{
                    passive:true
            });
        })();
    </script>