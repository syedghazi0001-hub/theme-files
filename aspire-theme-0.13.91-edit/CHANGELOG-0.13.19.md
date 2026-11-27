# Aspire Final V16 — 0.13.19

- Rewrote the homepage catalogue shelf CSS as one coherent ticker-style marquee block rather than stacked overrides.
- Homepage detection now uses the actual `.aspire-home` wrapper as well as WordPress body classes, so carousel initialization is not dependent on a body-class assumption.
- Catalogue rows keep cloned copies, CSS-keyframed horizontal movement and mobile widths; archive/destination pages retain static card grids.
- JavaScript syntax and ZIP integrity checked. Live LocalWP/browser not available for visual verification.
