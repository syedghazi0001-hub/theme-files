# Aspire Theme V39 — 0.13.42

## Preview-driven polish and fixes
- Saturated the map provinces in crimson, fit the map within a bounded canvas, added small province labels, and centered markers on local province/city centroids. Pins can still use saved coordinates from a Maps URL; city lookup and coordinate-region fallback avoid requiring manual latitude/longitude.
- Simplified the pin card to branch name and city.
- Reworked hero buttons and header search states so labels and SVG icons remain visible on hover, focus and click. Removed the redundant floating Search bubble from legacy header output, improved the main search field, and made it search public site content rather than products only.
- Empty searches now show a clean prompt. Public search excludes attachments/private uploads, and searches published product records alongside pages, posts and branch content.
- Added three AI-generated, vector-style Aspire illustrations for sample collection, laboratory testing and reports; they are still replaceable as Elementor image widgets. Updated old saved Why Choose markup at runtime to use the assets.
- Replaced fade/slide typography reveals with a one-time letter-writing reveal on key headings, preserving readable text and respecting reduced-motion settings.
- Added the searchable city dropdown to Branches and retained the horizontal Services category rail with real category thumbnails and All Services link.

## Validation
- JavaScript syntax, CSS brace balance, PNG dimensions/decoding and ZIP integrity were checked.
- PHP CLI and live WordPress/browser testing are not available in this workspace; PHP lint and actual page interaction tests were not performed.
