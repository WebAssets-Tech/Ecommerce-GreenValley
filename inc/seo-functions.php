<?php
/**
 * SEO Engine for Green Valley Products — Jhelum (Kashmiri Shilajit, Saffron & Honey)
 *
 * Handles:
 * - Dynamic Document Titles (Pan-India Kashmiri & Himalayan Shilajit focus)
 * - Meta Description, Keywords, Author, Robots, Canonical
 * - OpenGraph & Twitter Cards
 * - JSON-LD Schemas (Organization, WebSite, BreadcrumbList, Article)
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Filter Document Title for Jhelum / Green Valley Products
 */
function jhelum_seo_title_filter($title)
{
    if (is_front_page() || is_home()) {
        return 'Jhelum Shilajit | Pure Kashmiri & Himalayan Shilajit — Green Valley Products';
    }

    if (is_singular()) {
        return get_the_title() . ' | Jhelum by Green Valley Products';
    }

    if (is_category() || is_tag() || is_tax()) {
        return single_term_title('', false) . ' | Jhelum — Green Valley Products';
    }

    if (is_search()) {
        return 'Search: ' . get_search_query() . ' | Green Valley Products';
    }

    return get_bloginfo('name') . ' — Pure Kashmiri Shilajit, Saffron & Honey';
}
add_filter('pre_get_document_title', 'jhelum_seo_title_filter', 99);

/**
 * Output Meta Tags, OpenGraph, Twitter Cards & JSON-LD Schemas in <head>
 */
function jhelum_seo_head_tags()
{
    $site_name   = 'Green Valley Products';
    $brand_name  = 'Jhelum';
    $site_url    = home_url('/');
    $phone       = get_theme_mod('contact_phone', '+91 98765 43210');
    $email       = get_theme_mod('contact_email', 'support@greenvalleyproducts.in');
    $address     = get_theme_mod('contact_address', 'Kashmir, Jammu & Kashmir, India');

    $default_desc = 'Shop 100% pure, lab-tested Jhelum Kashmiri Shilajit resin, Pampore Saffron, and raw Himalayan Honey by Green Valley Products. Direct from Kashmir with pan-India delivery.';
    $default_keys = 'Kashmiri Shilajit, Himalayan Shilajit, Jhelum Shilajit, Pure Shilajit Resin, Jhelum Saffron, Pampore Saffron, Jhelum Honey, Green Valley Products';

    if (is_front_page() || is_home()) {
        $title       = 'Jhelum Shilajit | Pure Kashmiri & Himalayan Shilajit — Green Valley Products';
        $description = $default_desc;
        $canonical   = $site_url;
        $og_type     = 'website';
    } elseif (is_singular()) {
        $title       = get_the_title() . ' | Jhelum by Green Valley Products';
        $excerpt     = has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_the_content()), 25);
        $description = !empty($excerpt) ? $excerpt : $default_desc;
        $canonical   = get_permalink();
        $og_type     = is_single() ? 'article' : 'website';
    } else {
        $title       = wp_get_document_title();
        $description = $default_desc;
        $canonical   = $site_url;
        $og_type     = 'website';
    }

    $og_image = get_template_directory_uri() . '/assets/images/ban-head-Image.png';
    if (is_singular() && has_post_thumbnail()) {
        $og_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
    }
    ?>
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <meta name="keywords" content="<?php echo esc_attr($default_keys); ?>">
    <meta name="author" content="<?php echo esc_attr($site_name); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo esc_url($canonical); ?>">

    <!-- OpenGraph -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="<?php echo esc_attr($og_type); ?>">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:url" content="<?php echo esc_url($canonical); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr($brand_name . ' — ' . $site_name); ?>">
    <meta property="og:image" content="<?php echo esc_url($og_image); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">

    <?php
    // Organization & WebSite Schema
    $org_schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => $site_name,
        'alternateName' => $brand_name,
        'url'      => $site_url,
        'email'    => $email,
        'telephone'=> $phone,
        'address'  => [
            '@type'           => 'PostalAddress',
            'addressRegion'   => 'Jammu & Kashmir',
            'addressCountry'  => 'IN',
            'streetAddress'   => $address,
        ],
    ];

    $website_schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        'name'            => $brand_name . ' — ' . $site_name,
        'url'             => $site_url,
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => $site_url . '?s={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    ?>
    <script type="application/ld+json"><?php echo wp_json_encode($org_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <script type="application/ld+json"><?php echo wp_json_encode($website_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php
}
add_action('wp_head', 'jhelum_seo_head_tags', 5);
