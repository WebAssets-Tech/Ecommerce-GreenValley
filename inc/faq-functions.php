<?php
/**
 * Product & Storefront FAQ Custom Post Type + Reusable Accordion Renderer
 *
 * @package WebAssets
 */

if (!defined('ABSPATH')) {
    exit;
}

function jhelum_register_faq_cpt()
{
    register_post_type('jhelum_faq', [
        'labels' => [
            'name'          => __('FAQs', 'webassets'),
            'singular_name' => __('FAQ', 'webassets'),
            'menu_name'     => __('FAQs', 'webassets'),
            'add_new'       => __('Add New FAQ', 'webassets'),
            'add_new_item'  => __('Add New FAQ', 'webassets'),
            'edit_item'     => __('Edit FAQ', 'webassets'),
            'all_items'     => __('All FAQs', 'webassets'),
        ],
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-editor-help',
        'supports'     => ['title', 'editor', 'page-attributes'],
    ]);
}
add_action('init', 'jhelum_register_faq_cpt');

/**
 * Render FAQ Accordion (uses jhelum_faq CPT with clean defaults if empty)
 */
function jhelum_render_faq_accordion($heading = 'Frequently Asked Questions', $subtitle = 'Got Questions?')
{
    $faq_query = new WP_Query([
        'post_type'      => 'jhelum_faq',
        'posts_per_page' => 10,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);

    $items = [];
    if ($faq_query->have_posts()) {
        while ($faq_query->have_posts()) {
            $faq_query->the_post();
            $items[] = [
                'q' => get_the_title(),
                'a' => wp_kses_post(get_the_content()),
            ];
        }
        wp_reset_postdata();
    } else {
        $items = [
            [
                'q' => 'How can I verify that Jhelum Kashmiri Shilajit is 100% pure?',
                'a' => 'Pure Himalayan Shilajit dissolves completely in lukewarm water or milk leaving no residue, softens when warm and hardens when cold, and does not catch fire during a flame test. Every Jhelum batch is also lab-tested for purity and heavy metals.',
            ],
            [
                'q' => 'How long does pan-India delivery take?',
                'a' => 'Orders are dispatched directly from Kashmir within 24–48 hours. Metro cities typically receive delivery in 3–5 business days, and other states in 5–7 business days.',
            ],
            [
                'q' => 'Is Cash on Delivery (COD) available?',
                'a' => 'Yes! Cash on Delivery (COD) as well as prepaid UPI/Card orders are supported once enabled at checkout.',
            ],
            [
                'q' => 'How should I store Shilajit, Saffron, and Raw Honey?',
                'a' => 'Keep the glass jars tightly closed in a cool, dry place away from direct sunlight. Avoid refrigerating raw Kashmiri honey; mild crystallization is a natural sign of purity.',
            ],
            [
                'q' => 'What is the recommended daily dosage of Shilajit?',
                'a' => 'Take a pea-sized portion (250mg–500mg) dissolved in lukewarm water or milk once or twice daily. Consult a healthcare professional if you have a medical condition.',
            ],
        ];
    }
    ?>
    <section class="jhelum-faq-section">
        <div class="container">
            <div class="ayur-heading-wrap mb-4">
                <h5><?php echo esc_html($subtitle); ?></h5>
                <h3><?php echo esc_html($heading); ?></h3>
            </div>
            <div class="jhelum-faq-list">
                <?php foreach ($items as $idx => $item) : ?>
                    <details class="jhelum-faq-item" <?php echo $idx === 0 ? 'open' : ''; ?>>
                        <summary class="jhelum-faq-question">
                            <span><?php echo esc_html($item['q']); ?></span>
                            <span class="jhelum-faq-icon">+</span>
                        </summary>
                        <div class="jhelum-faq-answer">
                            <p><?php echo wp_kses_post($item['a']); ?></p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}
