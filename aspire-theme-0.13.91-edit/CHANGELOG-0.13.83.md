# Aspire Theme 0.13.83

- Fixed why the CEO design did not update: Elementor's existing document hash guard was silently protecting the CEO page. The CEO page now explicitly opts into a forced Elementor document replacement on this installer revision, and the normal protection for unrelated pages remains in place.
- Bumped installer revision so the admin-side migration reruns after this theme update.
- CEO page content is the supplied editable HTML widget and its image URL is filled from Aspire Core's CEO image setting.

Validation: code-path and ZIP integrity checks only; no live WordPress validation.
