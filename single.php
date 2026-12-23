<?php
/**
 * Single Blog Post Template
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white p-4 p-md-5 rounded-4 border'); ?>>
                    <header class="entry-header mb-4">
                        <p class="text-muted small mb-2">
                            <?php echo esc_html(get_the_date()); ?> &bull; <?php the_category(', '); ?>
                        </p>
                        <?php the_title('<h1 class="page-title">', '</h1>'); ?>
                    </header>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-4">
                            <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded-3']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <?php
                        if (comments_open() || get_comments_number()) {
                            comments_template();
                        }
                        ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
