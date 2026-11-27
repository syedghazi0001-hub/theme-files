# Aspire Theme V36 — 0.13.39

## Homepage redesign
- Repositioned the local Pakistan network map immediately after the hero, impact tiles and ticker strip.
- Reworked the map to a clean, flat 2D Aspire-red treatment: removed map zoom/pan controls, province relief/extrusion, map labels and decorative ambience.
- Aggregated branch records to one compact marker per recognized province, using saved city/province data and local city coordinate fallbacks. Pins drop in on entry; clicking or keyboard-activating one opens a branch details card.
- Added an optional review video URL/title in the Customizer. YouTube and Vimeo links embed; direct video files play inline; other platform URLs open in a secure linked panel. Review cards use the carousel layout beside the video panel.
- Replaced embedded Why Aspire illustration markup with SVG image widgets, allowing owners to replace artwork through Elementor. Increased illustration scale, typography and restrained motion, with reduced-motion support.
- Updated the hero impact card color treatment to Aspire crimson and navy.

## Validation
- JavaScript syntax check passed with `node --check assets/js/theme.js` after map interaction changes.
- PHP CLI is not installed in the workspace, so PHP lint and live WordPress/Elementor browser testing were not performed.
