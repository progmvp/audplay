document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.site-menu-toggle');
    const drawer = document.querySelector('.site-menu');
    const closeButton = document.querySelector('.site-menu__close');
    const backdrop = document.querySelector('.site-menu-backdrop');
    const menuLinks = document.querySelectorAll('.site-menu__nav a');

    if (!toggle || !drawer || !closeButton || !backdrop) {
        return;
    }

    function openMenu() {
        drawer.classList.add('is-open');
        backdrop.hidden = false;

        requestAnimationFrame(() => {
            backdrop.classList.add('is-visible');
        });

        drawer.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Çàêðûòü ìåíþ ñàéòà');

        document.body.classList.add('site-menu-open');

        closeButton.focus();
    }

    function closeMenu() {
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-visible');

        drawer.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Îòêðûòü ìåíþ ñàéòà');

        document.body.classList.remove('site-menu-open');

        window.setTimeout(() => {
            if (!drawer.classList.contains('is-open')) {
                backdrop.hidden = true;
            }
        }, 250);

        toggle.focus();
    }

    toggle.addEventListener('click', () => {
        if (drawer.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    closeButton.addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);

    menuLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', event => {
        if (
            event.key === 'Escape' &&
            drawer.classList.contains('is-open')
        ) {
            closeMenu();
        }
    });
});
