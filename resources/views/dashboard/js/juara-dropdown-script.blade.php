<script id="juara-dropdown-script">
        (() => {
            function dropdown(select) {
                if (!select) return null;
                const box = document.createElement('div'), btn = document.createElement('button'), list = document.createElement('div');
                box.className = 'jd';
                btn.type = 'button';
                btn.className = 'jd-btn';
                list.className = 'jd-list';
                list.hidden = true;
                btn.setAttribute('aria-haspopup', 'listbox');
                list.setAttribute('role', 'listbox');
                select.parentNode.insertBefore(box, select);
                box.append(select, btn, list);
                select.tabIndex = -1;
                const toggle = open => {
                    list.hidden = !open;
                    box.classList.toggle('open', open);
                    btn.setAttribute('aria-expanded', String(open));
                };
                const sync = () => {
                    btn.textContent = select.options[select.selectedIndex].text;
                    [...list.children].forEach((el, i) => el.setAttribute('aria-selected', String(i === select.selectedIndex)));
                };
                [...select.options].forEach((option, i) => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'jd-opt';
                    item.setAttribute('role', 'option');
                    item.textContent = option.text;
                    item.addEventListener('click', () => {
                        select.selectedIndex = i;
                        sync();
                        toggle(false);
                        btn.focus();
                        select.dispatchEvent(new Event('change', {
                            bubbles: true
                        }));
                    });
                    list.appendChild(item);
                });
                btn.addEventListener('click', () => toggle(list.hidden));
                box.addEventListener('keydown', e => {
                    if (e.key === 'Escape') {
                        toggle(false);
                        btn.focus();
                        return;
                    }
                    if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
                    e.preventDefault();
                    toggle(true);
                    const items = [...list.children], at = items.indexOf(document.activeElement), step = e.key === 'ArrowDown' ? 1 : -1;
                    items[at < 0 ? select.selectedIndex : (at + step + items.length) % items.length].focus();
                });
                document.addEventListener('click', e => {
                    if (!box.contains(e.target)) toggle(false);
                });
                select.addEventListener('change', sync);
                sync();
                return sync;
            }

            dropdown(document.getElementById('topBpsYear'));

            const menu = document.getElementById('lokasiMenu'), toggle = document.getElementById('lokasiToggle'), panel = document.getElementById('lokasiPanel');
            const show = open => {
                panel.hidden = !open;
                toggle.setAttribute('aria-expanded', String(open));
            };
            toggle.addEventListener('click', () => show(panel.hidden));
            document.addEventListener('click', e => {
                if (!menu.contains(e.target)) show(false);
            });
            panel.addEventListener('click', e => {
                if (e.target.closest('[data-map-district]')) show(false);
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') show(false);
            });

            // semua kecamatan memakai Google Maps (tanpa API key)
            window.focusNganjukDistrict = name => {
                const peta = document.getElementById('nganjukMap'), info = document.getElementById('mapLocationInfo');
                const q = encodeURIComponent(`Kantor Kecamatan ${name}, Kabupaten Nganjuk, Jawa Timur`);
                let frame = document.getElementById('gmapFrame');
                if (!frame) {
                    frame = document.createElement('iframe');
                    frame.id = 'gmapFrame';
                    frame.loading = 'lazy';
                    frame.style.cssText = 'display:block;width:100%;height:390px;border:0';
                    peta.after(frame);
                    peta.style.display = 'none';
                }
                frame.title = `Peta Kecamatan ${name}`;
                frame.src = `https://maps.google.com/maps?q=${q}&z=15&hl=id&output=embed`;
                document.querySelectorAll('[data-map-district]').forEach(el => el.classList.toggle('is-map-active', el.dataset.mapDistrict.toLowerCase() === name.toLowerCase()));
                const link = document.createElement('a');
                link.href = `https://www.google.com/maps/search/?api=1&query=${q}`;
                link.target = '_blank';
                link.rel = 'noopener';
                link.textContent = 'Buka di Google Maps';
                link.style.cssText = 'font-weight:700;text-decoration:underline';
                info.replaceChildren(`Kecamatan ${name} (pencarian kantor kecamatan). `, link);
                frame.scrollIntoView({
                    behavior: 'smooth', block: 'center'
                });
            };
        })();
    </script>