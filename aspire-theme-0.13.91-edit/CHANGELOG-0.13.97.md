# Aspire Theme 0.13.97 — Home map dedupe and heading polish

Based on 0.13.96.

- Fixed the exact duplicate-map cause: `page.php` tested for the legacy `data-aspire-branch-map` attribute, while the Elementor map renders `data-aspire-network-map`. The front-page fallback therefore appended a second map. It now recognizes both attributes and only adds a fallback when no map exists.
- Centered and brightened section headings; applied italic styling and the existing character-writing animation. Hid the decorative typewriter caret so text types without a cursor.
- Set hero action button labels to white and their backgrounds to accessible red for contrast.

Verification: PHP grammar parsing, JavaScript syntax, and static checks for the corrected fallback guard, heading selectors/styles, hidden caret and hero CTA contrast passed. No live WordPress/browser validation was performed.
