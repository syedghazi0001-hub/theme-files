# Aspire Theme 0.13.65

Based on `aspire-theme-0.13.64` as requested.

- Fixed the Why Choose Aspire card photo being shifted up/left and partly out of its image frame. The 0.13.55 CSS enlargement rule forced the image to `left:-20%`, `width:140%`, and `height:auto`; a final, equally specific override now resets the offsets and fills the card with centered `object-fit:cover` cropping on desktop and mobile.
- Kept the existing 0.13.64 carousel interaction/accessibility fixes and Pexels-sourced photos.
- Bumped theme version to 0.13.65.

Verification: inspected the conflicting CSS source rule, checked the replacement overrides and version strings, and verified ZIP integrity. No live WordPress render was available.
