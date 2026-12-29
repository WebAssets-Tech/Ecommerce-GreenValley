<?php
/**
 * Homepage Customizer Settings for Green Valley Products (Jhelum)
 * Controls all non-CPT, non-WooCommerce sections on index.php and footer.php.
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function webassets_homepage_customize_register($wp_customize)
{
    // =========================================================================
    // 1. Hero / Banner Section
    // =========================================================================
    $wp_customize->add_section('hero_section', [
        'title'    => __('Hero / Banner Section', 'webassets'),
        'priority' => 31,
    ]);

    $wp_customize->add_setting('hero_headline', [
        'default'           => 'Pure Kashmiri &amp; Himalayan <span>Shilajit</span> — Direct From The Valley',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('hero_headline', [
        'label'       => __('Hero Headline (HTML allowed for <span>)', 'webassets'),
        'section'     => 'hero_section',
        'type'        => 'textarea',
    ]);

    $wp_customize->add_setting('hero_description', [
        'default'           => 'Experience authentic, lab-tested Jhelum Shilajit resin, hand-harvested Pampore Saffron, and raw Himalayan Honey by Green Valley Products. Delivered fresh from Kashmir to every corner of India.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('hero_description', [
        'label'   => __('Hero Description', 'webassets'),
        'section' => 'hero_section',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting('hero_btn_text', [
        'default'           => 'Shop Jhelum Shilajit',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_btn_text', [
        'label'   => __('Hero Button Text', 'webassets'),
        'section' => 'hero_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('hero_btn_url', [
        'default'           => '#top-products',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('hero_btn_url', [
        'label'   => __('Hero Button URL', 'webassets'),
        'section' => 'hero_section',
        'type'    => 'url',
    ]);

    for ($i = 1; $i <= 5; $i++) {
        $setting_id = 'hero_slide_' . $i;
        $wp_customize->add_setting($setting_id, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $setting_id, [
            'label'   => sprintf(__('Banner Slide Image %d', 'webassets'), $i),
            'section' => 'hero_section',
        ]));
    }

    // =========================================================================
    // 2. Who We Are / About Section
    // =========================================================================
    $wp_customize->add_section('about_section', [
        'title'    => __('About / Who We Are Section', 'webassets'),
        'priority' => 32,
    ]);

    $wp_customize->add_setting('about_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image', [
        'label'   => __('About Section Image', 'webassets'),
        'section' => 'about_section',
    ]));

    $about_fields = [
        'about_exp_number'  => ['label' => 'Experience Number', 'default' => '10', 'type' => 'text', 'sanitize' => 'sanitize_text_field'],
        'about_exp_label'   => ['label' => 'Experience Label', 'default' => 'Years of Kashmiri Heritage', 'type' => 'text', 'sanitize' => 'sanitize_text_field'],
        'about_subtitle'    => ['label' => 'Subtitle', 'default' => 'Who We Are', 'type' => 'text', 'sanitize' => 'sanitize_text_field'],
        'about_heading'     => ['label' => 'Heading', 'default' => 'Green Valley Products — Authentic Kashmir Wellness', 'type' => 'text', 'sanitize' => 'sanitize_text_field'],
        'about_description' => ['label' => 'Description', 'default' => 'Born in the heart of Kashmir, Green Valley Products brings the purest treasures of the Himalayas to households across India under our flagship brand, Jhelum. From high-altitude Shilajit resin to GI-tagged Pampore Saffron and raw forest honey, every jar is ethically harvested, rigorously lab-tested, and packed without additives or preservatives.', 'type' => 'textarea', 'sanitize' => 'sanitize_textarea_field'],
        'about_btn_text'    => ['label' => 'Button Text', 'default' => 'Know More', 'type' => 'text', 'sanitize' => 'sanitize_text_field'],
        'about_btn_url'     => ['label' => 'Button URL', 'default' => '/about/', 'type' => 'url', 'sanitize' => 'esc_url_raw'],
    ];

    foreach ($about_fields as $key => $cfg) {
        $wp_customize->add_setting($key, [
            'default'           => $cfg['default'],
            'sanitize_callback' => $cfg['sanitize'],
        ]);
        $wp_customize->add_control($key, [
            'label'   => __($cfg['label'], 'webassets'),
            'section' => 'about_section',
            'type'    => $cfg['type'],
        ]);
    }

    // =========================================================================
    // 3. Stats / Achievement Section
    // =========================================================================
    $wp_customize->add_section('stats_section', [
        'title'    => __('Stats / Achievements Section', 'webassets'),
        'priority' => 33,
    ]);

    $wp_customize->add_setting('stats_subtitle', [
        'default'           => 'Our Pan-India Reach',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('stats_subtitle', [
        'label'   => __('Section Subtitle', 'webassets'),
        'section' => 'stats_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('stats_heading', [
        'default'           => 'Pure Kashmir Quality, Trusted Nationwide',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('stats_heading', [
        'label'   => __('Section Heading', 'webassets'),
        'section' => 'stats_section',
        'type'    => 'text',
    ]);

    $default_stats = [
        1 => ['number' => '10', 'label' => 'Years Experience'],
        2 => ['number' => '10000', 'label' => 'Happy Customers'],
        3 => ['number' => '28', 'label' => 'States Delivered'],
        4 => ['number' => '100%', 'label' => 'Lab-Tested Purity'],
    ];

    foreach ($default_stats as $i => $stat) {
        $wp_customize->add_setting("stat_{$i}_icon", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "stat_{$i}_icon", [
            'label'   => sprintf(__('Stat %d Icon', 'webassets'), $i),
            'section' => 'stats_section',
        ]));

        $wp_customize->add_setting("stat_{$i}_number", [
            'default'           => $stat['number'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("stat_{$i}_number", [
            'label'   => sprintf(__('Stat %d Number (e.g. 25 or 100%%)', 'webassets'), $i),
            'section' => 'stats_section',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting("stat_{$i}_label", [
            'default'           => $stat['label'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("stat_{$i}_label", [
            'label'   => sprintf(__('Stat %d Label', 'webassets'), $i),
            'section' => 'stats_section',
            'type'    => 'text',
        ]);
    }

    // =========================================================================
    // 4. Why Choose Us / Best For You Section
    // =========================================================================
    $wp_customize->add_section('why_section', [
        'title'    => __('Why Jhelum / Best For You Section', 'webassets'),
        'priority' => 34,
    ]);

    $wp_customize->add_setting('why_subtitle', [
        'default'           => 'Best For You',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('why_subtitle', [
        'label'   => __('Section Subtitle', 'webassets'),
        'section' => 'why_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('why_heading', [
        'default'           => 'Why Jhelum by Green Valley',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('why_heading', [
        'label'   => __('Section Heading', 'webassets'),
        'section' => 'why_section',
        'type'    => 'text',
    ]);

    $default_why_cards = [
        1 => ['title' => '100% Kashmiri Origin', 'desc' => 'Sourced directly from high-altitude Himalayan rocks and pristine Kashmir valleys.'],
        2 => ['title' => 'Lab-Tested Purity', 'desc' => 'Tested for heavy metals and rich fulvic acid content for complete safety.'],
        3 => ['title' => 'Traditional Purification', 'desc' => 'Slow-processed using age-old methods to preserve natural potency.'],
        4 => ['title' => 'Pan-India Delivery', 'desc' => 'Fast, tracked shipping from Kashmir to every state across India.'],
    ];

    foreach ($default_why_cards as $i => $card) {
        $wp_customize->add_setting("why_card_{$i}_icon", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "why_card_{$i}_icon", [
            'label'   => sprintf(__('Feature Card %d Icon', 'webassets'), $i),
            'section' => 'why_section',
        ]));

        $wp_customize->add_setting("why_card_{$i}_title", [
            'default'           => $card['title'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("why_card_{$i}_title", [
            'label'   => sprintf(__('Feature Card %d Title', 'webassets'), $i),
            'section' => 'why_section',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting("why_card_{$i}_desc", [
            'default'           => $card['desc'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        $wp_customize->add_control("why_card_{$i}_desc", [
            'label'   => sprintf(__('Feature Card %d Description', 'webassets'), $i),
            'section' => 'why_section',
            'type'    => 'textarea',
        ]);
    }

    $wp_customize->add_setting('why_content_heading', [
        'default'           => 'Experience The Power of Pure Himalayan Shilajit',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('why_content_heading', [
        'label'   => __('Right Column Heading', 'webassets'),
        'section' => 'why_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('why_content_desc', [
        'default'           => 'Jhelum Shilajit by Green Valley Products is harvested from high-altitude Himalayan ranges and purified to retain maximum fulvic acid and trace minerals. Whether you are looking for daily stamina, faster recovery, or natural vitality, our Kashmiri Shilajit, Saffron, and Honey deliver uncompromising purity.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('why_content_desc', [
        'label'   => __('Right Column Description', 'webassets'),
        'section' => 'why_section',
        'type'    => 'textarea',
    ]);

    $default_bullets = [
        1 => 'Rich in natural Fulvic Acid (60%+) &amp; 84+ trace minerals.',
        2 => 'Zero heavy metals, fillers, or artificial additives.',
        3 => 'Direct farm-to-home pricing from Green Valley Products.',
        4 => 'Packed in UV-protected glass jars for maximum freshness.',
    ];

    foreach ($default_bullets as $i => $bullet) {
        $wp_customize->add_setting("why_bullet_{$i}", [
            'default'           => $bullet,
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control("why_bullet_{$i}", [
            'label'   => sprintf(__('Bullet Point %d', 'webassets'), $i),
            'section' => 'why_section',
            'type'    => 'text',
        ]);
    }

    $wp_customize->add_setting('why_btn_text', [
        'default'           => 'Read More',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('why_btn_text', [
        'label'   => __('Button Text', 'webassets'),
        'section' => 'why_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('why_btn_url', [
        'default'           => '/about/',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('why_btn_url', [
        'label'   => __('Button URL', 'webassets'),
        'section' => 'why_section',
        'type'    => 'url',
    ]);

    $wp_customize->add_setting('why_video_thumb', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'why_video_thumb', [
        'label'   => __('Video Thumbnail Image', 'webassets'),
        'section' => 'why_section',
    ]));

    $wp_customize->add_setting('why_video_url', [
        'default'           => 'https://www.youtube.com/embed/hJTmi9euoNg?autoplay=1&mute=1',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('why_video_url', [
        'label'   => __('Video Embed URL', 'webassets'),
        'section' => 'why_section',
        'type'    => 'url',
    ]);

    // =========================================================================
    // 5. Section Headings (Testimonials, Team, Blog)
    // =========================================================================
    $heading_sections = [
        'testimonial_section_settings' => [
            'title'    => 'Testimonials Section Settings',
            'priority' => 35,
            'sub_key'  => 'testimonial_subtitle',
            'sub_def'  => 'Our Testimonials',
            'head_key' => 'testimonial_heading',
            'head_def' => 'What Our Customers Say Across India',
        ],
        'team_section_settings' => [
            'title'    => 'Team Section Settings',
            'priority' => 36,
            'sub_key'  => 'team_subtitle',
            'sub_def'  => 'Our Team',
            'head_key' => 'team_heading',
            'head_def' => 'Trusted &amp; Dedicated Team',
        ],
        'blog_section_settings' => [
            'title'    => 'Blog Section Settings',
            'priority' => 37,
            'sub_key'  => 'blog_subtitle',
            'sub_def'  => 'Kashmir Wellness Journal',
            'head_key' => 'blog_heading',
            'head_def' => 'Guides &amp; Purity Insights',
        ],
    ];

    foreach ($heading_sections as $sec_id => $cfg) {
        $wp_customize->add_section($sec_id, [
            'title'    => __($cfg['title'], 'webassets'),
            'priority' => $cfg['priority'],
        ]);

        $wp_customize->add_setting($cfg['sub_key'], [
            'default'           => $cfg['sub_def'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($cfg['sub_key'], [
            'label'   => __('Section Subtitle', 'webassets'),
            'section' => $sec_id,
            'type'    => 'text',
        ]);

        $wp_customize->add_setting($cfg['head_key'], [
            'default'           => $cfg['head_def'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($cfg['head_key'], [
            'label'   => __('Section Heading', 'webassets'),
            'section' => $sec_id,
            'type'    => 'text',
        ]);
    }

    // Enable / Disable Toggle for Our Team Section
    $wp_customize->add_setting('team_section_enabled', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('team_section_enabled', [
        'label'    => __('Show Our Team Section on Homepage', 'webassets'),
        'section'  => 'team_section_settings',
        'type'     => 'checkbox',
        'priority' => 5,
    ]);

    // =========================================================================
    // 6. Footer Extras (Newsletter, About Text, Copyright)
    // =========================================================================
    $wp_customize->add_section('footer_extras_section', [
        'title'    => __('Footer Content & Newsletter', 'webassets'),
        'priority' => 38,
    ]);

    $wp_customize->add_setting('newsletter_heading', [
        'default'           => 'Sign Up To Get Updates &amp; News About Jhelum Products..',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('newsletter_heading', [
        'label'   => __('Newsletter Heading', 'webassets'),
        'section' => 'footer_extras_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('footer_about_text', [
        'default'           => 'Green Valley Products (greenvalleyproducts.in) — Bringing authentic Jhelum Kashmiri Shilajit, Pampore Saffron, and raw Himalayan Honey from Kashmir to homes across India.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('footer_about_text', [
        'label'   => __('Footer Brand Description', 'webassets'),
        'section' => 'footer_extras_section',
        'type'    => 'textarea',
    ]);

    $wp_customize->add_setting('footer_copyright_text', [
        'default'           => 'Copyright © ' . date('Y') . '. All Rights Reserved. Green Valley Products (Jhelum).',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('footer_copyright_text', [
        'label'   => __('Copyright Text', 'webassets'),
        'section' => 'footer_extras_section',
        'type'    => 'text',
    ]);

    // =========================================================================
    // 7. Announcement Bar (Topbar)
    // =========================================================================
    $wp_customize->add_section('announcement_bar_section', [
        'title'    => __('Announcement Bar (Topbar)', 'webassets'),
        'priority' => 29,
    ]);

    $wp_customize->add_setting('announcement_bar_enabled', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('announcement_bar_enabled', [
        'label'   => __('Enable Announcement Bar', 'webassets'),
        'section' => 'announcement_bar_section',
        'type'    => 'checkbox',
    ]);

    $wp_customize->add_setting('announcement_bar_text', [
        'default'           => 'Free Pan-India Shipping on Orders Above ₹999 | 100% Lab-Tested Kashmiri Purity | COD Available',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('announcement_bar_text', [
        'label'   => __('Announcement Text', 'webassets'),
        'section' => 'announcement_bar_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('announcement_bar_link', [
        'default'           => '/shop/',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('announcement_bar_link', [
        'label'   => __('Announcement Link URL (Optional)', 'webassets'),
        'section' => 'announcement_bar_section',
        'type'    => 'url',
    ]);

    // =========================================================================
    // 8. Floating WhatsApp Button
    // =========================================================================
    $wp_customize->add_section('whatsapp_float_section', [
        'title'    => __('Floating WhatsApp Button', 'webassets'),
        'priority' => 40,
    ]);

    $wp_customize->add_setting('whatsapp_float_enabled', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('whatsapp_float_enabled', [
        'label'   => __('Show Floating WhatsApp Button', 'webassets'),
        'section' => 'whatsapp_float_section',
        'type'    => 'checkbox',
    ]);

    $wp_customize->add_setting('whatsapp_float_number', [
        'default'           => '919876543210',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('whatsapp_float_number', [
        'label'   => __('WhatsApp Number (with country code, no +)', 'webassets'),
        'section' => 'whatsapp_float_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('whatsapp_float_message', [
        'default'           => 'Hi Jhelum (Green Valley Products), I want to know more about your Kashmiri Shilajit, Saffron & Honey.',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('whatsapp_float_message', [
        'label'   => __('Pre-filled WhatsApp Message', 'webassets'),
        'section' => 'whatsapp_float_section',
        'type'    => 'textarea',
    ]);

    // =========================================================================
    // 9. Tracking & Analytics (Meta Pixel, CAPI & GA4)
    // =========================================================================
    $wp_customize->add_section('jhelum_tracking_section', [
        'title'    => __('Tracking (Meta Pixel, CAPI & GA4)', 'webassets'),
        'priority' => 41,
    ]);

    $wp_customize->add_setting('meta_pixel_id', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('meta_pixel_id', [
        'label'   => __('Meta Pixel ID', 'webassets'),
        'section' => 'jhelum_tracking_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('meta_capi_token', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('meta_capi_token', [
        'label'   => __('Meta Conversions API (CAPI) Access Token', 'webassets'),
        'section' => 'jhelum_tracking_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('ga4_measurement_id', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('ga4_measurement_id', [
        'label'   => __('GA4 Measurement ID (e.g., G-XXXXXXXXXX)', 'webassets'),
        'section' => 'jhelum_tracking_section',
        'type'    => 'text',
    ]);
}
add_action('customize_register', 'webassets_homepage_customize_register');
