/* Dong mo sidebar */

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');
    const close = document.getElementById('sidebarClose');
    const main = document.querySelector('.admin-main');

    const mobile = window.matchMedia('(max-width: 991.98px)');

    if (!sidebar || !overlay || !toggle || !close || !main) {
        return;
    }

    /* Dong menu mobile */

    function dongMobile(traFocus = true) {

        sidebar.classList.remove('show');
        overlay.classList.remove('show');

        document.body.classList.remove('sidebar-mobile-open');

        main.inert = false;

        if (mobile.matches) {

            sidebar.inert = true;

            toggle.setAttribute('aria-expanded', 'false');

            if (traFocus) {
                toggle.focus();
            }

        } else {

            const dangMo = !document.body.classList.contains(
                'sidebar-collapsed'
            );

            sidebar.inert = !dangMo;

            toggle.setAttribute('aria-expanded', String(dangMo));

        }

    }

    /* Mo menu mobile */

    function moMobile() {

        sidebar.inert = false;

        sidebar.classList.add('show');
        overlay.classList.add('show');

        document.body.classList.add('sidebar-mobile-open');

        toggle.setAttribute('aria-expanded', 'true');

        close.focus();

        main.inert = true;

    }

    /* Nut dong mo sidebar */

    toggle.addEventListener('click', function () {

        if (mobile.matches) {

            if (sidebar.classList.contains('show')) {

                dongMobile();

            } else {

                moMobile();

            }

        } else {

            document.body.classList.toggle('sidebar-collapsed');

            const dangMo = !document.body.classList.contains(
                'sidebar-collapsed'
            );

            sidebar.inert = !dangMo;

            toggle.setAttribute('aria-expanded', String(dangMo));

        }

    });

    /* Nut dong menu */

    close.addEventListener('click', function () {

        dongMobile();

    });

    /* Click ra ngoai menu */

    overlay.addEventListener('click', function () {

        dongMobile();

    });

    /* Dong menu bang phim Escape */

    document.addEventListener('keydown', function (suKien) {

        if (
            suKien.key === 'Escape' &&
            mobile.matches &&
            sidebar.classList.contains('show')
        ) {

            dongMobile();

        }

    });

    /* Xu ly khi thay doi kich thuoc man hinh */

    mobile.addEventListener('change', function () {

        const focusTrongSidebar = sidebar.contains(
            document.activeElement
        );

        const focusNutDong = document.activeElement === close;

        dongMobile(false);

        if (
            (sidebar.inert && focusTrongSidebar) ||
            (!mobile.matches && focusNutDong)
        ) {

            toggle.focus();

        }

    });

    /* Khoi tao trang thai ban dau */

    dongMobile(false);

});