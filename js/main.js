// Mobile nav
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav__toggle');
    const nav = document.querySelector('.nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('is-open');
            const expanded = nav.classList.contains('is-open');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // Filter cars on listing page
    const filterButtons = document.querySelectorAll('[data-filter]');
    const cars = document.querySelectorAll('[data-category]');
    if (filterButtons.length && cars.length) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                const f = btn.getAttribute('data-filter');
                cars.forEach(car => {
                    const cats = car.getAttribute('data-category').split(' ');
                    car.style.display = (f === 'alle' || cats.includes(f)) ? '' : 'none';
                });
            });
        });
    }

    // Finance calculator
    const priceInput = document.getElementById('calc-price');
    const downInput = document.getElementById('calc-down');
    const termInput = document.getElementById('calc-term');
    const rateInput = document.getElementById('calc-rate');
    const priceLabel = document.getElementById('calc-price-val');
    const downLabel = document.getElementById('calc-down-val');
    const termLabel = document.getElementById('calc-term-val');
    const rateLabel = document.getElementById('calc-rate-val');
    const result = document.getElementById('calc-result');

    function fmtKr(n) {
        return new Intl.NumberFormat('da-DK', { style: 'currency', currency: 'DKK', maximumFractionDigits: 0 }).format(n);
    }

    function recalc() {
        if (!priceInput) return;
        const price = parseFloat(priceInput.value);
        const down = parseFloat(downInput.value);
        const months = parseInt(termInput.value, 10);
        const rate = parseFloat(rateInput.value);
        const principal = Math.max(price - down, 0);
        const monthlyRate = (rate / 100) / 12;
        let payment = 0;
        if (principal === 0) {
            payment = 0;
        } else if (monthlyRate === 0) {
            payment = principal / months;
        } else {
            payment = principal * (monthlyRate * Math.pow(1 + monthlyRate, months)) /
                      (Math.pow(1 + monthlyRate, months) - 1);
        }
        priceLabel.textContent = fmtKr(price);
        downLabel.textContent = fmtKr(down);
        termLabel.textContent = months + ' mdr.';
        rateLabel.textContent = rate.toFixed(2) + ' %';
        result.textContent = fmtKr(Math.round(payment)) + ' / md.';
    }

    [priceInput, downInput, termInput, rateInput].forEach(el => {
        if (el) el.addEventListener('input', recalc);
    });
    recalc();

    // Contact form (demo only - no backend)
    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', e => {
            e.preventDefault();
            const notice = form.querySelector('.form__notice');
            if (notice) notice.classList.add('is-visible');
            form.reset();
            setTimeout(() => notice && notice.classList.remove('is-visible'), 6000);
        });
    }
});
