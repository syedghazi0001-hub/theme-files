# Aspire Lab Theme 0.12.0

## Updated
- Added the shared three-slide Why Choose carousel to the About page blueprint and stable-ID compatibility selectors for existing About layouts.
- Reworked the three Why Choose illustrations to be larger and more explanatory, and improved slide text contrast.
- Replaced the Home “From sample to report” static-image treatment with an editable three-step slide presentation in the Elementor blueprint and the non-Elementor template fallback. Steps advance with a left-to-right transition and have manual dot controls.
- Added a targeted migration attempt for existing Elementor Home/About documents. It only replaces exact known legacy widget/container IDs and preserves unrelated content.

## Migration/verification note
The live saved Elementor JSON was not available in this workspace. The About migration now searches for the carousel stable ID and, if absent, appends one shared carousel to the existing document regardless of its original container IDs, preserving the rest of the saved content. PHP CLI and access to a live WordPress/Elementor install were not available for validation.
