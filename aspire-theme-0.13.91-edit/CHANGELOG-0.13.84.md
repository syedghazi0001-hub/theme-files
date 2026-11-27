# Aspire Theme 0.13.84

- CEO page only: added a render-time fail-safe that displays the supplied complete CEO reference if the stored Elementor page still contains old content. It resolves the portrait from Aspire Core's `aspire_core_ceo.image_id` each request.
- Kept the reference in an Elementor HTML widget so the content remains editable there; once that widget is stored, the normal Elementor output is used.
- Fixed manual page discovery to use direct page-path lookup and to identify clearly titled legacy CEO pages instead of inspecting only the first page returned.
- Installer revision bumped; no other page's rendering path was changed.

Validation: PHP parse and archive integrity only. No live WordPress rendering was available.
