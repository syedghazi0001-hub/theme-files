# Aspire Lab Theme 0.13.49

- Replaced the disliked TV/motion-graphic process screen with the requested editorial split: all three readable steps on the left and one wide sample-collection photograph on the right. There is no process slideshow or motion-graphic screen.
- Added runtime conversion for already-saved 0.13.47 TV layouts and earlier process carousels, so existing Elementor pages change without rebuilding the page.
- Corrected Why Choose artwork sizing at the actual Elementor inner-grid level: image now fills the full right column using wide, image-matched framing instead of a portrait crop with blank space.
- Expanded stray Search discovery to inspect plain Elementor/div/span wrappers and rerun after dynamic injection, while protecting a real visible header search input.
- Removed dormant TV-screen CSS from the active stylesheet.

Checks: JavaScript syntax, CSS parser, static source/version/image checks and ZIP integrity. PHP lint and local browser rendering remain unavailable; the screenshot is the reference, and installed-site visual confirmation remains outstanding.
