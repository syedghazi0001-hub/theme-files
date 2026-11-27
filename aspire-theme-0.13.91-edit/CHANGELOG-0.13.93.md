# Aspire Theme 0.13.93

A minimal follow-up made directly on the 0.13.91 UI build at the user's request. Existing colors, layout, typography, map interactions, and other sections are retained.

- Removed only the map-stage frame (border, rounded box, shadow, canvas panel background); the colored province map and pins remain unchanged.
- Pins render at their actual projected coordinates, without pixel nudges.
- Corrected the Lala Musa city fallback to a populated-place coordinate (32.70138, 73.95746); it remains a city-level fallback, not an exact Aspire branch entrance.
- Google Maps URL parsing no longer treats `@lat,lng` camera viewport centers as branch positions. Explicit `!3d..!4d..` and coordinate query forms remain supported.

This is based on 0.13.91, not the monochrome 0.13.92 follow-up. No live WordPress/browser validation was performed.
