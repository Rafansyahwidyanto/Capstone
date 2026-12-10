(function () {
    'use strict';

    let progressTimer = null;
    let progressResetTimer = null;

    function getBar() {
        return document.getElementById('gaspro-nav-progress');
    }

    function getContent() {
        return document.querySelector('.gaspro-page-content');
    }

    function clearTimers() {
        if (progressTimer) {
            clearTimeout(progressTimer);
            progressTimer = null;
        }
        if (progressResetTimer) {
            clearTimeout(progressResetTimer);
            progressResetTimer = null;
        }
    }

    function startProgress() {
        const bar = getBar();
        if (!bar) return;

        clearTimers();
        bar.style.transition = 'none';
        bar.style.width = '0%';
        bar.classList.add('is-active');

        // Force style flush before animating width
        void bar.offsetWidth;
        bar.style.transition = '';
        bar.style.width = '38%';

        progressTimer = setTimeout(function () {
            bar.style.width = '78%';
        }, 120);
    }

    function resetTransitionState() {
        clearTimers();
        const bar = getBar();
        if (bar) {
            bar.classList.remove('is-active');
            bar.style.transition = 'none';
            bar.style.width = '0%';
        }
        const content = getContent();
        if (content) {
            content.style.opacity = '';
            content.style.transform = '';
        }
    }

    // Intercept standard internal link navigations (non-AJAX, non-anchor, same-origin)
    document.addEventListener('click', function (event) {
        if (event.defaultPrevented) return;
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const target = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!target) return;
        if (target.hasAttribute('data-no-transition') || target.hasAttribute('download')) return;

        const targetAttr = (target.getAttribute('target') || '').trim();
        if (targetAttr && targetAttr !== '_self') return;

        const rawHref = (target.getAttribute('href') || '').trim();
        if (
            !rawHref ||
            rawHref.startsWith('#') ||
            rawHref.startsWith('javascript:') ||
            rawHref.startsWith('mailto:') ||
            rawHref.startsWith('tel:')
        ) {
            return;
        }

        let parsed;
        try {
            parsed = new URL(target.href, window.location.origin);
        } catch (err) {
            return;
        }

        if (parsed.origin !== window.location.origin) return;

        // Skip same-page hash-only scroll jumps
        if (
            parsed.pathname === window.location.pathname &&
            parsed.search === window.location.search &&
            parsed.hash
        ) {
            return;
        }

        startProgress();
    });

    // Trigger bar on standard synchronous form submits (search/filter/auth/logout), skipping AJAX prevented submits
    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;
        const form = event.target instanceof HTMLFormElement ? event.target : null;
        if (!form) return;
        if (form.hasAttribute('data-no-transition') || form.hasAttribute('data-ajax')) return;

        const formTarget = (form.getAttribute('target') || '').trim();
        if (formTarget && formTarget !== '_self') return;

        startProgress();
    });

    // Reset state on initial load and browser Back/Forward Cache (BFCache) restores
    document.addEventListener('DOMContentLoaded', resetTransitionState);
    window.addEventListener('pageshow', function () {
        resetTransitionState();
    });
})();
