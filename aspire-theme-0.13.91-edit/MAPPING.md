# MAPPING.md — Aspire Lab Theme 0.6.0

Every row is bound to a **real** Aspire Core 0.10.4 / WooCommerce API or to a
Elementor Free document. Nothing is guessed. Where a source does not exist, the
row says so and the UI hides itself.

**Status legend**

- `HARNESS` — verified with a PHP 8.4.14 test harness using fixtures shaped
  exactly like the real meta keys.
- `STATIC` — verified by source/JSON/CSS/JS checks only.
- `NOT RUN` — needs the real `aspire.local` clone (WordPress + WooCommerce +
  Elementor + Aspire Core). Not claimed as working there.

---

## 0. Category model (0.5.0)

| Group | Source | Where it appears | Excluded from |
|---|---|---|---|
| Lab services | every `product_cat` that is not a bucket and not imaging | Services ▾, department rail, filter chips, catalogue sections | — |
| Radiology & imaging | `radiology, imaging, x-ray, ultrasound, ct-scan, mri, diagnostic-imaging` (filterable via `aspire_lab_imaging_category_slugs`) | its own home section + Services page | lab services list |
| Health Cards | `product_cat: health-cards` | own nav item, own page, own home section | test list, department rail |
| Health Packages | `product_cat: health-packages` | own nav item, own page, own home section | test list, department rail |

The words “All Tests” are not used anywhere in the theme. The catch-all screen is
the shop, reached through the **All services** chip and the last item of the
Services dropdown.

## 1. Record sources → UI surface

| UI surface | Real source | Exact getter / hook | Missing-data state | Verified |
|---|---|---|---|---|
| Utility strip (3 items max) | Customizer + `aspire_branch` | `aspire_lab_utility_items()` → `Aspire_Lab_Data_Branches::cities()`; `aspire_lab_default_helpline()`; `aspire_lab_default_reports_url()` | Item omitted; empty strip collapses | HARNESS (render) / NOT RUN (WP) |
| Masthead (logo, help, cart) | `custom_logo`, `wc_get_cart_url()`, `wc_get_page_permalink('myaccount')` | `Aspire_Lab_Widget_Masthead` | Cart/account hidden when Woo pages absent | HARNESS |
| Nav band (≤7 items) | real pages, real `product_cat`, branch archive | `aspire_lab_nav_items()` — single nav source | An item exists only if its destination exists | HARNESS |
| Nav → Services ▾ | `product_cat` terms | `aspire_lab_nav_services()` → `Aspire_Lab_Data_Catalog::departments()` | Services item hidden when no departments and no page | HARNESS |
| Nav → About ▾ | real pages | `aspire_lab_nav_about()` → `aspire_lab_page_url()` (WP_Query, not deprecated `get_page_by_path`) | Only existing pages listed | HARNESS |
| Hero | Customizer + real shop/archive URLs | `Aspire_Lab_Widget_Hero` | Falls back to real destinations; no Home Sampling CTA | HARNESS |
| Trust strip | counts of real records | `aspire_lab_trust_facts()` | A zero count is dropped; empty strip hidden | HARNESS |
| Departments rail | `product_cat` (excludes `health-cards`, `health-packages`, `uncategorized`) | `Aspire_Lab_Widget_Category_Rail` | Rail hidden / note when empty | HARNESS |
| All Tests | `product` posts, published, visible | `Aspire_Lab_Data_Catalog::tests()` — `product_cat NOT IN (cards, packages)` at query level | Note when empty | HARNESS |
| Health Cards | `product_cat = health-cards` | `Aspire_Lab_Data_Catalog::bucket( 'cards' )` | Whole section hidden when empty | HARNESS |
| Health Packages | `product_cat = health-packages` | `Aspire_Lab_Data_Catalog::bucket( 'packages' )` | Whole section hidden when empty | HARNESS |
| Test card facts | `_aspire_sample_type`, `_aspire_fasting_req`, `_aspire_fasting_hours`, `_aspire_report_time_val`, `_aspire_report_time_unit` | `Aspire_Lab_Data_Catalog::normalize()` + `aspire_lab_clinical_facts()` | A fact prints only when its value is real | HARNESS |
| Home Sampling badge | `_aspire_home_sampling` **AND** `_aspire_home_sampling_reviewed` | `Aspire_WC_Fields::is_home_sampling_eligible()` via `Aspire_Lab_Core_Bridge::home_sampling_eligible()` | "Lab visit only"; legacy `yes` without marker is **not** eligible | HARNESS |
| Collection centres | `aspire_branch` + `_aspire_city`, `_aspire_address`, `_aspire_branch_phone`, `_aspire_branch_timings`, `_aspire_maps_link`, `_aspire_status` | `Aspire_Lab_Data_Branches::active()` → `Aspire_Branch_Meta::get_meta()` | Inactive branches never rendered; card is text-only without an image | HARNESS |
| Staff / experts | `aspire_staff` | `Aspire_Lab_Data_Staff::all()` → `_aspire_staff_designation`, `_aspire_staff_specialization`, `_aspire_staff_description` | Section hidden at 0 records | HARNESS |
| Instruments / technology | `aspire_instrument` | `Aspire_Lab_Data_Instruments::all()` | Hidden at 0 records | HARNESS |
| Licences / accreditations | `aspire_license` (`_aspire_license_status = active`) | `Aspire_Lab_Data_Licenses::all()` → `_aspire_license_variables` repeater | `inactive` withheld | HARNESS |
| Happy clients | `aspire_client` | `Aspire_Lab_Data_Clients_Reviews::clients()` | Records without logo **and** name skipped | HARNESS |
| Patient reviews | `aspire_review` | `Aspire_Lab_Data_Clients_Reviews::reviews()` | Reviews with empty text skipped | HARNESS |
| Editorial panels (CEO, mission, quality, careers) | Elementor widget content | `Aspire_Lab_Widget_Editorial_Panels` (`ceo_image` default is empty on purpose) | Panel hidden until the owner adds copy/photo; editor shows a hint | HARNESS |
| Contact info | Customizer + widget | `Aspire_Lab_Widget_Contact_Info` | Hidden when no address/phone/email/CTA | HARNESS |

## 2. Elementor documents (24)

Created once by `aspire_lab_run_installer()` and refreshed via
Appearance → Aspire Theme Status → **Rebuild pages**.

| # | Document | Slug | Widgets |
|---|---|---|---|
| 1 | Home | `home` (front page) | Hero (with marquee), Trust, Rail, Catalogue (tests), Catalogue (imaging), Catalogue (packages), Catalogue (cards), Promo, Record Grid (branches), Record Grid (reviews), Contact |
| 2 | Services | `services` | Heading, Rail (grid + filter link), Catalogue (tests, chips), Catalogue (imaging) |
| 3 | Departments | `departments` | Heading, Rail (grid + filter link), Catalogue (everything) |
| 4 | Health Packages | `health-packages` | Heading, Catalogue (packages), Contact |
| 5 | Health Cards | `health-cards` | Heading, Catalogue (cards), Contact |
| 6 | Collection Centres | `collection-centres` | Heading, Record Grid (branches), Contact |
| 7 | About Us | `about-us` | Heading, Editorial (all), Trust, Record Grid (branches), Record Grid (certificates), Record Grid (clients) |
| 9 | CEO's Message | `ceo-message` | Editorial (ceo) |
| 10 | Our Experts | `our-experts` | Heading, Record Grid (staff), Contact |
| 11 | Mission & Vision | `our-mission-vision` | Editorial (mission) |
| 12 | Quality Policy | `our-quality-policy` | Editorial (quality) |
| 13 | Accreditations | `our-accreditations` | Heading, Record Grid (certificates) |
| 14 | Technology | `our-technology` | Heading, Record Grid (instruments) |
| 15 | Careers | `careers` | Editorial (careers), Contact |
| 16 | Policies | `policies` | Heading, Text editor |
| 17 | FAQ | `faq` | Heading, Text editor |
| 18 | Contact Us | `contact-us` | Heading, Contact, Record Grid (branches) |
| 19 | Sample Collection Guide | `sample-collection-guide` | Heading, Text editor |
| 20 | Test Preparation | `test-preparation` | Heading, Text editor |
| 21 | Our Network | `our-network` | Heading, Record Grid (branches) |
| 22 | Happy Clients | `happy-clients` | Heading, Record Grid (clients), Record Grid (reviews) |
| 23 | Patient Reviews | `patient-reviews` | Heading, Record Grid (reviews) |
| 24 | Search | `search-results` | Heading, Text editor |

Each document is a top-level array of **full-width containers**
(`content_width => full`), every element id is 7 characters, and every
`widgetType` resolves to a widget this theme registers (or Elementor Core's
`heading` / `text-editor`). — STATIC (all 24 asserted by `verify-040.php`).

Stored meta: `_elementor_data` (JSON), `_elementor_edit_mode = builder`,
`_elementor_template_type = wp-page`, `_elementor_version` (when Elementor is
active), `_elementor_page_settings` (template).

## 3. Widgets (11) and where their class files load

`inc/elementor.php` requires each class **only inside**
`elementor/widgets/register`. Verified: no widget class is loaded at theme load
(`verify-040.php`), and all 11 register inside the hook
(`verify-widgets-040.php`).

| Widget | Name | Data source |
|---|---|---|
| Utility Strip | `aspire-utility-strip` | Customizer + branches |
| Masthead | `aspire-masthead` | logo / Woo cart+account |
| Nav | `aspire-nav` | `aspire_lab_nav_items()` |
| Hero | `aspire-hero` | Customizer + real URLs |
| Trust Strip | `aspire-trust-strip` | `aspire_lab_trust_facts()` |
| Category Rail | `aspire-category-rail` | `product_cat` |
| Catalogue | `aspire-catalogue` | `Aspire_Lab_Data_Catalog` |
| Record Grid | `aspire-record-grid` | `aspire_lab_records` filter |
| Editorial Panels | `aspire-editorial-panels` | Elementor content + records |
| Contact Info | `aspire-contact-info` | Customizer → first active centre → widget |
| Promo Band | `aspire-promo` | Services URL + reports portal |

Elementor 4.4 safety: every `URL` / `SLIDER` / `MEDIA` / `REPEATER` control
default is an **array**. Asserted twice — by a regex sweep and by a harness whose
`add_control()` throws on a non-array default.

## 4. Filters kept alive

```php
aspire_lab_records            aspire_lab_record_facts
aspire_lab_record_post_types  aspire_lab_binding_status
aspire_lab_bucket_slug        aspire_lab_excluded_category_slugs
aspire_lab_nav_items          aspire_lab_utility_items
aspire_lab_trust_facts        aspire_lab_elementor_blueprints
aspire_lab_default_helpline   aspire_lab_default_reports_url
aspire_lab_imaging_category_slugs                    aspire_lab_services_url
aspire_lab_all_services_url   aspire_lab_filter_chips
aspire_lab_marquee_rows       aspire_lab_hero_title_html
```

`aspire_lab_tests_product_ids` / `_packages_product_ids` / `_cards_product_ids`
from the earlier brief are **not** implemented: the catalogue is queried by real
`product_cat` slugs through WooCommerce's public API, and adding a second ID-based
path would create two competing sources of truth. The bucket slugs are the
supported override (`aspire_lab_bucket_slug`).

## 5. Deliberately NOT implemented

1. No orders, order meta, HPOS, gateway or checkout writes.
2. No replacement cart/checkout, no Checkout Block changes.
3. No WhatsApp draft — that handler does not exist in Core 0.10.4.
4. No fake products, branches, staff, clinical facts or `#` links.
5. No Elementor Pro dependency, no CDN, no `node_modules`.
6. No second plugin ZIP.

## 6. 0.5.0 — rendering path of the shell (post-fatal)

0.4.0 wired the header through the widget classes and crashed on the owner's site
(`sanitize_settings(): Argument #1 ($settings) must be of type array, null given`).
0.5.0 splits *where markup lives* from *who may render it*:

| Function | Calls | Elementor involved? |
|---|---|---|
| `aspire_lab_render_utility()` | `template-parts/parts/utility.php` | no |
| `aspire_lab_render_masthead()` | `template-parts/parts/masthead.php` | no |
| `aspire_lab_render_nav_band()` | `aspire_lab_render_nav()` | no |
| `aspire_lab_render_shell_header()` | the three above | no |
| `aspire_lab_render_section( $slug, $args )` | `template-parts/sections/{slug}.php` | no |
| `Aspire_Lab_Widget_*::render()` | the *same* template parts, with saved control values as `$args` | yes, but only inside the editor/page context |

Rules that follow from this and must not be broken again:

1. `inc/shell.php`, `header.php` and `front-page.php` must never reference an
   `Elementor\` class, instantiate a widget, or call `get_settings_for_display()`.
2. `Aspire_Lab_Widget_Base::get_settings_for_display()` forwards **only arrays**;
   `null`/scalars fall back to the stored settings.
3. `aspire_output()` keeps the `try/catch (\Throwable)` + `finally` guard, so one
   bad widget cannot fatal a document.
4. Markup exists once, in `template-parts/`; widgets are thin adapters.

## 0.6.0 additions

| File | Role |
|---|---|
| `inc/section-page.php` | Never-empty guard: renders a document's blueprint sections with plain template parts when the editor stack returns nothing, plus the slug→blueprint map. |
| `template-parts/sections/panels.php` | Editorial panels (CEO, mission/vision, quality, careers) + record panels, so the About family renders without Elementor. |
| `page.php` | Three-state page template: editor output → plain blueprint sections → authored content. |
| `assets/img/hero-1..3.jpg`, `branch-default.jpg` | Hero slideshow photographs and the last-resort branch image. |
| Widget controls added | `aspire-hero`: **slides** (gallery), **video** (URL). `aspire-masthead`: **phone_label**, **whatsapp_url** (the Help controls were removed). |
| Options added | `aspire_lab_whatsapp`, `aspire_lab_whatsapp_prompt` (Customizer → Aspire Shell). |
| Core options read | `aspire_core_default_branch_image_url` (+ legacy spellings). |
