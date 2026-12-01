<style>
    @keyframes page-arrive { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
    main, body > .relative.z-10 { animation: page-arrive .4s ease-out both; }
    [data-flash-message] { transition: opacity .35s ease, transform .35s ease, max-height .35s ease, margin .35s ease, padding .35s ease; }
    [data-flash-message].flash-message-dismissed { opacity: 0; transform: translateY(-6px); max-height: 0 !important; margin-top: 0 !important; margin-bottom: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; overflow: hidden; }
    @media (prefers-reduced-motion: reduce) {
        main, body > .relative.z-10, [data-flash-message] { animation: none; transition: none; }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-flash-message]').forEach(function (message) {
            message.style.maxHeight = message.scrollHeight + 'px';
            window.setTimeout(function () {
                message.classList.add('flash-message-dismissed');
                window.setTimeout(function () { message.remove(); }, 400);
            }, 5000);
        });

        function closeMobileMenu(button, panel) {
            if (!button || !panel) return;
            panel.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
            button.setAttribute('aria-label', 'Open navigation menu');
            const openIcon = button.querySelector('[data-menu-open-icon]');
            const closeIcon = button.querySelector('[data-menu-close-icon]');
            if (openIcon) openIcon.classList.remove('hidden');
            if (closeIcon) closeIcon.classList.add('hidden');
        }

        document.querySelectorAll('[data-mobile-nav-toggle]').forEach(function (button) {
            const panel = document.getElementById(button.getAttribute('aria-controls'));
            if (!panel) return;

            button.addEventListener('click', function () {
                const isOpening = panel.classList.contains('hidden');
                panel.classList.toggle('hidden', !isOpening);
                button.setAttribute('aria-expanded', String(isOpening));
                button.setAttribute('aria-label', isOpening ? 'Close navigation menu' : 'Open navigation menu');
                const openIcon = button.querySelector('[data-menu-open-icon]');
                const closeIcon = button.querySelector('[data-menu-close-icon]');
                if (openIcon) openIcon.classList.toggle('hidden', isOpening);
                if (closeIcon) closeIcon.classList.toggle('hidden', !isOpening);
            });

            panel.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () { closeMobileMenu(button, panel); });
            });

            document.addEventListener('click', function (event) {
                if (!panel.contains(event.target) && !button.contains(event.target)) closeMobileMenu(button, panel);
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeMobileMenu(button, panel);
            });
        });
    });
</script>
