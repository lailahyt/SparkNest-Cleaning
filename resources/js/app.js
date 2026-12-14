// Menu ponsel tertutup otomatis setelah salah satu tautan diklik.
document.querySelectorAll('[data-mobile-menu] a').forEach((link) => {
    link.addEventListener('click', () => {
        link.closest('details').removeAttribute('open');
    });
});

// Admin: pencarian dan filter langsung diterapkan tanpa tombol.
document.querySelectorAll('[data-auto-filter]').forEach((form) => {
    const search = form.querySelector('[data-auto-search]');
    let timer;

    // Dropdown: kirim begitu pilihan berubah.
    form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', () => form.requestSubmit());
    });

    // Kotak cari: tunggu 400 ms setelah berhenti mengetik.
    if (search) {
        let lastValue = search.value;

        search.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                if (search.value !== lastValue) {
                    form.requestSubmit();
                }
            }, 400);
        });

        // Setelah halaman dimuat ulang, kembalikan kursor ke akhir teks.
        if (sessionStorage.getItem('refocus-search') === '1') {
            sessionStorage.removeItem('refocus-search');
            search.focus();
            search.setSelectionRange(search.value.length, search.value.length);
        }

        form.addEventListener('submit', () => {
            if (document.activeElement === search) {
                sessionStorage.setItem('refocus-search', '1');
            }
        });
    }
});

// Admin (ponsel): kartu permintaan bisa dibuka dan ditutup.
document.querySelectorAll('[data-card]').forEach((card) => {
    const toggle = card.querySelector('[data-card-toggle]');
    toggle.addEventListener('click', () => {
        const open = card.toggleAttribute('data-open');
        toggle.setAttribute('aria-expanded', String(open));
    });
});

// Admin (ponsel): bottom sheet filter.
const sheet = document.querySelector('[data-sheet]');
if (sheet) {
    const backdrop = document.querySelector('[data-sheet-backdrop]');
    const openButton = document.querySelector('[data-sheet-open]');

    const setOpen = (open) => {
        sheet.toggleAttribute('data-open', open);
        backdrop.toggleAttribute('data-open', open);
        openButton.setAttribute('aria-expanded', String(open));
        document.documentElement.classList.toggle('overflow-hidden', open);

        if (open) {
            sheet.querySelector('button[data-sheet-close]')?.focus();
        } else {
            openButton.focus();
        }
    };

    openButton.addEventListener('click', () => setOpen(true));
    document.querySelectorAll('[data-sheet-close]').forEach((el) => {
        el.addEventListener('click', () => setOpen(false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sheet.hasAttribute('data-open')) {
            setOpen(false);
        }
    });
}

// Admin (ponsel): bilah aksi massal muncul saat ada kartu yang dipilih.
const bulkBar = document.querySelector('[data-bulk-bar]');
if (bulkBar) {
    const checks = [...document.querySelectorAll('[data-bulk-check]')];
    const count = bulkBar.querySelector('[data-bulk-count]');

    const update = () => {
        const selected = checks.filter((check) => check.checked).length;
        count.textContent = selected;
        bulkBar.toggleAttribute('data-show', selected > 0);
    };

    checks.forEach((check) => check.addEventListener('change', update));
    bulkBar.querySelector('[data-bulk-clear]').addEventListener('click', () => {
        checks.forEach((check) => { check.checked = false; });
        update();
    });

    update();
    window.addEventListener('pageshow', update); // browser kadang memulihkan centang saat tombol Back
}
// Admin: tutup pop-up pesan dengan tombol X (yang lain hilang sendiri lewat CSS).
document.querySelectorAll('[data-toast-close]').forEach((button) => {
    button.addEventListener('click', () => {
        button.closest('[data-toast]').setAttribute('data-closing', '');
    });
});

// Admin: konfirmasi sebelum keluar. Tanpa JavaScript, tombol Log out tetap langsung keluar.
const logoutDialog = document.querySelector('[data-logout-dialog]');
if (logoutDialog && typeof logoutDialog.showModal === 'function') {
    document.querySelectorAll('[data-logout-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            logoutDialog.showModal();
        });
    });

    logoutDialog.querySelector('[data-dialog-close]').addEventListener('click', () => logoutDialog.close());

    // Klik di area gelap (di luar kotak) menutup dialog.
    logoutDialog.addEventListener('click', (event) => {
        if (event.target === logoutDialog) {
            logoutDialog.close();
        }
    });
}
