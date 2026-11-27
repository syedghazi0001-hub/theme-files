/*!
 * Aspire Lab Theme 0.5.0 — theme.js  (no jQuery, no dependency)
 *
 * Responsibilities:
 *  1. Mobile nav: hamburger, slide-down list, Escape closes, focus returns.
 *  2. Nav dropdowns: Enter/Space/ArrowDown opens, Escape closes, focus trapped.
 *  3. Carousels/rails: prev/next, real Pause/Play, no auto-advance when the
 *     visitor prefers reduced motion.
 *  4. Cart counter refresh through WooCommerce's own fragment event.
 *  5. Scroll reveal: sections fade/lift in once, and are visible immediately for
 *     visitors who prefer reduced motion or when IntersectionObserver is missing.
 */
(function () {
	'use strict';

	var reduceMotionQuery = window.matchMedia
		? window.matchMedia('(prefers-reduced-motion: reduce)')
		: { matches: false, addEventListener: function () {} };

	function reduceMotion() {
		return !!(reduceMotionQuery && reduceMotionQuery.matches);
	}

	/* ---------------------------------------------------------------
	 * 1 + 2. Navigation
	 * ------------------------------------------------------------- */
	function initNav() {
		var toggles = document.querySelectorAll('[data-aspire-nav-toggle]');

		Array.prototype.forEach.call(toggles, function (toggle) {
			var nav = toggle.closest('[data-aspire-nav]');
			if (!nav) {
				return;
			}

			var panel = nav.querySelector('[data-aspire-nav-panel]');
			if (!panel) {
				return;
			}

			function setOpen(open) {
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				panel.setAttribute('data-open', open ? 'true' : 'false');
				// CSS keys off this class so the mobile list can be displayed
				// without any inline styles.
				nav.classList.toggle('is-open', open);
			}

			toggle.addEventListener('click', function () {
				setOpen(toggle.getAttribute('aria-expanded') !== 'true');
			});

			nav.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
					setOpen(false);
					toggle.focus();
				}
			});
		});

		/* Dropdowns */
		var subToggles = document.querySelectorAll('[data-aspire-sub-toggle]');

		Array.prototype.forEach.call(subToggles, function (button) {
			var item = button.closest('.aspire-nav__item');
			if (!item) {
				return;
			}

			function close() {
				item.classList.remove('is-open');
				button.setAttribute('aria-expanded', 'false');
			}

			function open() {
				/* One dropdown at a time keeps the band readable. */
				Array.prototype.forEach.call(document.querySelectorAll('.aspire-nav__item.is-open'), function (other) {
					if (other !== item) {
						other.classList.remove('is-open');
						var otherButton = other.querySelector('[data-aspire-sub-toggle]');
						if (otherButton) {
							otherButton.setAttribute('aria-expanded', 'false');
						}
					}
				});
				item.classList.add('is-open');
				button.setAttribute('aria-expanded', 'true');
			}

			button.addEventListener('click', function (event) {
				event.preventDefault();
				if (item.classList.contains('is-open')) {
					close();
				} else {
					open();
				}
			});

			// No visible arrow control: on touch-sized screens the parent label
			// opens its children on first tap; desktop uses hover/focus CSS.
			var parentLink = item.querySelector(':scope > .aspire-nav__link');
			if (parentLink) {
				parentLink.addEventListener('click', function (event) {
					if (window.matchMedia && window.matchMedia('(max-width: 860px)').matches) {
						event.preventDefault();
						item.classList.contains('is-open') ? close() : open();
					}
				});
			}

			button.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
					event.preventDefault();
					open();
					var firstLink = item.querySelector('.aspire-nav__sub a');
					if (firstLink) {
						firstLink.focus();
					}
				}
			});

			item.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && item.classList.contains('is-open')) {
					close();
					button.focus();
				}
			});

			item.addEventListener('focusout', function (event) {
				if (!item.contains(event.relatedTarget)) {
					close();
				}
			});
		});

		/* Close any open dropdown on outside click. */
		document.addEventListener('click', function (event) {
			if (event.target.closest('.aspire-nav__item')) {
				return;
			}
			Array.prototype.forEach.call(document.querySelectorAll('.aspire-nav__item.is-open'), function (item) {
				item.classList.remove('is-open');
				var button = item.querySelector('[data-aspire-sub-toggle]');
				if (button) {
					button.setAttribute('aria-expanded', 'false');
				}
			});
		});
	}

	/* ---------------------------------------------------------------
	 * 3. Carousels
	 * ------------------------------------------------------------- */
	function initCarousels() {
		var carousels = document.querySelectorAll('[data-aspire-carousel]');

		Array.prototype.forEach.call(carousels, function (carousel) {
			var track = carousel.querySelector('[data-aspire-track]');
			if (!track) {
				return;
			}

			var prev = carousel.querySelector('[data-aspire-carousel-prev]');
			var next = carousel.querySelector('[data-aspire-carousel-next]');
			var wantsAutoplay = carousel.getAttribute('data-autoplay') === 'yes' && !reduceMotion();
			var timer = null;
			var playing = false;

			function stepSize() {
				var item = track.querySelector(':scope > *');
				return item ? item.getBoundingClientRect().width + 16 : track.clientWidth * 0.8;
			}

			function step(direction) {
				track.scrollBy({
					left: direction * stepSize(),
					behavior: reduceMotion() ? 'auto' : 'smooth'
				});
			}

			if (prev) {
				prev.addEventListener('click', function () {
					step(-1);
				});
			}

			if (next) {
				next.addEventListener('click', function () {
					step(1);
				});
			}

			function clearTimer() {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			}

			function stop() {
				playing = false;
				clearTimer();
			}

			function start() {
				if (reduceMotion()) {
					stop();
					return;
				}
				playing = true;
				clearTimer();
				timer = window.setInterval(function () {
					var maxScroll = track.scrollWidth - track.clientWidth - 4;
					if (track.scrollLeft >= maxScroll) {
						track.scrollTo({ left: 0, behavior: reduceMotion() ? 'auto' : 'smooth' });
						return;
					}
					step(1);
				}, 5000);
			}

			/* Pause while the visitor hovers or focuses inside the carousel. */
			['mouseenter', 'focusin', 'touchstart'].forEach(function (eventName) {
				carousel.addEventListener(eventName, function () {
					clearTimer();
				}, { passive: true });
			});

			['mouseleave', 'focusout'].forEach(function (eventName) {
				carousel.addEventListener(eventName, function () {
					if (playing && !timer) {
						start();
					}
				});
			});

			/* Respect a preference change without a page reload. */
			if (reduceMotionQuery && typeof reduceMotionQuery.addEventListener === 'function') {
				reduceMotionQuery.addEventListener('change', function () {
					if (reduceMotion()) {
						stop();
					}
				});
			}

			if (wantsAutoplay) {
				start();
			}
		});
	}

	/* ---------------------------------------------------------------
	 * 4. Cart count
	 * ------------------------------------------------------------- */
	function initCart() {
		if (window.jQuery === undefined) {
			return;
		}

		window.jQuery(document.body).on('wc_fragments_refreshed wc_fragments_loaded added_to_cart', function () {
			var link = document.querySelector('.aspire-masthead__cart');
			var counter = document.querySelector('[data-aspire-cart-count]');
			if (!counter) {
				return;
			}

			var cartUrl = link ? link.getAttribute('href') : '';
			if (!cartUrl) {
				return;
			}

			window
				.fetch(cartUrl, { credentials: 'same-origin' })
				.then(function (response) {
					return response.text();
				})
				.then(function (html) {
					var match = html.match(/aspire-masthead__count[^>]*>\s*(\d+)/);
					if (match && match[1]) {
						counter.textContent = match[1];
					}
				})
				.catch(function () {
					/* Silent: the count is cosmetic, never block the cart. */
				});
		});
	}

	/* ---------------------------------------------------------------
	 * 5. Scroll reveal
	 * ------------------------------------------------------------- */

	/**
	 * Count-up for the black stat band.
	 *
	 * The number in the HTML is already the real value, so with JavaScript off —
	 * or with reduced motion on — a visitor simply reads it. When it scrolls into
	 * view the value ticks up from zero. It resets when the card leaves view so
	 * it can replay cleanly when the visitor scrolls back—without invented data.
	 */
	function initCounters() {
		var nodes = document.querySelectorAll('[data-aspire-count]');
		if (!nodes.length) { return; }

		function run(node) {
			var target = parseInt(node.getAttribute('data-aspire-count'), 10) || 0;
			if (target <= 0) { return; }
			if (node._aspireCountFrame) { window.cancelAnimationFrame(node._aspireCountFrame); }
			var start = null;
			var duration = 1250;

			function frame(now) {
				if (start === null) { start = now; }
				var progress = Math.min(1, (now - start) / duration);
				var eased = 1 - Math.pow(1 - progress, 3);
				node.textContent = String(Math.round(target * eased));
				if (progress < 1) {
					node._aspireCountFrame = window.requestAnimationFrame(frame);
				} else {
					node.textContent = String(target);
					node._aspireCountFrame = 0;
				}
			}
			node._aspireCountFrame = window.requestAnimationFrame(frame);
		}

		if (reduceMotion() || !('IntersectionObserver' in window)) {
			return;
		}

		Array.prototype.forEach.call(nodes, function (node) {
			node.textContent = '0';
		});

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					var node = entry.target;
					if (entry.isIntersecting) {
						run(node);
					} else {
						if (node._aspireCountFrame) { window.cancelAnimationFrame(node._aspireCountFrame); node._aspireCountFrame = 0; }
						node.textContent = '0';
					}
				});
			},
			{ threshold: 0.28 }
		);

		Array.prototype.forEach.call(nodes, function (node) { observer.observe(node); });
	}

	/**
	 * Staggered reveal for lists.
	 *
	 * Rows, shelves and record grids fade up one after another instead of all at
	 * once — the cheapest way to make a long page feel choreographed.
	 */
	function initStagger() {
		var groups = document.querySelectorAll(
			'.aspire-posts__row, .aspire-grid, .aspire-trust__list, .aspire-tabs__nav, .aspire-hero__chips'
		);
		if (!groups.length || reduceMotion() || !('IntersectionObserver' in window)) {
			return;
		}

		Array.prototype.forEach.call(groups, function (group) {
			var kids = group.children;
			Array.prototype.forEach.call(kids, function (kid, index) {
				kid.style.transitionDelay = Math.min(index * 55, 330) + 'ms';
				kid.classList.add('aspire-stagger');
			});

			var observer = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						group.classList.toggle('is-in', entry.isIntersecting);
					});
				},
				{ rootMargin: '0px 0px -6% 0px', threshold: 0.05 }
			);
			observer.observe(group);
		});
	}

	/**
	 * Hero parallax.
	 *
	 * The photo drifts a few pixels against the scroll. Tiny on purpose: it reads
	 * as depth, not as an effect. Skipped entirely for reduced-motion visitors.
	 */
	function initHeroParallax() {
		var hero = document.querySelector('[data-aspire-hero]');
		if (!hero || reduceMotion()) { return; }

		var stage = hero.querySelector('.aspire-hero__stage');
		if (!stage) { return; }

		var ticking = false;
		function update() {
			var offset = Math.min(window.scrollY, hero.offsetHeight);
			stage.style.transform = 'translate3d(0,' + (offset * 0.14).toFixed(1) + 'px,0) scale(1.04)';
			ticking = false;
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				window.requestAnimationFrame(update);
				ticking = true;
			}
		}, { passive: true });
	}

	function initReveal() {
		var targets = document.querySelectorAll(
			'.aspire-section, .aspire-hero, .aspire-marquee, .aspire-trust, .aspire-contact, .aspire-panel, .aspire-catalogue-index__intro, .aspire-catalogue-index__card'
		);

		if (!targets.length) {
			return;
		}

		if (reduceMotion() || !('IntersectionObserver' in window)) {
			Array.prototype.forEach.call(targets, function (el) {
				el.classList.add('aspire-reveal', 'is-in');
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					entry.target.classList.toggle('is-in', entry.isIntersecting);
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.06 }
		);

		Array.prototype.forEach.call(targets, function (el) {
			el.classList.add('aspire-reveal');
			observer.observe(el);
		});
	}

	/**
	 * Hero slideshow.
	 *
	 * Photographs cross-fade while the CSS Ken Burns animation runs (zoom in on
	 * even slides, out on odd ones, so the motion never jumps). Autoplay pauses
	 * while the pointer is over the hero, stops entirely for reduced-motion
	 * users, and the dots switch slides manually.
	 */
	/**
	 * Add-to-cart intake sheet.
	 *
	 * Replaces WooCommerce's plain link with one small panel: product, price and
	 * the few things the laboratory must know. The panel is a fixed-size column
	 * that never grows past the viewport (that was the "broken oversized modal"
	 * problem), and it always has its own scrollbar inside.
	 *
	 * Nothing here decides eligibility. The server checks it again and quietly
	 * turns a home visit into a centre visit if Core has not approved the test.
	 */
	function initIntake() {
		var sheet = document.querySelector('[data-aspire-intake]');
		if (!sheet || typeof window.fetch !== 'function') {
			return;
		}

		var panel = sheet.querySelector('.aspire-sheet__panel');
		var form = sheet.querySelector('[data-aspire-intake-form]');
		var done = sheet.querySelector('[data-aspire-intake-done]');
		var doneCopy = sheet.querySelector('[data-aspire-intake-done-copy]');
		var titleEl = sheet.querySelector('[data-aspire-intake-name]');
		var priceEl = sheet.querySelector('[data-aspire-intake-price]');
		var totalEl = sheet.querySelector('[data-aspire-intake-total]');
		var visits = sheet.querySelector('[data-aspire-intake-visits]');
		var addressWrap = sheet.querySelector('[data-aspire-intake-address]');
		var addressInput = sheet.querySelector('[name="address"]');
		var idInput = sheet.querySelector('[data-aspire-intake-id]');
		var errorEl = sheet.querySelector('[data-aspire-intake-error]');
		var submitLabel = sheet.querySelector('[data-aspire-intake-submit-label]');
		var submitBtn = form ? form.querySelector('button[type="submit"]') : null;
		var whatsappLink = sheet.querySelector('[data-aspire-intake-whatsapp]');
		var copy = (window.aspireLabIntake && window.aspireLabIntake.strings) || {};
		var lastFocus = null;

		function setError(message) {
			if (!errorEl) { return; }
			errorEl.textContent = message || '';
			errorEl.hidden = !message;
		}

		function syncAddress() {
			if (!visits || !addressWrap) { return; }
			var home = sheet.querySelector('input[name="visit"]:checked');
			// A centre visit never asks for an address; a home visit always does.
			var needs = home && 'home' === home.value && !visits.hidden;
			addressWrap.hidden = !needs;
			if (addressInput) {
				addressInput.required = !!needs;
			}
		}

		function open(trigger) {
			lastFocus = trigger;
			form.hidden = false;
			done.hidden = true;
			setError('');
			if (submitBtn) { submitBtn.disabled = false; }
			if (submitLabel) { submitLabel.textContent = copy.submit || 'Place booking'; }

			var home = '1' === trigger.getAttribute('data-aspire-home');
			visits.hidden = !home;
			if (!home) {
				var lab = sheet.querySelector('input[name="visit"][value="lab"]');
				if (lab) { lab.checked = true; }
			} else {
				var homeRadio = sheet.querySelector('input[name="visit"][value="home"]');
				if (homeRadio) { homeRadio.checked = true; }
			}

			var name = trigger.getAttribute('data-aspire-name') || '';
			var price = trigger.getAttribute('data-aspire-price') || '';
			titleEl.textContent = name;
			priceEl.textContent = price;
			if (totalEl) { totalEl.textContent = price; }
			idInput.value = trigger.getAttribute('data-aspire-add-to-cart') || '';
			syncAddress();

			sheet.hidden = false;
			document.documentElement.classList.add('aspire-sheet-open');
			window.requestAnimationFrame(function () { sheet.classList.add('is-open'); });
			var first = form.querySelector('input[name="name"]');
			if (first) { window.setTimeout(function () { first.focus(); }, 120); }
		}

		function close() {
			sheet.classList.remove('is-open');
			document.documentElement.classList.remove('aspire-sheet-open');
			window.setTimeout(function () { sheet.hidden = true; }, 200);
			if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
		}

		document.addEventListener('click', function (event) {
			var trigger = event.target.closest('[data-aspire-add-to-cart]');
			if (trigger) {
				event.preventDefault();
				open(trigger);
				return;
			}
			if (event.target.closest('[data-aspire-sheet-close]')) {
				event.preventDefault();
				close();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (sheet.hidden) { return; }

			if ('Escape' === event.key) {
				close();
				return;
			}

			if ('Tab' === event.key && panel) {
				var focusables = panel.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]), textarea, select');
				var list = Array.prototype.filter.call(focusables, function (node) {
					return node.offsetParent !== null;
				});
				if (!list.length) { return; }
				var first = list[0];
				var last = list[list.length - 1];
				if (event.shiftKey && document.activeElement === first) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				}
			}
		});

		sheet.addEventListener('change', function (event) {
			if (event.target && 'visit' === event.target.name) {
				syncAddress();
			}
		});

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			setError('');

			var data = new FormData(form);
			if (!String(data.get('name') || '').trim() || !String(data.get('phone') || '').trim()) {
				setError(copy.required || 'Please fill your name and mobile number.');
				return;
			}
			if (addressInput && addressInput.required && !String(data.get('address') || '').trim()) {
				setError(copy.address || 'Please add the address for the home visit.');
				return;
			}

			data.append('action', 'aspire_place_order');
			data.append('nonce', window.aspireLabIntake.nonce);

			if (submitBtn) { submitBtn.disabled = true; }
			if (submitLabel) { submitLabel.textContent = copy.placing || 'Placing booking…'; }

			window.fetch(window.aspireLabIntake.endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				body: data
			})
				.then(function (response) { return response.json(); })
				.then(function (payload) {
					if (!payload || !payload.success) {
						throw new Error((payload && payload.data && payload.data.message) || copy.failed || 'Failed');
					}

					// Success: show the small confirmation, then hand the patient
					// straight to WhatsApp. No cart page, no checkout page, no button
					// to press — exactly what the owner asked for.
					form.hidden = true;
					done.hidden = false;
					if (doneCopy && payload.data.order) {
						doneCopy.textContent = (copy.placed || 'Booking placed.') +
							' #' + payload.data.order + ' — ' +
							(copy.opening || 'opening WhatsApp now…');
					}
					if (payload.data.whatsapp && whatsappLink) {
						whatsappLink.href = payload.data.whatsapp;
					}
					document.documentElement.dispatchEvent(new CustomEvent('aspire:booking-placed', { detail: payload.data }));

					if (payload.data.whatsapp) {
						window.setTimeout(function () {
							window.location.href = payload.data.whatsapp;
						}, 700);
					}
				})
				.catch(function (error) {
					setError(error && error.message ? error.message : (copy.network || 'Try again'));
					if (submitBtn) { submitBtn.disabled = false; }
					if (submitLabel) { submitLabel.textContent = copy.submit || 'Place booking'; }
				});
		});
	}


	function initCheckoutBooking() {
		var form = document.querySelector('[data-aspire-checkout-booking]');
		if (!form || !window.aspireLabIntake) { return; }
		var error = form.querySelector('[data-aspire-checkout-error]');
		var address = form.querySelector('input[name="address"]');
		var visit = form.querySelectorAll('input[name^="visits["]');
		function sync() {
			var selected = form.querySelector('input[name^="visits["]:checked[value="home"]');
			var legacy = form.querySelector('input[name="visit"]:checked[value="home"]');
			var needs = !!(selected || legacy);
			var wrap = form.querySelector('.aspire-checkout-booking__address');
			if (wrap) { wrap.hidden = !needs; }
			if (address) { address.required = needs; }
		}
		Array.prototype.forEach.call(visit, function (radio) { radio.addEventListener('change', sync); });
		sync();
		form.addEventListener('submit', function (event) {
			event.preventDefault();
			if (error) { error.hidden = true; error.textContent = ''; }
			var button = form.querySelector('button[type="submit"]');
			var data = new FormData(form);
			if ((String(data.get('visit') || '') === 'home' || Array.from(data.entries()).some(function(entry){return /^visits\[/.test(entry[0]) && entry[1] === 'home';})) && !String(data.get('address') || '').trim()) { if(error){error.textContent='Please add your home collection address.';error.hidden=false;} return; }
			data.append('action','aspire_place_order'); data.append('nonce',window.aspireLabIntake.nonce);
			if (button) { button.disabled=true; button.textContent='Saving booking…'; }
			window.fetch(window.aspireLabIntake.endpoint,{method:'POST',credentials:'same-origin',body:data})
				.then(function(r){return r.json();}).then(function(payload){
					if(!payload || !payload.success) throw new Error((payload&&payload.data&&payload.data.message)||'Booking could not be saved.');
					if(payload.data.whatsapp) { window.location.href=payload.data.whatsapp; }
				}).catch(function(e){if(error){error.textContent=e.message;error.hidden=false;} if(button){button.disabled=false;button.textContent='Place booking';}});
		});
	}


	function initMotionSystem() {
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (reduce) { return; }
		var selector = '.aspire-section__head, .aspire-pcard, .aspire-card, .aspire-bento__tile, .aspire-trust__item, .aspire-process__step, .aspire-faq__item, .aspire-impact__card';
		var nodes = document.querySelectorAll(selector);
		if (!nodes.length) { return; }
		document.documentElement.classList.add('aspire-motion-ready');
		if (!('IntersectionObserver' in window)) {
			Array.prototype.forEach.call(nodes, function (node) { node.classList.add('is-in'); });
			return;
		}
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				entry.target.classList.toggle('is-in', entry.isIntersecting);
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });
		Array.prototype.forEach.call(nodes, function (node, index) {
			var siblingIndex = node.parentElement ? Array.prototype.indexOf.call(node.parentElement.children, node) : index;
			node.style.setProperty('--aspire-enter-delay', Math.min(siblingIndex * 55, 275) + 'ms');
			observer.observe(node);
		});
	}

	function initHero() {
		var heroes = document.querySelectorAll('[data-aspire-hero]');

		Array.prototype.forEach.call(heroes, function (hero) {
			var slides = hero.querySelectorAll('[data-aspire-slide]');
			if (slides.length < 2) {
				return;
			}

			var dots = hero.querySelectorAll('[data-aspire-hero-dot]');
			var index = 0;
			var timer = null;
			var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

			Array.prototype.forEach.call(slides, function (slide, i) {
				slide.classList.toggle('is-odd', i % 2 === 1);
			});

			function show(next) {
				index = (next + slides.length) % slides.length;
				Array.prototype.forEach.call(hero.querySelectorAll('[data-aspire-hero-copy]'), function (copy) { copy.hidden = parseInt(copy.getAttribute('data-aspire-hero-copy'), 10) !== index; });
				var fx = ['soft', 'curtain', 'cluster', 'slide'][index % 4];
				Array.prototype.forEach.call(slides, function (slide, i) {
					slide.classList.toggle('is-active', i === index);
					slide.classList.remove('aspire-hero__slide--fx-soft','aspire-hero__slide--fx-curtain','aspire-hero__slide--fx-cluster','aspire-hero__slide--fx-slide');
					if (i === index && !reduce) { slide.classList.add('aspire-hero__slide--fx-' + fx); }
				});
				Array.prototype.forEach.call(dots, function (dot, i) {
					dot.classList.toggle('is-active', i === index);
					dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
				});
			}

			function start() {
				if (reduce || timer) {
					return;
				}
				timer = window.setInterval(function () {
					show(index + 1);
				}, 4800);
			}

			function stop() {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			}

			Array.prototype.forEach.call(dots, function (dot) {
				dot.addEventListener('click', function () {
					show(parseInt(dot.getAttribute('data-aspire-hero-dot'), 10) || 0);
					stop();
					start();
				});
			});

			hero.addEventListener('mouseenter', stop);
			hero.addEventListener('mouseleave', start);
			hero.addEventListener('focusin', stop);
			hero.addEventListener('focusout', start);

			document.addEventListener('visibilitychange', function () {
				if (document.hidden) {
					stop();
				} else {
					start();
				}
			});

			start();
		});
	}

	/**
	 * Horizontal catalogue rows.
	 *
	 * The row is a native scroller, so trackpad, touch and arrow keys already
	 * work; the two buttons just move it by one card and switch themselves off at
	 * either end.
	 */
	function initRows() {
		var rows = document.querySelectorAll('[data-aspire-row]');
		Array.prototype.forEach.call(rows, function (row) {
			var track = row.querySelector('[data-aspire-row-track]');
			if (!track) { return; }
			var originals = Array.prototype.slice.call(track.children);
			if (!originals.length) { return; }
			var reduce = reduceMotion();
			var paused = false;
			var resizeTimer = null;

			function clearCopies() {
				Array.prototype.forEach.call(track.querySelectorAll('[data-aspire-loop-copy]'), function (copy) { copy.remove(); });
			}
			function buildLoop() {
				clearCopies();
				track.classList.remove('is-looping');
				row.classList.remove('is-looping', 'is-static');
				/* Home shelves float; inner catalogue pages stay static and never clone. */
				var isHomePage = document.body.classList.contains('home') || document.body.classList.contains('front-page') || !!document.querySelector('.aspire-home');
				var isHomeCatalogue = !!row.closest('.aspire-catalogue') && isHomePage;
				if (row.closest('.aspire-catalogue') && !isHomePage) {
					row.classList.add('is-static');
					return;
				}
				/* Explicit homepage requirement: catalogue shelves autoplay on mobile too. */
				if (!isHomeCatalogue && (reduce || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches))) {
					reduce = true;
					row.classList.add('is-static');
					return;
				}
				track.classList.add('is-looping');
				var gap = parseFloat(window.getComputedStyle(track).columnGap) || 18;
				var itemWidths = originals.map(function (item) { return item.getBoundingClientRect().width; });
				var pitch = itemWidths.reduce(function (sum, width) { return sum + width; }, 0) + gap * originals.length;
				var viewport = row.getBoundingClientRect().width;
				if (!pitch || !viewport) { return; }
				var copies = Math.max(2, Math.ceil(viewport / pitch) + 1);
				for (var c = 1; c < copies; c += 1) {
					originals.forEach(function (item) {
						var clone = item.cloneNode(true);
						clone.setAttribute('data-aspire-loop-copy', '');
						clone.setAttribute('aria-hidden', 'true');
						Array.prototype.forEach.call(clone.querySelectorAll('a,button,input,select,textarea,[tabindex]'), function (focusable) { focusable.setAttribute('tabindex', '-1'); });
						track.appendChild(clone);
					});
				}
				track.style.setProperty('--aspire-loop-distance', pitch + 'px');
				var loopSeconds = Math.max(24, pitch / 42);
				track.style.setProperty('--aspire-loop-duration', loopSeconds + 's');
				track.classList.add('is-looping');
				row.classList.add('is-looping');
				if (paused) { row.classList.add('is-paused'); }
			}
			function pause() { paused = true; row.classList.add('is-paused'); }
			function resume() { paused = false; row.classList.remove('is-paused'); }
			['mouseenter', 'focusin', 'touchstart'].forEach(function (name) { row.addEventListener(name, pause, { passive: true }); });
			['mouseleave', 'focusout', 'touchend', 'touchcancel'].forEach(function (name) {
				row.addEventListener(name, function (event) {
					if (name === 'focusout' && row.contains(event.relatedTarget)) { return; }
					resume();
				}, { passive: true });
			});
			buildLoop();
			window.addEventListener('load', buildLoop, { once: true });
			window.addEventListener('resize', function () {
				window.clearTimeout(resizeTimer);
				resizeTimer = window.setTimeout(buildLoop, 180);
			});
			document.addEventListener('visibilitychange', function () {
				row.classList.toggle('is-paused', document.hidden || paused);
			});
		});
	}

	/* ---------------------------------------------------------------
	 * 3b. Floating WhatsApp button — drag to reposition, position remembered
	 * ------------------------------------------------------------- */
	function initFab() {
		var fab = document.querySelector('[data-aspire-fab]');
		if (!fab) {
			return;
		}

		var KEY = 'aspireFabPos';
		var MARGIN = 8;
		var dragged = false;
		var startX = 0;
		var startY = 0;
		var originLeft = 0;
		var originTop = 0;
		var active = false;

		function clamp(value, min, max) {
			return Math.min(Math.max(value, min), max);
		}

		function bounds() {
			return {
				maxX: Math.max(MARGIN, window.innerWidth - fab.offsetWidth - MARGIN),
				maxY: Math.max(MARGIN, window.innerHeight - fab.offsetHeight - MARGIN)
			};
		}

		function place(left, top) {
			var box = bounds();
			fab.style.left = clamp(left, MARGIN, box.maxX) + 'px';
			fab.style.top = clamp(top, MARGIN, box.maxY) + 'px';
			fab.style.right = 'auto';
			fab.style.bottom = 'auto';
		}

		function remember() {
			try {
				window.localStorage.setItem(KEY, JSON.stringify({
					x: parseFloat(fab.style.left) / window.innerWidth,
					y: parseFloat(fab.style.top) / window.innerHeight
				}));
			} catch (e) {
				/* storage blocked — the button simply lives bottom-right */
			}
		}

		function restore() {
			var saved = null;
			try {
				saved = JSON.parse(window.localStorage.getItem(KEY) || 'null');
			} catch (e) {
				saved = null;
			}
			if (!saved || typeof saved.x !== 'number' || typeof saved.y !== 'number') {
				return;
			}
			place(saved.x * window.innerWidth, saved.y * window.innerHeight);
		}

		function onDown(event) {
			if (event.type === 'mousedown' && event.button !== 0) {
				return;
			}
			var point = event.touches ? event.touches[0] : event;
			var box = fab.getBoundingClientRect();
			active = true;
			dragged = false;
			startX = point.clientX;
			startY = point.clientY;
			originLeft = box.left;
			originTop = box.top;
		}

		function onMove(event) {
			if (!active) {
				return;
			}
			var point = event.touches ? event.touches[0] : event;
			var dx = point.clientX - startX;
			var dy = point.clientY - startY;

			/* A few pixels of wobble is a tap, not a drag. */
			if (!dragged && Math.abs(dx) + Math.abs(dy) < 6) {
				return;
			}
			if (!dragged) {
				dragged = true;
				fab.classList.add('is-dragging');
			}
			if (event.cancelable) {
				event.preventDefault();
			}
			place(originLeft + dx, originTop + dy);
		}

		function onUp() {
			if (!active) {
				return;
			}
			active = false;
			if (dragged) {
				fab.classList.remove('is-dragging');
				remember();
			}
		}

		fab.addEventListener('mousedown', onDown);
		fab.addEventListener('touchstart', onDown, { passive: true });
		document.addEventListener('mousemove', onMove);
		document.addEventListener('touchmove', onMove, { passive: false });
		document.addEventListener('mouseup', onUp);
		document.addEventListener('touchend', onUp);

		/* Swallow the click that ends a drag so WhatsApp does not open. */
		fab.addEventListener('click', function (event) {
			if (dragged) {
				event.preventDefault();
				event.stopPropagation();
				dragged = false;
			}
		}, true);

		/* Arrow keys nudge it when it has keyboard focus. */
		fab.addEventListener('keydown', function (event) {
			var moves = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] };
			var delta = moves[event.key];
			if (!delta) {
				return;
			}
			event.preventDefault();
			var box = fab.getBoundingClientRect();
			place(box.left + delta[0] * 16, box.top + delta[1] * 16);
			remember();
		});

		window.addEventListener('resize', function () {
			var box = fab.getBoundingClientRect();
			place(box.left, box.top);
		});

		restore();
	}

	/* ---------------------------------------------------------------
	 * 3c. Bento tiles — glow follows the pointer (one style write per move)
	 * ------------------------------------------------------------- */
	function initCatalogueTilt() {
		var cards = document.querySelectorAll('[data-aspire-tilt]');
		var finePointer = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)').matches : false;
		if (!cards.length || reduceMotion() || !finePointer) { return; }

		Array.prototype.forEach.call(cards, function (card, index) {
			card.style.transitionDelay = Math.min(index * 80, 160) + 'ms';
			var frame = 0;
			var point = null;
			card.addEventListener('pointermove', function (event) {
				if (event.pointerType === 'touch' || frame) { point = event; return; }
				point = event;
				frame = window.requestAnimationFrame(function () {
					var rect = card.getBoundingClientRect();
					var px = Math.max(0, Math.min(1, (point.clientX - rect.left) / rect.width));
					var py = Math.max(0, Math.min(1, (point.clientY - rect.top) / rect.height));
					var strength = parseFloat(card.getAttribute('data-aspire-tilt-strength')) || 14;
					card.style.setProperty('--tilt-x', ((px - 0.5) * strength).toFixed(2) + 'deg');
					card.style.setProperty('--tilt-y', ((0.5 - py) * strength).toFixed(2) + 'deg');
					card.style.setProperty('--shine-x', (px * 100).toFixed(1) + '%');
					card.style.setProperty('--shine-y', (py * 100).toFixed(1) + '%');
					frame = 0;
				});
			}, { passive: true });
			function reset() {
				if (frame) { window.cancelAnimationFrame(frame); frame = 0; }
				card.style.setProperty('--tilt-x', '0deg');
				card.style.setProperty('--tilt-y', '0deg');
				card.style.setProperty('--shine-x', '50%');
				card.style.setProperty('--shine-y', '40%');
			}
			card.addEventListener('pointerleave', reset);
			card.addEventListener('blur', reset);
		});
	}

	function initBentoGlow() {
		var tiles = document.querySelectorAll('[data-aspire-glow]');
		if (!tiles.length || reduceMotion()) {
			return;
		}

		Array.prototype.forEach.call(tiles, function (tile) {
			var queued = false;

			tile.addEventListener('pointermove', function (event) {
				if (event.pointerType === 'touch') {
					return;
				}
				var box = tile.getBoundingClientRect();
				var x = event.clientX - box.left;
				var y = event.clientY - box.top;

				if (queued) {
					return;
				}
				queued = true;
				window.requestAnimationFrame(function () {
					tile.style.setProperty('--aspire-mx', x + 'px');
					tile.style.setProperty('--aspire-my', y + 'px');
					queued = false;
				});
			}, { passive: true });
		});
	}

	/* ---------------------------------------------------------------
	 * 3d. Sticky header — hide the thin top bar once the page scrolls
	 * ------------------------------------------------------------- */
	function initStickyHeader() {
		var hdr = document.querySelector('[data-aspire-hdr]');
		if (!hdr || !hdr.classList.contains('aspire-hdr--sticky')) {
			return;
		}
		var last = 0;
		var ticking = false;

		function update() {
			var y = window.pageYOffset || document.documentElement.scrollTop;
			hdr.classList.toggle('aspire-hdr--shrink', y > 80);
			last = y;
			ticking = false;
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		update();
	}

	function init() {
		initHero();
		initRows();
		initIntake();
		initReveal();
		initBentoGlow();
		initCatalogueTilt();
		initCounters();
		initStagger();
		initHeroParallax();
		initNav();
		initMotionSystem();
		initCheckoutBooking();
		initStickyHeader();
		initCarousels();
		initCart();
		initFab();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();

/* Home branch finder filters the floating branch cards without changing the full directory. */
document.addEventListener('input', function (event) {
  const search = event.target.closest('[data-aspire-branch-search]');
  if (!search) return;
  const section = search.closest('.aspire-records--branches');
  if (!section) return;
  const query = search.value.trim().toLocaleLowerCase();
  const cards = section.querySelectorAll('.aspire-card--branch');
  let shown = 0;
  cards.forEach(function (card) {
    const visible = !query || card.textContent.toLocaleLowerCase().includes(query);
    card.hidden = !visible;
    if (visible) shown++;
  });
  const live = section.querySelector('[data-aspire-branch-results]');
  if (live) live.textContent = query ? (shown ? shown + ' branches found' : 'No branches found') : '';
});

/* Migrate old static/TV/process layouts to the matching three-photo step carousel. */
(function () {
  var imageNames=['process-step-online.webp','aspire-why-sample.webp','process-step-report.webp'];
  var imageAlts=['Patient and clinician using an online health consultation','Healthcare professional collecting a sample from a patient at home','Doctor discussing a medical report with a patient'];
  function create(tag,cls,text){var el=document.createElement(tag);if(cls)el.className=cls;if(text)el.textContent=text;return el;}
  function asset(name){var script=Array.prototype.find.call(document.scripts,function(s){return s.src&&/\/assets\/js\/theme\.js(?:\?|$)/.test(s.src);});return script?new URL('../img/'+name,script.src).href:'';}
  function makeCarousel(steps){
    var stage=create('div','aspire-process-slider__stage');
    steps.slice(0,3).forEach(function(step,i){
      var slide=create('article','aspire-process-slider__slide'+(i===0?' is-active':''));
      var copy=create('div','aspire-process-slider__copy');copy.appendChild(create('p','aspire-process-slider__eyebrow','STEP 0'+(i+1)));copy.appendChild(create('h3','',step.title));copy.appendChild(create('p','',step.copy));
      var art=create('figure','aspire-process-slider__art');var img=document.createElement('img');img.src=asset(imageNames[i]||imageNames[1]);img.alt=imageAlts[i]||imageAlts[1];img.loading='lazy';img.decoding='async';art.appendChild(img);
      slide.append(copy,art);stage.appendChild(slide);
    });
    var dots=create('div','aspire-process-slider__dots');dots.setAttribute('role','tablist');dots.setAttribute('aria-label','Process steps');
    steps.slice(0,3).forEach(function(step,i){var dot=document.createElement('button');dot.type='button';dot.className=i===0?'is-active':'';dot.setAttribute('aria-label','Show step '+(i+1));dot.setAttribute('aria-selected',i===0?'true':'false');dots.appendChild(dot);});
    stage.appendChild(dots);return stage;
  }
  function readSteps(section){
    var split=Array.from(section.querySelectorAll('.aspire-process-split__steps li')).map(function(li){var h=li.querySelector('h3'),p=li.querySelector('p');return{title:h?h.textContent.trim():'',copy:p?p.textContent.trim():''};});
    if(split.length)return split;
    return Array.from(section.querySelectorAll('.aspire-process-slider__slide,.aspire-process-tv__step')).map(function(slide){var h=slide.querySelector('h3,h2'),p=slide.querySelector('.aspire-process-slider__copy p:not(.aspire-process-slider__eyebrow),.aspire-process-tv__step p');if(!p)p=slide.querySelector('p');return{title:h?h.textContent.trim():'',copy:p?p.textContent.trim():''};}).filter(function(x){return x.title||x.copy;});
  }
  function upgrade(){
    if(document.body.classList.contains('elementor-editor-active'))return;
    document.querySelectorAll('.aspire-process-split-section,.aspire-process-tv-section,.aspire-process-slider:not(.aspire-mission-slider)').forEach(function(section){
      if(section.dataset.aspirePhotoSteps)return;
      if(section.classList.contains('aspire-process-slider')&&section.querySelector('.aspire-process-slider__slide img')&&section.querySelector('.aspire-process-slider__dots'))return;
      var steps=readSteps(section);if(!steps.length)return;
      var heading=section.querySelector('.aspire-process-split__copy h2,.aspire-process-tv-section__intro h2,.aspire-process-slider__intro h2');
      var intro=section.querySelector('.aspire-process-slider__intro,.aspire-process-tv-section__intro');
      if(!intro){intro=create('header','aspire-process-slider__intro');intro.appendChild(create('p','aspire-section__eyebrow','HOW IT WORKS'));intro.appendChild(create('h2','',heading?heading.textContent.trim():'From sample to report'));intro.appendChild(create('p','','A clear path through each step of the service.'));section.prepend(intro);}else{intro.classList.remove('aspire-process-tv-section__intro');intro.classList.add('aspire-process-slider__intro');}
      var oldStage=section.querySelector('.aspire-process-slider__stage,.aspire-process-tv-stage,.aspire-process-split-stage');
      if(!oldStage)return;
      var container=create('div','aspire-process-slider__container');container.appendChild(makeCarousel(steps));oldStage.replaceWith(container);
      section.classList.remove('aspire-process-split-section','aspire-process-tv-section');section.classList.add('aspire-process-slider');
      section.querySelectorAll('.aspire-process-split__copy,.aspire-process-tv-section__intro').forEach(function(n){if(n!==intro)n.remove();});
      var action=section.querySelector('.elementor-widget-button,.aspire-process-split-section__action');if(action&&action.parentElement)action.parentElement.classList.add('aspire-process-slider__action');
      section.dataset.aspirePhotoSteps='yes';
    });
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',upgrade);else upgrade();
})();

/* Why Choose carousel: stable Elementor element IDs as fallback if the editor strips custom classes. */
(function () {
  var instances = [
    { root: 'c1d1daf', slides: ['c503fbb','ba3b4fb','2289d2a'], dots: 'ac04317' },
    { root: 'bca77df', slides: ['182d2e6','7e2cdcf','8103ba8'], dots: '18b9665' },
    { root: '6d9a677', slides: ['4733123','64d6c48','6fd9ed8'], dots: '2b6497a' },
    { root: '16bd511', slides: ['16176d6','8ed2148','302e46b'], dots: '165a548' },
    { root: '32d41c2', slides: ['b210eaf','dda7a4c','519ec0e'], dots: '0d1060c' },
    { root: '940cafd', slides: ['bddfab3','18ec28e','2a29591'], dots: '046b5d4' },
    { root: '62d8572', slides: ['40cc6a8','953d594','6c858f9'], dots: 'e13fccf', direction: 'ltr' },
    { root: '84d6f5f', slides: ['133014f','587931d','8e2ac5f'], dots: '0d4eac9', direction: 'ltr' }
  ];
  function convertLegacyWhyMarkup() {
    document.querySelectorAll('.aspire-why-slider').forEach(function (section) {
      if (section.querySelector('.aspire-feature')) return;
      var oldStage = section.querySelector('.aspire-why-slider__stage');
      if (!oldStage) return;
      var oldSlides = Array.from(oldStage.querySelectorAll('.aspire-why-slider__slide')).slice(0, 3);
      if (oldSlides.length < 3) return;
      var card = document.createElement('section');
      card.className = 'aspire-feature';
      card.dataset.autoplay = '5000';
      card.tabIndex = 0;
      card.setAttribute('aria-roledescription', 'carousel');
      card.setAttribute('aria-label', 'Feature highlights');
      var stage = document.createElement('div');
      stage.className = 'aspire-feature__stage';
      oldSlides.forEach(function (oldSlide, index) {
        var article = document.createElement('article');
        article.className = 'aspire-feature__slide' + (index === 0 ? ' is-active' : '');
        article.setAttribute('aria-roledescription', 'slide');
        article.setAttribute('aria-label', (index + 1) + ' of 3');
        var oldCopy = oldSlide.querySelector('.aspire-why-slider__copy');
        var paras = oldCopy ? Array.from(oldCopy.querySelectorAll('p')) : [];
        var eyebrow = oldSlide.querySelector('.aspire-why-slider__eyebrow');
        var title = oldCopy && oldCopy.querySelector('h2,h3');
        var descriptions = paras.filter(function (p) { return p !== eyebrow && !p.classList.contains('aspire-why-slider__note'); });
        var copy = document.createElement('div'); copy.className = 'aspire-feature__copy';
        var label = document.createElement('span'); label.className = 'aspire-feature__eyebrow'; label.textContent = eyebrow ? eyebrow.textContent.trim() : 'ASPIRE SERVICES';
        var heading = document.createElement('h3'); heading.className = 'aspire-feature__title'; heading.textContent = title ? title.textContent.trim() : '';
        var desc = document.createElement('p'); desc.className = 'aspire-feature__desc'; desc.textContent = descriptions[0] ? descriptions[0].textContent.trim() : '';
        var note = document.createElement('p'); note.className = 'aspire-feature__note'; note.textContent = (oldCopy && oldCopy.querySelector('.aspire-why-slider__note') || descriptions[1] || {}).textContent || '';
        copy.append(label, heading, desc, note);
        var media = document.createElement('figure'); media.className = 'aspire-feature__media';
        var oldImage = oldSlide.querySelector('.aspire-why-slider__art img');
        if (oldImage) { var image = oldImage.cloneNode(false); image.removeAttribute('style'); image.loading = index === 0 ? 'eager' : 'lazy'; media.appendChild(image); }
        article.append(copy, media); stage.appendChild(article);
      });
      var nav = document.createElement('nav'); nav.className = 'aspire-feature__dots'; nav.setAttribute('aria-label', 'Choose slide');
      card.append(stage, nav); oldStage.replaceWith(card);
      section.classList.remove('aspire-why-slider'); section.classList.add('aspire-why-feature');
    });
  }
  function initWhySlides() {
    convertLegacyWhyMarkup();
    var roots = Array.from(document.querySelectorAll('.aspire-why-slider, .aspire-process-slider'));
    instances.forEach(function (item) {
      var stable = document.querySelector('.elementor-element-' + item.root);
      if (stable && roots.indexOf(stable) < 0) roots.push(stable);
    });
    roots.forEach(function (section) {
      if (section.dataset.whyReady) return;
      var instance = instances.find(function (item) { return section.classList.contains('elementor-element-' + item.root); });
      var processSlider = !!(instance && instance.direction === 'ltr') || section.classList.contains('aspire-process-slider');
      var slideSelector = processSlider ? '.aspire-process-slider__slide' : '.aspire-why-slider__slide';
      var dotSelector = processSlider ? '.aspire-process-dot, .aspire-process-slider__dots > button' : '.aspire-why-dot, .aspire-why-slider__dots > button';
      var slides = Array.from(section.querySelectorAll(slideSelector));
      var dots = Array.from(section.querySelectorAll(dotSelector));
      if ((!slides.length || !dots.length) && instance) {
        slides = instance.slides.map(function (id) { return section.querySelector('.elementor-element-' + id); }).filter(Boolean);
        var dotWrap = section.querySelector('.elementor-element-' + instance.dots);
        dots = dotWrap ? Array.from(dotWrap.querySelectorAll(processSlider ? '.aspire-process-dot, .elementor-widget-button' : '.aspire-why-dot, .elementor-widget-button')) : [];
      }
      if (slides.length < 2) return;
      section.dataset.whyReady = 'yes';
      section.setAttribute('aria-roledescription', 'carousel');
      slides.forEach(function (slide, index) {
        slide.setAttribute('role', 'group');
        slide.setAttribute('aria-roledescription', 'slide');
        slide.setAttribute('aria-label', (index + 1) + ' of ' + slides.length);
        if (!slide.id) slide.id = 'aspire-why-slide-' + Math.random().toString(36).slice(2, 10);
      });
      var active = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
      var timer = null;
      var typeTimer = null;
      function typeProcessHeading(slide) {
        if (!processSlider || document.body.classList.contains('elementor-editor-active')) return;
        window.clearTimeout(typeTimer);
        var heading = slide.querySelector('.aspire-process-slider__copy h3');
        if (!heading) return;
        if (!heading.dataset.aspireFullText) heading.dataset.aspireFullText = heading.textContent.trim();
        var chars = Array.from(heading.dataset.aspireFullText);
        heading.setAttribute('aria-label', heading.dataset.aspireFullText);
        heading.textContent = '';
        var textNode = document.createTextNode('');
        var cursor = document.createElement('span');
        cursor.className = 'aspire-process-cursor';
        cursor.setAttribute('aria-hidden', 'true');
        heading.append(textNode, cursor);
        var position = 0;
        function typeNext() {
          if (position < chars.length) {
            textNode.appendData(chars[position++]);
            typeTimer = window.setTimeout(typeNext, 34);
          }
        }
        typeNext();
      }
      function show(index) {
        var previous = active;
        active = (index + slides.length) % slides.length;
        slides.forEach(function (slide) { slide.classList.remove('is-exit-right'); });
        if (previous !== active && slides[previous]) {
          slides[previous].classList.add('is-exit-right');
          window.setTimeout(function () { slides[previous].classList.remove('is-exit-right'); }, 850);
        }
        slides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === active); slide.setAttribute('aria-hidden', i === active ? 'false' : 'true'); });
        dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === active); dot.setAttribute('aria-selected', i === active ? 'true' : 'false'); dot.tabIndex = i === active ? 0 : -1; });
        typeProcessHeading(slides[active]);
      }
      if (dots.length) { var dotList = dots[0].closest('[role=tablist]'); if (dotList) dotList.setAttribute('role', 'tablist'); }
      dots.forEach(function (dot, index) {
        dot.setAttribute('role', 'tab');
        if (slides[index]) dot.setAttribute('aria-controls', slides[index].id);
        dot.tabIndex = index === active ? 0 : -1;
        dot.addEventListener('click', function (event) { event.preventDefault(); show(index); restart(); });
        dot.addEventListener('keydown', function (event) {
          if (event.key === 'ArrowRight' || event.key === 'ArrowDown') { event.preventDefault(); show(index + 1); if (dots[(index + 1) % dots.length]) dots[(index + 1) % dots.length].focus(); restart(); }
          else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') { event.preventDefault(); show(index - 1); if (dots[(index - 1 + dots.length) % dots.length]) dots[(index - 1 + dots.length) % dots.length].focus(); restart(); }
        });
      });
      function stop() { if (timer) window.clearInterval(timer); timer = null; if (processSlider) section.classList.add('aspire-process-paused'); }
      function start() { if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || document.body.classList.contains('elementor-editor-active') || document.hidden) return; stop(); if (processSlider) section.classList.remove('aspire-process-paused'); timer = window.setInterval(function () { show(active + 1); }, processSlider ? 4500 : 6200); }
      function restart() { stop(); start(); }
      section.addEventListener('mouseenter', stop); section.addEventListener('mouseleave', start);
      section.addEventListener('focusin', stop); section.addEventListener('focusout', function (event) { if (!section.contains(event.relatedTarget)) start(); });
      document.addEventListener('visibilitychange', function () { if (document.hidden) stop(); else start(); });
      section.addEventListener('keydown', function (event) { if (event.key === 'ArrowRight') { event.preventDefault(); show(active + 1); restart(); } else if (event.key === 'ArrowLeft') { event.preventDefault(); show(active - 1); restart(); } });
      show(active); start();
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initWhySlides); else initWhySlides();
})();

/* Small, meaningful vector art beside every non-branch record section heading. */
(function () {
  var artByType = {
    certificates: '<svg viewBox="0 0 150 120"><circle cx="75" cy="52" r="42" fill="#e8f5ed"/><path d="M75 16 86 37l23 3-17 16 4 23-21-11-21 11 4-23-17-16 23-3z" fill="#fff" stroke="#1c8f54" stroke-width="6" stroke-linejoin="round"/><path d="m52 86-6 25 29-12 29 12-6-25" fill="#c51f2b" stroke="#25343a" stroke-width="5" stroke-linejoin="round"/><circle cx="75" cy="52" r="8" fill="#c51f2b"/></svg>',
    staff: '<svg viewBox="0 0 150 120"><circle cx="76" cy="42" r="24" fill="#f0bd99" stroke="#25343a" stroke-width="5"/><path d="M51 42c-1-29 47-41 51 0-15-2-23-10-28-19-6 12-13 18-23 19Z" fill="#25343a"/><path d="M27 111c3-31 20-49 49-49s45 18 48 49" fill="#fff" stroke="#25343a" stroke-width="6" stroke-linejoin="round"/><path d="m62 68 14 17 14-17m-14 17v18" stroke="#168f53" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><path d="M76 99c0 12 17 12 17 0" stroke="#c51f2b" stroke-width="5" stroke-linecap="round"/></svg>',
    instruments: '<svg viewBox="0 0 150 120"><path d="m45 20 24 24m-31-16 14-14 28 28-14 14z" stroke="#25343a" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><path d="m65 48 22 20m-7-27-19 21m3 9 23 8m-43 9a31 31 0 0 0 61 0H44Zm-10 33h86" fill="#e7f4ec" stroke="#168f53" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="98" cy="37" r="7" fill="#c51f2b"/></svg>',
    clients: '<svg viewBox="0 0 150 120"><circle cx="49" cy="39" r="20" fill="#f0bd99" stroke="#25343a" stroke-width="5"/><circle cx="101" cy="39" r="20" fill="#edb892" stroke="#25343a" stroke-width="5"/><path d="M15 105c2-28 14-44 34-44s31 16 33 44m19 0c2-28 13-44 33-44s32 16 34 44" fill="#e7f4ec" stroke="#168f53" stroke-width="6" stroke-linecap="round"/><path d="m56 83 18 12 20-12" stroke="#c51f2b" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    reviews: '<svg viewBox="0 0 150 120"><path d="M20 22h110v67H76l-26 19V89H20z" fill="#fff" stroke="#25343a" stroke-width="6" stroke-linejoin="round"/><path d="m49 44 6 12 13 2-10 9 2 13-11-6-12 6 3-13-10-9 13-2zm45 0 6 12 13 2-10 9 2 13-11-6-12 6 3-13-10-9 13-2z" fill="#c51f2b" stroke="#c51f2b" stroke-width="2" stroke-linejoin="round"/></svg>'
  };
  function addEmptySectionArt() {
    document.querySelectorAll('.aspire-records').forEach(function (section) {
      var type = ['certificates','staff','instruments','clients','reviews'].find(function (name) { return section.classList.contains('aspire-records--' + name); });
      var heading = section.querySelector('.aspire-section__heading');
      var title = heading && heading.querySelector('.aspire-section__title');
      if (!type || !heading || !title || heading.querySelector('.aspire-section__title-row')) return;
      var art = document.createElement('span');
      art.className = 'aspire-empty__art aspire-empty__art--' + type;
      art.setAttribute('aria-hidden', 'true');
      art.innerHTML = artByType[type];
      var titleRow = document.createElement('div');
      titleRow.className = 'aspire-section__title-row';
      title.parentNode.insertBefore(titleRow, title);
      titleRow.appendChild(art);
      titleRow.appendChild(title);
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', addEmptySectionArt);
  else addEmptySectionArt();
})();

/* The lab backdrop rests while the homepage hero is on screen; it returns below it. */
(function () {
  function initHeroBackdropVisibility() {
    var hero = document.querySelector('.aspire-home .aspire-hero, body.home .aspire-hero, body.front-page .aspire-hero');
    if (!hero || !('IntersectionObserver' in window)) return;
    var observer = new IntersectionObserver(function (entries) {
      document.body.classList.toggle('aspire-hero-visible', entries.some(function (entry) { return entry.isIntersecting; }));
    }, { threshold: 0.04 });
    observer.observe(hero);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initHeroBackdropVisibility);
  else initHeroBackdropVisibility();
})();

/* Typography-led entrance reveals; images and vector artwork stay completely still. */
(function () {
  function initTypographyReveals() {
    var selector = '.aspire-section__head h2,.aspire-section__head p,.aspire-pak-map__head h2,.aspire-pak-map__head>div>p,.aspire-why-slider__intro h2,.aspire-why-slider__intro>p,.aspire-why-slider__copy h2,.aspire-why-slider__copy p,.aspire-impact__story h2,.aspire-impact__lead,.aspire-impact__card .aspire-impact__number,.aspire-impact__card .aspire-impact__label,.aspire-card--department .aspire-card__title,.aspire-records .aspire-section__head h2,.aspire-records .aspire-section__head p,.aspire-contact h2';
    var nodes = document.querySelectorAll(selector);
    if (!nodes.length) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        entry.target.classList.toggle('aspire-type-in', entry.isIntersecting);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -28px 0px' });
    Array.prototype.forEach.call(nodes, function (node, index) {
      node.classList.add('aspire-type-reveal');
      node.style.setProperty('--aspire-type-delay', (Math.min(index % 5, 4) * 65) + 'ms');
      observer.observe(node);
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTypographyReveals);
  else initTypographyReveals();
})();

/* Apply the new WooCommerce-category Services rail even on an already-saved Elementor Home document. */
(function () {
  function swapLegacyHomeTestsForServices() {
    var source = document.querySelector('.aspire-home-services-source > .aspire-rail');
    var legacy = document.querySelector('.aspire-catalogue--tests');
    if (!source || !legacy || document.body.classList.contains('elementor-editor-active')) return;
    var wrapper = source.parentElement;
    var block = legacy.closest('.elementor-widget') || legacy;
    block.replaceWith(source);
    if (wrapper) wrapper.remove();
    var carousel = source.querySelector('[data-aspire-carousel]');
    if (carousel && !carousel.__aspireRuntimeRail) {
      carousel.__aspireRuntimeRail = true;
      var track = carousel.querySelector('.aspire-rail__track');
      var prev = carousel.querySelector('[data-aspire-carousel-prev]');
      var next = carousel.querySelector('[data-aspire-carousel-next]');
      function scrollRail(direction) {
        if (track) track.scrollBy({ left: direction * Math.max(240, track.clientWidth * .75), behavior: 'smooth' });
      }
      if (prev) prev.addEventListener('click', function () { scrollRail(-1); });
      if (next) next.addEventListener('click', function () { scrollRail(1); });
    }
    source.classList.add('is-home-services-rail');
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', swapLegacyHomeTestsForServices);
  else swapLegacyHomeTestsForServices();
})();

/* Convert older saved inline-illustration widgets to the replaceable static SVG image assets on the public view. */
(function () {
  function initAspireWhyImages() {
    var groups = document.querySelectorAll('.aspire-why-slider');
    if (!groups.length || document.body.classList.contains('elementor-editor-active')) return;
    var scriptUrl = '';
    Array.prototype.some.call(document.scripts, function (script) {
      if (script.src && /\/assets\/js\/theme\.js(?:\?|$)/.test(script.src)) { scriptUrl = script.src; return true; }
      return false;
    });
    if (!scriptUrl) return;
    Array.prototype.forEach.call(groups, function (group) {
      Array.prototype.forEach.call(group.querySelectorAll('.aspire-why-slider__slide'), function (slide, index) {
        var art = slide.querySelector('.aspire-why-slider__art');
        if (!art) { art = document.createElement('div'); art.className = 'aspire-why-slider__art'; slide.appendChild(art); }
        var title = slide.querySelector('.aspire-why-slider__copy h2');
        var image = art.querySelector('img.aspire-why-vector-image') || art.querySelector('img');
        if (!image) { image = document.createElement('img'); art.replaceChildren(image); }
        image.className = 'aspire-why-vector-image';
        image.src = new URL('../img/aspire-why-' + ['sample', 'lab', 'report'][index] + '.webp', scriptUrl).href;
        image.alt = title ? title.textContent.trim() : 'Aspire diagnostic service photograph';
        image.loading = 'lazy';
        image.decoding = 'async';
      });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAspireWhyImages);
  else initAspireWhyImages();
})();

/* Remove stray top-right Search widgets (including generic Elementor wrappers), but keep the full header search field. */
(function () {
  function hideOrphanSearchBubble() {
    var candidates=document.querySelectorAll('button,a,[role="button"],form,div,span');
    Array.prototype.forEach.call(candidates,function(node){
      if(node.closest('#wpadminbar,.aspire-catsearch,.aspire-branch-search'))return;
      if((node.textContent||'').replace(/\s+/g,' ').trim().toLowerCase()!=='search')return;
      var rect=node.getBoundingClientRect();
      var near=rect.top<190&&window.innerWidth-rect.right<180&&rect.width>62&&rect.height>38;
      if(!near)return;
      var form=node.closest('.aspire-hdr__search,.aspire-search');
      if(form){var input=form.querySelector('input[type=search]'),ir=input?input.getBoundingClientRect():{width:0};if(input&&ir.width>80&&form.getBoundingClientRect().width>220)return;}
      var widget=node.closest('.elementor-widget-button')||node.closest('.elementor-element')||node;
      widget.style.setProperty('display','none','important');widget.setAttribute('aria-hidden','true');
      var panel=widget.parentElement;
      if(panel&&panel!==document.body){var pr=panel.getBoundingClientRect(),cl=String(panel.className||'');if(pr.top<190&&window.innerWidth-pr.right<220&&pr.width<380&&pr.height<240&&/elementor|search|float|widget/i.test(cl)){panel.style.setProperty('display','none','important');panel.setAttribute('aria-hidden','true');}}
    });
  }
  var queued=false;
  function schedule(){if(queued)return;queued=true;window.requestAnimationFrame(function(){queued=false;hideOrphanSearchBubble();});}
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',schedule);else schedule();
  if('MutationObserver'in window)new MutationObserver(schedule).observe(document.body,{childList:true,subtree:true});
  [250,800,1800,3500].forEach(function(d){window.setTimeout(schedule,d);});
  window.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule,{passive:true});
})();

/* Staggered writing animation for headings (glyphs draw in; no fade-out/fade-up text behavior). */
(function () {
  function initWrittenHeadings() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var selector = '.aspire-hero h1,.aspire-section__head h2,.aspire-pak-map__head h2,.aspire-map__header h2,.aspire-why-slider__intro h2,.aspire-why-slider__copy h2,.aspire-impact__story h2,.aspire-section__title,.aspire-page__title,.aspire-archive__title';
    var headings = document.querySelectorAll(selector);
    if (!headings.length) return;
    Array.prototype.forEach.call(headings, function (heading) {
      if (heading.dataset.aspireWritten) return;
      heading.dataset.aspireWritten = '1';
      var label = heading.textContent.replace(/\s+/g, ' ').trim();
      heading.setAttribute('aria-label', label);
      var walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
      var textNodes = [];
      while (walker.nextNode()) if (walker.currentNode.nodeValue.trim()) textNodes.push(walker.currentNode);
      var offset = 0;
      textNodes.forEach(function (textNode) {
        var fragment = document.createDocumentFragment();
        var tokens = textNode.nodeValue.match(/\s+|\S+/g) || [];
        tokens.forEach(function (token) {
          if (/^\s+$/.test(token)) { fragment.appendChild(document.createTextNode(' ')); return; }
          var word = document.createElement('span');
          word.className = 'aspire-write-word';
          Array.from(token).forEach(function (character) {
            var glyph = document.createElement('span');
            glyph.className = 'aspire-write-char';
            glyph.setAttribute('aria-hidden', 'true');
            glyph.style.setProperty('--aspire-letter-index', Math.min(offset++, 40));
            glyph.textContent = character;
            word.appendChild(glyph);
          });
          fragment.appendChild(word);
        });
        textNode.parentNode.replaceChild(fragment, textNode);
      });
      heading.classList.add('aspire-written-heading');
    });
    if (!('IntersectionObserver' in window)) {
      headings.forEach(function (heading) { heading.classList.add('aspire-writing-on'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('aspire-writing-on');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: .2 });
    headings.forEach(function (heading) { observer.observe(heading); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initWrittenHeadings);
  else initWrittenHeadings();
})();

/* Home/Why Choose content from the owner's approved slider reference.
 * Apply to both current theme markup and already-saved Elementor carousel markup. */
(function () {
  'use strict';
  var slidesData = [
    { eyebrow: 'ASPIRE LOCATIONS', title: 'Find a nearby branch', copy: 'Explore Aspire’s published branches, compare location details, and choose a centre that suits your visit.', note: 'Branch information is managed by Aspire.', image: 'aspire-why-lab.webp', alt: 'Receptionist assisting visitors at a modern healthcare reception' },
    { eyebrow: 'COLLECTION OPTIONS', title: 'Home sample collection', copy: 'Ask your nearby Aspire branch about home sample collection for eligible tests where the service is available.', note: 'Availability depends on the test and location.', image: 'aspire-why-sample.webp', alt: 'Nurse collecting a blood sample from a patient in a clinic' },
    { eyebrow: 'ONLINE SERVICES', title: 'Online services in one place', copy: 'Browse tests, Health Cards, and available packages, review their details, and submit a booking request online.', note: 'Follow the booking hand-off shown on the site to complete your request.', image: 'aspire-why-online.webp', alt: 'Doctor using a phone and tablet for an online consultation' }
  ];
  function assetUrl(filename) {
    if (window.aspireWhyImageFallbacks && window.aspireWhyImageFallbacks[filename]) return window.aspireWhyImageFallbacks[filename];
    var script = Array.from(document.scripts).find(function (item) { return item.src && /theme\.js(?:\?|$)/i.test(item.src); });
    if (script) return new URL('../img/' + filename, script.src).href;
    var currentImage = document.querySelector('.aspire-feature__media img');
    return currentImage && currentImage.src ? new URL(filename, currentImage.src).href : '';
  }
  function updateRoot(root) {
    var carousel = root.matches('.aspire-feature') ? root : (root.querySelector('.aspire-feature') || root);
    var isFeature = carousel.classList.contains('aspire-feature');
    if (isFeature) {
      carousel.classList.remove('aspire-slider-wrapper');
      if (carousel.parentElement) carousel.parentElement.classList.add('aspire-why-feature');
    }
    var selector = isFeature ? '.aspire-feature__slide' : '.aspire-why-slider__slide';
    var slides = Array.from(carousel.querySelectorAll(selector)).slice(0, 3);
    if (slides.length < 3) return;
    slides.forEach(function (slide, index) {
      var data = slidesData[index];
      var eyebrow = slide.querySelector(isFeature ? '.aspire-feature__eyebrow' : '.aspire-why-slider__eyebrow');
      var heading = slide.querySelector(isFeature ? '.aspire-feature__title' : '.aspire-why-slider__copy h2');
      var desc = slide.querySelector(isFeature ? '.aspire-feature__desc' : '.aspire-why-slider__copy p:not(.aspire-why-slider__eyebrow):not(.aspire-why-slider__note)');
      var note = slide.querySelector(isFeature ? '.aspire-feature__note' : '.aspire-why-slider__note');
      var image = slide.querySelector('img');
      if (isFeature) {
        slide.classList.remove('aspire-slide');
        var media = slide.querySelector('.aspire-feature__media');
        if (media) media.classList.remove('slide-image-box');
        /* Native Elementor text and Image widgets are authoritative; never overwrite owner edits. */
        if (image) {
          image.loading = index === 0 ? 'eager' : 'lazy';
          image.decoding = 'async';
          image.style.setProperty('display', 'block', 'important');
          image.style.setProperty('opacity', '1', 'important');
          image.style.setProperty('visibility', 'visible', 'important');
        }
        return;
      }
      if (eyebrow) {
        if (isFeature) eyebrow.textContent = data.eyebrow;
        else { var marker = eyebrow.querySelector('.aspire-why-slider__eyebrow-dot'); eyebrow.replaceChildren(); if (marker) eyebrow.appendChild(marker); eyebrow.appendChild(document.createTextNode((marker ? ' ' : '') + data.eyebrow)); }
      }
      if (heading) heading.textContent = data.title;
      if (desc) desc.textContent = data.copy;
      if (note) note.textContent = data.note;
      if (image) {
        var url = assetUrl(data.image);
        if (url) image.src = url;
        image.alt = data.alt;
        image.loading = index === 0 ? 'eager' : 'lazy';
        image.decoding = 'async';
        image.style.setProperty('display', 'block', 'important');
        image.style.setProperty('opacity', '1', 'important');
        image.style.setProperty('visibility', 'visible', 'important');
      }
    });
  }
  function apply() {
    var roots = document.querySelectorAll('.aspire-why-slider,.aspire-why-feature,.aspire-feature[aria-label="Feature highlights"],.elementor-element-c1d1daf,.elementor-element-bca77df,.elementor-element-6d9a677,.elementor-element-16bd511,.elementor-element-32d41c2,.elementor-element-940cafd');
    var seen = new WeakSet();
    roots.forEach(function (root) {
      var target = root.matches('.aspire-feature[aria-label="Feature highlights"]') ? root : (root.querySelector('.aspire-feature[aria-label="Feature highlights"]') || root);
      if (seen.has(target)) return;
      seen.add(target);
      updateRoot(target);
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', apply); else apply();
})();

/* Accessible Why slider: coordinated GSAP entrances, typewriter headings and pause-aware progress. */
(function () {
  'use strict';
  function initWhyReferenceSlider(card) {
    if (card.dataset.aspireReferenceReady === '1') return;
    var slides = Array.from(card.querySelectorAll('.aspire-feature__slide'));
    if (slides.length < 2) return;
    var navWrap = card.querySelector('.aspire-feature__dots');
    if (!navWrap) return;
    var nav = navWrap.querySelector(':scope > .e-con-inner') || navWrap;
    card.dataset.aspireReferenceReady = '1';
    card.setAttribute('aria-roledescription', 'carousel');
    card.setAttribute('aria-label', card.getAttribute('aria-label') || 'Why Choose Aspire highlights');
    nav.setAttribute('role', 'tablist');
    nav.replaceChildren();
    var active = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active') || slide.classList.contains('active'); }));
    var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    var editorPreview = document.body.classList.contains('elementor-editor-active');
    var typeTimers = new WeakMap();
    var section = card.closest('.aspire-why-feature');
    function typewriter(element) {
      if (!element || reduceMotion || editorPreview) return;
      if (typeTimers.has(element)) window.clearTimeout(typeTimers.get(element));
      if (!element.dataset.aspireFullText) element.dataset.aspireFullText = element.textContent.trim();
      var chars = Array.from(element.dataset.aspireFullText);
      element.setAttribute('aria-label', element.dataset.aspireFullText);
      element.textContent = '';
      var text = document.createTextNode('');
      var cursor = document.createElement('span');
      cursor.className = 'aspire-why-cursor';
      cursor.setAttribute('aria-hidden', 'true');
      element.append(text, cursor);
      var at = 0;
      function tick() {
        if (at < chars.length) { text.appendData(chars[at++]); typeTimers.set(element, window.setTimeout(tick, 34)); }
      }
      tick();
    }
    function animateSlide(slide) {
      var copy = slide.querySelector('.aspire-feature__copy');
      var media = slide.querySelector('.aspire-feature__media');
      var textItems = copy ? Array.from(copy.querySelectorAll('.aspire-feature__eyebrow,.aspire-feature__title,.aspire-feature__desc,.aspire-feature__note')) : [];
      if (editorPreview) return;
      if (reduceMotion) {
        if (window.gsap) window.gsap.set(textItems.concat(media ? [media] : []), { clearProps: 'all', autoAlpha: 1, x: 0, scale: 1, filter: 'none' });
        return;
      }
      if (window.gsap) {
        var gsap = window.gsap;
        gsap.killTweensOf(textItems);
        if (media) gsap.killTweensOf(media);
        if (textItems.length) gsap.fromTo(textItems,
          { autoAlpha: 0, x: -70 },
          { autoAlpha: 1, x: 0, duration: .75, stagger: .1, ease: 'power3.out', overwrite: true }
        );
        if (media) gsap.fromTo(media,
          { autoAlpha: 0, x: 85, scale: .92, filter: 'blur(6px)' },
          { autoAlpha: 1, x: 0, scale: 1, filter: 'blur(0px)', duration: .85, delay: .1, ease: 'power3.out', overwrite: true }
        );
      } else {
        slide.classList.remove('aspire-why-motion');
        void slide.offsetWidth;
        slide.classList.add('aspire-why-motion');
      }
      typewriter(slide.querySelector('.aspire-feature__title .elementor-heading-title') || slide.querySelector('.aspire-feature__title'));
    }
    var dots = slides.map(function (_, index) {
      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'aspire-feature__dot' + (index === active ? ' is-active' : '');
      button.setAttribute('role', 'tab');
      button.setAttribute('aria-label', 'Show slide ' + (index + 1));
      button.setAttribute('aria-selected', index === active ? 'true' : 'false');
      button.tabIndex = index === active ? 0 : -1;
      button.addEventListener('click', function (event) { event.preventDefault(); show(index); restart(); });
      nav.appendChild(button);
      return button;
    });
    function show(index) {
      active = (index + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        var current = i === active;
        slide.classList.toggle('is-active', current);
        slide.setAttribute('aria-hidden', current ? 'false' : 'true');
        slide.setAttribute('aria-label', (i + 1) + ' of ' + slides.length);
      });
      dots.forEach(function (dot, i) {
        var current = i === active;
        dot.classList.toggle('is-active', current);
        dot.setAttribute('aria-selected', current ? 'true' : 'false');
        dot.tabIndex = current ? 0 : -1;
      });
      animateSlide(slides[active]);
    }
    var title = document.querySelector('.aspire-why-feature .aspire-why-feature__intro h2') || document.querySelector('.aspire-why-feature__intro h2');
    if (title) typewriter(title);
    var timer = null;
    var interval = Math.max(4000, Number(card.dataset.autoplay) || 4500);
    function stop() { if (timer) window.clearInterval(timer); timer = null; card.classList.add('aspire-why-slider-paused'); }
    function start() {
      stop();
      if (reduceMotion || editorPreview || document.hidden || card.matches(':hover,:focus-within')) return;
      card.classList.remove('aspire-why-slider-paused');
      timer = window.setInterval(function () { show(active + 1); }, interval);
    }
    function restart() { stop(); start(); }
    card.addEventListener('mouseenter', stop);
    card.addEventListener('mouseleave', start);
    card.addEventListener('focusin', stop);
    card.addEventListener('focusout', function (event) { if (!card.contains(event.relatedTarget)) start(); });
    card.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowRight') { event.preventDefault(); show(active + 1); restart(); }
      else if (event.key === 'ArrowLeft') { event.preventDefault(); show(active - 1); restart(); }
    });
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
    show(active);
    start();
  }
  function init() {
    document.querySelectorAll('.aspire-why-feature .aspire-feature,.aspire-feature[aria-label="Feature highlights"]').forEach(initWhyReferenceSlider);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();


/* Elementor-native CEO dossier tabs; editable sections stay fully visible in editor mode. */
(function () {
  'use strict';
  function initCeoExperience(root) {
    if (root.dataset.aspireCeoTabsReady === '1') return;
    var tabs = Array.from(root.querySelectorAll('.aspire-ceo-tabs .aspire-ceo-tab'));
    var panes = Array.from(root.querySelectorAll('.aspire-ceo-tab-panels .aspire-ceo-pane'));
    if (!tabs.length || !panes.length) return;
    root.dataset.aspireCeoTabsReady = '1';
    if (document.body.classList.contains('elementor-editor-active')) return;
    tabs.forEach(function (wrap, index) {
      var button = wrap.querySelector('a.elementor-button,button.elementor-button');
      if (!button) return;
      button.setAttribute('role', 'tab');
      button.setAttribute('aria-selected', index === 0 ? 'true' : 'false');
      button.setAttribute('aria-controls', 'aspire-ceo-pane-' + index);
      button.addEventListener('click', function (event) {
        event.preventDefault();
        tabs.forEach(function (item, i) {
          item.classList.toggle('is-active', i === index);
          var control = item.querySelector('a.elementor-button,button.elementor-button');
          if (control) control.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });
        panes.forEach(function (pane, i) {
          pane.classList.toggle('is-active', i === index);
          pane.setAttribute('aria-hidden', i === index ? 'false' : 'true');
          if (!pane.id) pane.id = 'aspire-ceo-pane-' + i;
        });
      });
    });
    panes.forEach(function (pane, index) { if (!pane.id) pane.id = 'aspire-ceo-pane-' + index; pane.setAttribute('aria-hidden', index === 0 ? 'false' : 'true'); });
  }
  function init() { document.querySelectorAll('.aspire-ceo-experience').forEach(initCeoExperience); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();

/* Page-wide, accessible heading write-in effect; counters and editor canvas are excluded. */
(function () {
  'use strict';
  function initAspireHeadingTyping() {
    if (document.body.classList.contains('elementor-editor-active') || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
    var selector = '.aspire-section__title,.aspire-section__head h1,.aspire-section__head h2,.aspire-section__head h3,.aspire-map__header h2,.aspire-page__title,.aspire-archive__title,.aspire-hero__title,.aspire-hero__content h1,.aspire-feature__title .elementor-heading-title,.aspire-process-slider__copy h3,.aspire-why-feature__intro h2,.elementor-widget-heading .elementor-heading-title';
    var headings = Array.from(document.querySelectorAll(selector)).filter(function (el) { return !el.closest('.aspire-feature__slide:not(.is-active)') && !el.closest('[data-aspire-counter]') && el.textContent.trim() && !el.dataset.aspireTypingDone && !el.hasAttribute('data-aspire-copy-set'); });
    function run(el) {
      el.dataset.aspireTypingDone = '1';
      var full = el.textContent.trim();
      el.setAttribute('aria-label', full);
      var cursor = document.createElement('span');
      cursor.className = 'aspire-heading-cursor'; cursor.setAttribute('aria-hidden', 'true');
      el.textContent = '';
      var text = document.createTextNode(''); el.append(text, cursor);
      var chars = Array.from(full), i = 0;
      function tick() { if (i < chars.length) { text.appendData(chars[i++]); window.setTimeout(tick, 38); } else { cursor.remove(); } }
      tick();
    }
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) { entries.forEach(function (entry) { if (entry.isIntersecting) { observer.unobserve(entry.target); run(entry.target); } }); }, { threshold: .15 });
      headings.forEach(function (heading) { observer.observe(heading); });
    } else { headings.forEach(run); }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAspireHeadingTyping); else initAspireHeadingTyping();
})();


/* Remove only detached fixed search controls in the top-right corner; preserve the functional header search and search forms. */
(function(){
  'use strict';
  function pruneDetachedSearch(){
    if(!document.body)return;
    var nodes=document.querySelectorAll('button,a,[role="button"],.elementor-element,[class*="search"],[id*="search"]');
    Array.prototype.forEach.call(nodes,function(node){
      if(node.closest('#wpadminbar,header,.aspire-hdr__search,.aspire-search,.aspire-branch-search,.aspire-catsearch'))return;
      var r=node.getBoundingClientRect(),cs=window.getComputedStyle(node);
      var fixed='fixed'===cs.position||'sticky'===cs.position||node.closest('[style*="position: fixed"],[style*="position:fixed"],[style*="position: sticky"],[style*="position:sticky"]');
      if(r.top<0||r.top>180||window.innerWidth-r.right>42||r.width>150||r.height>120||r.width<38||r.height<28)return;
      var label=[node.innerText,node.getAttribute('aria-label'),node.getAttribute('title'),node.className,node.id].join(' ').toLowerCase();
      var pseudo=(window.getComputedStyle(node,'::before').content+' '+window.getComputedStyle(node,'::after').content).toLowerCase();
      if(!fixed&&!/search|find/.test(label+' '+pseudo))return;
      if(!/search|find/.test(label+' '+pseudo))return;
      var target=node.closest('.elementor-widget,.elementor-element')||node;
      if(target.closest('header'))return;
      target.style.setProperty('display','none','important');target.setAttribute('aria-hidden','true');
    });
  }
  var queued=false;function schedule(){if(queued)return;queued=true;requestAnimationFrame(function(){queued=false;pruneDetachedSearch()})}
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',schedule);else schedule();
  if('MutationObserver'in window)new MutationObserver(schedule).observe(document.documentElement,{childList:true,subtree:true});
  window.addEventListener('resize',schedule,{passive:true});[100,400,1000,2200].forEach(function(t){setTimeout(schedule,t)});
})();

/* Add only the visual page-header class; intro content is native Elementor content. */
(function(){
  'use strict';
  var keys=['health-packages','health-cards','services','collection-centres'];
  function init(){
    if(!document.body||document.body.classList.contains('home')||document.body.classList.contains('front-page'))return;
    var slug=location.pathname.replace(/\/+$/,'').split('/').pop().toLowerCase();
    var key=keys.find(function(k){return slug===k||slug.indexOf(k+'-')===0;});
    if(!key)return;
    document.body.classList.add('aspire-tight-content-page');
    var h=document.querySelector('.aspire-archive__title,main h1,.aspire-page__title,.elementor-widget-heading h1,.elementor-widget-heading h2');if(!h)return;
    var widget=h.closest('.elementor-widget-heading')||h.parentElement;
    widget.classList.add('aspire-page-title-banner','aspire-title--'+key);
    var shell=widget.closest('.e-con');if(shell){shell.classList.add('aspire-page-title-shell');if(!shell.querySelector('.aspire-page-title-photo'))widget.classList.add('aspire-title-photo-fallback');}
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
