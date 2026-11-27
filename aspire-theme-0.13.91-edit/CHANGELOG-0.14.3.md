# Aspire Theme 0.14.3 — City-based new branch visibility

- Restored city-level marker placement when a published, active Core branch has no exact pin coordinates; exact saved coordinates or coordinates parsed from the Core map link still take precedence.
- Added an offline Pakistan populated-place lookup (GeoNames-derived) for more than 1,800 city/alternate-name spellings and province attribution, so newly added cities are not limited to the short hard-coded list.
- City-derived markers are labelled approximate in the popup and accessible name; exact coordinates remain recommended for branch-level precision.
- Branch editor shows an informative note for city fallback or an error for cities not covered by the local lookup.
- Kept the three map categories, Head Office metadata control, compact overview, and live REST map refresh.
