# Verification — Aspire Theme 0.13.91

## Checks passed
- `node --check assets/js/branch-map.js`.
- PHP 8.2 grammar parser on `template-parts/map/branch-map.php`, `template-parts/sections/hero.php`, and `inc/template-tags.php`.
- CSS brace balance and static assertions for: no visible sidebar branch rows; View all points to the Aspire branch archive with Collection Centres page fallback; search/type filtering is based on embedded records and toggles map pins; pin click opens the existing popup; HQ filter/marker; no wheel listener; touch vertical scrolling/pinch remain native; hero action icons/buttons have intended keys, solid red background and unbadged inline icons.
- Lightweight search/filter scenarios passed for All, HQ, city search and combined type+search.
- ZIP integrity check passed.

## Not run
No live WordPress or Elementor runtime and no browser automation were available. Archive URL resolution against the target site, real branch/pin data, actual visual appearance, and full pointer/touch interaction need a quick confirmation on the Local site. The static and source checks do not substitute for that.
