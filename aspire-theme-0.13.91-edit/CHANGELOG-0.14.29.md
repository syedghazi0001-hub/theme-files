# Aspire Theme 0.14.29 — missing-page-content recovery

- Keeps the single-widget Elementor Composer wrapped in a valid native Elementor container.
- Adds a direct theme fallback for the Composer so services/cards/packages and their existing dynamic catalogues still render if Elementor does not register/render the custom widget.
- Page template derives the correct page blueprint by slug when legacy pages lack the Aspire document marker, preventing the generic “no content” empty state on these pages.
- Keeps the live catalogue source and product data separate from the editable page presentation.
