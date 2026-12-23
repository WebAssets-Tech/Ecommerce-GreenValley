<?php
/**
 * Client Testimonials Custom Post Type
 * Powers the homepage testimonials slider (.ayur-testimonial-slider).
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_testimonial_cpt()
{
    $labels = [
        'name'               => __('Testimonials', 'webassets'),
        'singular_name'      => __('Testimonial', 'webassets'),
        'menu_name'          => __('Testimonials', 'webassets'),
        'add_new'            => __('Add New Testimonial', 'webassets'),
        'add_new_item'       => __('Add New Testimonial', 'webassets'),
        'edit_item'          => __('Edit Testimonial', 'webassets'),
        'new_item'           => __('New Testimonial', 'webassets'),
        'view_item'          => __('View Testimonial', 'webassets'),
        'all_items'          => __('All Testimonials', 'webassets'),
        'search_items'       => __('Search Testimonials', 'webassets'),
        'not_found'          => __('No testimonials found.', 'webassets'),
        'not_found_in_trash' => __('No testimonials found in Trash.', 'webassets'),
    ];

    register_post_type('testimonials', [
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => ['title', 'editor', 'thumbnail'],
    ]);
}
add_action('init', 'webassets_register_testimonial_cpt');

function webassets_testimonial_meta_boxes()
{
    add_meta_box(
        'testimonial_details',
        __('Client Details', 'webassets'),
        'webassets_testimonial_meta_box_cb',
        'testimonials',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'webassets_testimonial_meta_boxes');

function webassets_testimonial_meta_box_cb($post)
{
    wp_nonce_field('webassets_testimonial_nonce_action', 'webassets_testimonial_nonce');
    $designation = get_post_meta($post->ID, '_testimonial_designation', true);
    ?>
    <p>
        <label for="testimonial_designation"><strong><?php esc_html_e('City / Designation:', 'webassets'); ?></strong></label><br>
        <input type="text" id="testimonial_designation" name="testimonial_designation" value="<?php echo esc_attr($designation); ?>" class="widefat" placeholder="e.g., Verified Buyer — New Delhi">
    </p>
    <?php
}

function webassets_save_testimonial_meta($post_id)
{
    if (!isset($_POST['webassets_testimonial_nonce']) || !wp_verify_nonce($_POST['webassets_testimonial_nonce'], 'webassets_testimonial_nonce_action')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['testimonial_designation'])) {
        update_post_meta($post_id, '_testimonial_designation', sanitize_text_field($_POST['testimonial_designation']));
    }
}
add_action('save_post_testimonials', 'webassets_save_testimonial_meta');
