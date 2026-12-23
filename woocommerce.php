<?php
/**
 * WooCommerce Main Wrapper Template
 * Ensures global header, footer, and theme container wrap all WooCommerce pages.
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">
            <?php woocommerce_content(); ?>
        </div>
    </div>
</section>

<?php
get_footer();
