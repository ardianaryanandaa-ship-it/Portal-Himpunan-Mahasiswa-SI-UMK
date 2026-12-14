(function () {
    const loader = document.querySelector('[data-page-loader]');
    if (!loader) return;

    let hideTimeout;

    function hideLoader() {
        loader.classList.remove('is-visible');
        loader.setAttribute('aria-hidden', 'true');
        loader.setAttribute('aria-busy', 'false');

        window.clearTimeout(hideTimeout);
        hideTimeout = window.setTimeout(function () {
            loader.hidden = true;
        }, 320);
    }

    function showLoader() {
        if (loader.classList.contains('is-visible')) return;

        window.clearTimeout(hideTimeout);
        loader.hidden = false;
        loader.removeAttribute('aria-hidden');
        loader.setAttribute('aria-busy', 'true');
        loader.getBoundingClientRect();
        loader.classList.add('is-visible');
    }

    function shouldShowForLink(link, event) {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
            || link.hasAttribute('download')
            || link.hasAttribute('data-fslightbox')
            || link.hasAttribute('data-bs-toggle')
            || link.hasAttribute('data-kt-drawer-toggle')
        ) {
            return false;
        }

        const target = (link.getAttribute('target') || '').toLowerCase();
        if (target !== '' && target !== '_self') return false;

        const href = link.getAttribute('href');
        if (!href || href.trim() === '' || href.trim().startsWith('#')) return false;

        const destination = new URL(href, window.location.href);
        if (!['http:', 'https:'].includes(destination.protocol)) return false;
        if (destination.origin !== window.location.origin) return false;

        const current = new URL(window.location.href);
        if (
            destination.pathname === current.pathname
            && destination.search === current.search
            && destination.hash !== ''
        ) {
            return false;
        }

        return destination.href !== current.href;
    }

    window.addEventListener('pageshow', hideLoader);
    window.addEventListener('beforeunload', showLoader);

    window.addEventListener('focus', function () {
        if (!document.hidden) hideLoader();
    });

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest('a[href]');
        if (!link || !shouldShowForLink(link, event)) return;

        window.setTimeout(function () {
            if (!event.defaultPrevented) showLoader();
        }, 0);
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (
            !(form instanceof HTMLFormElement)
            || form.hasAttribute('data-no-page-loader')
            || form.method.toLowerCase() === 'dialog'
        ) {
            return;
        }

        const target = (form.getAttribute('target') || '').toLowerCase();
        if (target !== '' && target !== '_self') return;

        window.setTimeout(function () {
            if (!event.defaultPrevented) showLoader();
        }, 0);
    });
})();
