# Aspire Theme 0.13.96 — Elementor-safe Home normalization

Based on the 0.13.91 UI line with the reviewed 0.13.94 white patient-review section and map-frame changes retained. This release specifically addresses the Home-page duplication/mixed Elementor document reported by the owner.

- Registered a real Elementor Free **Aspire Branch Map** widget with editable heading/anchor controls, map CSS/JS dependencies, and template rendering in Elementor preview and on the front end.
- Added the map widget to the Home Elementor blueprint and moved the single Home map to the former collection-centres shelf position: after accreditations, before reviews.
- Bumped the installer revision. On upgrade, the Home-only surgical normalizer removes duplicate/old branch-card sections and raw/duplicate map embeds, then inserts one current map before the reviews widget. Other Home Elementor content is preserved; the separate Collection Centres page and branch records are not removed.
- Removed automatic Home migration rules that replaced existing `aspire-bento` / `aspire-process` modules with new slides. Existing Aspire white slide and other unrelated Home content are left intact.
- Kept Elementor review widget controls for the social/video link, title, and review auto-scroll from 0.13.94.
- Updated the Aspire Theme Status page to explain exactly what the Home migration changes.

## Verification
- Node syntax checks passed for the branch-map and theme JavaScript.
- PHP grammar parsing passed for the new widget, Elementor registration/blueprints, section renderer, installer, status screen, and templates using `php-parser`.
- Static checks confirmed one Home branch-map blueprint entry, map widget registration + section dispatch, Home map placement before reviews, surgical removal targets, and that unrelated Home slide migration rules are absent.
- ZIP CRC/integrity check passed.

No live WordPress, Elementor editor, or browser validation was performed. Back up the site before install; after the first admin visit, verify the reported theme/installer revision and inspect the Home page in Elementor.
