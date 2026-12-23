<?php
/**
 * Template Name: Contact Us
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="bg-white p-4 p-md-5 rounded-4 border h-100">
                        <h5 style="color: var(--ayur-primary-color, #CD8973);">Get In Touch</h5>
                        <h1 class="page-title mb-3"><?php the_title(); ?></h1>
                        <p class="text-muted mb-4">Have questions about Jhelum Kashmiri Shilajit, Saffron, Honey, or pan-India orders? Reach out to Green Valley Products directly.</p>

                        <p class="mb-3"><strong>Address:</strong><br><?php echo esc_html(get_theme_mod('contact_address', 'Kashmir, Jammu & Kashmir, India')); ?></p>
                        <p class="mb-3"><strong>Phone / WhatsApp:</strong><br><?php echo esc_html(get_theme_mod('contact_phone', '+91 98765 43210')); ?></p>
                        <p class="mb-0"><strong>Email:</strong><br><?php echo esc_html(get_theme_mod('contact_email', 'support@greenvalleyproducts.in')); ?></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="bg-white p-4 p-md-5 rounded-4 border h-100">
                        <div class="entry-content">
                            <?php
                            while (have_posts()) :
                                the_post();
                                the_content();
                            endwhile;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
