document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
    toggle.addEventListener('click', function () {
        const input = document.getElementById(toggle.getAttribute('data-password-toggle'));
        if (!input) {
            return;
        }
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        toggle.textContent = showing ? 'Hide' : 'Show';
        toggle.setAttribute('aria-pressed', showing ? 'true' : 'false');
        toggle.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
        input.focus();
    });
});

const loginForm = document.getElementById('login-form');
if (loginForm) {
    loginForm.addEventListener('submit', function () {
        document.getElementById('login-loading').hidden = false;
        document.body.classList.add('is-loading');
    });
}

const drawerToggle = document.querySelector('.member-drawer-toggle');
const drawerTargetId = drawerToggle ? drawerToggle.getAttribute('aria-controls') : '';
const drawer = drawerTargetId ? document.getElementById(drawerTargetId) : null;
const drawerClose = drawer ? drawer.querySelector('.member-drawer-close') : null;

if (drawerToggle && drawer && drawerClose) {
    function closeDrawer() {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        drawer.inert = true;
        drawerToggle.setAttribute('aria-expanded', 'false');
        drawerToggle.focus();
    }

    function openDrawer() {
        drawer.inert = false;
        drawer.setAttribute('aria-hidden', 'false');
        drawerToggle.setAttribute('aria-expanded', 'true');
        window.requestAnimationFrame(function () {
            drawer.classList.add('is-open');
            const firstInput = drawer.querySelector('input:not([type="hidden"])');
            if (firstInput) {
                firstInput.focus();
            } else {
                drawerClose.focus();
            }
        });
    }

    drawerToggle.addEventListener('click', function () {
        if (drawerToggle.getAttribute('aria-expanded') === 'true') {
            closeDrawer();
        } else {
            openDrawer();
        }
    });
    drawerClose.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && drawerToggle.getAttribute('aria-expanded') === 'true') {
            closeDrawer();
        }
    });
}
