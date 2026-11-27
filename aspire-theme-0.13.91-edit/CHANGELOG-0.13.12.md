# Aspire Final V9 — screenshot audit fixes

- Screenshot audit found the new scientist backdrop had been layered above product cards. It now sits behind the site content, so it shows in background/whitespace without washing out card artwork or controls.
- Catalogue rows now bypass the row-loop clone builder as well as the CSS marquee, preventing duplicated cards in later rows.
- Product images use their intrinsic aspect ratio with contain-fit and inset padding; fallback vector icons are larger. Branch/location cards are excluded from these product image changes.
- Previous spacing, heading icon, Why/process scale, monitor illustration, and theme cache-busting updates are retained.
