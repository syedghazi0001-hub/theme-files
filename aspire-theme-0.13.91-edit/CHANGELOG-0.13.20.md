# Aspire Final V17 — 0.13.20

- Screenshot audit: JS was cloning cards, but CSS was scoped to a missing `.aspire-home` wrapper, leaving the track as a multi-row grid.
- Rewrote the product-track rules to activate directly on `.aspire-posts__row.is-looping`, the class JS actually adds. It now stays one no-wrap flex line and moves right-to-left with the ticker keyframes.
- Loop-only selector leaves non-looping destination catalogue pages in their static vertical/grid layout.
- JavaScript syntax and ZIP integrity checked; not visually verified in LocalWP.
