<?php

/*
 *  Author: Zahid Nazir | @tactition
 *  URL: https://www.webassets.com | @developer
 *  Email: Zahidnazir330@gmail.com
 *  Theme: WebAssets
 *  Version: 1.0.0
 *  Last Modified: 2025-03-06
 *  Description: Custom WordPress theme functions and features designed for a modern, dynamic website.
 *  Support: For support, please email webassets.tech@gmail.com
 *  License: GNU General Public License v2 or later
 *  Author Bio: Zahid Nazir is a passionate web developer and lifelong learner with a focus on PHP, WordPress, and modern web technologies. He’s dedicated to personal development, coding, and digital innovation.
 */

// add nav walker for bootstrap menu support in wordpress
function register_navwalker()
{
    require_once get_template_directory() . '/wp_bootstrap_navwalker.php';
}
add_action('after_setup_theme', 'register_navwalker'); //wrun the function after the theme is seted up or activated

// registering the menu in wordpress for providing the user to select which menu he wants to create
register_nav_menus(
    [
        "header-menu" => "Header Menu",
        "footer-menu" => "Footer Menu",
        "company-links" => "Company links",
        "footer-strip-links" => "Footer Strip Links",

    ]
);

// Bootstraps the WebAssets Licensing Engine if present
if (file_exists(get_template_directory() . '/inc/licensing/init.php')) {
    require_once get_template_directory() . '/inc/licensing/init.php';
}


function theme_customization()
{

    // Support for site logo
    add_theme_support('custom-logo', [
        "height" => 100,
        "width" => 100,
        "flex-height" => true,
        "flex-width" => true,
        "header-text" => ["site-title", "site-description"],
    ]);

    // Add Menu Support
    add_theme_support('menus');

    // Add Title Tag Support for SEO
    add_theme_support('title-tag');

    // Add Thumbnail Theme Support
    add_theme_support('post-thumbnails');

    // Add WooCommerce Support
    add_theme_support('woocommerce');

    // Add Support for Custom Backgrounds
    add_theme_support('custom-background', [
        'default-color' => 'FFF',
        'default-image' => get_template_directory_uri() . '/assets/images/bg.jpg',
    ]);
}

add_action('after_setup_theme', 'theme_customization');

// Enqueue Theme Styles and Scripts
function webassets_enqueue_assets()
{
    $theme_uri = get_template_directory_uri();

    // Google Fonts
    wp_enqueue_style(
        'webassets-google-fonts',
        'https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap',
        [],
        null
    );

    // Template CSS
    wp_enqueue_style('bootstrap', $theme_uri . '/assets/css/bootstrap.min.css', [], '5.3.0');
    wp_enqueue_style('font-awesome', $theme_uri . '/assets/css/font-awesome.min.css', [], '4.7.0');
    wp_enqueue_style('select2', $theme_uri . '/assets/css/select2.min.css', [], '4.1.0');
    wp_enqueue_style('flatpickr', $theme_uri . '/assets/css/flatpickr.min.css', [], '4.6.13');
    wp_enqueue_style('swiper-bundle', $theme_uri . '/assets/css/swiper-bundle.min.css', [], '11.0.0');
    wp_enqueue_style('ayur-main-style', $theme_uri . '/assets/css/style.css', ['bootstrap'], '1.0.0');
    wp_enqueue_style('ayur-responsive', $theme_uri . '/assets/css/responsive.css', ['ayur-main-style'], '1.0.0');
    if (class_exists('WooCommerce')) {
        wp_enqueue_style('webassets-woocommerce', $theme_uri . '/assets/css/woocommerce.css', ['ayur-responsive'], '1.0.0');
    }
    wp_enqueue_style('webassets-theme-style', get_stylesheet_uri(), ['ayur-responsive'], '1.0.0');

    // Template JS
    wp_enqueue_script('ayur-jquery', $theme_uri . '/assets/js/jquery.js', [], '3.7.1', true);
    wp_enqueue_script('bootstrap-bundle', $theme_uri . '/assets/js/bootstrap.bundle.min.js', ['ayur-jquery'], '5.3.0', true);
    wp_enqueue_script('select2', $theme_uri . '/assets/js/select2.min.js', ['ayur-jquery'], '4.1.0', true);
    wp_enqueue_script('smooth-scroll', $theme_uri . '/assets/js/SmoothScroll.min.js', ['ayur-jquery'], '1.4.10', true);
    wp_enqueue_script('flatpickr', $theme_uri . '/assets/js/flatpickr.js', ['ayur-jquery'], '4.6.13', true);
    wp_enqueue_script('vanilla-tilt', $theme_uri . '/assets/js/vanilla-tilt.min.js', [], '1.8.0', true);
    wp_enqueue_script('swiper-bundle', $theme_uri . '/assets/js/swiper-bundle.min.js', [], '11.0.0', true);
    wp_enqueue_script('ayur-custom', $theme_uri . '/assets/js/custom.js', ['ayur-jquery', 'swiper-bundle'], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'webassets_enqueue_assets');

// Custom SEO Engine & Per-Post Settings
if (file_exists(get_template_directory() . '/inc/seo-functions.php')) {
    require_once get_template_directory() . '/inc/seo-functions.php';
}

// Modular CPTs & Homepage Customizer
$inc_files = [
    '/inc/category-functions.php',
    '/inc/testimonial-functions.php',
    '/inc/team-functions.php',
    '/inc/faq-functions.php',
    '/inc/meta-pixel-tracking.php',
    '/inc/homepage-customizer.php',
];

foreach ($inc_files as $file) {
    if (file_exists(get_template_directory() . $file)) {
        require_once get_template_directory() . $file;
    }
}

if (class_exists('WooCommerce') && file_exists(get_template_directory() . '/inc/woocommerce-functions.php')) {
    require_once get_template_directory() . '/inc/woocommerce-functions.php';
}

// WebAssets AI Assistant Integration
if (file_exists(get_template_directory() . '/webassets-ai-assistant/wordpress-integration.php')) {
    require_once get_template_directory() . '/webassets-ai-assistant/wordpress-integration.php';
}

// ✅ Add Custom Footer Logo Support Using Customizer API
function webassets_customize_register($wp_customize)
{
    // Add a section for the footer logo
    $wp_customize->add_section('footer_logo_section', [
        'title' => __('Footer Logo', 'webassets'),
        'priority' => 30,
    ]);

    // Add setting for footer logo
    $wp_customize->add_setting('footer_logo', [
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'absint', // Ensures the input is an ID
        'type' => 'theme_mod',
    ]);

    // Add control to upload the footer logo
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'footer_logo', [
        'label' => __('Upload Footer Logo', 'webassets'),
        'section' => 'footer_logo_section',
        'settings' => 'footer_logo',
        'mime_type' => 'image',
    ]));

    // Add Contact Email Setting
    $wp_customize->add_setting('contact_email', [
        'default' => 'info@example.com',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('contact_email', [
        'label' => __('Contact Email', 'webassets'),
        'section' => 'title_tagline', // You can create a new section if needed
        'type' => 'email',
    ]);

    // Add Phone Setting
    $wp_customize->add_setting('contact_phone', [
        'default' => '123-456-7890',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_phone', [
        'label' => __('Contact Phone', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'text',
    ]);

    // Add Secondary Phone Setting
    $wp_customize->add_setting('contact_phone_sec', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_phone_sec', [
        'label' => __('Secondary Contact Phone', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'text',
    ]);

    // Add Address Setting
    $wp_customize->add_setting('contact_address', [
        'default' => '123 Main St, Anytown, USA',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_address', [
        'label' => __('Contact Address', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'text',
    ]);

    // Add Google Map Link Setting
    $wp_customize->add_setting('google_map_link', [
        'default' => 'https://g.co/kgs/ANjbN5N',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('google_map_link', [
        'label' => __('Google Map Link', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'url',
    ]);

    // Add Another Email Setting
    $wp_customize->add_setting('contact_email_2', [
        'default' => 'support@example.com',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('contact_email_2', [
        'label' => __('Another Email', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'email',
    ]);

    // social media link
    // Add Instagram Setting
    $wp_customize->add_setting('social_instagram', [
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_instagram', [
        'label' => __('Instagram URL', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'url',
    ]);

    // Add Twitter Setting
    $wp_customize->add_setting('social_twitter', [
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_twitter', [
        'label' => __('Twitter URL', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'url',
    ]);

    // Add WhatsApp Setting
    $wp_customize->add_setting('social_whatsapp', [
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_whatsapp', [
        'label' => __('WhatsApp URL', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'url',
    ]);

    // Add Facebook Setting
    $wp_customize->add_setting('social_facebook', [
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('social_facebook', [
        'label' => __('Facebook URL', 'webassets'),
        'section' => 'title_tagline',
        'type' => 'url',
    ]);

}
add_action('customize_register', 'webassets_customize_register');

// ✅ Function to Display Footer Logo
function get_footer_logo()
{
    $footer_logo_id = get_theme_mod('footer_logo');
    if ($footer_logo_id) {
        return wp_get_attachment_image_url($footer_logo_id, 'full');
    }
    return false;
}

// adding the sidebar support for the theme
function sidebar()
{
    register_sidebar([
        "name" => "Sidebar",
        "id" => "sidebar",
        "description" => "Sidebar Widget Area",
        "before_widget" => "<div class='widget'>",
        "after_widget" => "</div>",
        "before_title" => "<h2 class='widget-title'>",
        "after_title" => "</h2>",
    ]);

    register_sidebar([
        'name' => 'About Us Sidebar',
        'id' => 'sidebar_aboutus',
        'description' => 'Sidebar for the About Us page',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ]);

    // contact details
    register_sidebar([
        'name' => __('Phone', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Phone',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
    register_sidebar([
        'name' => __('Email', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Email',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
    register_sidebar([
        'name' => __('Address', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Address',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);

    register_sidebar([
        'name' => __('Social Media', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Social Media',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);

    // Footer Widget Area

    register_sidebar([
        'name' => __('Footer', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Footer',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
    register_sidebar([
        'name' => __('Footer 2', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Footer 2',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
    register_sidebar([
        'name' => __('Footer 3', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Footer 3',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);
    register_sidebar([
        'name' => __('Footer 4', 'html5blank'),
        'description' => __('Description for this widget-area...', 'html5blank'),
        'id' => 'Footer 4',
        'before_widget' => '<div id="%1$s" class="%2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ]);

}

add_action("widgets_init", "sidebar");
// registering the texonomy for the theme
// Services CPT is now registered in inc/service-functions.php


