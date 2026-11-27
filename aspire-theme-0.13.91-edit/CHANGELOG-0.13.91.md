# Aspire Theme 0.13.91

Map UX and homepage action-rail refinement, based on the pre-district 0.13.85 theme with the previously requested map colors and hover-only city labels retained.

- Removed the visible branch-name list from the map sidebar. Added a View all branches link to the existing Collection Centres archive/cards, keeping the map summary, type filters, counts and search field.
- Search and type filters now filter the pins directly and update the visible-result count; they no longer depend on rendering branch rows in the sidebar.
- Mouse wheel over the map no longer hijacks normal page scrolling or zooms the map. Zoom is deliberate via the + / − / reset buttons. Touch vertical scroll/pinch are left to the browser; mouse/pen drag remains for panning.
- Corrected pan clamping to use the target zoom dimensions.
- Homepage quick-action rail buttons are consistently red; icon badges/circles are removed and inline contextual icons are used: report, calendar, sample tube, health card, shield/package, and download.
- Existing popup-on-pin-click, Head Office marker/type/filter, branch archive cards and other page sections retained.

## Verification
- `node --check` for map JS passed.
- PHP grammar parser passed on changed PHP files (map template, hero template, shared icon helper).
- Static feature checks: no visible branch rows in map sidebar; View all archive link; search/type filtering over records and pin visibility; pin click popup; HQ filter, icon key and count; no map wheel interception; touch-scroll rule; CSS balanced braces; inline hero icon styling.
- Pure filter scenarios exercised for all/collection/HQ/search combinations; ZIP integrity passed.

Not performed: live WordPress/Elementor rendering, real branch archive URL resolution, or interactive browser QA. The local screenshot/site data was not available inside the sandbox.
