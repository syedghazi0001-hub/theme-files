# Aspire Theme 0.13.70

Fix for the blank photo frame reported after implementing the Why Choose Aspire slider.

- Removed generic classes copied from the reference snippet (`aspire-slide`, `slide-image-box`, `slide-tag`, etc.) from the theme markup. These can collide with snippet/Elementor CSS such as hidden-until-animation opacity rules; the component now relies on namespaced `aspire-feature__*` classes only.
- Explicitly force the Why Choose photo element visible, opaque, and full-frame without relying on entrance animations.
- Hardened saved-page image URL resolution to locate the local theme assets from the loaded theme script or an existing image URL.
- Kept the same three local Pexels images and the existing slider design/behavior; bumped theme version to 0.13.70.

Verification: JavaScript syntax, no generic reference classes in rendered templates/conversion code, local image file checks, CSS parse, and ZIP integrity. Live WordPress render not available.
