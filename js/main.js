// Mobile nav, gallery, filter-bar and Resurs Bank-style finance calculator.
document.addEventListener('DOMContentLoaded', () => {
    // ---- Mobile nav toggle --------------------------------------------------
    const toggle = document.querySelector('.nav__toggle');
    const nav = document.querySelector('.nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('is-open');
            const expanded = nav.classList.contains('is-open');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // Set the year in footers that have <span id="year">.
    const yr = document.getElementById('year');
    if (yr) yr.textContent = new Date().getFullYear();

    // ---- Filters: auto-submit on change for the dropdowns -------------------
    const filterForm = document.getElementById('filters-form');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', () => filterForm.submit());
        });
    }

    // ---- Car detail gallery -------------------------------------------------
    const mainImg = document.getElementById('gallery-main-img');
    const thumbs = document.querySelectorAll('.gallery__thumb');
    if (mainImg && thumbs.length) {
        thumbs.forEach(t => {
            t.addEventListener('click', () => {
                const url = t.getAttribute('data-full');
                if (!url) return;
                mainImg.setAttribute('src', url);
                thumbs.forEach(x => x.classList.remove('is-active'));
                t.classList.add('is-active');
            });
        });
    }

    // ---- Finance calculator (Resurs Bank-style) -----------------------------
    const priceInput = document.getElementById('calc-price');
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

    const RESURS_FEE = 1495; // typical stiftelsesomkostninger

    function fmtKr(n) {
        return new Intl.NumberFormat('da-DK', {
            style: 'currency', currency: 'DKK', maximumFractionDigits: 0
        }).format(Math.round(n));
    }

    function recalc() {
        if (!priceInput) return;
        const price   = parseFloat(priceInput.value);
        const down    = parseFloat(downInput.value);
        const months  = parseInt(termInput.value, 10);
        const rate    = parseFloat(rateInput.value);

        let principal = Math.max(price - down, 0);
        // The setup fee is financed into the loan (typical for Resurs Bank).
        const totalCredit = principal > 0 ? principal + RESURS_FEE : 0;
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
        // Approximate ÅOP — interest cost relative to original principal,
        // converted to annual percentage including the fee.
        let aop = 0;
        if (principal > 0 && months > 0) {
            const r = Math.pow(totalPay / principal, 12 / months) - 1;
            aop = r * 100;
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
            // Pre-fill Resurs Bank's apply URL with the principal so they
            // start the application with the right amount.
            const u = new URL('https://www.resursbank.dk/lan-penge/billan/ansog');
            if (principal > 0) {
                u.searchParams.set('amount', String(Math.round(principal)));
                u.searchParams.set('months', String(months));
            }
            applyLink.href = u.toString();
        }
    }

    [priceInput, downInput, termInput, rateInput].forEach(el => {
        if (el) el.addEventListener('input', recalc);
    });
    if (priceInput) recalc();

    // ---- Contact form (demo — no backend) -----------------------------------
    const form = document.getElementById('contact-form');
    if (form) {
        // Pre-fill subject if "?bil=…" is in the URL (used from car detail page).
        const url = new URL(window.location.href);
        const bil = url.searchParams.get('bil');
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
});
