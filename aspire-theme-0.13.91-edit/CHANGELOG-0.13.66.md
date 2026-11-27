# Aspire Theme 0.13.66

Based on the same `aspire-theme` line (0.13.65), with a narrow Why Choose image/card correction.

- Analyzed the supplied screenshot: the photo sits against the card's top edge instead of vertically centering in the slide, leaving the media visibly clipped/cropped in the wrong position.
- Added a high-specificity layout correction for both saved `.aspire-feature` markup and legacy Why Choose Elementor slides. It reserves a full-height slide row, centers the media frame vertically, resets image offsets, and fills the frame with centered cover cropping. Mobile keeps a bounded 4:3 image frame.
- Bumped theme version to 0.13.66 to refresh cached theme assets.

Verification: checked the source selectors and version strings; ZIP integrity verified. No live browser/WordPress render was available, so this remains an unverified source-level correction.
