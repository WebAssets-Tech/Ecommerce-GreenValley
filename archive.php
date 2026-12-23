<?php
/**
 * Archive Template (Categories, Tags, Dates)
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">
            <header class="mb-4">
                <?php the_archive_title('<h1 class="page-title">', '</h1>'); ?>
                <?php the_archive_description('<p class="text-muted">', '</p>'); ?>
            </header>

            <?php if (have_posts()) : ?>
                <div class="row g-4">
                    <?php while (have_posts()) : the_post(); ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="ayur-blog-box h-100 bg-white p-3 rounded-4 border">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="ayur-blog-img mb-3">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large', ['class' => 'img-fluid rounded-3']); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="ayur-blog-text">
                                    <p class="small text-muted mb-1"><?php echo esc_html(get_the_date()); ?></p>
                                    <h3 class="h5 mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <p class="small text-muted mb-0"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="mt-4">
                    <?php the_posts_pagination(); ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e('No posts found.', 'webassets'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
get_footer();
