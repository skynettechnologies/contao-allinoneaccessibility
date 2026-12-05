/**
 * theme.js
 * Synchronizes Contao and AIOA light/dark themes in both directions.
 */
(function (AIOA, window, document) {
    'use strict';

    const { $ } = AIOA.util;
    const button = $('#theme-toggle');

    const root = document.documentElement;
    const contaoStorageKey = 'contao--prefers-dark';
    const darkQuery = window.matchMedia('(prefers-color-scheme: dark)');

    /**
     * Get the current theme.
     */
    function effectiveTheme() {
        return root.getAttribute('data-theme') ||
            (darkQuery.matches ? 'dark' : 'light');
    }

    /**
     * Update the AIOA toggle button.
     */
    function syncButton() {
        const theme = effectiveTheme();

        const label = theme === 'dark'
            ? 'Switch to light mode'
            : 'Switch to dark mode';

        button.dataset.mode = theme;
        button.setAttribute('aria-label', label);
        button.title = label;
    }

    /**
     * Update Contao's saved theme preference.
     */
    function updateContaoTheme(theme) {
        const isDark = theme === 'dark';
        const systemIsDark = darkQuery.matches;

        try {
            // Follow the system theme when the selected theme matches it.
            if (isDark === systemIsDark) {
                localStorage.removeItem(contaoStorageKey);
            } else {
                localStorage.setItem(contaoStorageKey, String(isDark));
            }

            localStorage.setItem('aioa-theme', theme);
        } catch (e) {
            // Continue even if browser storage is unavailable.
        }

        // Update Contao's theme.
        root.setAttribute('data-color-scheme', theme);

        syncButton();
    }

    /**
     * Update AIOA when Contao's theme changes.
     */
    function syncFromContao() {
        const theme = root.getAttribute('data-color-scheme');

        if (theme !== 'dark' && theme !== 'light') {
            return;
        }

        root.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('aioa-theme', theme);
        } catch (e) {
            // Ignore storage errors.
        }

        syncButton();
    }

    /**
     * AIOA theme toggle.
     */
    button.addEventListener('click', function () {
        const next = effectiveTheme() === 'dark' ? 'light' : 'dark';

        // Update both Contao and AIOA.
        root.setAttribute('data-theme', next);
        updateContaoTheme(next);
    });

    /**
     * Watch for theme changes made through Contao.
     */
    const observer = new MutationObserver(function () {
        syncFromContao();
    });

    observer.observe(root, {
        attributes: true,
        attributeFilter: ['data-color-scheme']
    });

    /**
     * Update when the system theme changes.
     */
    if (darkQuery.addEventListener) {
        darkQuery.addEventListener('change', function () {
            // Only follow system changes if Contao has no explicit preference.
            if (localStorage.getItem(contaoStorageKey) === null) {
                const theme = darkQuery.matches ? 'dark' : 'light';

                root.setAttribute('data-theme', theme);
                root.setAttribute('data-color-scheme', theme);

                syncButton();
            }
        });
    }

    // Initial synchronization.
    syncFromContao();
    syncButton();

})(window.AIOA, window, document);