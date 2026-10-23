(() => {
    'use strict';

    const body = document.body;
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebarClosers = document.querySelectorAll('[data-sidebar-close]');

    const closeSidebar = () => {
        body.classList.remove('sidebar-is-open');
        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }
    };

    const openSidebar = () => {
        body.classList.add('sidebar-is-open');
        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'true');
        }
    };

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            if (body.classList.contains('sidebar-is-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    sidebarClosers.forEach((closer) => closer.addEventListener('click', closeSidebar));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 920) {
            closeSidebar();
        }
    });

    // Tutup flash message.
    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const closeButton = flash.querySelector('[data-flash-close]');
        const dismiss = () => {
            flash.style.transition = 'opacity .2s ease, transform .2s ease';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-4px)';
            window.setTimeout(() => flash.remove(), 220);
        };

        if (closeButton) {
            closeButton.addEventListener('click', dismiss);
        }

        window.setTimeout(dismiss, 7000);
    });

    // Tampilkan / sembunyikan kata sandi.
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const input = toggle.closest('.input-shell')?.querySelector('input');
            if (!input) {
                return;
            }

            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            toggle.setAttribute('aria-pressed', showing ? 'false' : 'true');
            input.focus({ preventScroll: true });
        });
    });

    // Konfirmasi aksi destruktif.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || '';
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Cegah klik ganda pada tombol submit.
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented) {
                return;
            }

            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton && !submitButton.classList.contains('is-loading')) {
                submitButton.classList.add('is-loading');
            }
        });
    });
})();
