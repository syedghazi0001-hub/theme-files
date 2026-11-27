# Aspire Theme — 0.13.28

- Added a large, bundled-SVG Pakistan administrative map to the Home branch network section, with a raised/extruded visual treatment, animated terrain and always-raised pins.
- Active branches are plotted automatically from coordinates in their Google Maps URL or the editable latitude/longitude fields. Branch pins are red; locations marked STAT Lab are black.
- Added a Branch editor control for marker type and coordinates, with Pakistan-range validation. URL parsing supports common coordinate-bearing Google Maps formats; short links without coordinates need manual coordinates.
- Added live marker totals, map legend, boundary-data attribution and a “View All Branches” directory link. Map display requires no Google Maps API, billing account or user click.
- Added reduced-motion support and responsive map styling; prevented the Home fallback from duplicating a map already present in rendered page content.
- Bundled geoBoundaries Pakistan ADM1 simplified GeoJSON with source/attribution note.
- Verification: JavaScript syntax check passed; GeoJSON parsed successfully (7 features). PHP CLI was not available in the workspace, and no WordPress/browser visual test was performed.
