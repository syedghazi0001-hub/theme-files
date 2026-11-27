# Aspire Theme 0.13.69

Implemented the supplied slider design and interaction in the existing `aspire-theme` line for the homepage Why Choose Aspire section.

- Rebuilt the theme fallback and Elementor blueprint using the reference's three-slide structure, tag/title/copy/note/image layout, bordered image frame, and pagination.
- Added scoped responsive styling modeled on the reference (desktop side-by-side, image-first mobile stack) without global body resets, remote Google Fonts, or external Unsplash dependencies. Existing local Pexels images are used.
- Added compatibility conversion for previously saved legacy Why Choose carousel markup and automatic copy/image replacement for previously saved feature-card markup, so this is not limited to fresh installs.
- Added a single accessible slider controller with dots, keyboard arrows, autoplay, pause-on-hover/focus/hidden-tab, and reduced-motion behavior. No entrance choreography was added.
- Kept images locally hosted and documented Pexels sources/license details in `assets/img/pexels-sources.txt`.
- Bumped theme version to 0.13.69.

Verification: JavaScript syntax, slide image references, selector/content presence, and ZIP integrity. No live WordPress browser render was available, so site rendering is not claimed as visually verified.
