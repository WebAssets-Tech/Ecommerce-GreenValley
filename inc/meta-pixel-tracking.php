<?php
/**
 * Meta Pixel, Server-Side CAPI & GA4 Tracking Engine
 * Follows WebAssets META-PIXEL-CAPI-BLUEPRINT.md
 * - Auto-detects PixelYourSite to avoid double-firing PageView
 * - Supports Customizer fallback (meta_pixel_id, meta_capi_token, ga4_measurement_id)
 * - Fires non-blocking Graph API v20.0 CAPI events with event_id deduplication
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function jhelum_is_pys_active()
{
    if (class_exists('\PixelYourSite\Facebook') && function_exists('\PixelYourSite\Facebook')) {
        try {
            $fb = \PixelYourSite\Facebook();
            if ($fb && $fb->enabled()) {
                $ids = (array) $fb->getOption('pixel_id');
                if (!empty(trim((string) ($ids[0] ?? '')))) {
                    return true;
                }
            }
        } catch (\Throwable $e) {
            return false;
        }
    }
    return false;
}

function jhelum_get_meta_credentials()
{
    $pixel_id = trim((string) get_theme_mod('meta_pixel_id', ''));
    $token    = trim((string) get_theme_mod('meta_capi_token', ''));

    if (jhelum_is_pys_active()) {
        try {
            $fb  = \PixelYourSite\Facebook();
            $ids = (array) $fb->getOption('pixel_id');
            if (!empty($ids[0])) {
                $pixel_id = trim((string) $ids[0]);
            }
            $tokens = (array) $fb->getOption('server_access_api_token');
            if (!empty($tokens[0])) {
                $token = trim((string) $tokens[0]);
            }
        } catch (\Throwable $e) {
            // Keep Customizer fallback values
        }
    }

    return [
        'pixel_id' => $pixel_id,
        'token'    => $token,
    ];
}

function jhelum_send_capi_event($event_name, $event_id, $custom_data = [], $user_data = [])
{
    $creds = jhelum_get_meta_credentials();
    if (empty($creds['pixel_id']) || empty($creds['token'])) {
        return false;
    }

    $ud = [
        'client_ip_address' => isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '',
        'client_user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '',
    ];

    if (!empty($_COOKIE['_fbp'])) {
        $ud['fbp'] = sanitize_text_field($_COOKIE['_fbp']);
    }
    if (!empty($_COOKIE['_fbc'])) {
        $ud['fbc'] = sanitize_text_field($_COOKIE['_fbc']);
    }

    $ud = array_merge($ud, $user_data);

    $payload = [
        'data' => [[
            'event_name'       => sanitize_text_field($event_name),
            'event_time'       => time(),
            'event_id'         => sanitize_text_field($event_id),
            'action_source'    => 'website',
            'event_source_url' => esc_url_raw(home_url(add_query_arg([]))),
            'user_data'        => $ud,
            'custom_data'      => $custom_data,
        ]],
    ];

    $url = sprintf('https://graph.facebook.com/v20.0/%s/events?access_token=%s', rawurlencode($creds['pixel_id']), rawurlencode($creds['token']));

    wp_remote_post($url, [
        'blocking' => false,
        'timeout'  => 5,
        'headers'  => ['Content-Type' => 'application/json'],
        'body'     => wp_json_encode($payload),
    ]);

    return true;
}

/**
 * Output Standalone Meta Pixel & GA4 Snippets in <head>
 */
add_action('wp_head', 'jhelum_output_tracking_head', 20);
function jhelum_output_tracking_head()
{
    $creds  = jhelum_get_meta_credentials();
    $ga4_id = trim((string) get_theme_mod('ga4_measurement_id', ''));

    // Meta Pixel (skip if PixelYourSite owns PageView)
    if (!empty($creds['pixel_id']) && !jhelum_is_pys_active()) :
        ?>
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '<?php echo esc_js($creds['pixel_id']); ?>');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?php echo esc_attr($creds['pixel_id']); ?>&ev=PageView&noscript=1" /></noscript>
        <?php
    endif;

    // Google Analytics 4 (gtag.js)
    if (!empty($ga4_id)) :
        ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga4_id); ?>"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo esc_js($ga4_id); ?>');
        </script>
        <?php
    endif;
}

/**
 * Enqueue Frontend Funnel Tracker + Server-Side ViewContent on Product Pages
 */
add_action('wp_enqueue_scripts', 'jhelum_enqueue_tracking_script');
function jhelum_enqueue_tracking_script()
{
    wp_enqueue_script(
        'jhelum-meta-tracking',
        get_template_directory_uri() . '/assets/js/meta-tracking.js',
        [],
        '1.0.0',
        true
    );

    $product_data = null;
    if (function_exists('is_product') && is_product()) {
        $product = wc_get_product(get_the_ID());
        if ($product) {
            $event_id = 'vc_prod_' . $product->get_id() . '_' . wp_rand(1000, 9999);
            $product_data = [
                'id'       => $product->get_id(),
                'name'     => $product->get_name(),
                'price'    => (float) $product->get_price(),
                'currency' => 'INR',
                'eventId'  => $event_id,
            ];
            jhelum_send_capi_event('ViewContent', $event_id, [
                'content_ids'  => [(string) $product->get_id()],
                'content_name' => $product->get_name(),
                'content_type' => 'product',
                'value'        => (float) $product->get_price(),
                'currency'     => 'INR',
            ]);
        }
    }

    wp_localize_script('jhelum-meta-tracking', 'jhelumTracking', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('jhelum_capi_nonce'),
        'product' => $product_data,
    ]);
}

/**
 * AJAX Beacon Receiver for Client-Triggered CAPI Events (WhatsApp, AddToCart, BuyNow)
 */
add_action('wp_ajax_jhelum_meta_capi', 'jhelum_ajax_meta_capi');
add_action('wp_ajax_nopriv_jhelum_meta_capi', 'jhelum_ajax_meta_capi');
function jhelum_ajax_meta_capi()
{
    $event_name = isset($_POST['event_name']) ? sanitize_text_field($_POST['event_name']) : '';
    $event_id   = isset($_POST['event_id']) ? sanitize_text_field($_POST['event_id']) : '';
    $raw_data   = isset($_POST['custom_data']) ? wp_unslash($_POST['custom_data']) : '{}';
    $data       = json_decode($raw_data, true);

    if (empty($event_name) || empty($event_id)) {
        wp_send_json_error(['message' => 'Missing event fields']);
    }

    jhelum_send_capi_event($event_name, $event_id, is_array($data) ? $data : []);
    wp_send_json_success(['event_id' => $event_id]);
}
