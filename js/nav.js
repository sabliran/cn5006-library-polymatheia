/**
 * Mobile navigation toggle.
 * Opens/closes the main menu on small screens and keeps aria-expanded
 * in sync for screen readers. Closes the menu on Escape.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.getElementById('main-nav');
        if (!toggle || !nav) {
            return;
        }

        /**
         * Shows or hides the menu.
         * @param {boolean} open
         */
        function setOpen(open) {
            nav.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        }

        toggle.addEventListener('click', function () {
            setOpen(!nav.classList.contains('is-open'));
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setOpen(false);
            }
        });

        // Close after choosing an in-page link (e.g. #visit).
        nav.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') {
                setOpen(false);
            }
        });
    });
})();
