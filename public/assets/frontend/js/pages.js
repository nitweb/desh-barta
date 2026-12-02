/* DeshBarta – static pages interactions */
(function () {
    const $$ = (s) => [...document.querySelectorAll(s)];

    // Image fallback
    $$('img[data-fallback]').forEach((img) => {
        const swap = () => {
            if (img.getAttribute('src') !== img.dataset.fallback && !img.dataset.failed) img.src = img.dataset.fallback;
        };
        img.addEventListener('error', () => {
            if (img.getAttribute('src') === img.dataset.fallback) img.dataset.failed = '1';
            swap();
        });
        if (img.complete && !img.naturalWidth) swap();
    });

    // Forms open the visitor's email app (no backend yet)
    $$('form[data-mailto]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const data = new FormData(form);
            const subject = data.get('Subject') || data.get('Position') || data.get('Package') || 'Website enquiry';
            const body = [...data].map(([key, value]) => `${key}: ${value}`).join('\n');
            location.href = `mailto:${form.dataset.mailto}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            form.querySelector('.pg-note').textContent = `Your email app should open. Press send there, or write to ${form.dataset.mailto}.`;
        });
    });

    // Preselect job / package
    $$('[data-pick]').forEach((el) => el.addEventListener('click', () => {
        const select = document.querySelector('[data-pick-target]');
        if (select) select.value = el.dataset.pick;
    }));

    // Job filter and search
    const search = document.querySelector('[data-job-search]');
    if (search) {
        let dept = 'All';
        const apply = () => {
            const q = search.value.trim().toLowerCase();
            let shown = 0;
            $$('[data-job]').forEach((job) => {
                const match = (dept === 'All' || job.dataset.dept === dept) && job.dataset.text.includes(q);
                job.hidden = !match;
                if (match) shown++;
            });
            document.querySelector('[data-job-empty]').hidden = shown > 0;
        };
        search.addEventListener('input', apply);
        $$('[data-filter-job]').forEach((btn) => btn.addEventListener('click', () => {
            dept = btn.dataset.filterJob;
            $$('[data-filter-job]').forEach((b) => b.setAttribute('aria-pressed', b === btn));
            apply();
        }));
    }

    $$('[data-print]').forEach((btn) => btn.addEventListener('click', () => window.print()));
})();
