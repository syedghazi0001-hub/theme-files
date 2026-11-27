# Aspire Theme 0.14.1 — New branch map publishing fix

- On every branch save, the map handler now reads Aspire Core's saved Maps link and extracts coordinates automatically when the link contains a pin.
- The editor now clearly reports when an exact point is absent; branch/city names alone are never placed at guessed coordinates.
- Added Google Maps URL parsing for `/place/lat,lng` paths alongside query, `@lat,lng`, and `!3d/!4d` forms.
- Map branch REST data is fetched with the WordPress-generated REST URL and refreshed into pins, filters, and the searchable branch list. This repairs stale full-page map markup after a new branch is added.
- Existing cache invalidation remains on branch saves; Core branch fields and status remain authoritative.
