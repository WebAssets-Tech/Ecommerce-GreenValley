<?php
/**
 * Template Name: About Us
 *
 * @package WebAssets
 */

get_header();
$theme_uri = get_template_directory_uri();
$about_img = get_theme_mod('about_image');
?>

<section class="ayur-wc-page">
    <div class="container">
        <div class="ayur-wc-content">

            <!-- 1. Brand Story Hero -->
            <div class="row align-items-center g-5 mb-5">
                <div class="col-lg-6">
                    <div class="ayur-about-img position-relative">
                        <img src="<?php echo esc_url($about_img ? $about_img : $theme_uri . '/assets/images/about-img.png'); ?>" alt="Green Valley Products Kashmir" class="img-fluid rounded-4 w-100">
                        <div class="ayur-about-exp mt-3">
                            <p><?php echo esc_html(get_theme_mod('about_exp_number', '10')); ?></p>
                            <p><?php echo esc_html(get_theme_mod('about_exp_label', 'Years of Kashmiri Heritage')); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h5 style="color: var(--ayur-primary-color, #CD8973); font-weight: 600; margin-bottom: 8px;">
                        <?php echo esc_html(get_theme_mod('about_subtitle', 'Who We Are')); ?>
                    </h5>
                    <h1 class="page-title mb-3">
                        <?php echo esc_html(get_theme_mod('about_heading', 'Green Valley Products — Authentic Kashmir Wellness')); ?>
                    </h1>
                    <div class="entry-content text-muted mb-4" style="line-height: 1.8;">
                        <?php
                        $has_content = false;
                        while (have_posts()) :
                            the_post();
                            if (trim(get_the_content()) !== '') {
                                $has_content = true;
                                the_content();
                            }
                        endwhile;
                        if (!$has_content) :
                        ?>
                            <p>Born in the heart of Kashmir, <strong>Green Valley Products</strong> brings the purest treasures of the Himalayas to households across India under our flagship brand, <strong>Jhelum</strong>.</p>
                            <p>From high-altitude Kashmiri Shilajit resin to GI-tagged Pampore Mongra Saffron and raw Himalayan honey, every jar is ethically harvested, traditionally purified, rigorously lab-tested for heavy metals and fulvic acid, and packed without additives or preservatives.</p>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="ayur-btn">Shop Jhelum Collection</a>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn rounded-pill px-4 py-2 fw-semibold" style="border: 1px solid #CD8973; color: #CD8973;">Contact Us</a>
                    </div>
                </div>
            </div>

            <!-- 2. Pan-India Stats Strip -->
            <div class="bg-white border rounded-4 p-4 p-md-5 mb-5" style="border-color: var(--ayur-border-color, #FFEBE4) !important;">
                <div class="row text-center g-4">
                    <?php
                    $stat_defaults = [
                        1 => ['number' => '10+', 'label' => 'Years Experience'],
                        2 => ['number' => '10,000+', 'label' => 'Happy Customers'],
                        3 => ['number' => '28', 'label' => 'States Delivered'],
                        4 => ['number' => '100%', 'label' => 'Lab-Tested Purity'],
                    ];
                    for ($s = 1; $s <= 4; $s++) :
                        $s_num   = get_theme_mod("stat_{$s}_number", $stat_defaults[$s]['number']);
                        $s_label = get_theme_mod("stat_{$s}_label", $stat_defaults[$s]['label']);
                    ?>
                        <div class="col-6 col-md-3">
                            <h2 class="fw-bold mb-1" style="color: var(--ayur-primary-color, #CD8973); font-size: 32px;"><?php echo esc_html($s_num); ?></h2>
                            <p class="mb-0 text-muted small fw-semibold"><?php echo esc_html($s_label); ?></p>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- 3. Why Jhelum Pillars -->
            <div class="text-center mb-4">
                <h5 style="color: var(--ayur-primary-color, #CD8973); font-weight: 600;">Our Promise</h5>
                <h2 class="fw-bold" style="color: var(--ayur-banheading-color, #222222);">Why Customers Across India Trust Jhelum</h2>
            </div>
            <div class="row g-4 mb-5">
                <?php
                $pillars = [
                    ['title' => '100% Kashmiri Origin', 'desc' => 'Sourced directly from high-altitude Himalayan ranges and pristine Kashmir valleys.'],
                    ['title' => 'Lab-Tested Purity', 'desc' => 'Tested for heavy metals and rich fulvic acid content for complete safety.'],
                    ['title' => 'Traditional Purification', 'desc' => 'Slow-processed using age-old methods to preserve natural potency and minerals.'],
                    ['title' => 'Pan-India Delivery', 'desc' => 'Fast, tracked dispatch directly from Kashmir to every state across India.'],
                ];
                foreach ($pillars as $p) :
                ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-white border rounded-4 p-4 h-100 text-center" style="border-color: var(--ayur-borderbox-color, #F0F0F0) !important;">
                            <div class="mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: #F6F1ED; color: #CD8973; font-size: 20px; font-weight: 700;">&#10003;</div>
                            <h4 class="h6 fw-bold mb-2"><?php echo esc_html($p['title']); ?></h4>
                            <p class="small text-muted mb-0"><?php echo esc_html($p['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- 4. Dark Brand CTA Banner -->
            <div class="rounded-4 p-4 p-md-5 text-center text-white mb-4" style="background-color: #220F08;">
                <h2 class="fw-bold mb-2 text-white">Pure Kashmir Wellness, Delivered To Your Door</h2>
                <p class="mb-4 mx-auto" style="max-width: 620px; color: #E4D4CF;">Explore our lab-tested Jhelum Kashmiri Shilajit resin, GI-tagged Pampore Saffron, and raw Himalayan Honey by Green Valley Products.</p>
                <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="ayur-btn">Explore Products</a>
            </div>

        </div>
    </div>
</section>

<?php
if (function_exists('jhelum_render_faq_accordion')) {
    jhelum_render_faq_accordion('Frequently Asked Questions', 'About Jhelum');
}
get_footer();
