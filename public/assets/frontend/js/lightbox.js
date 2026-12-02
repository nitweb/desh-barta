/* DeshBarta – photo gallery popup. Add data-lightbox to any container of images. */
(function () {
    const groups = [...document.querySelectorAll('[data-lightbox]')];
    if (!groups.length || !window.HTMLDialogElement) return;

    const box = document.createElement('dialog');
    box.className = 'np-lightbox';
    box.setAttribute('aria-label', 'Photo viewer');
    box.innerHTML = `
        <button type="button" class="np-lb-close" aria-label="Close">✕</button>
        <button type="button" class="np-lb-prev" aria-label="Previous photo">‹</button>
        <figure><img alt=""><figcaption><span></span><small></small></figcaption></figure>
        <button type="button" class="np-lb-next" aria-label="Next photo">›</button>`;
    document.body.appendChild(box);

    const image = box.querySelector('img');
    const caption = box.querySelector('figcaption span');
    const counter = box.querySelector('figcaption small');
    let photos = [];
    let current = 0;

    // Ask for a bigger version of picsum demo images
    const large = (src) => src.replace(/(picsum\.photos\/seed\/[^/]+)\/(\d+)\/(\d+)$/, (m, base, w, h) => `${base}/1200/${Math.round((1200 * h) / w)}`);
    const smallSrc = (img) => img.currentSrc || img.src;
    const cache = new Map();

    // Load a large image once and keep it
    const preload = (src) => {
        if (!cache.has(src)) {
            const loader = new Image();
            loader.src = src;
            cache.set(src, loader);
        }
        return cache.get(src);
    };

    const show = (index) => {
        current = (index + photos.length) % photos.length;
        const { img, text } = photos[current];
        const small = smallSrc(img);
        const full = large(small);
        const loader = preload(full);

        // Show the already loaded thumbnail instantly, then swap to the large one
        if (loader.complete && loader.naturalWidth) {
            image.src = full;
        } else {
            image.src = small;
            loader.addEventListener('load', () => {
                if (photos[current].img === img) image.src = full;
            }, { once: true });
        }

        // Prepare the next and previous photos in advance
        [1, -1, 2].forEach((step) => {
            const near = photos[(current + step + photos.length) % photos.length].img;
            near.loading = 'eager';
            preload(large(smallSrc(near)));
        });

        image.alt = text;
        caption.textContent = text;
        counter.textContent = `${current + 1} / ${photos.length}`;
    };

    // All lightbox containers on a page form one gallery
    const items = () => groups.flatMap((group) => [...group.querySelectorAll('img')]).map((img) => {
        const wrap = img.closest('figure, a');
        const label = wrap && wrap.querySelector('figcaption, h2, p:last-of-type');
        return { img, text: label ? label.textContent.trim() : img.alt };
    });

    groups.forEach((group) => group.addEventListener('click', (event) => {
        if (event.target.closest('button')) return;
        const wrap = event.target.closest('figure, a');
        const img = wrap && wrap.querySelector('img');
        if (!img) return;
        event.preventDefault();
        photos = items();
        show(photos.findIndex((p) => p.img === img));
        box.showModal();
        document.documentElement.style.overflow = 'hidden';
    }));

    box.querySelector('.np-lb-close').addEventListener('click', () => box.close());
    box.querySelector('.np-lb-prev').addEventListener('click', () => show(current - 1));
    box.querySelector('.np-lb-next').addEventListener('click', () => show(current + 1));
    box.addEventListener('click', (event) => { if (event.target === box) box.close(); });
    box.addEventListener('close', () => { document.documentElement.style.overflow = ''; });
    box.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });

    let startX = null;
    box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', (e) => {
        if (startX === null) return;
        const diff = e.changedTouches[0].clientX - startX;
        if (Math.abs(diff) > 50) show(current + (diff < 0 ? 1 : -1));
        startX = null;
    });
})();
