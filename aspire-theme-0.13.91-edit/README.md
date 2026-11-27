# Aspire Lab Theme — 0.11.9

**Theme:** Aspire Lab (`aspire-lab-theme`)
**Required companion plugin for product metadata and category-aware Orders:** Aspire Core 0.10.6
**Requirements:** WordPress 6.0+, PHP 8.2+, WooCommerce; Elementor Free is supported; the theme includes an empty-Home recovery migration and Elementor-editable global header/footer saved-section selectors in Aspire Core.

## Install / update

1. Back up WordPress and WooCommerce first.
2. Update Aspire Core: **Plugins → Add New → Upload Plugin** → upload the supplied `aspire-core-0.10.6.zip` → **Replace current with uploaded**.
3. Update the theme: **Appearance → Themes → Add New → Upload Theme** → upload `aspire-lab-theme-0.11.9.zip` → **Replace current with uploaded**.
4. Clear any page, object and browser cache. Confirm the installed versions under **Plugins** and **Appearance → Themes**.

## Booking flow

- Product-card **Apply / Apply for test** uses WooCommerce add-to-cart and opens the cart page as the booking page. It no longer opens the old side sheet.
- The booking form lists every selected product and quantity and creates a real WooCommerce order directly. No checkout/payment gateway, no postcode and no second cart/checkout step.
- The **Home sample / Visit a centre** choice is shown per product only when Aspire Core's per-product Home Sampling approval is enabled and reviewed.
- The collection address is displayed and required only for items chosen for Home sample. A centre visit does not request an address. Health Cards do not show a sample-collection choice.
- On submit, the order is saved in WooCommerce, the cart is cleared and the browser opens WhatsApp with a compact, labelled summary. The order record retains the visit choice per product.

To approve Home Sampling: edit the product in WooCommerce and use Aspire Core's explicit Home Sampling control. Unreviewed/legacy flags are intentionally not treated as approval.

## Catalogue and images

- **All Services / View All** is the Lab Tests directory only. Health Packages and Health Cards have separate catalogue pages.
- Product cards print available product-specific sample type, fasting requirements (including hours/minutes), report time, short description and price. Home-sampling eligibility is intentionally never printed on a card.
- Product photos use an uncropped, aspect-ratio-preserving image source. If no product image exists, the card displays the theme's category artwork rather than a broken-image hole.
- Staff portraits preserve their uploaded proportions instead of being forced into tiny circles.

## Orders in wp-admin

Aspire Core 0.10.6 adds a **Product categories** column and a product-category filter to both legacy and HPOS WooCommerce Orders screens. Category filtering is based on the order's actual product line items, so it can also find older orders that predate the saved category summary. The theme keeps the Home sample / Centre visit collection column/filter and shows booking details as a labelled table on order edit screens.

## About pages and content integrity

The supplied CEO, mission and vision copy is based on Aspire Lahore Lab's own public website. The CEO widget defaults to the published name **Qamar Zaman — Founder & CEO** and includes an Elementor **CEO photo** media control. No fictional CEO portrait or claimed vacancy has been invented. Career-page copy stays neutral because a verifiable current vacancy listing was not available in the source material. Replace any wording in Elementor with Aspire's approved copy.

Aspire Lahore Lab source: https://aspirelahorelab.com/

## Motion, accessibility and visual rules

- Red / black / white visual system; black surfaces are used as surfaces, not only as text.
- Home sections and product cards reveal with restrained staggered motion. The hero slideshow alternates soft, curtain, cluster and slide transitions. Existing ticker, bento cursor glow, shine, counters, rail auto-drift and other animations remain in the theme.
- Motion is disabled or reduced for `prefers-reduced-motion`; menu and dropdowns remain keyboard/touch accessible.
- Header keeps the approved three-row layout. Services and About dropdowns open on hover/focus on desktop; on touch screens the parent label opens its submenu.

## Elementor Free

Elementor Free does not include Theme Builder. Edit pages through **Pages → All Pages → Edit with Elementor**. In the editor, select **Aspire Editorial Panels** to edit the CEO message, mission/vision, quality-policy and careers text; click the **CEO photo** image control to upload the approved photo. The header falls back to the theme's header unless a header template ID or a supported override is already configured.

## Verification performed for this release

- Theme and Core PHP files lint clean; theme JavaScript passes `node --check`.
- `tests/run-all.sh`: `TOTAL FAILS: 0`.
- Responsive booking-form audit at 360, 390, 768 and 1440 CSS pixels: zero horizontal overflow.
- Desktop menu hover, mobile menu open/close and Services dropdown visibility were checked in the rendered preview.

The sandbox preview cannot submit a real order to the owner's local `aspire.local`; verify one test booking after installing both ZIPs, including an eligible Home sample and an ineligible Centre visit.
