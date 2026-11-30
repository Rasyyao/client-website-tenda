const TRACKABLE_TYPES = new Set(['cta', 'service', 'social']);
const ENDPOINT = '/t/klik';

function resolveClickType(element) {
    const href = (element.getAttribute('href') || '').trim();
    const lowerHref = href.toLowerCase();

    if (lowerHref.includes('wa.me') || lowerHref.includes('api.whatsapp.com')) {
        return 'whatsapp';
    }

    if (lowerHref.startsWith('tel:')) {
        return 'phone';
    }

    if (lowerHref.startsWith('mailto:')) {
        return 'email';
    }

    const explicitType = (element.dataset.track || '').trim().toLowerCase();

    if (TRACKABLE_TYPES.has(explicitType)) {
        return explicitType;
    }

    return null;
}

function resolveLabel(element) {
    const raw = element.dataset.trackLabel || element.textContent || element.getAttribute('aria-label') || '';
    const cleaned = raw.trim().replace(/\s+/g, ' ').slice(0, 120);

    return cleaned !== '' ? cleaned : null;
}

function sendClickBeacon(payload) {
    try {
        if (typeof navigator === 'undefined' || typeof navigator.sendBeacon !== 'function') {
            return;
        }

        const body = new Blob([JSON.stringify(payload)], { type: 'application/json' });
        navigator.sendBeacon(ENDPOINT, body);
    } catch {
        // Ignore beacon failures silently.
    }
}

document.addEventListener(
    'click',
    (event) => {
        if (navigator.doNotTrack === '1') {
            return;
        }

        const targetNode = event.target instanceof Element ? event.target : null;

        if (!targetNode) {
            return;
        }

        const element = targetNode.closest('a[href], [data-track]');

        if (!element) {
            return;
        }

        const type = resolveClickType(element);

        if (!type) {
            return;
        }

        const href = (element.getAttribute('href') || '').trim();

        sendClickBeacon({
            type,
            label: resolveLabel(element),
            target: href !== '' ? href.slice(0, 500) : null,
            path: (window.location.pathname || '/').slice(0, 255),
        });
    },
    { passive: true },
);
