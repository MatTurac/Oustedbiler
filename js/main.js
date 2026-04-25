// Ousted Biler - Static demo (GitHub Pages)
//
// Loads cars from data/cars.json and powers:
//   - featured cars on the front page
//   - filterable / sortable car list on biler.html
//   - car detail page bil.html?slug=<slug>
//   - Resurs Bank-style finance calculator on finansiering.html
//   - mobile nav, footer year, contact form demo

(() => {
    const fmtKr = (n) => {
        if (n === null || n === undefined || n === '') return '–';
        return new Intl.NumberFormat('da-DK', {
            style: 'currency', currency: 'DKK', maximumFractionDigits: 0
        }).format(Math.round(n));
    };

    const fmtKm = (n) => {
        if (n === null || n === undefined || n === '') return '–';
        return new Intl.NumberFormat('da-DK', { maximumFractionDigits: 0 }).format(n) + ' km';
    };

    const escape = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    let CARS_PROMISE = null;
    const loadCars = () => {
        if (!CARS_PROMISE) {
            CARS_PROMISE = fetch('data/cars.json', { cache: 'no-cache' })
                .then(r => r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)))
                .catch(err => {
                    console.error('Kunne ikke hente cars.json:', err);
                    return [];
                });
        }
        return CARS_PROMISE;
    };

    function carCardHTML(car) {
        const thumb = (car.thumbs && car.thumbs[0]) || (car.images && car.images[0]) || '';
        const detailUrl = 'bil.html?slug=' + encodeURIComponent(car.slug);
        const dateLabel = car.year
            ? car.year + (car.month ? '/' + String(car.month).padStart(2, '0') : '')
            : '–';
        const tag = car.tag
            ? `<span class="car__tag">${escape(car.tag)}</span>` : '';
        const img = thumb
            ? `<img src="${escape(thumb)}" alt="${escape(car.title || '')}" loading="lazy">`
            : '';
        return `
        <article class="car">
            <a class="car__media" href="${detailUrl}" aria-label="${escape(car.title || '')}">
                ${img}${tag}
            </a>
            <div class="car__body">
                <h3 class="car__title"><a href="${detailUrl}">${escape(car.title || '')}</a></h3>
                <div class="car__sub">${escape(car.variant || '')}</div>
                <div class="car__specs">
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4"/><path d="M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>${escape(dateLabel)}</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg>${escape(fmtKm(car.km))}</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 22V8l9-6 9 6v14"/><path d="M9 22v-8h6v8"/></svg>${escape(car.fuel || '–')}</span>
                    <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>${escape(car.gearbox || '–')}</span>
                </div>
                <div class="car__foot">
                    <div class="car__price">${escape(fmtKr(car.price))}</div>
                    <a href="${detailUrl}" class="btn btn--primary">Se bil</a>
                </div>
            </div>
        </article>`;
    }

    function applyFilters(cars, f) {
        const q = (f.q || '').toLowerCase().trim();
        return cars.filter(c => {
            if (q) {
                const hay = ((c.brand || '') + ' ' + (c.model || '') + ' ' + (c.variant || '')).toLowerCase();
                if (!hay.includes(q)) return false;
            }
            if (f.brand   && (c.brand   || '').toLowerCase() !== f.brand.toLowerCase())   return false;
            if (f.fuel    && (c.fuel    || '').toLowerCase() !== f.fuel.toLowerCase())    return false;
            if (f.gearbox && (c.gearbox || '').toLowerCase() !== f.gearbox.toLowerCase()) return false;
            if (f.category && !(c.category || []).includes(f.category)) return false;
            if (f.year_min  && (+c.year  || 0) < +f.year_min)  return false;
            if (f.year_max  && (+c.year  || 0) > +f.year_max)  return false;
            if (f.price_min && (+c.price || 0) < +f.price_min) return false;
            if (f.price_max && (+c.price || 0) > +f.price_max) return false;
            if (f.km_max    && (+c.km    || 0) > +f.km_max)    return false;
            return true;
        });
    }

    function sortCars(cars, sort) {
        const out = cars.slice();
        const cmp = (a, b) => a - b;
        switch (sort) {
            case 'oldest':     out.sort((a, b) => cmp(+a.year || 0,  +b.year || 0)); break;
            case 'price_asc':  out.sort((a, b) => cmp(+a.price || 0, +b.price || 0)); break;
            case 'price_desc': out.sort((a, b) => cmp(+b.price || 0, +a.price || 0)); break;
            case 'km_asc':     out.sort((a, b) => cmp(+a.km || 0,    +b.km || 0)); break;
            case 'km_desc':    out.sort((a, b) => cmp(+b.km || 0,    +a.km || 0)); break;
            default:           out.sort((a, b) => cmp(+b.year || 0,  +a.year || 0)); break;
        }
        return out;
    }

    function readFiltersFromForm(form) {
        const data = new FormData(form);
        const f = {};
        for (const [k, v] of data.entries()) f[k] = v;
        return f;
    }

    function syncFiltersToUrl(f) {
        const params = new URLSearchParams();
        Object.entries(f).forEach(([k, v]) => { if (v) params.set(k, v); });
        const qs = params.toString();
        history.replaceState(null, '', qs ? '?' + qs : location.pathname);
    }

    function fillSelect(sel, values) {
        const current = sel.value;
        // Keep the first <option> (the "All" option), append the rest.
        const first = sel.firstElementChild;
        sel.innerHTML = '';
        if (first) sel.appendChild(first);
        values.forEach(v => {
            const opt = document.createElement('option');
            opt.value = v;
            opt.textContent = v;
            sel.appendChild(opt);
        });
        sel.value = current;
    }

    function distinct(cars, field) {
        const set = new Set();
        cars.forEach(c => { if (c[field]) set.add(String(c[field]).trim()); });
        return [...set].sort((a, b) => a.localeCompare(b, 'da'));
    }

    // ---------- Listing page (biler.html) ------------------------------------
    function bootListing() {
        const form = document.getElementById('filters-form');
        const grid = document.getElementById('cars-grid');
        const count = document.getElementById('filters-count');
        const reset = document.getElementById('filters-reset');
        if (!form || !grid) return;

        loadCars().then(allCars => {
            // Populate dynamic filter options.
            fillSelect(form.querySelector('select[name="brand"]'),   distinct(allCars, 'brand'));
            fillSelect(form.querySelector('select[name="fuel"]'),    distinct(allCars, 'fuel'));
            fillSelect(form.querySelector('select[name="gearbox"]'), distinct(allCars, 'gearbox'));

            // Restore filters from query string on first load.
            const qs = new URLSearchParams(location.search);
            qs.forEach((v, k) => {
                const el = form.elements.namedItem(k);
                if (el) el.value = v;
            });

            const render = () => {
                const f = readFiltersFromForm(form);
                syncFiltersToUrl(f);
                const filtered = sortCars(applyFilters(allCars, f), f.sort);
                count.textContent = filtered.length + ' af ' + allCars.length + ' biler';
                if (!filtered.length) {
                    grid.innerHTML = `
                        <div class="empty-state" style="grid-column:1/-1">
                            <h3>Ingen biler matcher dine filtre</h3>
                            <p>Prøv at fjerne et eller flere kriterier — eller <a href="kontakt.html">skriv til os</a>, så finder vi den rigtige.</p>
                        </div>`;
                    return;
                }
                grid.innerHTML = filtered.map(carCardHTML).join('');
            };

            form.addEventListener('input',  render);
            form.addEventListener('change', render);
            reset && reset.addEventListener('click', () => { form.reset(); render(); });
            render();
        });
    }

    // ---------- Front page featured cars (index.html) ------------------------
    function bootFeatured() {
        const target = document.getElementById('featured-cars');
        if (!target) return;
        loadCars().then(cars => {
            const top = sortCars(cars, 'newest').slice(0, 3);
            if (!top.length) {
                target.innerHTML = '<p style="grid-column:1/-1;text-align:center;color:var(--color-muted)">Ingen biler tilgængelige.</p>';
                return;
            }
            target.innerHTML = top.map(carCardHTML).join('');
        });
    }

    // ---------- Detail page (bil.html?slug=…) --------------------------------
    function bootDetail() {
        const root = document.getElementById('detail-root');
        if (!root) return;
        const slug = new URLSearchParams(location.search).get('slug');
        const titleEl = document.getElementById('detail-title');
        const variantEl = document.getElementById('detail-variant');
        const crumbEl = document.getElementById('crumb-title');

        loadCars().then(cars => {
            const car = slug ? cars.find(c => c.slug === slug) : null;
            if (!car) {
                document.title = 'Bilen blev ikke fundet — Ousted Biler';
                titleEl.textContent = 'Bilen blev ikke fundet';
                variantEl.textContent = 'Den bil du leder efter er muligvis solgt eller fjernet.';
                crumbEl.textContent = 'Ikke fundet';
                root.innerHTML = `
                    <div style="text-align:center">
                        <a href="biler.html" class="btn btn--primary btn--lg">Se alle biler</a>
                    </div>`;
                return;
            }

            const title = (car.title || '') + (car.variant ? ' ' + car.variant : '');
            document.title = title + ' — Ousted Biler';
            titleEl.textContent = car.title || '';
            variantEl.textContent = car.variant || '';
            crumbEl.textContent = car.title || '';

            const images = car.images || [];
            const thumbs = car.thumbs || images;
            const main = images[0] || '';

            const specs = [
                ['Mærke',        car.brand],
                ['Model',        car.model],
                ['Variant',      car.variant],
                ['Årgang',       car.year ? car.year + (car.month ? ' / ' + String(car.month).padStart(2,'0') : '') : null],
                ['Kilometerstand', car.km ? fmtKm(car.km) : null],
                ['Brændstof',    car.fuel],
                ['Gearkasse',    car.gearbox],
                ['Hestekræfter', car.power_hk ? car.power_hk + ' HK' : null],
                ['Karosseri',    car.body],
                ['Døre',         car.doors],
                ['Farve',        car.color],
            ].filter(([, v]) => v !== null && v !== undefined && v !== '');

            root.innerHTML = `
                <div class="cardetail">
                    <div class="cardetail__gallery">
                        ${main ? `
                        <div class="gallery">
                            <div class="gallery__main">
                                <img id="gallery-main-img" src="${escape(main)}" alt="${escape(title)}">
                                ${car.tag ? `<span class="car__tag">${escape(car.tag)}</span>` : ''}
                            </div>
                            ${images.length > 1 ? `
                            <div class="gallery__thumbs">
                                ${images.map((img, i) => `
                                    <button type="button" class="gallery__thumb${i === 0 ? ' is-active' : ''}" data-full="${escape(img)}">
                                        <img src="${escape(thumbs[i] || img)}" alt="Billede ${i + 1}" loading="lazy">
                                    </button>`).join('')}
                            </div>` : ''}
                        </div>` : `
                        <div class="gallery__main gallery__main--placeholder"><span>Billeder følger</span></div>`}
                    </div>
                    <aside class="cardetail__side">
                        <div class="cardetail__price">${escape(fmtKr(car.price))}</div>
                        <table class="cardetail__specs"><tbody>
                            ${specs.map(([k, v]) => `<tr><th>${escape(k)}</th><td>${escape(v)}</td></tr>`).join('')}
                        </tbody></table>
                        <div class="cardetail__cta">
                            <a href="tel:+4560134109" class="btn btn--accent btn--lg">Ring 60 13 41 09</a>
                            <a href="kontakt.html?bil=${encodeURIComponent(title)}" class="btn btn--primary btn--lg">Forhør om denne bil</a>
                            <a href="finansiering.html#beregner" class="btn btn--ghost">Beregn finansiering</a>
                        </div>
                        <p class="cardetail__location">📍 Hvalsø — kig forbi efter aftale.</p>
                    </aside>
                </div>
                ${car.description ? `
                <div class="cardetail__description">
                    <h2>Beskrivelse</h2>
                    <p>${escape(car.description).replace(/\n/g, '<br>')}</p>
                </div>` : ''}
                <p style="text-align:center;margin-top:3rem">
                    <a href="biler.html" class="btn btn--ghost">← Tilbage til alle biler</a>
                </p>`;

            // Wire up the gallery thumb-clicks.
            const mainImg = document.getElementById('gallery-main-img');
            root.querySelectorAll('.gallery__thumb').forEach(t => {
                t.addEventListener('click', () => {
                    const url = t.getAttribute('data-full');
                    if (!url) return;
                    mainImg.setAttribute('src', url);
                    root.querySelectorAll('.gallery__thumb').forEach(x => x.classList.remove('is-active'));
                    t.classList.add('is-active');
                });
            });
        });
    }

    // ---------- Resurs Bank-style finance calculator -------------------------
    function bootFinance() {
        const priceInput = document.getElementById('calc-price');
        if (!priceInput) return;
        const downInput  = document.getElementById('calc-down');
        const termInput  = document.getElementById('calc-term');
        const rateInput  = document.getElementById('calc-rate');
        const priceLabel = document.getElementById('calc-price-val');
        const downLabel  = document.getElementById('calc-down-val');
        const termLabel  = document.getElementById('calc-term-val');
        const rateLabel  = document.getElementById('calc-rate-val');
        const result     = document.getElementById('calc-result');
        const aopEl      = document.getElementById('calc-aop');
        const credEl     = document.getElementById('calc-total-credit');
        const totalEl    = document.getElementById('calc-total-pay');
        const applyLink  = document.getElementById('calc-apply');

        const FEE = 1495;

        const recalc = () => {
            const price  = parseFloat(priceInput.value);
            const down   = parseFloat(downInput.value);
            const months = parseInt(termInput.value, 10);
            const rate   = parseFloat(rateInput.value);
            const principal = Math.max(price - down, 0);
            const totalCredit = principal > 0 ? principal + FEE : 0;
            const monthlyRate = (rate / 100) / 12;
            let payment = 0;
            if (totalCredit === 0) {
                payment = 0;
            } else if (monthlyRate === 0) {
                payment = totalCredit / months;
            } else {
                payment = totalCredit *
                    (monthlyRate * Math.pow(1 + monthlyRate, months)) /
                    (Math.pow(1 + monthlyRate, months) - 1);
            }
            const totalPay = payment * months;
            let aop = 0;
            if (principal > 0 && months > 0) {
                aop = (Math.pow(totalPay / principal, 12 / months) - 1) * 100;
            }
            priceLabel.textContent = fmtKr(price);
            downLabel.textContent  = fmtKr(down);
            termLabel.textContent  = months + ' mdr.';
            rateLabel.textContent  = rate.toFixed(2).replace('.', ',') + ' %';
            result.textContent     = principal > 0 ? fmtKr(payment) + ' / md.' : '—';
            if (aopEl)   aopEl.textContent   = principal > 0 ? aop.toFixed(1).replace('.', ',') + ' %' : '—';
            if (credEl)  credEl.textContent  = fmtKr(totalCredit);
            if (totalEl) totalEl.textContent = fmtKr(totalPay);
            if (applyLink) {
                const u = new URL('https://www.resursbank.dk/lan-penge/billan/ansog');
                if (principal > 0) {
                    u.searchParams.set('amount', String(Math.round(principal)));
                    u.searchParams.set('months', String(months));
                }
                applyLink.href = u.toString();
            }
        };

        [priceInput, downInput, termInput, rateInput].forEach(el => {
            if (el) el.addEventListener('input', recalc);
        });
        recalc();
    }

    // ---------- Mobile nav, footer year, contact form ------------------------
    function bootChrome() {
        const toggle = document.querySelector('.nav__toggle');
        const nav = document.querySelector('.nav');
        if (toggle && nav) {
            toggle.addEventListener('click', () => {
                nav.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', nav.classList.contains('is-open') ? 'true' : 'false');
            });
        }

        const yr = document.getElementById('year');
        if (yr) yr.textContent = new Date().getFullYear();

        const form = document.getElementById('contact-form');
        if (form) {
            // Pre-fill the message when arriving from a car detail page.
            const bil = new URLSearchParams(location.search).get('bil');
            if (bil) {
                const msg = form.querySelector('textarea[name="message"]');
                if (msg && !msg.value) {
                    msg.value = 'Hej, jeg er interesseret i: ' + bil + '.\n\n';
                }
                const topic = form.querySelector('select[name="topic"]');
                if (topic) topic.value = 'En specifik bil';
            }
            form.addEventListener('submit', e => {
                e.preventDefault();
                const notice = form.querySelector('.form__notice');
                if (notice) notice.classList.add('is-visible');
                form.reset();
                setTimeout(() => notice && notice.classList.remove('is-visible'), 6000);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        bootChrome();
        bootFinance();
        bootFeatured();
        bootListing();
        bootDetail();
    });
})();
