# Aspire Theme 0.14.0 — Minimal, reliable branch map updates

- Preserved Aspire Core branch records and its normal branch/meta-box editing flow.
- Removed the competing theme-created branch details/network data box and conflicting save callback that could clear coordinates or alter status.
- Replaced it with one location-only box: enter a full Google Maps URL OR both latitude and longitude. Invalid/ambiguous input preserves the last saved coordinates and explains the issue.
- Location saves update Aspire Core's canonical `_aspire_maps_link` meta key, coordinates, and map cache; exact coordinates are required for the network map instead of silently substituting a city centroid.
- Improved Google Maps coordinate parsing for pin/share URLs and `@lat,lng` paths.
- Aligned the hero quick-action buttons at the far right of their grid column, with responsive right alignment.
