/*
 * WhatsApp / call click tracking for the landing page.
 *
 * Picks up every WhatsApp (wa.me) and call (tel:) link on the page
 * automatically, so the buttons themselves need no changes.
 *
 * To tell buttons apart in the stats, tag a link with e.g.
 * data-analytics-position="hero", "floating" or "footer".
 */
(function () {
    'use strict';

    // Also send the click to Google Analytics and the ad pixels, so the
    // campaigns can optimise for it. Set this to false if the page already
    // tracks these clicks somewhere else, to avoid counting them twice.
    var SEND_TO_PIXELS = true;

    function csrfHeaders() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content')) {
            return { 'X-CSRF-TOKEN': meta.getAttribute('content') };
        }

        // Fall back to the cookie Laravel sets on every web response,
        // so tracking still works if the meta tag is missing.
        var match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
        return match ? { 'X-XSRF-TOKEN': decodeURIComponent(match[1]) } : {};
    }

    function detectEventType(link) {
        var tagged = link.getAttribute('data-analytics-event');
        if (tagged === 'whatsapp_click' || tagged === 'call_click') {
            return tagged;
        }

        var href = (link.getAttribute('href') || '').toLowerCase();
        if (href.indexOf('wa.me') !== -1 || href.indexOf('api.whatsapp.com') !== -1) {
            return 'whatsapp_click';
        }
        if (href.indexOf('tel:') === 0) {
            return 'call_click';
        }

        return null;
    }

    function buttonPosition(link) {
        var position = link.getAttribute('data-analytics-position');
        if (position) {
            return position;
        }

        // No position tag, so fall back to the button text (e.g. the service name).
        var text = (link.textContent || '').replace(/\s+/g, ' ').trim();
        return text ? text.substring(0, 100) : 'unknown';
    }

    function sendToPixels(eventType, position) {
        if (!SEND_TO_PIXELS) {
            return;
        }

        try {
            if (typeof window.gtag === 'function') {
                window.gtag('event', eventType, {
                    event_category: 'landing_page',
                    event_label: position
                });
            }
            if (window.ttq && typeof window.ttq.track === 'function') {
                window.ttq.track('Contact', { content_name: eventType });
            }
            if (typeof window.fbq === 'function') {
                window.fbq('track', 'Contact', { content_name: eventType });
            }
            if (typeof window.snaptr === 'function') {
                window.snaptr('track', 'CUSTOM_EVENT_1', { description: eventType });
            }
        } catch (e) {
            // A broken pixel should not stop our own tracking.
        }
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest ? event.target.closest('a') : null;
        if (!link) {
            return;
        }

        var eventType = detectEventType(link);
        if (!eventType) {
            return;
        }

        var position = buttonPosition(link);

        // keepalive lets the request finish even as the page hands over to WhatsApp.
        fetch('/landing-analytics/click', {
            method: 'POST',
            keepalive: true,
            headers: Object.assign({
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }, csrfHeaders()),
            body: JSON.stringify({
                event_type: eventType,
                button_position: position,
                page_path: window.location.pathname
            })
        }).then(function (response) {
            if (!response.ok) {
                console.warn('[landing-analytics] click not recorded, status:', response.status);
            }
        }).catch(function (error) {
            console.warn('[landing-analytics] click request failed:', error);
        });

        sendToPixels(eventType, position);

        // No preventDefault here: WhatsApp / the dialer must open with no delay.
    }, true);
})();
