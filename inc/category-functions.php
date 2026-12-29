<?php
/**
 * Wellness / Care Categories Custom Post Type
 * Powers the homepage category slider (.ayur-care-slider).
 * Supports linking directly to any WooCommerce Product Category (product_cat)
 * or an optional custom target URL.
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_category_cpt()
{
    $labels = [
        'name'               => __('Wellness Categories', 'webassets'),
        'singular_name'      => __('Wellness Category', 'webassets'),
        'menu_name'          => __('Wellness Categories', 'webassets'),
        'add_new'            => __('Add New Category', 'webassets'),
        'add_new_item'       => __('Add New Wellness Category', 'webassets'),
        'edit_item'          => __('Edit Wellness Category', 'webassets'),
        'new_item'           => __('New Wellness Category', 'webassets'),
        'view_item'          => __('View Wellness Category', 'webassets'),
        'all_items'          => __('All Wellness Categories', 'webassets'),
        'search_items'       => __('Search Wellness Categories', 'webassets'),
        'not_found'          => __('No categories found.', 'webassets'),
        'not_found_in_trash' => __('No categories found in Trash.', 'webassets'),
    ];

    register_post_type('jhelum_category', [
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-category',
        'supports'     => ['title', 'thumbnail', 'page-attributes'],
    ]);
}
add_action('init', 'webassets_register_category_cpt');

function webassets_category_meta_boxes()
{
    add_meta_box(
        'jhelum_category_details',
        __('WooCommerce Category / Link Settings', 'webassets'),
        'webassets_category_meta_box_cb',
        'jhelum_category',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'webassets_category_meta_boxes');

function webassets_category_meta_box_cb($post)
{
    wp_nonce_field('webassets_category_nonce_action', 'webassets_category_nonce');
    $selected_cat = (int) get_post_meta($post->ID, '_wc_product_cat_id', true);
    $link         = get_post_meta($post->ID, '_category_link', true);
    $wc_cats      = taxonomy_exists('product_cat') ? get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
    ]) : [];
    ?>
    <p>
        <label for="jhelum_wc_product_cat_id"><strong><?php esc_html_e('Assign WooCommerce Product Category:', 'webassets'); ?></strong></label><br>
        <select id="jhelum_wc_product_cat_id" name="jhelum_wc_product_cat_id" class="widefat">
            <option value="0"><?php esc_html_e('— None (use Custom URL below or Shop page) —', 'webassets'); ?></option>
            <?php if (!empty($wc_cats) && !is_wp_error($wc_cats)) : ?>
                <?php foreach ($wc_cats as $term) : ?>
                    <option value="<?php echo esc_attr($term->term_id); ?>" <?php selected($selected_cat, $term->term_id); ?>>
                        <?php echo esc_html($term->name); ?> (<?php echo esc_html($term->count); ?>)
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <span class="description"><?php esc_html_e('Clicking this Wellness Category card on the homepage will open the selected WooCommerce category archive.', 'webassets'); ?></span>
    </p>
    <p>
        <label for="jhelum_category_link"><strong><?php esc_html_e('Custom Target URL (Optional override if no WC Category selected):', 'webassets'); ?></strong></label><br>
        <input type="url" id="jhelum_category_link" name="jhelum_category_link" value="<?php echo esc_url($link); ?>" class="widefat" placeholder="https://greenvalleyproducts.in/shop/">
    </p>
    <?php
}

function webassets_save_category_meta($post_id)
{
    if (!isset($_POST['webassets_category_nonce']) || !wp_verify_nonce($_POST['webassets_category_nonce'], 'webassets_category_nonce_action')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['jhelum_wc_product_cat_id'])) {
        update_post_meta($post_id, '_wc_product_cat_id', absint($_POST['jhelum_wc_product_cat_id']));
    }
    if (isset($_POST['jhelum_category_link'])) {
        update_post_meta($post_id, '_category_link', esc_url_raw($_POST['jhelum_category_link']));
    }
}
add_action('save_post_jhelum_category', 'webassets_save_category_meta');

/**
 * Helper: Resolve the clickable URL for a Wellness Category post.
 */
function jhelum_get_category_card_url($post_id)
{
    $wc_cat_id = (int) get_post_meta($post_id, '_wc_product_cat_id', true);
    if ($wc_cat_id > 0 && taxonomy_exists('product_cat')) {
        $term_link = get_term_link($wc_cat_id, 'product_cat');
        if (!is_wp_error($term_link) && !empty($term_link)) {
            return $term_link;
        }
    }

    $custom_link = get_post_meta($post_id, '_category_link', true);
    if (!empty($custom_link)) {
        return $custom_link;
    }

    return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
}
