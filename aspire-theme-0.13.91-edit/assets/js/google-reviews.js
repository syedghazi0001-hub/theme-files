/* Live Google Places reviews. Reviews are never cached or written to WordPress. */
(function () {
  'use strict';
  var widgets = Array.from(document.querySelectorAll('[data-aspire-google-reviews]'));
  if (!widgets.length) return;
  var googleLoader;
  function loadPlaces(key) {
    if (window.google && window.google.maps && window.google.maps.importLibrary) return Promise.resolve();
    if (googleLoader) return googleLoader;
    googleLoader = new Promise(function (resolve, reject) {
      var script = document.createElement('script');
      script.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(key) + '&v=weekly&libraries=places&loading=async';
      script.async = true;
      script.onload = resolve;
      script.onerror = function () { reject(new Error('Google Maps JavaScript API could not load.')); };
      document.head.appendChild(script);
    });
    return googleLoader;
  }
  function starText(value) { var rounded = Math.round(Number(value) || 0); return '★'.repeat(Math.max(0, Math.min(5, rounded))) + '☆'.repeat(5 - Math.max(0, Math.min(5, rounded))); }
  function makeCard(review, index, count) {
    var article = document.createElement('article'); article.className = 'aspire-google-review-card'; article.setAttribute('aria-label', 'Google review ' + (index + 1) + ' of ' + count);
    var attribution = review.authorAttribution || {};
    var head = document.createElement('div'); head.className = 'aspire-google-review-card__head';
    if (attribution.photoURI) { var photo = document.createElement('img'); photo.className = 'aspire-google-review-card__avatar'; photo.src = attribution.photoURI; photo.alt = ''; photo.loading = 'lazy'; photo.referrerPolicy = 'no-referrer'; head.appendChild(photo); }
    var author = attribution.uri ? document.createElement('a') : document.createElement('span');
    author.className = 'aspire-google-review-card__author'; author.textContent = attribution.displayName || 'Google reviewer';
    if (attribution.uri) { author.href = attribution.uri; author.target = '_blank'; author.rel = 'noopener noreferrer'; }
    head.appendChild(author);
    var when = document.createElement('time'); when.className = 'aspire-google-review-card__time'; when.textContent = review.relativePublishTimeDescription || ''; if (review.publishTime) when.dateTime = review.publishTime;
    head.appendChild(when); article.appendChild(head);
    var stars = document.createElement('p'); stars.className = 'aspire-google-review-card__stars'; stars.textContent = starText(review.rating); stars.setAttribute('aria-label', String(review.rating || 0) + ' out of 5 stars'); article.appendChild(stars);
    var quote = document.createElement('blockquote'); quote.className = 'aspire-google-review-card__text'; quote.textContent = typeof review.text === 'string' ? review.text : (review.text && review.text.text ? review.text.text : ''); article.appendChild(quote);
    return article;
  }
  function setup(widget) {
    var key = widget.dataset.apiKey || '', placeId = widget.dataset.placeId || '', status = widget.querySelector('[data-google-status]'), cards = widget.querySelector('[data-google-cards]'), rail = widget.querySelector('[data-google-rail]'), rating = widget.querySelector('[data-google-rating]'), stars = widget.querySelector('[data-google-stars]'), count = widget.querySelector('[data-google-count]'), controls = widget.querySelector('[data-google-controls]'), slideLabel = widget.querySelector('[data-google-slide]');
    if (!key) { if (status) status.textContent = 'To display live Google reviews, an administrator must add a restricted Maps Platform API key under Appearance → Google Reviews.'; return; }
    if (!placeId) { if (status) status.textContent = 'Google Place ID is not configured.'; return; }
    loadPlaces(key).then(function () { return window.google.maps.importLibrary('places'); }).then(function (lib) {
      var place = new lib.Place({ id: placeId });
      return place.fetchFields({ fields: ['displayName', 'rating', 'userRatingCount', 'reviews', 'googleMapsURI'] });
    }).then(function (place) {
      var reviews = Array.isArray(place.reviews) ? place.reviews.slice(0, 5) : [];
      var mapsUrl = place.googleMapsURI || widget.dataset.googleUrl;
      var allLink = widget.querySelector('[data-google-all]'); if (allLink && mapsUrl) allLink.href = mapsUrl;
      if (rating) rating.textContent = Number(place.rating || 0).toFixed(1);
      if (stars) { stars.textContent = starText(place.rating); stars.setAttribute('aria-label', Number(place.rating || 0).toFixed(1) + ' out of 5'); }
      if (count) count.textContent = (Number(place.userRatingCount || 0).toLocaleString() + ' Google reviews · showing up to ' + reviews.length);
      if (!reviews.length) { if (status) status.textContent = 'Google returned no text reviews for this listing. Use the link to see the full Google profile.'; return; }
      cards.replaceChildren.apply(cards, reviews.map(function (review, i) { return makeCard(review, i, reviews.length); }));
      if (status) status.hidden = true;
      if (rail) rail.classList.add('is-loaded');
      var active = 0;
      function show(index) { active = (index + reviews.length) % reviews.length; cards.style.transform = 'translateX(-' + (active * 100) + '%)'; if (slideLabel) slideLabel.textContent = (active + 1) + ' / ' + reviews.length; }
      if (reviews.length > 1 && controls) { controls.hidden = false; widget.querySelector('[data-google-prev]').addEventListener('click', function () { show(active - 1); }); widget.querySelector('[data-google-next]').addEventListener('click', function () { show(active + 1); }); }
      show(0);
    }).catch(function (error) {
      if (status) status.textContent = 'Google reviews could not load. Check the API key, its website restrictions, billing, and Places access; the Aspire dummy reviews are intentionally not shown.';
      widget.classList.add('has-google-review-error');
      if (window.console && console.warn) console.warn('Aspire Google Reviews:', error);
    });
  }
  widgets.forEach(setup);
})();
