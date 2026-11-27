# Aspire Theme 0.13.71

Why Choose Aspire image visibility repair after the 0.13.70 screenshot still showed an empty photo frame.

- Added a self-contained fallback bundle for all three local Pexels photos, enqueued only on Home, Why Choose, and About pages. The slide controller now uses embedded image data, so media does not depend on theme URL resolution or server rewrite paths.
- If a saved Elementor slide has a media frame but no `<img>`, the compatibility updater creates it; it also removes colliding generic reference classes and forces image visibility.
- Kept the existing design/content/controls and bumped the same theme line to 0.13.71.

Verification: JS syntax, image fallback map/file checks, CSS syntax, and ZIP integrity. Live rendering is still not available from this workspace.
