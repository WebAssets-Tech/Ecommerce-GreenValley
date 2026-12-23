<?php
/**
 * WooCommerce Customizations for Green Valley Products (Jhelum)
 * - Actual product rating & review count (no hardcoded fallback)
 * - Customizer-editable Guarantee box, Benefit pills & Tax/Shipping note
 * - Per-product Meta Box for Top Badge, "How to Use", and "Specifications"
 * - Quantity - / + stepper & Direct "Buy Now" button
 * - Share (Copy Link) & Wishlist row
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Redirect to Checkout when "Buy Now" is clicked
 */
add_filter('woocommerce_add_to_cart_redirect', 'jhelum_buy_now_redirect');
function jhelum_buy_now_redirect($url)
{
    if (!empty($_REQUEST['jhelum_buy_now'])) {
        return wc_get_checkout_url();
    }
    return $url;
}

/**
 * 2. Remove default stock HTML from inside summary (we show a clean pill badge instead)
 */
add_filter('woocommerce_get_stock_html', '__return_empty_string');

/**
 * 3. Customizer Settings for Single Product Page (Guarantee, Benefit Pills, Tax Note)
 */
add_action('customize_register', 'jhelum_wc_customize_register');
function jhelum_wc_customize_register($wp_customize)
{
    $wp_customize->add_section('jhelum_single_product_section', [
        'title'    => __('Single Product Settings', 'webassets'),
        'priority' => 39,
    ]);

    $wp_customize->add_setting('wc_tax_shipping_note', [
        'default'           => 'Inclusive of all taxes. Free Pan-India shipping on orders above ₹999.',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('wc_tax_shipping_note', [
        'label'   => __('Tax & Shipping Note (below price)', 'webassets'),
        'section' => 'jhelum_single_product_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('wc_guarantee_title', [
        'default'           => '100% Pure & Lab-Tested Guarantee',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('wc_guarantee_title', [
        'label'   => __('Guarantee Box Title', 'webassets'),
        'section' => 'jhelum_single_product_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('wc_guarantee_subtitle', [
        'default'           => 'Authentic Kashmiri origin by Green Valley Products — zero fillers or heavy metals.',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('wc_guarantee_subtitle', [
        'label'   => __('Guarantee Box Subtitle', 'webassets'),
        'section' => 'jhelum_single_product_section',
        'type'    => 'textarea',
    ]);

    $default_pills = [
        1 => '✓ 100% Kashmiri Origin',
        2 => '✓ Lab Certified',
        3 => '✓ FSSAI Licensed',
        4 => '✓ No Fillers',
        5 => '✓ Pan-India Delivery',
        6 => '',
    ];

    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("wc_benefit_pill_{$i}", [
            'default'           => $default_pills[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("wc_benefit_pill_{$i}", [
            'label'       => sprintf(__('Benefit Tag %d (leave blank to hide)', 'webassets'), $i),
            'section'     => 'jhelum_single_product_section',
            'type'        => 'text',
        ]);
    }
}

/**
 * 4. Per-Product Meta Box (Top Benefit Badge, How to Use, Specifications)
 */
add_action('add_meta_boxes', 'jhelum_product_meta_boxes');
function jhelum_product_meta_boxes()
{
    add_meta_box(
        'jhelum_product_details_box',
        __('Jhelum Product Details (Badge, How to Use & Specifications)', 'webassets'),
        'jhelum_product_meta_box_cb',
        'product',
        'normal',
        'default'
    );
}

function jhelum_product_meta_box_cb($post)
{
    wp_nonce_field('jhelum_product_meta_action', 'jhelum_product_meta_nonce');
    $badge  = get_post_meta($post->ID, '_jhelum_top_benefit_badge', true);
    $how_to = get_post_meta($post->ID, '_jhelum_how_to_use', true);
    $specs  = get_post_meta($post->ID, '_jhelum_specifications', true);
    ?>
    <p>
        <label for="jhelum_top_benefit_badge"><strong><?php esc_html_e('Top Highlight Badge (shown above title):', 'webassets'); ?></strong></label><br>
        <input type="text" id="jhelum_top_benefit_badge" name="jhelum_top_benefit_badge" value="<?php echo esc_attr($badge); ?>" class="widefat" placeholder="e.g., ⚡ STAMINA &amp; VITALITY (defaults to 100% PURE KASHMIRI if empty)">
    </p>
    <p>
        <label for="jhelum_how_to_use"><strong><?php esc_html_e('How to Use Tab Content (HTML or plain text, one step per line):', 'webassets'); ?></strong></label><br>
        <textarea id="jhelum_how_to_use" name="jhelum_how_to_use" rows="5" class="widefat" placeholder="Leave blank to use default instructions, or enter custom steps here..."><?php echo esc_textarea($how_to); ?></textarea>
    </p>
    <p>
        <label for="jhelum_specifications"><strong><?php esc_html_e('Specifications Tab (one per line in "Label | Value" format):', 'webassets'); ?></strong></label><br>
        <textarea id="jhelum_specifications" name="jhelum_specifications" rows="6" class="widefat" placeholder="Brand | Jhelum (by Green Valley Products)&#10;Net Weight | 20g&#10;Origin | Kashmir, India&#10;Fulvic Acid | 60%+"><?php echo esc_textarea($specs); ?></textarea>
    </p>
    <?php
}

add_action('save_post_product', 'jhelum_save_product_meta');
function jhelum_save_product_meta($post_id)
{
    if (!isset($_POST['jhelum_product_meta_nonce']) || !wp_verify_nonce($_POST['jhelum_product_meta_nonce'], 'jhelum_product_meta_action')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['jhelum_top_benefit_badge'])) {
        update_post_meta($post_id, '_jhelum_top_benefit_badge', sanitize_text_field($_POST['jhelum_top_benefit_badge']));
    }
    if (isset($_POST['jhelum_how_to_use'])) {
        update_post_meta($post_id, '_jhelum_how_to_use', wp_kses_post($_POST['jhelum_how_to_use']));
    }
    if (isset($_POST['jhelum_specifications'])) {
        update_post_meta($post_id, '_jhelum_specifications', sanitize_textarea_field($_POST['jhelum_specifications']));
    }
}

/**
 * 5. Top Badges (Category + Custom Per-Product Highlight Badge) above Title
 */
add_action('woocommerce_single_product_summary', 'jhelum_single_top_badges', 4);
function jhelum_single_top_badges()
{
    global $product;
    if (!$product) {
        return;
    }
    $terms         = get_the_terms($product->get_id(), 'product_cat');
    $cat_name      = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Kashmiri Wellness';
    $custom_badge  = get_post_meta($product->get_id(), '_jhelum_top_benefit_badge', true);
    $benefit_label = !empty($custom_badge) ? $custom_badge : '⚡ 100% PURE KASHMIRI';
    ?>
    <div class="jhelum-top-badges">
        <span class="jhelum-badge-cat"><?php echo esc_html(strtoupper($cat_name)); ?></span>
        <span class="jhelum-badge-benefit"><?php echo esc_html($benefit_label); ?></span>
    </div>
    <?php
}

/**
 * 6. Actual Rating + Actual Review Count + In Stock Pill (right below title)
 */
add_action('woocommerce_single_product_summary', 'jhelum_single_rating_stock_row', 9);
function jhelum_single_rating_stock_row()
{
    global $product;
    if (!$product) {
        return;
    }
    $review_count = (int) $product->get_review_count();
    $avg_rating   = (float) $product->get_average_rating();
    $filled_stars = $review_count > 0 ? (int) round($avg_rating) : 0;
    $in_stock     = $product->is_in_stock();
    ?>
    <div class="jhelum-rating-stock-row">
        <div class="jhelum-rating-pill">
            <span class="jhelum-stars" aria-label="<?php echo esc_attr($avg_rating); ?> out of 5">
                <?php
                for ($s = 1; $s <= 5; $s++) {
                    echo $s <= $filled_stars ? '&#9733;' : '&#9734;';
                }
                ?>
            </span>
            <?php if ($review_count > 0) : ?>
                <span class="jhelum-rating-num"><?php echo esc_html(number_format($avg_rating, 1)); ?></span>
                <a href="#reviews" class="jhelum-review-count">
                    (<?php echo esc_html($review_count); ?> <?php echo esc_html(_n('review', 'reviews', $review_count, 'webassets')); ?>)
                </a>
            <?php else : ?>
                <a href="#reviews" class="jhelum-review-count">(0 reviews — Be the first to review)</a>
            <?php endif; ?>
        </div>
        <span class="jhelum-stock-badge <?php echo $in_stock ? 'in-stock' : 'out-of-stock'; ?>">
            <?php echo $in_stock ? '&#10003; In Stock' : 'Out of Stock'; ?>
        </span>
    </div>
    <?php
}

/**
 * 7. Discount Percentage Badge + Customizer Tax/Shipping Note below Price
 */
add_action('woocommerce_single_product_summary', 'jhelum_single_price_extras', 11);
function jhelum_single_price_extras()
{
    global $product;
    if (!$product) {
        return;
    }
    $regular  = (float) $product->get_regular_price();
    $sale     = (float) $product->get_sale_price();
    $tax_note = get_theme_mod('wc_tax_shipping_note', 'Inclusive of all taxes. Free Pan-India shipping on orders above ₹999.');
    ?>
    <div class="jhelum-price-meta">
        <?php if ($product->is_on_sale() && $regular > 0 && $sale > 0 && $regular > $sale) :
            $discount = round((($regular - $sale) / $regular) * 100);
        ?>
            <span class="jhelum-save-badge">SAVE <?php echo esc_html($discount); ?>%</span>
        <?php endif; ?>
        <?php if (!empty($tax_note)) : ?>
            <span class="jhelum-tax-note"><?php echo esc_html($tax_note); ?></span>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * 8. Quantity - / + Stepper Buttons
 */
add_action('woocommerce_before_quantity_input_field', 'jhelum_qty_minus_button');
function jhelum_qty_minus_button()
{
    if (is_product()) {
        echo '<button type="button" class="jhelum-qty-btn jhelum-qty-minus" aria-label="Decrease quantity">-</button>';
    }
}

add_action('woocommerce_after_quantity_input_field', 'jhelum_qty_plus_button');
function jhelum_qty_plus_button()
{
    if (is_product()) {
        echo '<button type="button" class="jhelum-qty-btn jhelum-qty-plus" aria-label="Increase quantity">+</button>';
    }
}

/**
 * 9. Direct "Buy Now" Button next to "Add to Cart"
 */
add_action('woocommerce_after_add_to_cart_button', 'jhelum_buy_now_button');
function jhelum_buy_now_button()
{
    global $product;
    if (!$product || !$product->is_in_stock()) {
        return;
    }
    ?>
    <button type="submit" name="jhelum_buy_now" value="1" class="button alt jhelum-buy-now-btn">
        &#9889; Buy Now
    </button>
    <?php
}

/**
 * 10. Dynamic Guarantee Box, Benefit Pills (Customizer) & Share / Wishlist Bar
 */
add_action('woocommerce_single_product_summary', 'jhelum_single_trust_and_share', 35);
function jhelum_single_trust_and_share()
{
    $product_url    = get_permalink();
    $guarantee_ttl  = get_theme_mod('wc_guarantee_title', '100% Pure & Lab-Tested Guarantee');
    $guarantee_sub  = get_theme_mod('wc_guarantee_subtitle', 'Authentic Kashmiri origin by Green Valley Products — zero fillers or heavy metals.');
    $default_pills  = [
        1 => '✓ 100% Kashmiri Origin',
        2 => '✓ Lab Certified',
        3 => '✓ FSSAI Licensed',
        4 => '✓ No Fillers',
        5 => '✓ Pan-India Delivery',
        6 => '',
    ];
    ?>
    <?php if (!empty($guarantee_ttl) || !empty($guarantee_sub)) : ?>
    <div class="jhelum-guarantee-box">
        <div class="jhelum-guarantee-icon">&#128737;</div>
        <div class="jhelum-guarantee-text">
            <?php if (!empty($guarantee_ttl)) : ?><strong><?php echo esc_html($guarantee_ttl); ?></strong><?php endif; ?>
            <?php if (!empty($guarantee_sub)) : ?><span><?php echo esc_html($guarantee_sub); ?></span><?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="jhelum-benefit-pills">
        <?php
        for ($i = 1; $i <= 6; $i++) {
            $pill = get_theme_mod("wc_benefit_pill_{$i}", $default_pills[$i]);
            if (!empty($pill)) {
                echo '<span>' . esc_html($pill) . '</span>';
            }
        }
        ?>
    </div>

    <div class="jhelum-share-wishlist">
        <span class="jhelum-share-label">Share:</span>
        <button type="button" class="jhelum-action-link jhelum-copy-link" data-url="<?php echo esc_url($product_url); ?>">
            &#128279; Copy Link
        </button>
        <a href="<?php echo esc_url(home_url('/wishlist/')); ?>" class="jhelum-action-link">
            &#9825; Wishlist
        </a>
    </div>
    <?php
}

/**
 * 11. Add "How to Use" and "Specifications" Tabs (Per-Product Meta with Fallback)
 */
add_filter('woocommerce_product_tabs', 'jhelum_custom_product_tabs');
function jhelum_custom_product_tabs($tabs)
{
    $tabs['how_to_use'] = [
        'title'    => __('How to Use', 'webassets'),
        'priority' => 20,
        'callback' => 'jhelum_how_to_use_tab_content',
    ];

    $tabs['specifications'] = [
        'title'    => __('Specifications', 'webassets'),
        'priority' => 25,
        'callback' => 'jhelum_specifications_tab_content',
    ];

    return $tabs;
}

function jhelum_how_to_use_tab_content()
{
    global $product;
    $custom_how_to = $product ? get_post_meta($product->get_id(), '_jhelum_how_to_use', true) : '';

    echo '<h3>How to Use</h3>';
    if (!empty($custom_how_to)) {
        echo wp_kses_post(wpautop($custom_how_to));
        return;
    }

    $title_lower = strtolower($product ? $product->get_name() : '');
    if (strpos($title_lower, 'saffron') !== false) {
        echo '<ul>
            <li>Soak 3–5 strands of Jhelum Kashmiri Saffron in 2 tablespoons of warm milk or water for 15–20 minutes to release its rich golden color and aroma.</li>
            <li>Add to warm milk, kahwa, desserts, or biryani for authentic Kashmiri flavor and wellness benefits.</li>
        </ul>';
    } elseif (strpos($title_lower, 'honey') !== false) {
        echo '<ul>
            <li>Take 1–2 teaspoons daily with lukewarm water in the morning, or drizzle over herbal tea, toast, and fruits.</li>
            <li>Avoid boiling raw honey to preserve its natural enzymes and antioxidants.</li>
        </ul>';
    } else {
        echo '<ul>
            <li>Take a pea-sized portion (approx. 250mg–500mg) using the provided spoon.</li>
            <li>Dissolve completely in a glass of lukewarm water or warm milk.</li>
            <li>Consume once or twice daily, preferably in the morning or 30 minutes before a workout.</li>
        </ul>';
    }
}

function jhelum_specifications_tab_content()
{
    global $product;
    $custom_specs = $product ? get_post_meta($product->get_id(), '_jhelum_specifications', true) : '';
    ?>
    <h3>Product Specifications</h3>
    <table class="shop_attributes jhelum-specs-table">
        <?php
        if (!empty($custom_specs)) :
            $lines = preg_split('/\r\n|\r|\n/', trim($custom_specs));
            foreach ($lines as $line) :
                if (strpos($line, '|') !== false) :
                    list($label, $val) = array_map('trim', explode('|', $line, 2));
        ?>
                    <tr>
                        <th><?php echo esc_html($label); ?></th>
                        <td><?php echo esc_html($val); ?></td>
                    </tr>
        <?php
                endif;
            endforeach;
        else :
        ?>
            <tr>
                <th>Brand</th>
                <td>Jhelum (by Green Valley Products)</td>
            </tr>
            <tr>
                <th>Origin</th>
                <td>Kashmir, Jammu &amp; Kashmir, India</td>
            </tr>
            <tr>
                <th>Product</th>
                <td><?php echo esc_html($product ? $product->get_name() : ''); ?></td>
            </tr>
            <tr>
                <th>Purity</th>
                <td>100% Natural, Lab-Tested, Zero Additives</td>
            </tr>
            <tr>
                <th>Shipping</th>
                <td>Pan-India Express Delivery</td>
            </tr>
        <?php endif; ?>
    </table>
    <?php
}

/**
 * 13. Make Checkout Phone Number Mandatory (Classic & Block Checkout)
 */
add_filter('woocommerce_billing_fields', 'jhelum_require_billing_phone');
function jhelum_require_billing_phone($fields)
{
    if (isset($fields['billing_phone'])) {
        $fields['billing_phone']['required'] = true;
    }
    return $fields;
}

add_filter('woocommerce_get_country_locale_default', 'jhelum_require_locale_phone');
function jhelum_require_locale_phone($locale)
{
    $locale['phone']['required'] = true;
    return $locale;
}

/**
 * 14. Render Product FAQ Accordion below Single Product Tabs
 */
add_action('woocommerce_after_single_product_summary', 'jhelum_single_product_faq', 15);
function jhelum_single_product_faq()
{
    if (function_exists('jhelum_render_faq_accordion')) {
        jhelum_render_faq_accordion('Product FAQs', 'Common Questions');
    }
}
add_action('wp_footer', 'jhelum_single_product_scripts');
function jhelum_single_product_scripts()
{
    if (!is_product()) {
        return;
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.jhelum-qty-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const wrapper = btn.closest('.quantity');
                    if (!wrapper) return;
                    const input = wrapper.querySelector('input.qty');
                    if (!input) return;
                    const min = parseFloat(input.getAttribute('min')) || 1;
                    const max = parseFloat(input.getAttribute('max')) || 999;
                    let val = parseFloat(input.value) || min;
                    if (btn.classList.contains('jhelum-qty-plus')) {
                        if (val < max) val += 1;
                    } else {
                        if (val > min) val -= 1;
                    }
                    input.value = val;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            const copyBtn = document.querySelector('.jhelum-copy-link');
            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    const url = copyBtn.getAttribute('data-url') || window.location.href;
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(url).then(function () {
                            copyBtn.textContent = '✓ Link Copied!';
                            setTimeout(function () {
                                copyBtn.innerHTML = '&#128279; Copy Link';
                            }, 2000);
                        });
                    }
                });
            }
        });
    </script>
    <?php
}
