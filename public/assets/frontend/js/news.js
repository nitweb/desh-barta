/* DeshBarta – load more on scroll (static demo: repeats existing cards; replace with AJAX later) */
(function () {
    const box = document.querySelector('[data-load-more]');
    const grid = document.querySelector('[data-infinite]');
    if (!box || !grid) return;

    const skeleton = box.querySelector('[data-load-skeleton]');
    const status = box.querySelector('[data-load-status]');
    const originals = [...grid.children].slice(0, 6).map((item) => item.cloneNode(true));
    const maxBatches = 3;
    let batch = 0;
    let loading = false;

    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting || loading) return;

        loading = true;
        skeleton.hidden = false;
        status.textContent = 'Loading more news…';

        setTimeout(() => {
            originals.forEach((item) => {
                const clone = item.cloneNode(true);
                clone.classList.remove('opacity-0', 'translate-y-3');
                grid.appendChild(clone);
            });
            skeleton.hidden = true;
            batch++;
            loading = false;

            observer.unobserve(box);
            if (batch >= maxBatches) {
                status.textContent = 'You have reached the end.';
            } else {
                status.textContent = 'Scroll down for more news';
                observer.observe(box);
            }
        }, 700);
    }, { rootMargin: '0px' });

    observer.observe(box);
})();
