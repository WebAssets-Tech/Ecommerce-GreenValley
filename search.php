<?php
/**
 * Search Results Template
 *
 * @package WebAssets
 */

get_header();
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">
            <header class="mb-4">
                <h1 class="page-title">
                    <?php printf(esc_html__('Search Results for: %s', 'webassets'), '<span>' . esc_html(get_search_query()) . '</span>'); ?>
                </h1>
            </header>

            <?php if (have_posts()) : ?>
                <div class="row g-4">
                    <?php while (have_posts()) : the_post(); ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="bg-white p-4 rounded-4 border h-100">
                                <h3 class="h5 mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p class="small text-muted mb-0"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="mt-4">
                    <?php the_posts_pagination(); ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e('Sorry, no results matched your search. Try searching for Shilajit, Saffron, or Honey.', 'webassets'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
get_footer();
