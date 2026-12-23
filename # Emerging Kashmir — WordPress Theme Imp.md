# Emerging Kashmir — WordPress Theme Implementation Plan

### Converting Static HTML Design → Fully Dynamic WordPress Theme

**Following the WebAssets SOP & Dynamic Implementation Guide**

---

> [!IMPORTANT]
> **Golden Rule:** No page builders (no Elementor, WPBakery, Divi). No exceptions. All content is controlled via the **WordPress Customizer** (single-instance fields) and **Custom Post Types** (repeating elements). All CPT registrations go in `/inc/` files. `index.php` is the homepage. No `front-page.php`.

---

## Current State Audit

### Files Already Existing in Theme Root

| File                         | Status     | Purpose                                 |
| ---------------------------- | ---------- | --------------------------------------- |
| `style.css`                  | ✅ Exists  | Needs Emerging Kashmir metadata         |
| `functions.php`              | ✅ Exists  | Needs full rewrite for EK               |
| `index.php`                  | ✅ Exists  | Placeholder — needs homepage conversion |
| `screenshot.png`             | ✅ Exists  | Needs EK homepage mockup                |
| `comments.php`               | ✅ Exists  | Reusable as-is                          |
| `wp_bootstrap_navwalker.php` | ✅ Exists  | Reusable as-is                          |
| `inc/seo-functions.php`      | ✅ Exists  | Already built for EK                    |
| **`header.php`**             | ❌ Missing | Must create                             |
| **`footer.php`**             | ❌ Missing | Must create                             |
| **`sidebar.php`**            | ❌ Missing | Must create                             |
| **`page.php`**               | ❌ Missing | Must create                             |
| **`single.php`**             | ❌ Missing | Must create                             |
| **`404.php`**                | ❌ Missing | Must create                             |

### HTML Design Source Files

All located in: `Emerging-Kashmir html design/`

| HTML File                  | Will Become                  | Type                        |
| -------------------------- | ---------------------------- | --------------------------- |
| `index.html`               | `index.php`                  | Homepage                    |
| `about.html`               | `template-about.php`         | Page Template               |
| `contact.html`             | `template-contact.php`       | Page Template               |
| `destination.html`         | `archive-destinations.php`   | CPT Archive                 |
| `destination-details.html` | `single-destinations.php`    | CPT Single                  |
| `tour.html`                | `template-tours.php`         | CPT Archive (page template) |
| `tour-details.html`        | `single-tours.php`           | CPT Single                  |
| `tour-sidebar.html`        | `template-tours-sidebar.php` | Alternative layout          |
| `pricing.html`             | `template-pricing.php`       | Page Template               |
| `faq.html`                 | `template-faq.php`           | Page Template               |
| `gallery.html`             | `template-gallery.php`       | Page Template               |
| `team.html`                | `template-team.php`          | Page Template               |
| `blog-grid.html`           | `template-blog.php`          | Page Template               |
| `blog-details.html`        | `single.php`                 | Standard WP Single          |
| `404.html`                 | `404.php`                    | WP Error Template           |

### CPTs to Build (in this order)

1. **Destinations** (`destinations`) — Gulmarg, Pahalgam, Sonamarg, Dal Lake, Gurez, etc.
2. **Tour Packages** (`tour_packages`) — Honeymoon, Family, Winter, Group, Offbeat
3. **Cabs / Fleet** (`cabs_fleet`) — Innova Crysta, Etios, Tempo Traveller, Maruti etc.
4. **Hotels** (`hotels`) — Partner hotels & houseboats in each destination
5. **Testimonials** (`testimonials`) — Customer reviews
6. **Team / Guides** (`team_guides`) — Muntazir + 7 guides/chauffeurs
7. **Gallery** (`tour_gallery`) — Kashmir photo gallery
8. **FAQ** (`faq`) — Frequently asked questions

---

## Homepage Section Map (index.html → index.php)

| Section                                | CSS Class           | Type                | Method                              |
| -------------------------------------- | ------------------- | ------------------- | ----------------------------------- |
| Topbar (address, email, phone)         | `.topbar-one`       | Customizer          | `get_theme_mod()`                   |
| Header (logo, nav, CTA button)         | `.main-header`      | Customizer + WP Nav | `wp_nav_menu()` + `get_theme_mod()` |
| Hero (title, subtitle, search form)    | `.hero-one`         | Customizer          | `get_theme_mod()`                   |
| Destinations Carousel                  | `.destination-one`  | **CPT**             | `WP_Query` on `destinations`        |
| Why Choose Us (images + feature boxes) | `.why-choose-one`   | Customizer          | `get_theme_mod()`                   |
| Tour Packages Carousel                 | `.tours-one`        | **CPT**             | `WP_Query` on `tour_packages`       |
| Stats / Odometer                       | `.counter-one`      | Customizer          | `get_theme_mod()`                   |
| Testimonials Slider                    | `.testimonials-one` | **CPT**             | `WP_Query` on `testimonials`        |
| Guides / Team                          | `.team-one`         | **CPT**             | `WP_Query` on `team_guides`         |
| Gallery                                | `.gallery-one`      | **CPT**             | `WP_Query` on `tour_gallery`        |
| Blog Section                           | `.blog-one`         | WP Posts            | `WP_Query` on `post`                |
| Footer                                 | `<footer>`          | Customizer + WP Nav | `get_theme_mod()` + `wp_nav_menu()` |

---

## Phase 0: Pre-Flight Setup

**Goal:** Establish the WordPress theme identity, global architecture, and asset pipeline. Must be done before any page template work.

### 0.1 — Update `style.css` Metadata

```css
/*
Theme Name: WebAssets Emerging Kashmir
Author: Zahid Nazir
Version: 1.0.0
Description: Emerging Kashmir — Tour & Travel operator theme. Native Srinagar ground operations. Developed by WebAssets.
Author URI: https://www.webassets.tech
*/
```

### 0.2 — Rewrite `functions.php` (The Theme Brain)

The complete `functions.php` must have these blocks **in this exact order:**

**Block 1: Nav Walker + Theme Supports + Menu Registrations**

```php
function register_navwalker() {
    require_once get_template_directory() . '/wp_bootstrap_navwalker.php';
}
add_action('after_setup_theme', 'register_navwalker');

register_nav_menus([
    'header-menu'        => 'Header Menu',
    'footer-menu'        => 'Footer Quick Links',
    'footer-tours'       => 'Footer Tour Types',
    'footer-destinations'=> 'Footer Destinations',
    'footer-strip-links' => 'Footer Strip Links',
]);

function ek_theme_setup() {
    add_theme_support('custom-logo', [...]);
    add_theme_support('menus');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'ek_theme_setup');
```

**Block 2: Asset Enqueueing (via `wp_enqueue_scripts`)**

- All CSS files from `Emerging-Kashmir html design/assets/css/` → enqueued via `get_template_directory_uri()`
- All JS files from `Emerging-Kashmir html design/assets/js/` + `assets/vendors/` → enqueued in correct order
- Must use `get_template_directory_uri() . '/Emerging-Kashmir html design/assets/...'`

**Block 3: The Golden Customizer Block** (verbatim from SOP)

- Footer logo, contact email, contact phone, WhatsApp number, address, Google Map link, social media links (Instagram, Facebook, YouTube, Twitter/X)

**Block 4: Sidebar Registrations** (Main sidebar + Footer 1–4)

**Block 5: Security** (reCAPTCHA, disable XML-RPC pingbacks, disable REST API anonymous comments)

**Block 6: `/inc/` File Loader**

```php
$inc_files = [
    '/inc/seo-functions.php',
    '/inc/destination-functions.php',
    '/inc/tour-functions.php',
    '/inc/cab-functions.php',
    '/inc/hotel-functions.php',
    '/inc/testimonial-functions.php',
    '/inc/team-functions.php',
    '/inc/gallery-functions.php',
    '/inc/faq-functions.php',
    '/inc/homepage-customizer.php',
];
foreach ($inc_files as $file) {
    if (file_exists(get_template_directory() . $file)) {
        require_once get_template_directory() . $file;
    }
}
```

**Block 7: `get_footer_logo()` Helper Function**

### 0.3 — Create `sidebar.php`

Minimal file. Required by WordPress as a fallback. Contains a standard sidebar with `dynamic_sidebar('sidebar')`.

### 0.4 — Screenshot

Capture a 1200×900px screenshot of the `index.html` preview and save as `screenshot.png` in the theme root.

> [!CAUTION]
> **Do not** create `front-page.php`. On this project, `index.php` is the homepage. If `front-page.php` exists, delete it immediately — it will shadow `index.php` and your dynamic homepage code will never execute.

---

## Phase 1: Header & Footer — Global Shell

**Goal:** Create `header.php` and `footer.php` from `index.html`. These two files are shared by every single page on the site.

### 1.1 — Create `header.php`

Cut from `index.html` everything from `<!DOCTYPE html>` through the closing `</header>` tag.

**What goes in `header.php`:**

- `<?php wp_head(); ?>` immediately before `</head>`
- `<?php body_class(); ?>` on the `<body>` tag
- `<?php wp_body_open(); ?>` immediately after `<body>`
- Topbar: replace hardcoded address/email/phone with `get_theme_mod()` calls
- Logo: replace `<img src="assets/images/logo-1.png">` with `the_custom_logo()` (with fallback to static image)
- Navigation: replace the hardcoded `<ul class="main-menu__list">` with `wp_nav_menu()` using the Bootstrap nav walker
- "Plan My Trip" WhatsApp button: replace hardcoded URL with `get_theme_mod('whatsapp_plan_trip_url')`

**Customizer fields needed for header:**
| Field Key | Type | Default Value |
|---|---|---|
| `topbar_address` | text | `Ghalib Abad, Shalteng, Srinagar, J&K – 190017` |
| `topbar_email` | email | `info@emergingkashmir.com` |
| `topbar_phone` | text | `+91 9596333068` |
| `topbar_phone_link` | url | `tel:+919596333068` |
| `whatsapp_plan_trip_url` | url | `https://wa.me/919596333068?text=...` |

### 1.2 — Create `footer.php`

Cut from `index.html` everything from the opening `<footer>` tag through `</html>`.

**What goes in `footer.php`:**

- `<?php wp_footer(); ?>` immediately before `</body>` — **mandatory, nothing below this**
- Footer logo: use `get_footer_logo()` helper from `functions.php`
- Footer nav columns: use 3-priority fallback pattern (widget → `wp_nav_menu()` → `WP_Query` CPT auto-pull)
- Contact info: `get_theme_mod('contact_address')`, `get_theme_mod('contact_email')`, `get_theme_mod('contact_phone')`
- Social icons: `get_theme_mod('social_instagram')`, `get_theme_mod('social_facebook')`, `get_theme_mod('social_youtube')`, `get_theme_mod('social_whatsapp')`
- Copyright year: `<?php echo date('Y'); ?>`

**Footer Menu Locations:**

- `footer-tours` → "Popular Tour Types" column
- `footer-destinations` → "Popular Destinations" column
- `footer-menu` → "Quick Links" column

**Footer Customizer fields:**
| Field Key | Type | Default Value |
|---|---|---|
| `footer_col_tours_title` | text | `Tour Packages` |
| `footer_col_dest_title` | text | `Top Destinations` |
| `footer_col_links_title` | text | `Quick Links` |
| `footer_about_text` | textarea | _Emerging Kashmir tagline_ |
| `footer_copyright_text` | text | `© {year} Emerging Kashmir. All Rights Reserved.` |

### 1.3 — Create `page.php`

Default WordPress page template. Used for pages with no special Template Name assigned.

```php
<?php get_header(); ?>
<div class="container py-5">
    <?php while (have_posts()) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>
```

### 1.4 — Verify Shell

Open any WordPress page. It must render with the correct topbar, logo, nav, and footer — identical to `index.html` visually.

---

## Phase 2: Destinations CPT + Homepage Carousel Section

**Goal:** Build the `destinations` Custom Post Type. Make the "Top Kashmir Destinations" carousel on the homepage fully dynamic.

### 2.1 — Create `inc/destination-functions.php`

**Register the CPT:**

```php
function ek_destinations_post_type() {
    register_post_type('destinations', [
        'labels'      => ['name' => 'Destinations', 'singular_name' => 'Destination', ...],
        'public'      => true,
        'has_archive' => true,
        'supports'    => ['title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'],
        'rewrite'     => ['slug' => 'destinations'],
        'menu_icon'   => 'dashicons-location-alt',
    ]);
}
add_action('init', 'ek_destinations_post_type');
```

**Register the Taxonomy `destination_region`:**

```php
function ek_destination_region_taxonomy() {
    register_taxonomy('destination_region', 'destinations', [
        'labels'       => ['name' => 'Regions', 'singular_name' => 'Region'],
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'region'],
    ]);
}
add_action('init', 'ek_destination_region_taxonomy');
```

**Register Custom Meta Fields (via Meta Boxes):**
| Meta Field Key | Label | Type | Purpose |
|---|---|---|---|
| `_dest_tagline` | Tagline | text | e.g., "Gondola & Snow Skiing" |
| `_dest_package_count` | Package Count | number | e.g., "8 Packages" |
| `_dest_elevation` | Elevation | text | e.g., "2,650m above sea level" |
| `_dest_best_season` | Best Season | text | e.g., "Dec – Mar (Snow), May – Aug (Trek)" |
| `_dest_highlights` | Highlights | textarea | Bullet-point attractions |
| `_dest_distance` | Distance from Srinagar | text | e.g., "56 km, ~2.5 hours" |

### 2.2 — Seed Destinations Data (Initial 8 Records)

Create a **temporary seeder script** (delete after use):

1. Gulmarg — Gondola & Snow Skiing • 8 Packages
2. Pahalgam — Betaab Valley & Rivers • 12 Packages
3. Sonamarg — Thajiwas Glacier • 6 Packages
4. Srinagar & Dal Lake — Houseboats & Mughal Gardens • 10 Packages
5. Doodhpathri — Meadow of Milk & Rolling Hills • 4 Packages
6. Gurez Valley — Offbeat Paradise & Habba Khatoon Peak • 3 Packages
7. Yusmarg — Pine Forest & Doodhganga River • 3 Packages
8. Betaab Valley — Bollywood-Famous Green Valley • 5 Packages

### 2.3 — Convert Homepage Destinations Section in `index.php`

Replace the 4 hardcoded `<div class="item">` destination cards with:

```php
<?php
$dest_query = new WP_Query([
    'post_type'      => 'destinations',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
if ($dest_query->have_posts()): while ($dest_query->have_posts()): $dest_query->the_post();
    $tagline  = get_post_meta(get_the_ID(), '_dest_tagline', true);
    $pkg_count = get_post_meta(get_the_ID(), '_dest_package_count', true);
?>
    <div class="item">
        <div class="destination-one__item">
            <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
            <div class="destination-one__item__btn">
                <a href="<?php the_permalink(); ?>"><span><i class="flaticon-top-right"></i></span></a>
            </div>
            <div class="destination-one__content">
                <h3 class="destination-one__item__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <div class="destination-one__item__dec"><?php echo esc_html($tagline); ?> • <?php echo esc_html($pkg_count); ?></div>
            </div>
        </div>
    </div>
<?php endwhile; wp_reset_postdata(); endif; ?>
```

### 2.4 — Create `single-destinations.php` (Destination Detail Page)

Source: `destination-details.html`. Key dynamic sections:

- Hero image (featured thumbnail)
- Destination title + tagline from meta
- Best season, elevation, distance from meta
- Highlights list from meta
- **Tour packages in this destination:** `WP_Query` on `tour_packages` CPT filtered by `destination_region` taxonomy matching current destination

### 2.5 — Create `archive-destinations.php` (All Destinations Grid)

Source: `destination.html`. Renders all destination cards via `WP_Query`. WordPress automatically uses this template for the `/destinations/` archive URL.

---

## Phase 3: Tour Packages CPT + Homepage Carousel Section

**Goal:** Build the `tour_packages` Custom Post Type. Make the "Our Most Popular Tour Packages" carousel on the homepage fully dynamic.

### 3.1 — Create `inc/tour-functions.php`

**Register the CPT:**

```php
function ek_tours_post_type() {
    register_post_type('tour_packages', [
        'labels'      => ['name' => 'Tour Packages', 'singular_name' => 'Tour Package', ...],
        'public'      => true,
        'has_archive' => true,
        'supports'    => ['title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'],
        'rewrite'     => ['slug' => 'tours'],
        'menu_icon'   => 'dashicons-palmtree',
        'taxonomies'  => ['tour_category', 'destination_region'],
    ]);
}
add_action('init', 'ek_tours_post_type');
```

**Register Taxonomy `tour_category`:**
Values: Honeymoon, Family, Winter Snow, Budget Group, Offbeat, Corporate

**Register Custom Meta Fields:**
| Meta Field Key | Label | Type | Purpose |
|---|---|---|---|
| `_tour_duration` | Duration | text | e.g., "5 Nights / 6 Days" |
| `_tour_price` | Price Per Person | text | e.g., "₹18,500" |
| `_tour_badge` | Badge Label | text | e.g., "Honeymoon Special", "Best Seller" |
| `_tour_rating` | Rating | text | e.g., "5.0 ★" |
| `_tour_reviews` | Review Count | text | e.g., "420+ Reviews" |
| `_tour_destinations_covered` | Destinations Covered | text | e.g., "Srinagar, Gulmarg, Pahalgam" |
| `_tour_includes` | What's Included | textarea | Accommodation, cab, meals, etc. |
| `_tour_itinerary` | Day-wise Itinerary | textarea | Day 1: Arrival... Day 2: Gulmarg... |
| `_tour_min_pax` | Min Group Size | number | e.g., 2 |
| `_tour_max_pax` | Max Group Size | number | e.g., 12 |
| `_tour_video_url` | YouTube Video URL | url | Tour promo video |

### 3.2 — Seed Tour Packages Data (Initial 6 Records)

1. Romantic Kashmir Honeymoon with Houseboat Stay (5N/6D • ₹18,500)
2. Classic Kashmir Complete Circuit Family Holiday (6N/7D • ₹21,000)
3. Winter Snow Wonderland & Gulmarg Skiing Special (5N/6D • ₹24,500)
4. Offbeat Gurez Valley & Doodhpathri Hidden Gems (6N/7D • ₹19,500)
5. Budget Kashmir Group Special (4N/5D • ₹13,500)
6. Autumn Golden Chinar & Dal Lake Package (5N/6D • ₹17,000)

### 3.3 — Convert Homepage Tours Section in `index.php`

Replace hardcoded tour cards with WP_Query loop reading `_tour_duration`, `_tour_price`, `_tour_badge`, `_tour_rating`, `_tour_reviews`, `_tour_destinations_covered` from post meta. Apply `$idx === 1` check for the "Best Seller" badge fallback.

### 3.4 — Create `single-tours.php` (Tour Detail Page)

Source: `tour-details.html`. Key dynamic sections:

- Hero: featured image + title + price + duration + badge
- Main content: `the_content()` for the editor body (day-wise itinerary goes here)
- **Fallback body:** if post content is empty, render a Kashmir-specific auto-generated body using `the_title()`
- Sidebar: package price box, booking form/WhatsApp CTA, included list from meta, related tours WP_Query
- FAQ Accordion: `WP_Query` on `faq` CPT (5 items, first item open by default — same Bootstrap pattern as Abid Electronics)

### 3.5 — Create `template-tours.php` (All Tours Grid/List Page)

Source: `tour.html`. Template Name: `Tours Page`. Renders all tours with filtering by `tour_category` taxonomy.

### 3.6 — Create `template-pricing.php` (Tariff Guide Page)

Source: `pricing.html`. Template Name: `Package Pricing`. Shows the Kashmir Tour Package Tariff table with Customizer-controlled season rates.

---

## Phase 4: Cabs & Fleet CPT + Services Section — COMPLETED

**Goal:** Build the `cabs_fleet` Custom Post Type for the Kashmir private taxi/cab service section. This becomes its own dedicated cab booking page.

**Status:** Completed

- `inc/cab-functions.php` created & registered
- 5 vehicles seeded in database (Innova Crysta, Etios/Dzire, Tempo Traveller, Scorpio, Urbania)
- `template-cabs.php` created with vehicle cards, WhatsApp booking, and 2026 tariff card
- `archive-cabs_fleet.php` created for `/cabs/`
- `single-cabs_fleet.php` created for `/cabs/{slug}/` individual vehicle details
- Permalinks migrated to `/%postname%/` (HTTP 200 verified)

### 4.1 — Create `inc/cab-functions.php`

**Register the CPT:**

```php
function ek_cabs_post_type() {
    register_post_type('cabs_fleet', [
        'labels'   => ['name' => 'Cabs & Fleet', 'singular_name' => 'Vehicle', ...],
        'public'   => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite'  => ['slug' => 'cabs'],
        'menu_icon'=> 'dashicons-car',
    ]);
}
add_action('init', 'ek_cabs_post_type');
```

**Register Custom Meta Fields:**
| Meta Field Key | Label | Purpose |
|---|---|---|
| `_cab_type` | Vehicle Type | SUV, Sedan, Tempo Traveller, Houseboat |
| `_cab_capacity` | Passenger Capacity | e.g., "7 Passengers" |
| `_cab_per_day_rate` | Per Day Rate | e.g., "₹3,500/day" |
| `_cab_ac` | AC Available | Yes / No |
| `_cab_features` | Features | e.g., "Music system, charging points, GPS" |
| `_cab_suitable_for` | Suitable For | e.g., "Families, Couples, Groups" |

### 4.2 — Seed Cabs Data (Initial 5 Records)

1. Toyota Innova Crysta (7-seater • ₹4,500/day • AC)
2. Toyota Etios (4-seater • ₹2,500/day • AC)
3. Maruti Swift Dzire (4-seater • ₹2,000/day • AC)
4. Tempo Traveller (12–17 seater • ₹7,500/day • AC)
5. Mahindra Scorpio (7-seater • ₹3,800/day • AC)

### 4.3 — Create `template-cabs.php` (Cab Booking Page)

Template Name: `Cabs & Private Taxis`. Source: Adapt a section from `tour.html`. Renders vehicle cards with meta data + WhatsApp booking CTA per vehicle. Includes a "Request Custom Cab Quote" contact form at the bottom.

---

## Phase 5: Hotels CPT + Hotel Listings Section

**Goal:** Build the `hotels` Custom Post Type for partner hotels, houseboats, and guesthouses.

### 5.1 — Create `inc/hotel-functions.php`

**Register the CPT:**

```php
function ek_hotels_post_type() {
    register_post_type('hotels', [
        'labels'   => ['name' => 'Hotels & Stays', 'singular_name' => 'Property', ...],
        'public'   => true,
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'rewrite'  => ['slug' => 'stays'],
        'menu_icon'=> 'dashicons-building',
        'taxonomies' => ['destination_region'], // Shares the same taxonomy as destinations
    ]);
}
add_action('init', 'ek_hotels_post_type');
```

**Register Custom Meta Fields:**
| Meta Field Key | Label | Purpose |
|---|---|---|
| `_hotel_type` | Property Type | Hotel / Houseboat / Guesthouse / Cottage |
| `_hotel_star_rating` | Star Rating | 2 / 3 / 4 / 5 |
| `_hotel_location` | Location | e.g., "Dal Lake, Srinagar" |
| `_hotel_per_night` | Rate Per Night | e.g., "₹3,500/night" |
| `_hotel_amenities` | Amenities | Breakfast included, Wi-Fi, Hot water, etc. |
| `_hotel_contact` | Property Contact | Phone or WhatsApp |
| `_hotel_map_url` | Google Maps URL | Embed link |

### 5.2 — Seed Hotels Data (Initial 6 Records)

1. Dal Palace Houseboat — Dal Lake, Srinagar (Houseboat • ₹5,500/night)
2. Hotel Grand Mughal — Srinagar (3-Star Hotel)
3. Khyber Himalayan Resort — Gulmarg (5-Star Resort)
4. Pine View Resort — Pahalgam (3-Star)
5. Glacier Heights Sonamarg — Sonamarg (Guesthouse)
6. The Gurez Retreat — Gurez Valley (Heritage Cottage)

### 5.3 — Create `template-hotels.php` (Hotels Listing Page)

Template Name: `Hotels & Stays`. Displays all hotels filtered by `destination_region` taxonomy. Each card shows star rating, property type, rate, and a "Book Now" WhatsApp link.

---

## Phase 6: Remaining CPTs (Testimonials, Team, Gallery, FAQ)

### 6.1 — `inc/testimonial-functions.php`

- CPT Slug: `testimonials`
- Supports: title (reviewer name), editor (review text), thumbnail (reviewer photo)
- Meta: `_testi_designation` (e.g., "Delhi Family"), `_testi_state` (e.g., "New Delhi"), `_testi_rating` (1–5)
- Seed: 6 customer reviews

### 6.2 — `inc/team-functions.php`

- CPT Slug: `team_guides`
- Supports: title (guide name), editor (bio), thumbnail (photo)
- Meta: `_guide_role` (e.g., "Senior Mountain Guide"), `_guide_experience` (e.g., "12 Years"), `_guide_languages` (Kashmiri, Urdu, Hindi, English), `_guide_certifications`
- Seed: 8 records (Muntazir Mehraj + 7 guides/chauffeurs from team.html)

### 6.3 — `inc/gallery-functions.php`

- CPT Slug: `tour_gallery`
- Supports: title, thumbnail
- Meta: `_gallery_location` (e.g., "Gulmarg"), `_gallery_category` (Landscape / Tour / Culture)
- Seed: 12 photos
- **Fancybox v2 pattern:** Use `class="fancybox d-block"` + `data-fancybox-group="gallery"` on anchor tags (same pattern as Abid Electronics, documented in `dynamic implementation_guide.md` Section 10.9)

### 6.4 — `inc/faq-functions.php`

- CPT Slug: `faq`
- Supports: title (question), editor (answer)
- Seed: 10 Kashmir travel FAQs
- **Bootstrap accordion pattern:** First item `accordion-button` (no `collapsed`), `show` on first collapse div. Same pattern as Abid Electronics.

---

## Phase 7: `inc/homepage-customizer.php` — All Homepage Customizer Fields

A single dedicated file containing the `homepage_customize_register()` function, hooked to `customize_register`. This registers every non-CPT section of the homepage.

### Sections to Register

| Section ID                    | Panel Label          | Priority | Contents                                                                                                             |
| ----------------------------- | -------------------- | -------- | -------------------------------------------------------------------------------------------------------------------- |
| `ek_hero_section`             | Hero Section         | 31       | Subtitle, main H1, description text, search form enable/disable                                                      |
| `ek_whychoose_section`        | Why Choose Us        | 32       | Main image, secondary image, headline, 2 feature boxes (title+text+icon each), WhatsApp CTA URL, traveler count text |
| `ek_stats_section`            | Stats / Counters     | 33       | 4 stat items (number, suffix, label each)                                                                            |
| `ek_tours_section_settings`   | Tours Section        | 34       | Section headline, tagline, View All link URL                                                                         |
| `ek_dest_section_settings`    | Destinations Section | 35       | Section headline, tagline                                                                                            |
| `ek_testi_section_settings`   | Testimonials Section | 36       | Section headline, tagline                                                                                            |
| `ek_team_section_settings`    | Team Section         | 37       | Section headline, tagline                                                                                            |
| `ek_gallery_section_settings` | Gallery Section      | 38       | Section headline, tagline                                                                                            |
| `ek_blog_section_settings`    | Blog Section         | 39       | Section headline, tagline                                                                                            |
| `ek_footer_columns`           | Footer Column Titles | 40       | 3 footer column titles                                                                                               |

**Stats Customizer Pattern (from SOP):**

```php
for ($i = 1; $i <= 4; $i++) {
    $wp_customize->add_setting("ek_stat_number_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting("ek_stat_suffix_$i", ['default' => '+', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting("ek_stat_label_$i",  ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    // ... add_control calls
}
```

**Default stat values:**

1. `5000` + `+` + `Happy Travelers`
2. `850` + `+` + `Tours Completed`
3. `12` + `+` + `Years in Kashmir`
4. `4.9` + `★` + `Google Rating`

---

## Phase 8: `index.php` — Full Homepage Dynamic Conversion

Converting every section of `index.html` into dynamic PHP. This is the largest single file task.

### Section-by-Section Conversion Checklist

```
[ ] 8.1  get_header() — includes dynamic topbar + nav
[ ] 8.2  Hero section — get_theme_mod() calls for title, subtitle, description
[ ] 8.3  Destinations carousel — WP_Query on destinations CPT (Phase 2)
[ ] 8.4  Why Choose Us — get_theme_mod() calls for images, boxes, stats badges
[ ] 8.5  Tour Packages carousel — WP_Query on tour_packages CPT (Phase 3)
[ ] 8.6  Stats/Counter section — for ($i=1;$i<=4;$i++) loop with get_theme_mod()
         Use Odometer.js str_repeat('0', strlen($num)) pattern
[ ] 8.7  Testimonials slider — WP_Query on testimonials CPT
         Two-loop pattern for synced slider (slider-for + slider-nav)
[ ] 8.8  Team / Guides section — WP_Query on team_guides CPT
[ ] 8.9  Gallery section — WP_Query on tour_gallery CPT with Fancybox v2 pattern
[ ] 8.10 Blog section — WP_Query on post (2 posts, asymmetric col-lg-5 + col-lg-7)
[ ] 8.11 get_footer() — includes dynamic footer
[ ] 8.12 Replace all asset paths: assets/images/... → get_template_directory_uri() . '/Emerging-Kashmir html design/assets/images/...'
```

> [!WARNING]
> After every `new WP_Query()` loop, call `wp_reset_postdata()` without exception. Forgetting this corrupts the global `$post` object and breaks all subsequent template tags on the same page.

### After Building `index.php`:

Run `php -l index.php` in PowerShell to verify zero syntax errors before testing in browser.

---

## Phase 9: Inner Page Templates

Build all page-level templates. Each file must begin with:

```php
<?php /* Template Name: Page Name Here */ get_header(); ?>
```

...and end with `<?php get_footer(); ?>`.

### 9.1 — `template-about.php` (Template Name: About Page)

Source: `about.html`

- Static sections: Company story, Muntazir Mehraj founder profile, mission statement
- Dynamic sections:
  - Stats (same 4 counters via `get_theme_mod()`)
  - Team Guides `WP_Query` on `team_guides` CPT
  - Testimonials `WP_Query` on `testimonials` CPT

### 9.2 — `template-contact.php` (Template Name: Contact Page)

Source: `contact.html`

- Static: Google Maps embed iframe
- Dynamic:
  - Address, phone, email → `get_theme_mod()` values
  - Contact form → WordPress native `comment_form()` adapted for contact, OR a lightweight custom AJAX form handler (`mail-contact.php`)
  - WhatsApp direct link → `get_theme_mod('whatsapp_plan_trip_url')`

### 9.3 — `template-faq.php` (Template Name: FAQ Page)

Source: `faq.html`

- Bootstrap accordion from `faq` CPT
- Same `$faq_count === 1` logic for first-item-open behavior

### 9.4 — `template-gallery.php` (Template Name: Kashmir Gallery)

Source: `gallery.html`

- Fancybox v2 lightbox with `data-fancybox-group="gallery"` grouping
- `WP_Query` on `tour_gallery` CPT
- Fallback message if no gallery posts exist

### 9.5 — `template-team.php` (Template Name: Our Guides)

Source: `team.html`

- `WP_Query` on `team_guides` CPT
- Displays: photo, name, role, experience, languages

### 9.6 — `template-blog.php` (Template Name: Kashmir Travel Guides)

Source: `blog-grid.html`

- `WP_Query` on standard `post` post type
- Grid layout with pagination via `paginate_links()`
- Sidebar: Search, Categories, Recent Posts, WhatsApp CTA

### 9.7 — `template-cabs.php` — See Phase 4.3

### 9.8 — `template-hotels.php` — See Phase 5.3

### 9.9 — `template-tours.php` / `template-pricing.php` — See Phase 3

---

## Phase 10: Single Templates (CPT Detail Pages)

### 10.1 — `single.php` (Blog Post Single)

Source: `blog-details.html`

- Standard WordPress single post layout
- `comments_template()` using existing `comments.php`
- Sidebar: Related posts, WhatsApp CTA, categories

### 10.2 — `single-tours.php` — See Phase 3.4

### 10.3 — `single-destinations.php` — See Phase 2.4

### 10.4 — Fallback Content Strategy (applies to all single CPT templates)

Every single template must implement the 3-layer content system:

1. **Custom editor content** → `the_content()` (admin writes this in WP Admin)
2. **Fallback body** → auto-generated if editor is empty (using `the_title()` to stay contextually relevant)
3. **Static process/FAQ sections** → always visible at bottom regardless

---

## Phase 11: `404.php`

Source: `404.html`

- Custom "Page Not Found" page
- Display popular tour packages (3 items) via `WP_Query` on `tour_packages`
- WhatsApp CTA: "Chat with Muntazir to plan your Kashmir trip"
- Link back to home, tours, destinations, contact

---

## Phase 12: WordPress Admin Setup & Initial Database Seeding

After all PHP templates are built, the site needs data before it looks right in the browser.

### 12.1 — Create WordPress Pages & Assign Templates

In WP Admin → Pages → Add New:

| Page Title                | Slug             | Template Assigned                          |
| ------------------------- | ---------------- | ------------------------------------------ |
| Home                      | `/`              | (homepage = `index.php`)                   |
| About Emerging Kashmir    | `/about/`        | About Page                                 |
| Contact Us                | `/contact/`      | Contact Page                               |
| Kashmir Tour Packages     | `/tours/`        | Tours Page                                 |
| Package Pricing & Tariffs | `/pricing/`      | Package Pricing                            |
| Kashmir Destinations      | `/destinations/` | (CPT archive = `archive-destinations.php`) |
| Cabs & Private Taxis      | `/cabs/`         | Cabs & Private Taxis                       |
| Hotels & Stays            | `/stays/`        | Hotels & Stays                             |
| FAQ                       | `/faq/`          | FAQ Page                                   |
| Kashmir Gallery           | `/gallery/`      | Kashmir Gallery                            |
| Our Team & Guides         | `/team/`         | Our Guides                                 |
| Kashmir Travel Guides     | `/blog/`         | Kashmir Travel Guides                      |

### 12.2 — Assign WordPress Menus

In WP Admin → Appearance → Menus:

- Create **"Header Navigation"** menu → Assign to `header-menu` location
- Create **"Footer Quick Links"** menu → Assign to `footer-menu` location
- Create **"Footer Tour Types"** menu → Assign to `footer-tours` location
- Create **"Footer Destinations"** menu → Assign to `footer-destinations` location

### 12.3 — Set WordPress Homepage

In WP Admin → Settings → Reading:

- "Your homepage displays" → **A static page**
- Homepage: **Home**
- Posts page: **Kashmir Travel Guides** (the blog page)

### 12.4 — Set Permalink Structure

In WP Admin → Settings → Permalinks → Post name `/%postname%/`
Click Save (this regenerates `.htaccess` for clean URLs)

### 12.5 — Upload Theme Logo

In WP Admin → Appearance → Customize → Site Identity → Upload logo (`logo-1.png`)

### 12.6 — Fill Customizer Fields

Go through every Customizer section and fill in Emerging Kashmir's real data (address, phone, WhatsApp URL, social links, stat numbers, hero text, etc.)

---

## Phase 13: SEO Integration

The `inc/seo-functions.php` file is **already built and verified** (0 syntax errors). It handles:

- Dynamic `<title>` tags per page/CPT
- `<meta name="description">` tags
- Open Graph tags (Facebook/WhatsApp preview)
- Canonical URLs
- `TravelAgency`, `TouristTrip`, `TouristAttraction`, `FAQPage` JSON-LD schemas per template

> [!NOTE]
> `seo-functions.php` hooks into `wp_head` via `add_action('wp_head', 'ek_seo_head')`. It is already loaded first in the `$inc_files` array in `functions.php`. No additional setup needed beyond verifying it loads correctly.

---

## Final Phase Checklist Before Handoff

```
[ ] php -l index.php — 0 syntax errors
[ ] php -l header.php — 0 syntax errors
[ ] php -l footer.php — 0 syntax errors
[ ] php -l all template-*.php files — 0 syntax errors
[ ] php -l all single-*.php files — 0 syntax errors
[ ] php -l all inc/*.php files — 0 syntax errors
[ ] All seed/builder scripts deleted from theme root (security)
[ ] Google Search Console: submit XML sitemap (via Yoast or Rank Math, or custom)
[ ] WP Admin → Appearance → Menus → All 4 menu locations assigned
[ ] WP Admin → Settings → Reading → Static homepage set correctly
[ ] WP Admin → Settings → Permalinks → Post name structure saved
[ ] Browser test: homepage renders identically to index.html at 1920px, 1440px, 1280px, 768px, 375px
[ ] No hardcoded .html links remain in any PHP template (all use get_permalink() or home_url())
[ ] All asset paths use get_template_directory_uri() — zero relative paths
[ ] WhatsApp CTA button appears and links to correct wa.me/919596333068 URL
[ ] Mobile menu (hamburger) opens and closes correctly
[ ] Owl Carousel renders on destinations and tours sections
[ ] Fancybox lightbox works on gallery page
[ ] Contact form sends email to info@emergingkashmir.com
```

---

## Implementation Order Summary (At a Glance)

```mermaid
flowchart TD
    P0["Phase 0: Pre-Flight\nstyle.css · functions.php · sidebar.php · screenshot"] --> P1
    P1["Phase 1: Global Shell\nheader.php · footer.php · page.php"] --> P2
    P2["Phase 2: Destinations CPT\ninc/destination-functions.php\nsingle-destinations.php\narchive-destinations.php\nindex.php: Destinations Carousel"] --> P3
    P3["Phase 3: Tours CPT\ninc/tour-functions.php\nsingle-tours.php\ntemplate-tours.php\ntemplate-pricing.php\nindex.php: Tours Carousel"] --> P4
    P4["Phase 4: Cabs CPT\ninc/cab-functions.php\ntemplate-cabs.php"] --> P5
    P5["Phase 5: Hotels CPT\ninc/hotel-functions.php\ntemplate-hotels.php"] --> P6
    P6["Phase 6: Support CPTs\ntestimonials · team · gallery · faq"] --> P7
    P7["Phase 7: Homepage Customizer\ninc/homepage-customizer.php"] --> P8
    P8["Phase 8: index.php\nFull dynamic homepage build\nAll sections converted"] --> P9
    P9["Phase 9: Inner Page Templates\nabout · contact · faq · gallery · team · blog · cabs · hotels"] --> P10
    P10["Phase 10: Single Templates\nsingle.php · single-tours.php · single-destinations.php"] --> P11
    P11["Phase 11: 404.php"] --> P12
    P12["Phase 12: WP Admin Setup\nPages · Menus · Settings · Seeding · Logo"] --> P13
    P13["Phase 13: SEO Verification\nseo-functions.php already built ✅"]
```

---

> [!TIP]
> Build and verify **one phase at a time** in the browser before moving to the next. The most common mistake is writing all templates first and discovering broken dependencies later. The order above ensures that every phase has its dependencies (CPTs, Customizer settings) in place before the templates that need them are built.

---

_Document Version: 1.0 | Created: November 2026 | Project: Emerging Kashmir WordPress Theme_
_WebAssets Agency SOP Compliance: ✅ Full — No page builders, core WordPress only, CPTs + Customizer pattern, /inc/ modular architecture_
