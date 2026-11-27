# Aspire Theme 0.13.64

Based on the user's requested 0.13.63 package, with carousel-focused fixes only.

- Removed a duplicate saved-Elementor carousel root mapping.
- Hardened carousel slide and dot state synchronization, keyboard navigation, ARIA slide labels, and autoplay pause/resume on tab visibility and focus changes.
- Made the first Why Choose image eager-loading so the initial slide's photograph is immediately requested; later slides remain lazy-loaded.
- Replaced the three Why Choose artwork files with Pexels photos and recorded photographer/source/license URLs in `assets/img/pexels-sources.txt`.
- Bumped theme and asset cache version to 0.13.64.

Verification: JavaScript syntax check, image-reference audit, and ZIP integrity check. A WordPress runtime/live page was not available; actual deployed-page rendering is not claimed.
