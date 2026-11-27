# Aspire Lab Theme 0.13.79

- Fixed Why Choose Aspire slide stacking/height jumps: all slides now occupy one fixed stage, with the same copy/image layers and consistent positions on every change. Centered Why and From sample to report headings, and reduced autoplay intervals to 4.5 seconds.
- Tightened image-led Our Services cards: each tile is intrinsically sized from its uploaded image ratio, shows the complete image, and has only the category-name caption directly below it. Added anti-stretch rules for both rail/carousel tracks.
- Changed the header destination label to “CEO Message”. Rebuilt the supplied CEO Message experience as nested editable Elementor containers/text/button/image widgets, including its tabbed message, strengths cards, milestones, and actions. The portrait uses the image ID from Aspire Core’s `aspire_core_ceo` profile and remains replaceable as an Elementor Image widget.
- Added targeted removal of the old duplicate CEO heading during migration and bumped installer revision.
