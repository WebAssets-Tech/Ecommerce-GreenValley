<?php
/**
 * Team Members Custom Post Type
 * Powers the homepage Our Team section (.ayur-team-sec).
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_register_team_cpt()
{
    $labels = [
        'name'               => __('Team Members', 'webassets'),
        'singular_name'      => __('Team Member', 'webassets'),
        'menu_name'          => __('Our Team', 'webassets'),
        'add_new'            => __('Add New Member', 'webassets'),
        'add_new_item'       => __('Add New Team Member', 'webassets'),
        'edit_item'          => __('Edit Team Member', 'webassets'),
        'new_item'           => __('New Team Member', 'webassets'),
        'view_item'          => __('View Team Member', 'webassets'),
        'all_items'          => __('All Team Members', 'webassets'),
        'search_items'       => __('Search Team Members', 'webassets'),
        'not_found'          => __('No team members found.', 'webassets'),
        'not_found_in_trash' => __('No team members found in Trash.', 'webassets'),
    ];

    register_post_type('team_member', [
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => ['title', 'thumbnail', 'page-attributes'],
    ]);
}
add_action('init', 'webassets_register_team_cpt');

function webassets_team_meta_boxes()
{
    add_meta_box(
        'team_member_details',
        __('Team Member Role & Social Links', 'webassets'),
        'webassets_team_meta_box_cb',
        'team_member',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'webassets_team_meta_boxes');

function webassets_team_meta_box_cb($post)
{
    wp_nonce_field('webassets_team_nonce_action', 'webassets_team_nonce');
    $role      = get_post_meta($post->ID, '_team_role', true);
    $facebook  = get_post_meta($post->ID, '_team_facebook', true);
    $twitter   = get_post_meta($post->ID, '_team_twitter', true);
    $pinterest = get_post_meta($post->ID, '_team_pinterest', true);
    $instagram = get_post_meta($post->ID, '_team_instagram', true);
    ?>
    <p>
        <label for="team_role"><strong><?php esc_html_e('Role / Designation:', 'webassets'); ?></strong></label><br>
        <input type="text" id="team_role" name="team_role" value="<?php echo esc_attr($role); ?>" class="widefat" placeholder="e.g., Founder &amp; Quality Lead">
    </p>
    <p>
        <label for="team_facebook"><strong><?php esc_html_e('Facebook URL:', 'webassets'); ?></strong></label><br>
        <input type="url" id="team_facebook" name="team_facebook" value="<?php echo esc_url($facebook); ?>" class="widefat" placeholder="https://facebook.com/...">
    </p>
    <p>
        <label for="team_twitter"><strong><?php esc_html_e('Twitter / X URL:', 'webassets'); ?></strong></label><br>
        <input type="url" id="team_twitter" name="team_twitter" value="<?php echo esc_url($twitter); ?>" class="widefat" placeholder="https://x.com/...">
    </p>
    <p>
        <label for="team_pinterest"><strong><?php esc_html_e('Pinterest URL:', 'webassets'); ?></strong></label><br>
        <input type="url" id="team_pinterest" name="team_pinterest" value="<?php echo esc_url($pinterest); ?>" class="widefat" placeholder="https://pinterest.com/...">
    </p>
    <p>
        <label for="team_instagram"><strong><?php esc_html_e('Instagram URL:', 'webassets'); ?></strong></label><br>
        <input type="url" id="team_instagram" name="team_instagram" value="<?php echo esc_url($instagram); ?>" class="widefat" placeholder="https://instagram.com/...">
    </p>
    <?php
}

function webassets_save_team_meta($post_id)
{
    if (!isset($_POST['webassets_team_nonce']) || !wp_verify_nonce($_POST['webassets_team_nonce'], 'webassets_team_nonce_action')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['team_role'])) {
        update_post_meta($post_id, '_team_role', sanitize_text_field($_POST['team_role']));
    }

    $social_fields = [
        'team_facebook'  => '_team_facebook',
        'team_twitter'   => '_team_twitter',
        'team_pinterest' => '_team_pinterest',
        'team_instagram' => '_team_instagram',
    ];

    foreach ($social_fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $meta_key, esc_url_raw($_POST[$input]));
        }
    }
}
add_action('save_post_team_member', 'webassets_save_team_meta');
