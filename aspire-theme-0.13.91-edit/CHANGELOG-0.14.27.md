# Aspire Theme 0.14.27 — deterministic page classes and background cleanup

- Adds explicit PHP body classes for Health Cards, Services and Collection Centres (including the `branches` slug) so layout rules do not depend on JavaScript timing.
- Removes the site-wide animated scientist laboratory backdrop and empty-state animated artwork.
- Force-restores the Services Elementor title/photo wrapper that an older broad h1-hiding rule was hiding; labels the banner “Our Services”.
- Applies the integrated title/intro image-hero treatment through explicit PHP body classes; collection-centre search retains a small deliberate gap after the banner.
