// Menu ponsel tertutup otomatis setelah salah satu tautan diklik.
document.querySelectorAll('[data-mobile-menu] a').forEach((link) => {
    link.addEventListener('click', () => {
        link.closest('details').removeAttribute('open');
    });
});