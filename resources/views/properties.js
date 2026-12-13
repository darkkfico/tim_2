document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('filterForm');
    const filters = document.getElementById('filters');
    const grid = document.getElementById('listings');
    const empty = document.getElementById('emptyState');
    if (!form || !grid) return;

    const cards = [...grid.querySelectorAll('.property')];
    const modes = document.querySelectorAll('.mode');

    /* Owners / Buyers switch: the filter set adapts */
    modes.forEach((btn) => btn.addEventListener('click', () => {
        modes.forEach((m) => {
            const on = m === btn;
            m.classList.toggle('is-active', on);
            m.setAttribute('aria-selected', String(on));
        });
        filters.dataset.mode = btn.dataset.mode;
        // hidden buyers-only fields must not keep filtering
        if (btn.dataset.mode === 'owners') {
            form.elements.price.value = '';
            form.elements.invest.value = '';
        }
        apply();
    }));

    function apply() {
        const f = Object.fromEntries(new FormData(form));
        const [minSize, maxSize] = f.size ? f.size.split('-').map(Number) : [0, Infinity];

        let visible = 0;
        cards.forEach((card) => {
            const d = card.dataset;
            const beds = Number(d.beds);
            const size = Number(d.size);
            const ok =
                (!f.location || d.region === f.location) &&
                (!f.type || d.type === f.type) &&
                (!f.beds || (f.beds === '5' ? beds >= 5 : beds === Number(f.beds))) &&
                (!f.size || (size >= minSize && size < maxSize));
            // price, sale/rent and investment have no data yet, so they never hide a card
            card.hidden = !ok;
            if (ok) visible++;
        });

        const dir = f.sort === 'size-desc' ? -1 : f.sort === 'size-asc' ? 1 : 0;
        const sorted = [...cards].sort((a, b) =>
            dir ? dir * (a.dataset.size - b.dataset.size) : a.dataset.order - b.dataset.order);
        sorted.forEach((card) => grid.appendChild(card));

        empty.hidden = visible > 0;
    }

    form.addEventListener('submit', (e) => { e.preventDefault(); apply(); });
    form.addEventListener('change', apply);
    form.addEventListener('reset', () => setTimeout(apply, 0));
});