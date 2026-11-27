# Aspire Theme 0.14.4 — Live Google review carousel

- Replaced frontend rendering of Aspire Core dummy review records with a live Google Places review carousel; Core review records and admin editing remain untouched.
- Preconfigured the public Place ID supplied for Aspire Lahore Lab & Diagnostic Center Head Office.
- Added a restricted-key settings page at Appearance → Google Reviews.
- Loads review fields client-side with the Maps JavaScript Places library; no review text is cached or stored by the theme.
- Displays the Google logo, author attribution, rating/count, up to five Google reviews, and a link to the full Google listing.
- If Google is not configured or fails, dummy review cards remain hidden and a clear Google link/integration status is shown.
- Installer revision intentionally unchanged to avoid rebuilding Elementor content.
