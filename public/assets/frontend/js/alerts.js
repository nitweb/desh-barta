/* DeshBarta – SweetAlert2 messages after form submit */
(function () {
    if (!window.Swal) return;

    const alertBox = Swal.mixin({
        buttonsStyling: false,
        confirmButtonText: 'OK',
        customClass: {
            popup: 'db-swal',
            title: 'db-swal-title',
            htmlContainer: 'db-swal-text',
            confirmButton: 'db-swal-btn',
        },
    });

    const show = (title, text, icon = 'success') => alertBox.fire({ icon, title, text });

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (form.matches('[data-mailto]')) {
            show('Almost done!', `Your email app should open. Press send there, or write to ${form.dataset.mailto}.`, 'info');
        } else if (form.matches('[data-newsletter]')) {
            show('Subscribed!', 'Thanks! Please check your inbox to confirm.');
        } else if (form.closest('[data-poll]')) {
            show('Vote recorded!', 'Thank you for sharing your opinion.');
        } else if (form.matches('[data-comment]')) {
            event.preventDefault();
            form.reset();
            show('Thank you!', 'Your comment will appear after review.');
        }
    });
})();
