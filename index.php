<?php
/**
 * The Main Homepage Template
 *
 * @package WebAssets
 */

get_header();
$theme_uri = get_template_directory_uri();
?>

    <!------------- Banner Section start ----------->
    <div class="ayur-banner-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-banner-heading">
                        <h1><?php echo wp_kses_post(get_theme_mod('hero_headline', 'Pure Kashmiri &amp; Himalayan <span>Shilajit</span> — Direct From The Valley')); ?></h1>
                        <p><?php echo esc_html(get_theme_mod('hero_description', 'Experience authentic, lab-tested Jhelum Shilajit resin, hand-harvested Pampore Saffron, and raw Himalayan Honey by Green Valley Products. Delivered fresh from Kashmir to every corner of India.')); ?></p>
                        <a href="<?php echo esc_url(get_theme_mod('hero_btn_url', '#top-products')); ?>" class="ayur-btn">
                            <?php echo esc_html(get_theme_mod('hero_btn_text', 'Shop Jhelum Shilajit')); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="ayur-banner-slider-sec">
                        <div class="swiper ayur-banner-slider" swiper_scale_active>
                            <div class="swiper-wrapper">
                                <?php
                                $hero_slides = [];
                                for ($i = 1; $i <= 5; $i++) {
                                    $slide_url = get_theme_mod('hero_slide_' . $i);
                                    if (!empty($slide_url)) {
                                        $hero_slides[] = $slide_url;
                                    }
                                }
                                if (empty($hero_slides)) {
                                    $default_slide = $theme_uri . '/assets/images/ban-head-Image.png';
                                    $hero_slides   = array_fill(0, 5, $default_slide);
                                }
                                foreach ($hero_slides as $slide_img) :
                                ?>
                                    <div class="swiper-slide">
                                        <div class="ayur-ban-slide">
                                            <img src="<?php echo esc_url($slide_img); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="swiper-button-prev">
                                <svg width="46" height="22" viewBox="0 0 46 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.520424 9.74414L0.522022 9.74245L9.79254 0.51664C10.4871 -0.174498 11.6104 -0.171926 12.3017 0.522671C12.9929 1.21718 12.9903 2.34051 12.2958 3.03174L6.07152 9.22581H43.6452C44.6251 9.22581 45.4194 10.0201 45.4194 11C45.4194 11.9799 44.6251 12.7742 43.6452 12.7742H6.07161L12.2957 18.9683C12.9902 19.6595 12.9928 20.7828 12.3016 21.4773C11.6103 22.172 10.4869 22.1744 9.79245 21.4834L0.521931 12.2575L0.520336 12.2559C-0.17453 11.5623 -0.17231 10.4354 0.520424 9.74414Z" fill="#F6F1ED" />
                                </svg>
                            </div>
                            <div class="swiper-button-next">
                                <svg width="46" height="22" viewBox="0 0 46 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M44.899 9.74414L44.8974 9.74245L35.6269 0.51664C34.9324 -0.174498 33.8091 -0.171926 33.1177 0.522671C32.4265 1.21718 32.4292 2.34051 33.1237 3.03174L39.3479 9.22581H1.77419C0.794307 9.22581 0 10.0201 0 11C0 11.9799 0.794307 12.7742 1.77419 12.7742H39.3478L33.1238 18.9683C32.4293 19.6595 32.4266 20.7828 33.1178 21.4773C33.8091 22.172 34.9326 22.1744 35.627 21.4834L44.8975 12.2575L44.8991 12.2559C45.594 11.5623 45.5917 10.4354 44.899 9.74414Z" fill="white" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ayur-ban-leaf">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/ban-leafleft.png" alt="leaf-image">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/ban-leafright.png" alt="leaf-image">
        </div>
    </div>
    <!------------- Banner Section end ----------->

    <!------------- Care / Category Section start ----------->
    <div class="ayur-care-slider-wrapper">
        <div class="container-fluid">
            <div class="ayur-care-slider-sec">
                <div class="swiper ayur-care-slider">
                    <div class="swiper-wrapper">
                        <?php
                        $cat_query = new WP_Query([
                            'post_type'      => 'jhelum_category',
                            'posts_per_page' => -1,
                            'orderby'        => 'menu_order',
                            'order'          => 'ASC',
                        ]);
                        if ($cat_query->have_posts()) :
                            while ($cat_query->have_posts()) : $cat_query->the_post();
                                $cat_link = function_exists('jhelum_get_category_card_url') ? jhelum_get_category_card_url(get_the_ID()) : home_url('/shop/');
                                $cat_img  = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        ?>
                                <div class="swiper-slide">
                                    <div class="ayur-careslide-box">
                                        <a href="<?php echo esc_url($cat_link); ?>" class="jhelum-care-link">
                                            <div class="ayur-careslider-img">
                                                <img src="<?php echo esc_url($cat_img ? $cat_img : $theme_uri . '/assets/images/care-shilajit.jpg'); ?>" alt="<?php the_title_attribute(); ?>">
                                            </div>
                                            <h3><?php the_title(); ?></h3>
                                        </a>
                                    </div>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            $shop_fallback_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
                            $fallback_cats = [
                                ['img' => 'care-shilajit.jpg', 'title' => 'Jhelum Shilajit', 'slug' => 'shilajit'],
                                ['img' => 'care-saffron.jpg', 'title' => 'Kashmiri Saffron', 'slug' => 'saffron'],
                                ['img' => 'care-honey.jpg', 'title' => 'Raw Himalayan Honey', 'slug' => 'honey'],
                                ['img' => 'care-dryfruits.jpg', 'title' => 'Kashmiri Dry Fruits', 'slug' => 'dry-fruits'],
                                ['img' => 'care-shilajit.jpg', 'title' => "Men's Vitality", 'slug' => 'shilajit'],
                                ['img' => 'care-saffron.jpg', 'title' => "Women's Wellness", 'slug' => 'saffron'],
                                ['img' => 'care-dryfruits.jpg', 'title' => 'Memory &amp; Focus', 'slug' => 'dry-fruits'],
                                ['img' => 'care-honey.jpg', 'title' => 'Natural Immunity', 'slug' => 'honey'],
                            ];
                            foreach ($fallback_cats as $fc) :
                                $fc_term = taxonomy_exists('product_cat') ? get_term_by('slug', $fc['slug'], 'product_cat') : false;
                                $fc_link = ($fc_term && !is_wp_error($fc_term)) ? get_term_link($fc_term) : $shop_fallback_url;
                                if (is_wp_error($fc_link)) {
                                    $fc_link = $shop_fallback_url;
                                }
                        ?>
                                <div class="swiper-slide">
                                    <div class="ayur-careslide-box">
                                        <a href="<?php echo esc_url($fc_link); ?>" class="jhelum-care-link">
                                            <div class="ayur-careslider-img">
                                                <img src="<?php echo esc_url($theme_uri . '/assets/images/' . $fc['img']); ?>" alt="<?php echo esc_attr(wp_strip_all_tags($fc['title'])); ?>">
                                            </div>
                                            <h3><?php echo wp_kses_post($fc['title']); ?></h3>
                                        </a>
                                    </div>
                                </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
                <div class="swiper-button-prev">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 0C31.0284 0 40 8.97164 40 20C40 31.0284 31.0284 40 20 40C8.97164 40 0 31.0284 0 20C0 8.97164 8.97164 0 20 0ZM13.8216 21.1784L22.155 29.5116C22.3096 29.6666 22.4932 29.7896 22.6955 29.8734C22.8977 29.9572 23.1145 30.0002 23.3334 30C23.5523 30.0002 23.769 29.9572 23.9712 29.8733C24.1735 29.7895 24.3571 29.6666 24.5117 29.5116C25.1634 28.86 25.1634 27.8066 24.5117 27.155L17.3566 20L24.5116 12.845C25.1633 12.1934 25.1633 11.14 24.5116 10.4884C23.86 9.83672 22.8066 9.83672 22.155 10.4884L13.8216 18.8217C13.17 19.4734 13.17 20.5266 13.8216 21.1784Z" fill="#D6CDCA" />
                    </svg>
                </div>
                <div class="swiper-button-next">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 0C8.97164 0 0 8.97164 0 20C0 31.0284 8.97164 40 20 40C31.0284 40 40 31.0284 40 20C40 8.97164 31.0284 0 20 0ZM26.1784 21.1784L17.845 29.5116C17.6904 29.6666 17.5068 29.7896 17.3045 29.8734C17.1023 29.9572 16.8855 30.0002 16.6666 30C16.4477 30.0002 16.231 29.9572 16.0288 29.8733C15.8265 29.7895 15.6429 29.6666 15.4883 29.5116C14.8366 28.86 14.8366 27.8066 15.4883 27.155L22.6434 20L15.4884 12.845C14.8367 12.1934 14.8367 11.14 15.4884 10.4884C16.14 9.83672 17.1934 9.83672 17.845 10.4884L26.1784 18.8217C26.83 19.4734 26.83 20.5266 26.1784 21.1784Z" fill="#CD8973" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <!------------- Care / Category Section end ----------->

    <!------------- Top Product Section start (Dynamic WooCommerce) ----------->
    <div class="ayur-bgcover ayur-topproduct-sec" id="top-products">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap">
                        <h5>Jhelum Collection</h5>
                        <h3>Our Signature Kashmiri Products</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $top_products = new WP_Query([
                    'post_type'      => 'product',
                    'posts_per_page' => 3,
                    'post_status'    => 'publish',
                ]);
                if ($top_products->have_posts()) :
                    $idx = 0;
                    while ($top_products->have_posts()) : $top_products->the_post();
                        $idx++;
                        $wc_product = function_exists('wc_get_product') ? wc_get_product(get_the_ID()) : null;
                        $p_img      = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                        $rating     = $wc_product ? (float) $wc_product->get_average_rating() : 0;
                        $on_sale    = $wc_product && $wc_product->is_on_sale();
                ?>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="ayur-tpro-box">
                            <div class="ayur-tpro-img">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo esc_url($p_img ? $p_img : $theme_uri . '/assets/images/product-img' . $idx . '.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                </a>
                                <?php if ($on_sale) : ?>
                                    <div class="ayur-tpro-sale ayur-tpro-sale-off">
                                        <p>Sale</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="ayur-tpro-text">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="ayur-tpro-price">
                                    <p><?php echo $wc_product ? wp_kses_post($wc_product->get_price_html()) : ''; ?></p>
                                    <div class="ayur-tpro-star">
                                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/star-icon.png" alt="star">
                                        <p><?php echo $rating > 0 ? esc_html(number_format($rating, 1)) . '/5' : 'New'; ?></p>
                                    </div>
                                </div>
                                <div class="ayur-tpro-btn">
                                    <a href="<?php echo esc_url($wc_product ? $wc_product->add_to_cart_url() : get_permalink()); ?>" class="ayur-btn">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-tpro-viewbtn">
                        <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>" class="ayur-btn">View More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="ayur-bgshape ayur-tpro-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape1.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf1.png" alt="img" />
        </div>
    </div>
    <!------------- Top Product Section end ----------->

    <!------------- About Section start ----------->
    <div class="ayur-bgcover ayur-about-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="ayur-about-img">
                        <?php $about_img = get_theme_mod('about_image'); ?>
                        <img src="<?php echo esc_url($about_img ? $about_img : $theme_uri . '/assets/images/about-img.png'); ?>" alt="Green Valley Products Kashmir" data-tilt data-tilt-max="10" data-tilt-speed="1000" data-tilt-perspective="1000" />
                        <div class="ayur-about-exp">
                            <p><?php echo esc_html(get_theme_mod('about_exp_number', '10')); ?></p>
                            <p><?php echo esc_html(get_theme_mod('about_exp_label', 'Years of Kashmiri Heritage')); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap ayur-about-head">
                        <h5><?php echo esc_html(get_theme_mod('about_subtitle', 'Who We Are')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('about_heading', 'Green Valley Products — Authentic Kashmir Wellness')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('about_description', 'Born in the heart of Kashmir, Green Valley Products brings the purest treasures of the Himalayas to households across India under our flagship brand, Jhelum. From high-altitude Shilajit resin to GI-tagged Pampore Saffron and raw forest honey, every jar is ethically harvested, rigorously lab-tested, and packed without additives or preservatives.')); ?></p>
                        <a href="<?php echo esc_url(get_theme_mod('about_btn_url', home_url('/about/'))); ?>" class="ayur-btn">
                            <?php echo esc_html(get_theme_mod('about_btn_text', 'Know More')); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="ayur-bgshape ayur-about-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape2.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf2.png" alt="img" />
        </div>
    </div>
    <!------------- About Section end ----------->

    <!------------- Achievment Section start ----------->
    <div class="ayur-bgcover ayur-achievement-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap ayur-heading-left">
                        <h5><?php echo esc_html(get_theme_mod('stats_subtitle', 'Our Pan-India Reach')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('stats_heading', 'Pure Kashmir Quality, Trusted Nationwide')); ?></h3>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="ayur-achieve-box-wrapper">
                        <?php
                        $stat_defaults = [
                            1 => ['icon' => 'achieve-icon1.png', 'number' => '10', 'label' => 'Years Experience'],
                            2 => ['icon' => 'achieve-icon2.png', 'number' => '10000', 'label' => 'Happy Customers'],
                            3 => ['icon' => 'achieve-icon3.png', 'number' => '28', 'label' => 'States Delivered'],
                            4 => ['icon' => 'achieve-icon4.png', 'number' => '100%', 'label' => 'Lab-Tested Purity'],
                        ];
                        for ($s = 1; $s <= 4; $s++) :
                            $s_icon   = get_theme_mod("stat_{$s}_icon");
                            $s_num    = get_theme_mod("stat_{$s}_number", $stat_defaults[$s]['number']);
                            $s_label  = get_theme_mod("stat_{$s}_label", $stat_defaults[$s]['label']);
                            $is_pct   = strpos($s_num, '%') !== false;
                        ?>
                            <div class="ayur-achieve-box">
                                <div class="ayur-achieve-icon">
                                    <img src="<?php echo esc_url($s_icon ? $s_icon : $theme_uri . '/assets/images/' . $stat_defaults[$s]['icon']); ?>" alt="<?php echo esc_attr($s_label); ?>">
                                </div>
                                <div class="ayur-achieve-text">
                                    <h2 class="ayur-counting<?php echo $is_pct ? ' percent' : ''; ?>" data-to="<?php echo esc_attr($s_num); ?>"><?php echo esc_html($s_num); ?></h2>
                                    <p><?php echo esc_html($s_label); ?></p>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!------------- Achievment Section end ----------->

    <!------------- Trending Product Section start (Dynamic WooCommerce) ----------->
    <div class="ayur-bgcover ayur-trendproduct-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap">
                        <h5>Best Sellers</h5>
                        <h3>Trending Jhelum Essentials</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $best_sellers = new WP_Query([
                    'post_type'      => 'product',
                    'posts_per_page' => 4,
                    'post_status'    => 'publish',
                    'meta_key'       => 'total_sales',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'DESC',
                ]);
                if ($best_sellers->have_posts()) :
                    $b_idx = 0;
                    while ($best_sellers->have_posts()) : $best_sellers->the_post();
                        $b_idx++;
                        $wc_product = function_exists('wc_get_product') ? wc_get_product(get_the_ID()) : null;
                        $p_img      = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
                        $rating     = $wc_product ? (float) $wc_product->get_average_rating() : 0;
                        $on_sale    = $wc_product && $wc_product->is_on_sale();
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ayur-tpro-box ayur-trepro-box">
                            <div class="ayur-tpro-img">
                                <a href="<?php the_permalink(); ?>">
                                    <img src="<?php echo esc_url($p_img ? $p_img : $theme_uri . '/assets/images/tren-pro' . $b_idx . '.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                </a>
                                <?php if ($on_sale) : ?>
                                    <div class="ayur-tpro-sale ayur-tpro-sale-off"><p>Best Seller</p></div>
                                <?php endif; ?>
                            </div>
                            <div class="ayur-tpro-text">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="ayur-tpro-price">
                                    <p><?php echo $wc_product ? wp_kses_post($wc_product->get_price_html()) : ''; ?></p>
                                    <div class="ayur-tpro-star">
                                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/star-icon.png" alt="star">
                                        <p><?php echo $rating > 0 ? esc_html(number_format($rating, 1)) . '/5' : 'New'; ?></p>
                                    </div>
                                </div>
                                <div class="ayur-tpro-btn">
                                    <a href="<?php echo esc_url($wc_product ? $wc_product->add_to_cart_url() : get_permalink()); ?>" class="ayur-btn">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
        <div class="ayur-bgshape ayur-trenpro-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape3.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf3.png" alt="img" />
        </div>
    </div>
    <!------------- Trending Product Section end ----------->

    <!------------- Why Section start ----------->
    <div class="ayur-bgcover ayur-why-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap ayur-why-head">
                        <h5><?php echo esc_html(get_theme_mod('why_subtitle', 'Best For You')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('why_heading', 'Why Jhelum by Green Valley')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="ayur-why-secbox">
                        <?php
                        $why_defaults = [
                            1 => ['icon' => 'why-icon1.png', 'title' => '100% Kashmiri Origin', 'desc' => 'Sourced directly from high-altitude Himalayan rocks and pristine Kashmir valleys.'],
                            2 => ['icon' => 'why-icon2.png', 'title' => 'Lab-Tested Purity', 'desc' => 'Tested for heavy metals and rich fulvic acid content for complete safety.'],
                            3 => ['icon' => 'why-icon3.png', 'title' => 'Traditional Purification', 'desc' => 'Slow-processed using age-old methods to preserve natural potency.'],
                            4 => ['icon' => 'why-icon4.png', 'title' => 'Pan-India Delivery', 'desc' => 'Fast, tracked shipping from Kashmir to every state across India.'],
                        ];
                        for ($w = 1; $w <= 4; $w++) :
                            $w_icon  = get_theme_mod("why_card_{$w}_icon");
                            $w_title = get_theme_mod("why_card_{$w}_title", $why_defaults[$w]['title']);
                            $w_desc  = get_theme_mod("why_card_{$w}_desc", $why_defaults[$w]['desc']);
                        ?>
                            <div class="ayur-why-box">
                                <div class="ayur-why-boxicon">
                                    <img src="<?php echo esc_url($w_icon ? $w_icon : $theme_uri . '/assets/images/' . $why_defaults[$w]['icon']); ?>" alt="<?php echo esc_attr($w_title); ?>" />
                                </div>
                                <div class="ayur-why-boxtext">
                                    <h4><?php echo esc_html($w_title); ?></h4>
                                    <p><?php echo esc_html($w_desc); ?></p>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="ayur-why-textheading">
                        <h3><?php echo esc_html(get_theme_mod('why_content_heading', 'Experience The Power of Pure Himalayan Shilajit')); ?></h3>
                        <p><?php echo esc_html(get_theme_mod('why_content_desc', 'Jhelum Shilajit by Green Valley Products is harvested from high-altitude Himalayan ranges and purified to retain maximum fulvic acid and trace minerals. Whether you are looking for daily stamina, faster recovery, or natural vitality, our Kashmiri Shilajit, Saffron, and Honey deliver uncompromising purity.')); ?></p>
                        <ul>
                            <?php
                            $bullet_defaults = [
                                1 => 'Rich in natural Fulvic Acid (60%+) & 84+ trace minerals.',
                                2 => 'Zero heavy metals, fillers, or artificial additives.',
                                3 => 'Direct farm-to-home pricing from Green Valley Products.',
                                4 => 'Packed in UV-protected glass jars for maximum freshness.',
                            ];
                            for ($b = 1; $b <= 4; $b++) :
                                $b_text = get_theme_mod("why_bullet_{$b}", $bullet_defaults[$b]);
                                if (!empty($b_text)) :
                            ?>
                                <li>
                                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/tick.png" alt="icon">
                                    <p><?php echo esc_html($b_text); ?></p>
                                </li>
                            <?php endif; endfor; ?>
                        </ul>
                        <div class="ayur-why-btn">
                            <a href="<?php echo esc_url(get_theme_mod('why_btn_url', home_url('/about/'))); ?>" class="ayur-btn">
                                <?php echo esc_html(get_theme_mod('why_btn_text', 'Read More')); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-video-section">
                        <div class="ayur-video-img">
                            <?php $video_thumb = get_theme_mod('why_video_thumb'); ?>
                            <img src="<?php echo esc_url($video_thumb ? $video_thumb : $theme_uri . '/assets/images/jhelum-video-bg.jpg'); ?>" alt="Jhelum Shilajit Video">
                            <a href="javascript:void(0)" class="ayur-video-playicon" id="popup">
                                <img src="<?php echo esc_url($theme_uri); ?>/assets/images/play-icon.svg" alt="Play Video">
                            </a>
                            <div id="videoPopup1" class="ayur-popup">
                                <div class="ayur-popup-content">
                                    <span class="close" id="close">&times;</span>
                                    <iframe src="<?php echo esc_url(get_theme_mod('why_video_url', 'https://www.youtube.com/embed/hJTmi9euoNg')); ?>" frameborder="0" allowfullscreen=""></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ayur-bgshape ayur-why-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape4.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf4.png" alt="img" />
        </div>
    </div>
    <!------------- Why Section end ----------->

    <!------------- Kashmiri Benefits Section start ----------->
    <section class="jhelum-benefits-sec">
        <div class="container">
            <div class="ayur-heading-wrap">
                <h5>Why Kashmir's Finest Works</h5>
                <h3>Real Benefits of Shilajit, Saffron, Honey &amp; Dry Fruits</h3>
            </div>
            <div class="jhelum-benefits-grid">
                <?php
                $shop_url_ben = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
                $benefits_cards = [
                    [
                        'slug'   => 'shilajit',
                        'badge'  => 'Energy & Stamina',
                        'title'  => 'Kashmiri Shilajit Resin',
                        'img'    => 'care-shilajit.jpg',
                        'points' => [
                            '60%+ natural Fulvic Acid &amp; 84+ trace minerals',
                            'Supports daily energy, stamina &amp; workout recovery',
                            'Lab-tested &amp; purified from high-altitude Himalayan rocks',
                        ],
                        'cta'    => 'Shop Shilajit',
                    ],
                    [
                        'slug'   => 'saffron',
                        'badge'  => 'Mood & Radiance',
                        'title'  => 'Pampore Kashmiri Saffron',
                        'img'    => 'care-saffron.jpg',
                        'points' => [
                            'Grade-A1 GI-tagged Mongra kesar strands',
                            'Rich in antioxidants (crocin) for skin glow &amp; mood',
                            'Ideal for warm milk, kahwa &amp; daily wellness rituals',
                        ],
                        'cta'    => 'Shop Saffron',
                    ],
                    [
                        'slug'   => 'honey',
                        'badge'  => 'Daily Immunity',
                        'title'  => 'Raw Himalayan Honey',
                        'img'    => 'care-honey.jpg',
                        'points' => [
                            'Unheated, unfiltered single-origin Kashmiri honey',
                            'Naturally rich in enzymes &amp; soothing antioxidants',
                            'Supports immunity, digestion &amp; natural energy',
                        ],
                        'cta'    => 'Shop Honey',
                    ],
                    [
                        'slug'   => 'dry-fruits',
                        'badge'  => 'Brain & Heart Health',
                        'title'  => 'Kashmiri Dry Fruits',
                        'img'    => 'care-dryfruits.jpg',
                        'points' => [
                            'Handpicked Mamra almonds, walnuts &amp; dried figs',
                            'Packed with healthy Omega-3 fats, protein &amp; fiber',
                            'Fresh valley harvest with zero added polish or sugar',
                        ],
                        'cta'    => 'Shop Dry Fruits',
                    ],
                ];
                foreach ($benefits_cards as $bc) :
                    $bc_term = taxonomy_exists('product_cat') ? get_term_by('slug', $bc['slug'], 'product_cat') : false;
                    $bc_link = ($bc_term && !is_wp_error($bc_term)) ? get_term_link($bc_term) : $shop_url_ben;
                    if (is_wp_error($bc_link)) {
                        $bc_link = $shop_url_ben;
                    }
                ?>
                    <article class="jhelum-benefit-card">
                        <div class="jhelum-benefit-media">
                            <img src="<?php echo esc_url($theme_uri . '/assets/images/' . $bc['img']); ?>" alt="<?php echo esc_attr($bc['title']); ?>">
                            <span class="jhelum-benefit-badge"><?php echo esc_html($bc['badge']); ?></span>
                        </div>
                        <div class="jhelum-benefit-body">
                            <h4><?php echo esc_html($bc['title']); ?></h4>
                            <ul class="jhelum-benefit-list">
                                <?php foreach ($bc['points'] as $pt) : ?>
                                    <li><?php echo wp_kses_post($pt); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?php echo esc_url($bc_link); ?>" class="jhelum-benefit-cta"><?php echo esc_html($bc['cta']); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!------------- Kashmiri Benefits Section end ----------->

    <!------------- Testimonial Section start ----------->
    <div class="ayur-bgcover ayur-testimonial-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap ayur-test-head">
                        <h5><?php echo esc_html(get_theme_mod('testimonial_subtitle', 'Our Testimonials')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('testimonial_heading', 'What Our Customers Say Across India')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="ayur-testimonial-section">
                <div class="swiper ayur-testimonial-slider">
                    <div class="swiper-wrapper">
                        <?php
                        $test_query = new WP_Query([
                            'post_type'      => 'testimonials',
                            'posts_per_page' => 10,
                        ]);
                        if ($test_query->have_posts()) :
                            while ($test_query->have_posts()) : $test_query->the_post();
                                $t_img  = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                                $t_role = get_post_meta(get_the_ID(), '_testimonial_designation', true);
                        ?>
                            <div class="swiper-slide">
                                <div class="ayur-test-box">
                                    <div class="ayur-test-text">
                                        <p><?php echo wp_kses_post(get_the_content()); ?></p>
                                    </div>
                                    <div class="ayur-test-namesec">
                                        <div class="ayur-testname">
                                            <img src="<?php echo esc_url($t_img ? $t_img : $theme_uri . '/assets/images/test-img1.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                            <h3><?php the_title(); ?><?php if ($t_role) : ?> <small>(<?php echo esc_html($t_role); ?>)</small><?php endif; ?></h3>
                                        </div>
                                        <div class="ayur-testquote">
                                            <svg width="74" height="53" viewBox="0 0 74 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.1" d="M13.8133 18.3798C12.1853 14.2231 9.62 10.1164 6.19133 6.16C5.106 4.90796 4.958 3.10504 5.846 1.70277C6.53667 0.600975 7.67133 0 8.90467 0C9.25 0 9.59533 0.0250397 9.94067 0.150242C17.1927 2.30374 34.1387 9.94113 34.6073 34.4309C34.78 43.8712 27.972 51.9844 19.1167 52.9109C14.208 53.4117 9.324 51.784 5.698 48.4787C3.90464 46.8276 2.47128 44.8141 1.48999 42.5673C0.508697 40.3205 0.0011672 37.8902 0 35.4325C0 27.1691 5.772 19.9324 13.8133 18.3798ZM58.4847 52.9109C53.6007 53.4117 48.7167 51.784 45.0907 48.4787C43.2972 46.8277 41.8638 44.8142 40.8824 42.5674C39.9011 40.3206 39.3937 37.8902 39.3927 35.4325C39.3927 27.1691 45.1647 19.9324 53.206 18.3798C51.578 14.2231 49.0127 10.1164 45.584 6.16C44.4987 4.90796 44.3507 3.10504 45.2387 1.70277C45.9293 0.600975 47.064 0 48.2973 0C48.6427 0 48.988 0.0250397 49.3333 0.150242C56.5853 2.30374 73.5313 9.94113 74 34.4309V34.7815C74 44.0715 67.266 51.9844 58.4847 52.9109Z" fill="#CD8973" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            $fallback_tests = [
                                ['name' => 'Rohan Sharma — New Delhi', 'img' => 'test-img1.png', 'text' => 'Genuine Kashmiri Shilajit! Dissolves cleanly in warm water and gave me a noticeable boost in daily stamina and workout recovery within two weeks.'],
                                ['name' => 'Ananya Deshmukh — Mumbai', 'img' => 'test-img2.png', 'text' => 'Ordered Jhelum Pampore Saffron and Raw Honey. The saffron aroma is unmatched and delivery from Kashmir to Mumbai was super fast.'],
                                ['name' => 'Vikram Nair — Bengaluru', 'img' => 'test-img1.png', 'text' => 'Best Himalayan Shilajit resin I have tried in India. Packaging is premium and Green Valley Products provides authentic lab-tested quality.'],
                            ];
                            foreach ($fallback_tests as $ft) :
                        ?>
                            <div class="swiper-slide">
                                <div class="ayur-test-box">
                                    <div class="ayur-test-text"><p><?php echo esc_html($ft['text']); ?></p></div>
                                    <div class="ayur-test-namesec">
                                        <div class="ayur-testname">
                                            <img src="<?php echo esc_url($theme_uri . '/assets/images/' . $ft['img']); ?>" alt="<?php echo esc_attr($ft['name']); ?>">
                                            <h3><?php echo esc_html($ft['name']); ?></h3>
                                        </div>
                                        <div class="ayur-testquote">
                                            <svg width="74" height="53" viewBox="0 0 74 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.1" d="M13.8133 18.3798C12.1853 14.2231 9.62 10.1164 6.19133 6.16C5.106 4.90796 4.958 3.10504 5.846 1.70277C6.53667 0.600975 7.67133 0 8.90467 0C9.25 0 9.59533 0.0250397 9.94067 0.150242C17.1927 2.30374 34.1387 9.94113 34.6073 34.4309C34.78 43.8712 27.972 51.9844 19.1167 52.9109C14.208 53.4117 9.324 51.784 5.698 48.4787C3.90464 46.8276 2.47128 44.8141 1.48999 42.5673C0.508697 40.3205 0.0011672 37.8902 0 35.4325C0 27.1691 5.772 19.9324 13.8133 18.3798ZM58.4847 52.9109C53.6007 53.4117 48.7167 51.784 45.0907 48.4787C43.2972 46.8277 41.8638 44.8142 40.8824 42.5674C39.9011 40.3206 39.3937 37.8902 39.3927 35.4325C39.3927 27.1691 45.1647 19.9324 53.206 18.3798C51.578 14.2231 49.0127 10.1164 45.584 6.16C44.4987 4.90796 44.3507 3.10504 45.2387 1.70277C45.9293 0.600975 47.064 0 48.2973 0C48.6427 0 48.988 0.0250397 49.3333 0.150242C56.5853 2.30374 73.5313 9.94113 74 34.4309V34.7815C74 44.0715 67.266 51.9844 58.4847 52.9109Z" fill="#CD8973" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                    <div class="swiper-button-prev">
                        <svg width="23" height="12" viewBox="0 0 23 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.273812 5.42015L0.274653 5.41921L5.15226 0.371451C5.51773 -0.00669454 6.10878 -0.00528741 6.47255 0.37475C6.83623 0.754736 6.83486 1.36934 6.46945 1.74753L3.19457 5.13651H22.9638C23.4794 5.13651 23.8974 5.57111 23.8974 6.10725C23.8974 6.64338 23.4794 7.07798 22.9638 7.07798H3.19462L6.4694 10.467C6.83481 10.8452 6.83619 11.4598 6.47251 11.8397C6.10873 12.2198 5.51763 12.2212 5.15221 11.8431L0.274605 6.79528L0.273766 6.79439C-0.0918345 6.41491 -0.0906667 5.79834 0.273812 5.42015Z" fill="#CD8973" />
                        </svg>
                    </div>
                    <div class="swiper-button-next">
                        <svg width="24" height="12" viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.6236 5.42015L23.6227 5.41921L18.7451 0.371451C18.3797 -0.00669454 17.7886 -0.00528741 17.4249 0.37475C17.0612 0.754736 17.0625 1.36934 17.4279 1.74753L20.7028 5.13651H0.933603C0.41799 5.13651 0 5.57111 0 6.10725C0 6.64338 0.41799 7.07798 0.933603 7.07798H20.7028L17.428 10.467C17.0626 10.8452 17.0612 11.4598 17.4249 11.8397C17.7887 12.2198 18.3798 12.2212 18.7452 11.8431L23.6228 6.79528L23.6236 6.79439C23.9892 6.41491 23.9881 5.79834 23.6236 5.42015Z" fill="#CD8973" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!------------- Testimonial Section end ----------->

    <!------------- Team Section start ----------->
    <?php if (get_theme_mod('team_section_enabled', true)) : ?>
    <div class="ayur-bgcover ayur-team-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap">
                        <h5><?php echo esc_html(get_theme_mod('team_subtitle', 'Our Team')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('team_heading', 'Trusted &amp; Dedicated Team')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $team_query = new WP_Query([
                    'post_type'      => 'team_member',
                    'posts_per_page' => 4,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC',
                ]);
                if ($team_query->have_posts()) :
                    while ($team_query->have_posts()) : $team_query->the_post();
                        $t_img  = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $t_role = get_post_meta(get_the_ID(), '_team_role', true);
                        $t_fb   = get_post_meta(get_the_ID(), '_team_facebook', true);
                        $t_tw   = get_post_meta(get_the_ID(), '_team_twitter', true);
                        $t_pin  = get_post_meta(get_the_ID(), '_team_pinterest', true);
                        $t_ig   = get_post_meta(get_the_ID(), '_team_instagram', true);
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ayur-team-box">
                            <div class="ayur-team-img-wrapper">
                                <div class="ayur-team-img">
                                    <img src="<?php echo esc_url($t_img ? $t_img : $theme_uri . '/assets/images/team-1.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                                <div class="ayur-team-hoverimg">
                                    <div class="ayur-team-hoversmall">
                                        <img src="<?php echo esc_url($t_img ? $t_img : $theme_uri . '/assets/images/team-1.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                    </div>
                                    <p><?php echo esc_html($t_role ? $t_role : 'Team Member'); ?></p>
                                    <div class="ayur-team-sociallink">
                                        <?php if ($t_fb) : ?><a href="<?php echo esc_url($t_fb); ?>" target="_blank" rel="noopener noreferrer">FB</a><?php endif; ?>
                                        <?php if ($t_tw) : ?><a href="<?php echo esc_url($t_tw); ?>" target="_blank" rel="noopener noreferrer">X</a><?php endif; ?>
                                        <?php if ($t_pin) : ?><a href="<?php echo esc_url($t_pin); ?>" target="_blank" rel="noopener noreferrer">PIN</a><?php endif; ?>
                                        <?php if ($t_ig) : ?><a href="<?php echo esc_url($t_ig); ?>" target="_blank" rel="noopener noreferrer">IG</a><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="ayur-team-name">
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo esc_html($t_role ? $t_role : 'Team Member'); ?></p>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    $fallback_team = [
                        ['img' => 'team-1.png', 'name' => 'Founder & Sourcing Lead', 'role' => 'Kashmir Operations'],
                        ['img' => 'team-2.png', 'name' => 'Quality Assurance Head', 'role' => 'Lab & Purity Testing'],
                        ['img' => 'team-3.png', 'name' => 'Ayurveda Formulation Advisor', 'role' => 'Product Standards'],
                        ['img' => 'team-4.png', 'name' => 'Pan-India Logistics Lead', 'role' => 'Customer Fulfillment'],
                    ];
                    foreach ($fallback_team as $tm) :
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ayur-team-box">
                            <div class="ayur-team-img-wrapper">
                                <div class="ayur-team-img">
                                    <img src="<?php echo esc_url($theme_uri . '/assets/images/' . $tm['img']); ?>" alt="<?php echo esc_attr($tm['name']); ?>">
                                </div>
                            </div>
                            <div class="ayur-team-name">
                                <h3><?php echo esc_html($tm['name']); ?></h3>
                                <p><?php echo esc_html($tm['role']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
        <div class="ayur-bgshape ayur-team-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape5.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf5.png" alt="img" />
        </div>
    </div>
    <?php endif; ?>
    <!------------- Team Section end ----------->

    <!------------- Blog Section start ----------->
    <div class="ayur-bgcover ayur-blog-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="ayur-heading-wrap">
                        <h5><?php echo esc_html(get_theme_mod('blog_subtitle', 'Kashmir Wellness Journal')); ?></h5>
                        <h3><?php echo esc_html(get_theme_mod('blog_heading', 'Guides &amp; Purity Insights')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $blog_query = new WP_Query([
                    'post_type'      => 'post',
                    'posts_per_page' => 5,
                    'post_status'    => 'publish',
                ]);
                if ($blog_query->have_posts()) :
                    $post_idx = 0;
                    $inline_started = false;
                    while ($blog_query->have_posts()) : $blog_query->the_post();
                        $post_idx++;
                        $cats     = get_the_category();
                        $cat_name = !empty($cats) ? $cats[0]->name : 'Jhelum Wellness';
                        $b_img    = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');

                        if ($post_idx <= 2) :
                ?>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="ayur-blog-box">
                                    <div class="ayur-blog-img">
                                        <a href="<?php the_permalink(); ?>">
                                            <img src="<?php echo esc_url($b_img ? $b_img : $theme_uri . '/assets/images/blog-' . $post_idx . '.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                        </a>
                                    </div>
                                    <div class="ayur-blog-text">
                                        <div class="ayur-blog-date">
                                            <h4><?php echo esc_html($cat_name); ?></h4>
                                            <p><?php echo esc_html(get_the_date()); ?></p>
                                        </div>
                                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 16)); ?></p>
                                    </div>
                                </div>
                            </div>
                <?php
                        else :
                            if (!$inline_started) {
                                echo '<div class="col-lg-4 col-md-12 col-sm-12">';
                                $inline_started = true;
                            }
                ?>
                            <div class="ayur-blog-box ayur-blog-inline">
                                <div class="ayur-blog-img">
                                    <a href="<?php the_permalink(); ?>">
                                        <img src="<?php echo esc_url($b_img ? $b_img : $theme_uri . '/assets/images/blog-' . $post_idx . '.png'); ?>" alt="<?php the_title_attribute(); ?>">
                                    </a>
                                </div>
                                <div class="ayur-blog-text">
                                    <div class="ayur-blog-date">
                                        <h4><?php echo esc_html($cat_name); ?></h4>
                                    </div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                </div>
                            </div>
                <?php
                        endif;
                    endwhile;
                    if ($inline_started) {
                        echo '</div>';
                    }
                    wp_reset_postdata();
                else :
                ?>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="ayur-blog-box">
                            <div class="ayur-blog-img"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/blog-1.png" alt="Test Pure Shilajit"></div>
                            <div class="ayur-blog-text">
                                <div class="ayur-blog-date"><h4>Shilajit Guide</h4><p><?php echo esc_html(date('M d, Y')); ?></p></div>
                                <h3><a href="<?php echo esc_url(home_url('/blog/')); ?>">How to Test Pure Kashmiri Shilajit at Home</a></h3>
                                <p>Learn the simple flame and warm-water solubility tests to verify authentic Himalayan Shilajit resin.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="ayur-blog-box">
                            <div class="ayur-blog-img"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/blog-2.png" alt="Shilajit Benefits"></div>
                            <div class="ayur-blog-text">
                                <div class="ayur-blog-date"><h4>Wellness</h4><p><?php echo esc_html(date('M d, Y')); ?></p></div>
                                <h3><a href="<?php echo esc_url(home_url('/blog/')); ?>">5 Daily Benefits of Himalayan Shilajit for Stamina</a></h3>
                                <p>Discover how fulvic acid and 84+ trace minerals support energy, immunity, and daily recovery.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                        <div class="ayur-blog-box ayur-blog-inline">
                            <div class="ayur-blog-img"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/blog-3.png" alt="Pampore Saffron"></div>
                            <div class="ayur-blog-text">
                                <div class="ayur-blog-date"><h4>Kashmiri Saffron</h4></div>
                                <h3><a href="<?php echo esc_url(home_url('/blog/')); ?>">Why Pampore Kashmiri Saffron is the World's Finest</a></h3>
                            </div>
                        </div>
                        <div class="ayur-blog-box ayur-blog-inline">
                            <div class="ayur-blog-img"><img src="<?php echo esc_url($theme_uri); ?>/assets/images/blog-4.png" alt="Raw Honey"></div>
                            <div class="ayur-blog-text">
                                <div class="ayur-blog-date"><h4>Kashmiri Honey</h4></div>
                                <h3><a href="<?php echo esc_url(home_url('/blog/')); ?>">Raw Acacia Honey vs. Processed Honey</a></h3>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="ayur-bgshape ayur-blog-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-shape6.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/bg-leaf6.png" alt="img" />
        </div>
    </div>
    <!------------- Blog Section end ----------->

    <?php
    if (function_exists('jhelum_render_faq_accordion')) {
        jhelum_render_faq_accordion('Frequently Asked Questions', 'Got Questions?');
    }
    ?>

<?php get_footer(); ?>
