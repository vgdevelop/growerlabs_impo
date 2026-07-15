document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.querySelector('#portfolio-demo-modal');
    if (!dialog) return;

    const closeDialog = () => {
        if (dialog.open) dialog.close();
        sessionStorage.setItem('zonaclic-demo-notice-seen', '1');
    };

    dialog.querySelectorAll('[data-demo-modal-close]').forEach((button) => button.addEventListener('click', closeDialog));
    dialog.addEventListener('click', (event) => { if (event.target === dialog) closeDialog(); });
    dialog.addEventListener('cancel', (event) => { event.preventDefault(); closeDialog(); });

    if (sessionStorage.getItem('zonaclic-demo-notice-seen') !== '1') dialog.showModal();
});
