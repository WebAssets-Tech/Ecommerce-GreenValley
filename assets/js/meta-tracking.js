/**
 * Jhelum Frontend Funnel Tracker (Meta Pixel + CAPI sendBeacon + GA4)
 */
(function () {
    const cfg = window.jhelumTracking || {};

    function sendEvent(eventName, params, eventId) {
        const eid = eventId || (eventName.toLowerCase() + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000));

        if (typeof window.fbq === 'function') {
            window.fbq('track', eventName, params || {}, { eventID: eid });
        }

        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }

        if (cfg.ajaxUrl && navigator.sendBeacon) {
            const fd = new FormData();
            fd.append('action', 'jhelum_meta_capi');
            fd.append('event_name', eventName);
            fd.append('event_id', eid);
            fd.append('custom_data', JSON.stringify(params || {}));
            navigator.sendBeacon(cfg.ajaxUrl, fd);
        }
    }

    // 1. ViewContent on Single Product Page
    if (cfg.product && cfg.product.id) {
        const p = cfg.product;
        const params = {
            content_ids: [String(p.id)],
            content_name: p.name,
            content_type: 'product',
            value: p.price,
            currency: p.currency || 'INR'
        };
        if (typeof window.fbq === 'function') {
            window.fbq('track', 'ViewContent', params, { eventID: p.eventId });
        }
        if (typeof window.gtag === 'function') {
            window.gtag('event', 'view_item', {
                currency: p.currency || 'INR',
                value: p.price,
                items: [{ item_id: String(p.id), item_name: p.name, price: p.price }]
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // 2. Contact (WhatsApp & Phone clicks)
        document.querySelectorAll('a[href*="wa.me"], a[href*="api.whatsapp.com"], a[href^="tel:"]').forEach(function (el) {
            el.addEventListener('click', function () {
                const href = el.getAttribute('href') || '';
                const channel = href.indexOf('tel:') === 0 ? 'phone' : 'whatsapp';
                sendEvent('Contact', { contact_channel: channel });
            });
        });

        // 3. AddToCart
        document.querySelectorAll('.single_add_to_cart_button, .add_to_cart_button').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (cfg.product) {
                    sendEvent('AddToCart', {
                        content_ids: [String(cfg.product.id)],
                        content_name: cfg.product.name,
                        content_type: 'product',
                        value: cfg.product.price,
                        currency: 'INR'
                    });
                } else {
                    sendEvent('AddToCart', { currency: 'INR' });
                }
            });
        });

        // 4. InitiateCheckout (Buy Now button)
        document.querySelectorAll('.jhelum-buy-now-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (cfg.product) {
                    sendEvent('InitiateCheckout', {
                        content_ids: [String(cfg.product.id)],
                        content_name: cfg.product.name,
                        value: cfg.product.price,
                        currency: 'INR'
                    });
                } else {
                    sendEvent('InitiateCheckout', { currency: 'INR' });
                }
            });
        });
    });
})();
