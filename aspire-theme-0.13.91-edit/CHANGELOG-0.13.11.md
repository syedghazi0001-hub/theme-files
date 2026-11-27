# Aspire Final V8 — priority CSS and scene update

- Inspected the latest uploaded screenshots and traced why V6/V7 visuals were not taking effect: `carousel-layout.css` is enqueued after `responsive.css` and its later `!important` slide rules overrode the new sizes. Final component overrides are now appended to the last-loaded stylesheet and the theme asset version is bumped for cache busting.
- Added one coherent, fixed SVG backdrop scene of a lab scientist handling a sample beside a microscope/analyzer. Only the arm, vial/liquid, analyzer light, and microscope glint animate gently; reduced-motion users get a static scene. This replaces scattered/random motifs.
- Enforced a 0.75–1 CSS-inch Health Packages top spacing after the preceding catalogue section.
- Made all catalogue product shelves stable grids and product images `object-fit: contain`; branch/location card selectors remain excluded.
- Moved five record-category icons beside their headings, including non-empty sections; branch/location section remains excluded.
- Applied large art sizing to Why Choose and process slides in the last-loaded stylesheet, with short transitions and larger, shaded monitor SVG.
