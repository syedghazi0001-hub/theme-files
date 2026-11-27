# Aspire Theme 0.13.94 — Reviews layout and background refinement

Built on the 0.13.91 visual base (including the minimal map-frame change), not on the rejected monochrome follow-up.

- The What Our Patients Say section now uses a plain white, non-animated background.
- Kept the existing published patient-review records and styled them as clean, white Google-review-style cards in the left column; the existing carousel auto-advance provides the review marquee behavior and pauses on hover/focus.
- The patient-story/video link sits in the right column. YouTube/Vimeo embed where supported; other social-media links open in a separate tab.
- Added Elementor controls for review video/social URL and title, and a toggle to auto-scroll reviews. The same existing data source continues to power review content.
- On narrow screens the review/video columns stack. Reduced-motion preferences are respected by the existing carousel script.
- Updated the homepage blueprint heading to “What Our Patients Say.”

Verification: JavaScript syntax checks, PHP grammar checks for changed files, static assertions for Elementor URL/settings handoff, two-column review/video markup and white/non-animated review section styles passed. No live WordPress/Elementor browser validation was performed.
