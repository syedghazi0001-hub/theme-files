# Aspire Google Reviews setup (0.14.4)

The review Place ID is prefilled for the supplied Aspire Head Office listing. Reviews are fetched live from Google in the visitor's browser; this theme does not save or cache review text. Aspire Core review records remain in the dashboard but are not used for this public review widget.

## Create and restrict a Google key

1. Sign in at https://console.cloud.google.com/ and create/select a Google Cloud project.
2. Link a billing account to the project. Google Maps Platform uses pay-as-you-go billing; this is not an unlimited-free service.
3. Open **APIs & Services → Library**. Enable **Maps JavaScript API** and **Places API (New)**.
4. Open **APIs & Services → Credentials → Create credentials → API key**.
5. Open the new key. Under **Application restrictions**, choose **Websites (HTTP referrers)** and add the live domains, for example `https://aldc.com.pk/*` and `https://www.aldc.com.pk/*`. Add `http://aspire.local/*` only for local testing if needed.
6. Under **API restrictions**, choose **Restrict key** and allow only **Maps JavaScript API** and **Places API (New)**. Save.

## Enter the key in WordPress

1. Install and activate the Aspire Theme 0.14.4 ZIP.
2. In WordPress, open **Appearance → Google Reviews**.
3. Confirm the prefilled Place ID is `ChIJpQKV6ikFGTkRGqeSlhZkHtQ`.
4. Paste the restricted API key in **Google Maps Platform API key** and click **Save Google Reviews settings**.
5. Open the public Home page and hard-refresh it. If reviews do not load, verify the key's website restrictions match the exact current domain, both APIs are enabled, and billing is active.

## Limits and display rules

- Places API returns up to five reviews for the selected location; it does not return an account-wide unlimited review archive.
- Review text is requested live, not stored in WordPress. Google logo and available reviewer attribution are displayed.
- The site should publish Terms of Use and a Privacy Policy that account for Google Maps Platform usage. Check Google's current policies and pricing before launch.
