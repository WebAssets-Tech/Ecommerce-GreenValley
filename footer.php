<?php
/**
 * Global Footer Template
 *
 * @package WebAssets
 */

$theme_uri       = get_template_directory_uri();
$footer_logo_url = function_exists('get_footer_logo') ? get_footer_logo() : false;
?>
    <!------------- footer Section start ----------->
    <div class="ayur-footer-section">
        <div class="container">
            <div class="ayur-sign-sec">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="ayur-sign-head">
                            <h3><?php echo esc_html(get_theme_mod('newsletter_heading', 'Sign Up To Get Updates & News About Jhelum Products..')); ?></h3>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12">
                        <form method="post" class="ayur-subscribe-sec">
                            <div class="ayur-form-input">
                                <input type="email" class="form-control" placeholder="Enter Your Email..." name="email" required />
                            </div>
                            <div class="ayur-form-btn">
                                <button type="submit" class="ayur-btn">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="ayur-footer-sec">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="ayur-footer-logosec">
                            <div class="ayur-footer-logo">
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="jhelum-logo-link" aria-label="Jhelum by Green Valley Products">
                                    <img src="<?php echo esc_url($footer_logo_url ? $footer_logo_url : $theme_uri . '/assets/images/jhelum-logo.png'); ?>" alt="Jhelum by Green Valley Products" class="jhelum-logo-img jhelum-logo-img-footer" />
                                </a>
                            </div>
                            <p><?php echo esc_html(get_theme_mod('footer_about_text', 'Green Valley Products (greenvalleyproducts.in) — Bringing authentic Jhelum Kashmiri Shilajit, Pampore Saffron, and raw Himalayan Honey from Kashmir to homes across India.')); ?></p>
                            <ul class="ayur-social-link">
                                <li>
                                    <a href="<?php echo esc_url(get_theme_mod('social_facebook', '#')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                        <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.74157 20V10.8777H9.80231L10.2615 7.32156H6.74157V5.05147C6.74157 4.0222 7.02622 3.32076 8.50386 3.32076L10.3854 3.31999V0.13923C10.06 0.0969453 8.94308 0 7.64308 0C4.92848 0 3.07002 1.65697 3.07002 4.69927V7.32156H0V10.8777H3.07002V20H6.74157Z" fill="#E4D4CF" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url(get_theme_mod('social_twitter', '#')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11.8138 8.46864L19.0991 0H17.3727L11.0469 7.3532L5.9944 0H0.166992L7.8073 11.1193L0.166992 20H1.89349L8.57377 12.2348L13.9095 20H19.7369L11.8133 8.46864H11.8138ZM9.4491 11.2173L8.67498 10.1101L2.51557 1.29967H5.16736L10.1381 8.40994L10.9122 9.51718L17.3735 18.7594H14.7218L9.4491 11.2177V11.2173Z" fill="#E4D4CF" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url(get_theme_mod('social_whatsapp', '#')); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                                        <svg width="17" height="20" viewBox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.89667 0C3.41417 0.000833333 0.5 3.51333 0.5 7.34333C0.5 9.11917 1.4925 11.335 3.08167 12.0375C3.535 12.2417 3.475 11.9925 3.865 10.5008C3.88295 10.4406 3.88454 10.3766 3.8696 10.3156C3.85466 10.2545 3.82374 10.1985 3.78 10.1533C1.50833 7.52583 3.33667 2.12417 8.5725 2.12417C16.15 2.12417 14.7342 12.6092 9.89083 12.6092C8.6425 12.6092 7.7125 11.6292 8.00667 10.4167C8.36333 8.9725 9.06167 7.42 9.06167 6.37917C9.06167 3.75583 5.15333 4.145 5.15333 7.62083C5.15333 8.695 5.53333 9.42 5.53333 9.42C5.53333 9.42 4.27583 14.5 4.0425 15.4492C3.6475 17.0558 4.09583 19.6567 4.135 19.8808C4.15917 20.0042 4.2975 20.0433 4.375 19.9417C4.49917 19.7792 6.01917 17.6108 6.445 16.0433C6.6 15.4725 7.23583 13.1558 7.23583 13.1558C7.655 13.9125 8.86333 14.5458 10.1508 14.5458C13.9808 14.5458 16.7492 11.1792 16.7492 7.00167C16.7358 2.99667 13.3083 0 8.89667 0Z" fill="#E4D4CF" />
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url(get_theme_mod('social_instagram', '#')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.4996 0H5.49988C2.75019 0 0.5 2.25019 0.5 4.99988V15.0001C0.5 17.7491 2.75019 20 5.49988 20H15.4996C18.2493 20 20.4995 17.7491 20.4995 15.0001V4.99988C20.4995 2.25019 18.2493 0 15.4996 0ZM18.8328 15.0001C18.8328 16.8376 17.3381 18.3333 15.4996 18.3333H5.49988C3.66218 18.3333 2.16671 16.8376 2.16671 15.0001V4.99988C2.16671 3.16193 3.66218 1.66671 5.49988 1.66671H15.4996C17.3381 1.66671 18.8328 3.16193 18.8328 4.99988V15.0001Z" fill="#E4D4CF" />
                                            <path d="M15.9172 5.83295C16.6075 5.83295 17.1672 5.27332 17.1672 4.58298C17.1672 3.89264 16.6075 3.33301 15.9172 3.33301C15.2269 3.33301 14.6672 3.89264 14.6672 4.58298C14.6672 5.27332 15.2269 5.83295 15.9172 5.83295Z" fill="#E4D4CF" />
                                            <path d="M10.4999 5C7.73793 5 5.5 7.23818 5.5 9.99988C5.5 12.7606 7.73793 15.0002 10.4999 15.0002C13.261 15.0002 15.4998 12.7606 15.4998 9.99988C15.4998 7.23818 13.261 5 10.4999 5ZM10.4999 13.3335C8.65915 13.3335 7.16671 11.8411 7.16671 9.99988C7.16671 8.15866 8.65915 6.66671 10.4999 6.66671C12.3406 6.66671 13.833 8.15866 13.833 9.99988C13.833 11.8411 12.3406 13.3335 10.4999 13.3335Z" fill="#E4D4CF" />
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-6">
                        <div class="ayur-footer-box">
                            <h4>Useful Links</h4>
                            <?php
                            if (has_nav_menu('footer-menu')) {
                                wp_nav_menu([
                                    'theme_location' => 'footer-menu',
                                    'container'      => false,
                                    'menu_class'     => 'ayur-links',
                                ]);
                            } else {
                            ?>
                            <ul class="ayur-links">
                                <li><a href="<?php echo esc_url(home_url('/shop/')); ?>">Shop Jhelum</a></li>
                                <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
                                <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Wellness Blog</a></li>
                                <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact Us</a></li>
                                <li><a href="<?php echo esc_url(home_url('/my-account/')); ?>">My Account</a></li>
                            </ul>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="ayur-footer-box">
                            <h4>Contact Info</h4>
                            <ul class="ayur-contact-list">
                                <li class="ayur-contact-box">
                                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/location.png" alt="icon" />
                                    <p><?php echo esc_html(get_theme_mod('contact_address', 'Kashmir, Jammu & Kashmir, India')); ?></p>
                                </li>
                                <li class="ayur-contact-box">
                                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/mobile.png" alt="icon" />
                                    <p><?php echo esc_html(get_theme_mod('contact_phone', '+91 98765 43210')); ?></p>
                                </li>
                                <li class="ayur-contact-box">
                                    <img src="<?php echo esc_url($theme_uri); ?>/assets/images/email.png" alt="icon" />
                                    <p><?php echo esc_html(get_theme_mod('contact_email', 'support@greenvalleyproducts.in')); ?></p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 px-0">
                        <div class="ayur-footer-box">
                            <h4>Recent Blog</h4>
                            <ul class="ayur-recent-blog">
                                <?php
                                $footer_posts = new WP_Query([
                                    'post_type'      => 'post',
                                    'posts_per_page' => 2,
                                    'post_status'    => 'publish',
                                ]);
                                if ($footer_posts->have_posts()) :
                                    while ($footer_posts->have_posts()) : $footer_posts->the_post();
                                ?>
                                <li class="ayur-recentblog-box">
                                    <div class="ayur-recentblog-boximg">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('thumbnail', ['alt' => get_the_title()]); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url($theme_uri); ?>/assets/images/footer-blog1.png" alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="ayur-recentblog-text">
                                        <p class="date"><?php echo esc_html(get_the_date()); ?></p>
                                        <h3 class="text"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    </div>
                                </li>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                else :
                                ?>
                                <li class="ayur-recentblog-box">
                                    <div class="ayur-recentblog-boximg">
                                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/footer-blog1.png" alt="Jhelum Shilajit">
                                    </div>
                                    <div class="ayur-recentblog-text">
                                        <p class="date"><?php echo esc_html(date('M d, Y')); ?></p>
                                        <h3 class="text">How to Test Pure Kashmiri Shilajit at Home</h3>
                                    </div>
                                </li>
                                <li class="ayur-recentblog-box">
                                    <div class="ayur-recentblog-boximg">
                                        <img src="<?php echo esc_url($theme_uri); ?>/assets/images/footer-blog2.png" alt="Pampore Saffron">
                                    </div>
                                    <div class="ayur-recentblog-text">
                                        <p class="date"><?php echo esc_html(date('M d, Y')); ?></p>
                                        <h3 class="text">Why Pampore Kashmiri Saffron is the World's Finest</h3>
                                    </div>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="ayur-copyright-para">
                        <p><?php echo esc_html(get_theme_mod('footer_copyright_text', 'Copyright © ' . date('Y') . '. All Rights Reserved. Green Valley Products (Jhelum).')); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="ayur-bgshape ayur-footer-bgshape">
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/footer-left.png" alt="img" />
            <img src="<?php echo esc_url($theme_uri); ?>/assets/images/footer-right.png" alt="img" />
        </div>
    </div>
    <!------------- footer Section end ----------->
    <?php
    // Floating WhatsApp Button
    if (get_theme_mod('whatsapp_float_enabled', true)) :
        $wa_num = preg_replace('/\D+/', '', get_theme_mod('whatsapp_float_number', '919876543210'));
        $wa_msg = get_theme_mod('whatsapp_float_message', 'Hi Jhelum (Green Valley Products), I want to know more about your Kashmiri Shilajit, Saffron & Honey.');
        $wa_url = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode($wa_msg);
    ?>
    <a href="<?php echo esc_url($wa_url); ?>" class="jhelum-whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="#ffffff" aria-hidden="true">
            <path d="M16 .5C7.44.5.5 7.44.5 16c0 2.74.71 5.42 2.06 7.78L.5 31.5l7.91-2.03A15.44 15.44 0 0 0 16 31.5c8.56 0 15.5-6.94 15.5-15.5S24.56.5 16 .5zm0 28.25c-2.42 0-4.79-.65-6.85-1.88l-.49-.29-4.69 1.2 1.25-4.57-.32-.51A12.71 12.71 0 0 1 3.25 16C3.25 8.96 8.96 3.25 16 3.25S28.75 8.96 28.75 16 23.04 28.75 16 28.75zm7.01-9.52c-.38-.19-2.26-1.12-2.61-1.24-.35-.13-.61-.19-.86.19-.26.38-.99 1.24-1.21 1.5-.22.26-.45.29-.83.1-.38-.19-1.62-.6-3.09-1.9-1.14-1.02-1.91-2.28-2.14-2.66-.22-.38-.02-.59.17-.78.17-.17.38-.45.58-.67.19-.22.26-.38.38-.64.13-.26.06-.48-.03-.67-.1-.19-.86-2.08-1.18-2.85-.31-.75-.63-.65-.86-.66h-.74c-.26 0-.67.1-1.02.48-.35.38-1.34 1.31-1.34 3.2s1.37 3.71 1.56 3.97c.19.26 2.7 4.12 6.54 5.78.91.39 1.63.63 2.18.81.92.29 1.75.25 2.41.15.74-.11 2.26-.92 2.58-1.82.32-.89.32-1.66.22-1.82-.09-.16-.35-.25-.73-.44z"/>
        </svg>
    </a>
    <?php endif; ?>

    <?php
    // Mobile Sticky Add to Cart & Buy Now Bar on Single Product Pages
    if (function_exists('is_product') && is_product()) :
        $sticky_product = wc_get_product(get_the_ID());
        if ($sticky_product && $sticky_product->is_in_stock()) :
            $cart_url = $sticky_product->add_to_cart_url();
            $buy_url  = add_query_arg(['add-to-cart' => $sticky_product->get_id(), 'jhelum_buy_now' => 1], wc_get_checkout_url());
    ?>
    <div class="jhelum-mobile-sticky-bar">
        <div class="jhelum-sticky-price">
            <?php echo wp_kses_post($sticky_product->get_price_html()); ?>
        </div>
        <div class="jhelum-sticky-actions">
            <a href="<?php echo esc_url($cart_url); ?>" class="jhelum-sticky-cart">Add to Cart</a>
            <a href="<?php echo esc_url($buy_url); ?>" class="jhelum-sticky-buy">&#9889; Buy Now</a>
        </div>
    </div>
    <?php endif; endif; ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const popup = document.getElementById("popup");
            const close = document.getElementById("close");
            const videoPopup1 = document.getElementById("videoPopup1");
            if (popup && close && videoPopup1) {
                popup.addEventListener("click", () => {
                    videoPopup1.style.display = "block";
                    document.body.style.overflow = "hidden";
                });
                close.addEventListener("click", () => {
                    videoPopup1.style.display = "none";
                    document.body.style.overflow = "auto";
                });
            }
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>
