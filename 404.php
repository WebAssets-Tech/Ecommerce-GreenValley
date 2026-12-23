<?php
/**
 * 404 Not Found Template
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content text-center py-5">
            <h1 class="display-3 fw-bold mb-3" style="color: var(--ayur-primary-color, #CD8973);">404</h1>
            <h2 class="h3 mb-3"><?php esc_html_e('Page Not Found', 'webassets'); ?></h2>
            <p class="text-muted mb-4"><?php esc_html_e('The page you are looking for might have been moved or does not exist.', 'webassets'); ?></p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="ayur-btn"><?php esc_html_e('Back to Home', 'webassets'); ?></a>
        </div>
    </div>
</section>

<?php
get_footer();
