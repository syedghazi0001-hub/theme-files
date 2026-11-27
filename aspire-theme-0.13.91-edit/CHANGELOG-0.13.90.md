# Aspire Theme 0.13.90

- Based on the pre-district 0.13.85 theme plus the requested white-map/dark-red-boundary visual update.
- City labels on pins are hidden by default at every zoom and shown only while the pin is hovered or keyboard-focused. Clicking a pin still opens its branch details popup.
- Added a Head Office filter control, wired to the existing `hq` branch type and count. Existing Head Office marker, legend, admin selector, branch detail popup, list/search, zoom/pan and directions behavior are retained.
- No district layer was added; unrelated theme sections were not changed.

Verification: JavaScript syntax, PHP grammar parse for changed template, CSS cascade/brace assertions, feature wiring assertions for pin click, popup, HQ filter/count and existing HQ type, plus ZIP integrity. A live browser/WordPress dataset was unavailable; visual/runtime behavior is not claimed as live-tested.
