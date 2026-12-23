<?php
/**
 * Wellness / Care Categories Custom Post Type
 * Powers the homepage category slider (.ayur-care-slider).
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
        __('Category Link Settings', 'webassets'),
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
    $link = get_post_meta($post->ID, '_category_link', true);
    ?>
    <p>
        <label for="jhelum_category_link"><strong><?php esc_html_e('Target URL (Optional):', 'webassets'); ?></strong></label><br>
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
    if (isset($_POST['jhelum_category_link'])) {
        update_post_meta($post_id, '_category_link', esc_url_raw($_POST['jhelum_category_link']));
    }
}
add_action('save_post_jhelum_category', 'webassets_save_category_meta');
