# WebAssets Standard Blueprint: Form Autofill & Meta Pixel + PixelYourSite + CAPI Funnel Integration
### Reusable Technical Implementation Guide for WordPress Travel & Service Landing Pages
**Prepared by:** Web Assets (Zahid Nazir) | **Reference Implementations:** `WebAssets-Taruk-Landing` & `webassets-kashmirallwell`

---

## Executive Overview

Modern paid acquisition on **Meta Ads (Facebook & Instagram)** fails when landing pages suffer from two silent conversion killers:
1. **Broken Form Autofill & High Friction:** Missing WHATWG `autocomplete` tokens, unlinked `<label>` elements, duplicate element IDs across Hero/Contact/Modal forms, honeypots placed at the top of the DOM, and unreadable `:-webkit-autofill` browser highlights cause mobile visitors to abandon forms.
2. **Incomplete Pixel Signal & Ad-Blocker Drop-off:** Relying solely on browser-side `PageView` + thank-you page tracking misses mid-funnel intent (`ViewContent`, `InitiateCheckout`, `HighIntentTraveler` dwell time, WhatsApp/Phone `Contact` clicks) and loses 20–35% of `Lead` events to iOS ITP and ad blockers.

This blueprint documents the exact, battle-tested architecture to replicate across any WebAssets WordPress theme.

---

## Architecture Blueprint

```
┌────────────────────────────────────────────────────────────────────────────┐
│                        VISITOR INTERACTION LAYER                           │
│  Hero Form · Contact Form · Popup Modal · Package Sidebar · WhatsApp/Tel  │
└───────────────┬──────────────────────────────────────────┬─────────────────┘
                │                                          │
                ▼                                          ▼
┌───────────────────────────────┐        ┌───────────────────────────────────┐
│  1. FORM UX & AUTOFILL ENGINE │        │  2. META FUNNEL TRACKER (JS)      │
│  • autocomplete="on"          │        │  • ViewContent (Cards/Sections)   │
│  • name / tel / email tokens  │        │  • TravelerEngaged (15s/30s)      │
│  • Unique IDs per variant     │        │  • HighIntentTraveler (60s+ CAPI) │
│  • Honeypot at bottom         │        │  • ScrollDepth (50% / 75%)        │
│  • localStorage cross-prefill │        │  • InitiateCheckout (Modal/Start) │
│  • :-webkit-autofill contrast │        │  • Contact (sendBeacon WA/Tel)    │
└───────────────┬───────────────┘        │  • Lead (fbq + Advanced Match)    │
                │                        └─────────────────┬─────────────────┘
                │ AJAX Submit                              │ Shared event_id
                ▼                                          ▼
┌────────────────────────────────────────────────────────────────────────────┐
│                   WORDPRESS SERVER-SIDE LAYER (PHP)                        │
│  • contact-handler.php: Nonce + Honeypot + CPT Lead Log + wp_mail()        │
│  • meta-pixel-tracking.php: PixelYourSite Bridge + Graph API v20.0 CAPI    │
│  • SHA-256 PII Hashing (em, ph, fn, ln, country) + _fbp / _fbc / IP / UA   │
│  • Conflict-free header.php (auto-skips fbq if PixelYourSite is active)    │
└────────────────────────────────────────────────────────────────────────────┘
```

---

## Part 1: Form Structure, Field Order & Browser Autofill Fixes

### 1.1 Root Causes Eliminated
When auditing standard WordPress custom forms, fix all five of these issues:
1. `<form>` missing `autocomplete="on"`.
2. Contact inputs (`name`, `phone`, `email`) missing standard WHATWG `autocomplete` attributes (`name`, `tel`, `email`) and `inputmode` hints (`tel`, `email`).
3. Hidden honeypot fields (`website_url` / `ka_website_hp`) placed at the **top** of the form before visible inputs—Chrome/Safari often abort autofill when the first input is `tabindex="-1"` / `autocomplete="off"`.
4. Duplicate HTML `id` attributes when multiple forms share the same template variant on one page (e.g., Contact section + Popup Modal), or `<label>` tags missing `for="..."`.
5. Missing `:-webkit-autofill` CSS overrides causing illegible browser yellow/blue backgrounds.

### 1.2 Standard Field Order & Variant Matrix
Use a single reusable form renderer (`ka_render_inquiry_form($variant)`) supporting 4 distinct variants (`slider` / Hero, `popup` / Modal, `contact` / Contact Section, `sidebar` / Single Package Sidebar):

| Row | Hero (`slider`) | Modal (`popup`) & Contact (`contact`) | Package Sidebar (`sidebar`) |
| :--- | :--- | :--- | :--- |
| **Row 1** | **Name \*** (`autocomplete="name"`) & **Phone / WhatsApp \*** (`autocomplete="tel"`) | **Name \*** (`autocomplete="name"`) & **Phone / WhatsApp \*** (`autocomplete="tel"`) | **Name \*** (`autocomplete="name"`) |
| **Row 2** | **Email \*** (`autocomplete="email"`) & **No. of Persons \*** (`autocomplete="off"`) | **Email** (`autocomplete="email"`) & **No. of Persons \*** (`autocomplete="off"`) | **Phone / WhatsApp \*** (`autocomplete="tel"`) |
| **Row 3** | **Date of Arrival \*** (`type="date"`) & **Select Tour Package** (`<select name="selected_package">`) | **Date of Arrival \*** (`type="date"`) & **Message / Preferences** (`visitor_message`) | **Email** (`autocomplete="email"`), **Persons \*** + **Arrival \***, **Message** |
| **Row 4** | Full-width Submit Button | Full-width Submit Button | Full-width Submit Button |
| **Bottom** | Hidden Honeypot (`.ka-hp-field`) + Feedback Alert | Hidden Honeypot + Hidden `selected_package` + Feedback Alert | Hidden Honeypot + Hidden `selected_package` + Feedback Alert |

### 1.3 Checklist for PHP Form Markup
- Generate unique IDs per variant using a prefix (`$id_prefix = 'ka_' . $variant . '_';`):
  - `id="ka_slider_name"` ↔ `<label for="ka_slider_name">`
  - `id="ka_contact_name"` ↔ `<label for="ka_contact_name">`
  - `id="ka_popup_name"` ↔ `<label for="ka_popup_name">`
  - `id="ka_sidebar_name"` ↔ `<label for="ka_sidebar_name">`
- Always set `autocomplete="off"` on non-PII trip fields (`visitor_persons`, `arrival_date`, `visitor_message`, `selected_package`) so browsers do not overwrite dates or passenger counts with street addresses.
- Always place the honeypot input **after** the submit button row:
  ```html
  <input type="text" name="ka_website_hp" class="ka-hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
  ```
- Wire `data-package-id`, `data-package-title`, and `data-package-price` on package cards and **Quote** buttons (`template-parts/package-card.php`) so opening `#popup` pre-populates `input[name="selected_package"]` and `visitor_message`.

### 1.4 Cross-Form Contact Pre-Fill (`localStorage`)
In your frontend form script (`js/custom.js` or `assets/js/enquiry-forms.js`), persist visible contact fields (`name`, `phone`, `email`) under a site-specific `localStorage` key (e.g., `ka_autofill_profile`):
- On `document.ready`, populate any empty visible `visitor_name`, `visitor_phone`, and `visitor_email` fields across all forms.
- Listen to `#popup` Bootstrap modal events (`show.bs.modal shown.bs.modal`) and `[data-target="#popup"]` clicks to re-apply saved details immediately when the modal opens.
- Update `localStorage` on `input change` of visible contact fields (never reading hidden honeypots).

### 1.5 Autofill Contrast CSS (`css/style.css`)
Add explicit `:-webkit-autofill` and `.ka-hp-field` rules at the end of the main stylesheet:
```css
.ka-hp-field {
    position: absolute !important;
    left: -9999px !important;
    top: -9999px !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

.ka-inquiry-form .form-control:-webkit-autofill,
.ka-inquiry-form .form-control:-webkit-autofill:hover,
.ka-inquiry-form .form-control:-webkit-autofill:focus,
.ka-inquiry-form .form-control:-webkit-autofill:active {
    -webkit-text-fill-color: #0F172A !important;
    -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
    box-shadow: 0 0 0 1000px #FFFFFF inset !important;
    caret-color: #0F172A !important;
    transition: background-color 5000s ease-in-out 0s;
}
```

---

## Part 2: Meta Pixel + PixelYourSite + Server-Side CAPI Funnel Integration

### 2.1 Funnel Events & Optimization Signals

| User Action | Meta Event Name | Delivery Path | Key Parameters Captured |
| :--- | :--- | :--- | :--- |
| **Single Package Page Load** | `ViewContent` | PHP CAPI + Browser `fbq` (shared `eventID`) | `content_ids: ['pkg_123']`, `content_name`, `value` (INR), `destination` |
| **Scroll to `#packages` Section** | `ViewContent` | Browser `fbq` + `sendBeacon` CAPI | `content_type: 'product_group'`, all package IDs, default INR price |
| **Click Any Package Card** | `ViewContent` | Browser `fbq` + `sendBeacon` CAPI | Specific package ID, title, INR price |
| **Sections Viewed (`#destinations`, `#cabs`, `#hotels`)** | `DestinationViewed` / `CabsViewed` / `HotelsViewed` | Browser `fbq` (`DestinationViewed` also CAPI) | Section name & category |
| **Dwell Time (15s / 30s / 60s)** | `TravelerEngaged` / `HighIntentTraveler` | Browser `fbq` (`60s` also `sendBeacon` CAPI) | `engaged_seconds`, `engaged_tier`, `page_type` |
| **Scroll Depth (50% / 75%)** | `ScrollDepth` | Browser `fbq` | `percent_scrolled`, `page_type` |
| **Click Quote / Book Now or Focus Any Form** | `InitiateCheckout` | Browser `fbq` + `sendBeacon` CAPI | Package title, ID, INR price, `cta_location` / `form_source` |
| **WhatsApp, Trip Planner, or Phone Click** | `Contact` | Browser `fbq` + `sendBeacon` CAPI | `contact_channel` (`whatsapp` / `phone`), `cta_location`, INR price |
| **Form Submission (All 4 Forms)** | `Lead` | Server PHP CAPI + Browser `fbq` (shared `eventID`) | SHA-256 `em`, `ph`, `fn`, `ln`, `_fbp`, `_fbc`, IP, UA, package INR `value` |
| **Thank You Page (`/thank-you/?ka_eid=...`)** | `CompleteRegistration` | Browser `fbq` | `eventID: 'reg_' + ka_eid` (secondary confirmation without double-counting `Lead`) |

---

### 2.2 Step-by-Step File Integration Checklist

When rolling this out to a new WordPress theme, touch these exact 7 integration points:

#### 1. `inc/meta-pixel-tracking.php` (New File)
Create the server-side Meta & PixelYourSite helper containing:
- `webassets_is_pys_facebook_active()` — checks `\PixelYourSite\Facebook()->enabled()` and non-empty `pixel_id`.
- `webassets_get_meta_pixel_config()` — reads Pixel ID + CAPI Token from PixelYourSite (`\PixelYourSite\Facebook()` or `pys_facebook` / `pixelyoursite_facebook` WP options) and falls back to Customizer `meta_pixel_id` / `meta_capi_token`.
- `webassets_parse_inr_price($raw_price, $default)` & `webassets_extract_package_meta($package_ref)` — resolves CPT package price, duration, and destination cleanly.
- `webassets_normalize_phone_for_meta($raw_phone)` — strips non-digits, trims leading `0`, prepends `91` for 10-digit Indian mobile numbers.
- `webassets_send_meta_capi_event($event_name, $event_id, $custom_data, $user_data_raw, $event_source_url)` — sends via `\PixelYourSite\FacebookServer()->sendEventsNow(...)` (when active) and/or non-blocking Graph API v20.0 `POST` (`timeout => 5`, `blocking => false`) with SHA-256 hashed PII (`em`, `ph`, `fn`, `ln`, `country`) plus `client_ip_address`, `client_user_agent`, `fbp`, and `fbc`.
- `webassets_ajax_meta_capi()` — AJAX endpoint (`wp_ajax_webassets_meta_capi` / `wp_ajax_nopriv_webassets_meta_capi`) secured with `webassets_meta_capi_nonce` and an `$allowed_events` whitelist for `navigator.sendBeacon` pings.
- `webassets_get_localized_meta_tracking_data()` — builds the localized JS config object and immediately dispatches Server-Side `ViewContent` on single package templates with the same `eventID` passed to JS.

#### 2. `inc/customizer-global.php` (or `homepage-customizer.php`)
Register two fallback settings in the WordPress Customizer:
- `meta_pixel_id` — *"Meta Pixel ID (Fallback if PixelYourSite inactive)"*
- `meta_capi_token` — *"Meta Conversions API Token (Optional fallback)"*

#### 3. `header.php`
Load the base Meta Pixel snippet **only when PixelYourSite is inactive** so `fbevents.js` and `PageView` are never duplicated:
```php
<?php
$pys_active = function_exists('webassets_is_pys_facebook_active') && webassets_is_pys_facebook_active();
$pixel_id   = trim((string) get_theme_mod('meta_pixel_id', ''));
if (!$pys_active && !empty($pixel_id)) :
?>
    <!-- Standard Meta Pixel Base Code + PageView -->
<?php endif; ?>
```

#### 4. `functions.php`
1. Require `/inc/meta-pixel-tracking.php` in the `/inc/` loader array.
2. Enqueue `js/meta-tracking.js` with `['jquery']`, localize `kaMetaTracking` (or theme-specific object name) using `webassets_get_localized_meta_tracking_data()`, and make `js/custom.js` (or `enquiry-forms.js`) depend on it.

#### 5. `js/meta-tracking.js` (New File)
- Expose `window.KaMetaTracker.trackLead(serverData, userInfo)` which runs `applyAdvancedMatching(userInfo)` (`fbq('init', activePixelId, adv)`) and fires `fbq('track', 'Lead', leadParams, { eventID: eventId })`.
- Adapt CSS selectors in `detectCtaContext($el)`, `IntersectionObserver`, and card click listeners to match the target theme's classes (e.g., `.pkg-card`, `.cab-card`, `.ka-hotel-card`, `.ka-single-booking-card`, `.mobile-contact-bar`).
- Use `navigator.sendBeacon` (with `fetch(..., { keepalive: true })` fallback) so `wa.me` / `tel:` app switches never cancel tracking requests.

#### 6. `inc/contact-handler.php` (Form Submission Handler)
Inside `ka_process_inquiry_submission()` (or `webassets_handle_enquiry_submission()`):
1. Save `_inq_name`, `_inq_phone`, `_inq_email`, `_inq_persons`, `_inq_arrival`, `_inq_source`, and `_inq_package` post meta on the CPT lead post.
2. Generate `$lead_event_id = 'lead_ka_' . ($inquiry_id > 0 ? $inquiry_id : uniqid());`.
3. Resolve package price & ID via `webassets_extract_package_meta($package)`.
4. Call `webassets_send_meta_capi_event('Lead', $lead_event_id, ...)` with `$name`, `$email`, `$phone`.
5. Append `?ka_eid={$lead_event_id}` to the Thank You redirect URL and return `event_id`, `value`, `currency`, `content_name`, `content_ids`, and `form_source` in the JSON success response.

#### 7. `js/custom.js` (AJAX Submit Handler)
On AJAX `success`:
1. Call `window.KaMetaTracker.trackLead(resData, { name, phone, email })`.
2. Delay `window.location.href = redirectUrl` by **`250ms`** (`setTimeout(..., 250)`) so the browser Meta Pixel beacon completes reliably before page unload.

---

## Part 3: Pre-Deployment & Live Verification Checklist

### Automated Local Checks (Run Before Pushing)
1. **PHP Lint (`php -l`):** Run on every modified/new PHP file (`functions.php`, `header.php`, `index.php`, `template-parts/package-card.php`, `inc/customizer-global.php`, `inc/contact-handler.php`, `inc/meta-pixel-tracking.php`).
2. **JS Syntax (`node --check`):** Run on `js/meta-tracking.js` and `js/custom.js`.
3. **CAPI Unit Test:** Assert `webassets_parse_inr_price()`, `webassets_normalize_phone_for_meta()`, `webassets_get_meta_pixel_config()`, and `webassets_send_meta_capi_event()` produce valid SHA-256 hashes (`em`, `ph`, `fn`, `ln`) and identical `event_id` deduplication keys.

### Live Production Verification (After `git pull` on Server)
1. **Configure Pixel & CAPI:** Install/activate **PixelYourSite** in WordPress Admin → enter your **Meta Pixel ID** and **Conversions API Access Token** (or set them under **Appearance → Customize → Site Identity**).
2. **Autofill Test (Desktop Chrome & Mobile):**
   - Click Name/Phone/Email in Hero form → verify Chrome offers saved profile autofill and fills all three cleanly with crisp dark text.
   - Open **Book Now / Quote** modal → verify saved Name/Phone/Email pre-fill automatically and `selected_package` matches the clicked card.
3. **Meta Events Manager → Test Events:**
   - Open the site with Meta's Test Event Code or **Meta Pixel Helper** extension:
     - Confirm only **one** `PageView` fires (no duplicate pixel init).
     - Scroll to `#packages` → verify `ViewContent` (`product_group`).
     - Wait 60s → verify `HighIntentTraveler` fires (Browser + Server).
     - Click a WhatsApp / Call button → verify `Contact` fires with `sendBeacon`.
     - Submit any enquiry form → verify **`Lead`** appears with **Deduplicated** status (Browser + Server sharing identical `event_id` and high Event Match Quality).
4. **Custom Audiences & Lookalikes to Build in Meta Ads Manager:**
   - **Retargeting (Warm):** `ViewContent` OR `HighIntentTraveler` (Last 30 days) excluding `Lead`.
   - **Hot Abandoners:** `InitiateCheckout` (Last 14 days) excluding `Lead`.
   - **1%–3% Lookalike Audiences:** Seed from `Lead` (all verified enquiries) and `HighIntentTraveler` (60s+ engaged visitors).
