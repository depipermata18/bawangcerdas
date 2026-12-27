<script id="sidebar-scrollspy-mobile">
        (() => {
            const sidebar=document.getElementById('sidebar');
            const overlay=document.getElementById('overlay');
            const menu=document.getElementById('menuButton');
            const links=[...document.querySelectorAll('#navigation .nav-item')];
            const targets=links.map(link=>document.querySelector(link.getAttribute('href'))).filter(Boolean);
            if(!sidebar||!links.length||!targets.length)return;
            const setActive=(id)=>{
                let activeLink=null;
                links.forEach(link=>{
                    const active=link.getAttribute('href')==='#'+id;
                    link.classList.toggle('active',active);
                    if(active)activeLink=link;
                });
                if(activeLink && window.innerWidth>=1024){
                    const nav=activeLink.closest('#navigation');
                    if(nav){
                        const navRect=nav.getBoundingClientRect(), linkRect=activeLink.getBoundingClientRect();
                        if(linkRect.top<navRect.top || linkRect.bottom>navRect.bottom)activeLink.scrollIntoView({
                            block:'nearest',behavior:'smooth'
                        });
                    }
                }
            };
            const close=()=>{
                sidebar.classList.remove('open');
                overlay?.classList.remove('show');
                overlay?.classList.add('hidden');
                menu?.setAttribute('aria-expanded','false');
            };
            overlay?.addEventListener('click',close);
            links.forEach(link=>link.addEventListener('click',()=>{
                const id=link.getAttribute('href').slice(1);
                setActive(id);
                if(window.innerWidth<1024)close();
            }));
            // Scroll spy: nav mengikuti section yang paling dominan terlihat di layar.
            if('IntersectionObserver' in window){
                const ratios=new Map();
                const observer=new IntersectionObserver(entries=>{
                    entries.forEach(entry=>ratios.set(entry.target.id,entry.isIntersecting?entry.intersectionRatio:0));
                    let best=null,bestScore=0;
                    targets.forEach(target=>{
                        const score=ratios.get(target.id)||0;
                        if(score>bestScore){
                            best=target;
                            bestScore=score;
                        }
                    });
                    if(best)setActive(best.id);
                    },{
                        root:null,rootMargin:'-18% 0px -58% 0px',threshold:[0,.08,.2,.35,.5,.7]
                });
                targets.forEach(target=>observer.observe(target));
            }else{
                const update=()=>{
                    let current=targets[0];
                    targets.forEach(target=>{
                        if(target.getBoundingClientRect().top<window.innerHeight*.42)current=target
                    });
                    if(current)setActive(current.id);
                };
                window.addEventListener('scroll',update,{
                    passive:true
                });
            }
            window.addEventListener('resize',()=>{
                if(window.innerWidth>=1024)close()
            });
            // Close drawer on Escape and keep the menu button accessible.
            document.addEventListener('keydown',event=>{
                if(event.key==='Escape')close()
            });
            menu?.setAttribute('aria-controls','sidebar');
            menu?.setAttribute('aria-expanded','false');
        })();
    </script>