# Aspire Lab Theme 0.11.9

## Updated
- Added the shared three-slide Why Choose carousel to the About page blueprint and stable-ID compatibility selectors for existing About layouts.
- Reworked the three Why Choose illustrations to be larger and more explanatory, and improved slide text contrast.
- Replaced the Home “From sample to report” static-image treatment with an editable three-step slide presentation in the Elementor blueprint and the non-Elementor template fallback. Steps advance with a left-to-right transition and have manual dot controls.
- Added a targeted migration attempt for existing Elementor Home/About documents. It only replaces exact known legacy widget/container IDs and preserves unrelated content.

## Migration/verification note
The live saved Elementor JSON was not available in this workspace. The About migration targets the legacy `container-about-trust` ID; if a site's saved page uses a different structure/ID, it will be left untouched, and the About carousel will not appear until the page is rebuilt using the theme's supported installer or the saved document is supplied for a precise migration. PHP CLI and access to a live WordPress/Elementor install were not available for validation.
