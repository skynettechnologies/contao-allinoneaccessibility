/**
 * theme-init.js
 * Synchronize AIOA theme with Contao theme before first paint.
 */
(function () {
    'use strict';

    try {
        var contaoPreference = localStorage.getItem('contao--prefers-dark');
        var theme;

        if (contaoPreference === 'true') {
            theme = 'dark';
        } else if (contaoPreference === 'false') {
            theme = 'light';
        } else {
            theme = window.matchMedia('(prefers-color-scheme: dark)').matches
                ? 'dark'
                : 'light';
        }

        // Apply the same theme to AIOA.
        document.documentElement.setAttribute('data-theme', theme);

        // Keep AIOA's saved preference synchronized.
        localStorage.setItem('aioa-theme', theme);

    } catch (e) {
        // Keep the default theme if storage is unavailable.
    }
})(); 