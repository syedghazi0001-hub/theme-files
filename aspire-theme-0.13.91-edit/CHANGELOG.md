# Aspire Lab Theme Changelog

## 0.13.97 — 2026-11-15

- Fixed the duplicate Home map fallback: Elementor's `data-aspire-network-map` marker is now recognized, so `page.php` does not append another map at the end.
- Centered, italicized and brightened section headings; retained type-in animation but hid its decorative caret.
- Made all Home hero action-button text white on red for contrast.
- PHP grammar, JS syntax and static regression checks passed; no live browser/WordPress validation.

## 0.13.96 — 2026-11-15

- Added a registered Elementor Free Aspire Branch Map widget; the Home blueprint now renders it after accreditations and before reviews, in place of the old Home collection-centres shelf.
- On upgrade, Home-only migration removes duplicate/legacy branch-card and map blocks, then inserts one editable map. Separate Collection Centres/archive pages and branch records remain unchanged.
- Preserved existing Home Aspire bento/process slides instead of auto-replacing them during the Home migration.
- Kept the white patient-reviews/video section and Elementor-editable social/video link from 0.13.94.
- PHP grammar/static checks and ZIP integrity checks passed; live WordPress/Elementor validation remains outstanding.

## 0.11.0 — 2026-11-15

- Moved the theme's supplied three-image slideshow from the hero into the Why Choose Aspire section, with an Elementor Gallery control.
- Added editable/reorderable catalogue shortcuts: Lab Tests, Health Cards, Radiology and Ultrasound; added dynamic imaging shelves and the “Everything you need, all in one place” intro.
- Added an empty-front-page Elementor recovery migration and plain-template fallback, and loaded theme styles in Elementor preview.
- Added Elementor-editable Hero quick-action repeater and link controls; enabled global Elementor Saved Section rendering for Header/Footer when selected in Aspire Core.
- CEO message/name/role/photo use Aspire Core settings as defaults and remain editable from the Elementor editorial widget; photo can be replaced. Empty photo uses a neutral placeholder, not a fabricated CEO portrait.
- Branch editor cards render the user-added Core custom Branch Details rows.

## 0.11.1 — 2026-11-15

- Refined non-branch product cards: sale/discount price displays on a separate line beneath the regular price; product photography remains uncropped and preserves its source aspect ratio.
- Replaced the Why Choose section's added photo slideshow with a code-drawn animated diagnostic illustration and floating glass information panels; removed the numeric trust/stat cards from that section.
- Enlarged the CEO portrait presentation with a glass-framed, uncropped image treatment.
- Kept Branch cards outside these product image/price styling changes.

## 0.11.2 — 2026-11-15

- Kept the four catalogue shortcut cards, arranged them in one desktop row below the intro text, and removed the separate Radiology/Ultrasound product shelves from Home.
- Added a live branch/city search to the floating Home branch shelf and labeled its directory link “View all branches.”
- Put the CEO message beside the large portrait rather than below it.
- Added CSS/vector-illustrated Why Choose slides for conditional home collection, clear test details, and finding a branch; all descriptions avoid unverified numeric promises.
- Kept non-branch product image aspect ratios uncropped.

## 0.11.3 — 2026-11-15

- Rebuilt Why Choose as an auto-advancing Aspire-branded vector slide show with dynamic fade transitions and separate Elementor-native slide, text, and SVG elements in draggable nested containers.
- Added a conservative Elementor Home migration: preserve the owner’s page tree while replacing only the legacy Why widget and the two duplicate imaging shelves.
- Added Elementor controls for CEO portrait side and width; CEO message remains beside the photo.
- Flattened decorative card/hero 3D transforms to 2D while retaining hover lifts, shadows, and button styling.

## 0.11.4 — 2026-11-15

- Uses the supplied reference's custom SVG illustrations and animation language in Why Choose, adapts them to Aspire, and removes unsupported numeric/certification/location claims from the artwork.
- Keeps the slideshow entirely in Why Choose (not the hero); slide copy and artwork are separate, movable Elementor-native elements/containers.
- Adds CEO image side and width controls.

## 0.11.5 — 2026-11-15

- Corrected Elementor cache-clear namespace escaping in the Home migration; prevents a PHP parse error on theme load.

## 0.11.6 — 2026-11-15

- Kept the three Why Choose messages in one overlapping carousel stage with automatic crossfade and standalone Elementor-native pagination buttons.
- Changed the third benefit to online services/booking, alongside home sampling and branch finder.
- Rebuilt CEO page layout from separate Elementor image, name, role, and message elements so the portrait is a draggable Image widget (or editable placeholder widget).
- Added a conservative surgical migration for an existing edited CEO page, preserving the rest of its Elementor tree.

## 0.11.7 — 2026-11-15

- Reuses the exact same three-slide Why Choose component and SVG artwork on Home and the standalone Why Choose Us page.
- Explicitly overlays all three slides within one stage in both Elementor and plain-template rendering, with fade transitions and pagination.
- Changes the third benefit to online catalogue and booking-request service.
- Surgically migrates an existing edited Why Choose Us page, preserving its title and unrelated content while replacing the former separate trust/copy blocks with the shared slider.

## 0.11.8 — 2026-11-15

- Shares one Why Choose carousel blueprint and exact same SVG assets between Home and Why Choose Us.
- Forces slide containers into one overlay stage in Elementor inner wrappers and in the PHP fallback.
- Mirrors CSS class settings for Elementor container/widget schema compatibility so carousel styles and transitions attach reliably.
- Allows narrowly scoped migration on owner-created Home/CEO/Why pages while preserving unrelated page elements.

## 0.11.9 — 2026-11-15

- Added stable Elementor-generated-ID selectors and JS targeting for the Why carousel, so the slides overlap and cross-fade even when imported container class metadata is ignored.
- Makes Home and Why Choose Us use the same overlay stage and slide order.
- Expands the surgical migration to owner-created Why Choose Us pages and removes the old metrics block on that page while preserving unrelated content.

## 0.11.9 — 2026-11-15

- Added a shared Why Choose Aspire carousel to About and improved larger explanatory benefit artwork and text contrast.
- Replaced Home's “From sample to report” static image area with three editable slides and left-to-right transitions.
- Added targeted migration hooks for existing Elementor content; only exact known legacy IDs/widgets are touched.
- Live saved Elementor structures were not available for rendered verification; see `CHANGELOG-0.11.9.md`.

## 0.12.0 — 2026-11-15

- Hardened About migration: when absent, append the shared carousel to existing About Elementor documents regardless of legacy container IDs; preserve the rest of the page.
- Added three-step Home sample-to-report slides in Elementor and template-rendered Home paths with left-to-right transitions and direct controls.
- Improved all Why Choose slide illustrations and text contrast.

## 0.12.1 — 2026-11-15

- Corrected migration on existing `/about-us/` and `/why-choose-us/` saved Elementor pages, independent of legacy container IDs.
- Set Why carousel text to the left and enlarged generated illustrations on the right.
- Animated the courier bike and staggered branch markers on their corresponding active slides.

## 0.12.2 — 2026-11-15

- Added a front-end fallback to display the shared Why carousel beneath the H1 on old `/why-choose-us/` and `/about-us/` pages when saved Elementor markup lacks it.
- Forced desktop copy-left/art-right layout through Elementor's nested container wrappers; art enlarges on desktop and stacks on mobile.
- Enhanced carousel and process slide stage backgrounds with layered accents and depth.

## 0.12.3 — 2026-11-15

- Fixed the plain-rendered Why carousel desktop layout and fitted its illustration fully inside the stage; mobile remains intentionally stacked.
- Corrected SVG label rendering by removing inherited outline strokes from text.
- Added bespoke three-stage process visuals and screen-demo-like booking, courier/sample, and report animations.

## 0.12.4 — 2026-11-15

- Prevented long slide titles and SVGs from overflowing their columns; balanced responsive typography and media sizing across Home and About/Why slides.
- Enhanced carousel backgrounds with layered Aspire red/green ambient light and a more defined card surface.

## 0.12.5 — 2026-11-15

- Added hard-positioned desktop copy-left/art-right slide regions for Why and process carousels, avoiding Elementor wrapper/grid conflicts and text/art overlap; mobile uses a deliberate stacked layout.

## 0.13.0 — 2026-11-15

- Optimized the Home process and Why carousel card and artwork sizing to avoid clipped/oversized visuals.
- Added an animated two-slide Mission & Vision carousel for the dedicated page and replaced legacy static panels where found, preserving surrounding content.
- Refined backgrounds, SVG motion and responsive copy/art sizing; hero and header unchanged.

## 0.13.1 — 2026-11-15

- Fixed carousel crossfade overlap: slides move horizontally as discrete panels instead of crossfading text/art in place.
- Reduced slide-card and SVG sizes to prevent clipping, including About/Why and sample-to-report.
- Added editable Mission/Vision slides with animated lab/compass SVGs, including legacy-page replacement/fallback.
- Hardened migration duplicate detection for canonical and legacy stable IDs.

## 0.13.2 — 2026-11-15

- Clamped SVG artwork to explicit art viewports with preserved intrinsic aspect ratio, fixing lower-edge clipping in About/Why and Home process cards.

## 0.13.3 — 2026-11-15

- Added a single last-loaded carousel layout stylesheet to eliminate conflicting historical override rules.
- Corrected plain-template and Elementor nested carousel layouts; copy-left/art-right desktop layout, properly fitted art and mobile stack for Home, About/Why, and Mission/Vision.
- Kept the site header and hero unchanged.
