/**
 * VeloX – Custom Preloader Public Engine (Zero jQuery, Progress Tracking, Transition & bfcache Safe).
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */
(function () {
	'use strict';

	var cfg = window.veloxPreloaderConfig || {
		selected: 'none',
		exitAnimation: 'fade',
		minLoadTime: 500,
		closeButton: false,
		hideMobile: false,
		mobileBp: 767,
		pageTransitions: false,
		frequencyMode: 'always',
		frequencyHours: 24,
		adminUrl: '/wp-admin/',
		loginUrl: '/wp-login.php'
	};

	var startTime = Date.now();
	var isDismissed = false;
	var progressInterval = null;
	var maxProgress = 0;

	function isMobileViewport() {
		if (!cfg.hideMobile) {
			return false;
		}
		var bp = parseInt(cfg.mobileBp, 10) || 767;
		return window.matchMedia && window.matchMedia('(max-width: ' + bp + 'px)').matches;
	}

	function removeOverlayElement(overlay) {
		if (overlay && overlay.parentNode) {
			overlay.parentNode.removeChild(overlay);
		}
	}

	function setupPreloaderLifecycle() {
		var overlay = document.querySelector('.velox-preloader');
		if (!overlay) {
			return;
		}

		// Clean immediate removal if frequency head shield skipped initial render.
		if (document.documentElement.classList.contains('velox-preloader-skip') || isMobileViewport()) {
			removeOverlayElement(overlay);
			return;
		}

		var minTime = Math.max(0, parseInt(cfg.minLoadTime, 10) || 0);
		var closeBtn = document.getElementById('velox-preloader-close-btn');
		var progressBar = document.getElementById('px-progress-bar');
		var progressText = document.getElementById('px-progress-text');

		// Compute real resource & image progress blended smoothly up to 92% before window.load.
		function computeRealProgress() {
			var imgs = document.images || [];
			var total = imgs.length;
			var loaded = 0;
			for (var i = 0; i < total; i++) {
				if (imgs[i].complete) {
					loaded++;
				}
			}
			var imgRatio = total > 0 ? (loaded / total) : 0.7;
			var stateBase = document.readyState === 'interactive' ? 35 : (document.readyState === 'complete' ? 92 : 15);
			var blended = Math.min(92, Math.round(stateBase + imgRatio * 55));
			if (blended <= maxProgress && maxProgress < 90) {
				blended = Math.min(90, maxProgress + 3);
			}
			maxProgress = blended;
			return blended;
		}

		if (cfg.selected === 'progress-bar' && progressBar && progressText) {
			progressInterval = setInterval(function () {
				if (isDismissed) {
					clearInterval(progressInterval);
					return;
				}
				var pct = computeRealProgress();
				progressBar.style.width = pct + '%';
				progressText.textContent = pct + '%';
			}, 120);
		}

		function executeExitAnimation() {
			if (closeBtn) {
				closeBtn.style.display = 'none';
			}
			var exitClass = 'exit-' + (cfg.exitAnimation || 'fade');
			overlay.classList.add(exitClass);
			setTimeout(function () {
				removeOverlayElement(overlay);
			}, 850);
		}

		function dismissPreloader() {
			if (isDismissed) {
				return;
			}
			isDismissed = true;

			var elapsed = Date.now() - startTime;
			var remaining = Math.max(0, minTime - elapsed);

			setTimeout(function () {
				if (cfg.selected === 'progress-bar' && progressBar && progressText) {
					clearInterval(progressInterval);
					progressBar.style.width = '100%';
					progressText.textContent = '100%';
					setTimeout(executeExitAnimation, 220);
				} else {
					executeExitAnimation();
				}
			}, remaining);
		}

		if (cfg.closeButton && closeBtn) {
			setTimeout(function () {
				if (!isDismissed) {
					closeBtn.style.display = 'inline-block';
				}
			}, 5000);
			closeBtn.addEventListener('click', dismissPreloader);
		}

		// Fix v1.1.0 bug: handle cases where window already loaded before this script ran.
		if (document.readyState === 'complete') {
			dismissPreloader();
		} else {
			window.addEventListener('load', dismissPreloader, { once: true });
		}
	}

	function setupSmoothPageTransitions() {
		if (!cfg.pageTransitions || cfg.selected === 'none') {
			return;
		}

		document.addEventListener('click', function (e) {
			if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
				return;
			}
			if (isMobileViewport()) {
				return;
			}

			var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
			if (!link) {
				return;
			}

			if (link.hasAttribute('download') || link.hasAttribute('data-no-transition') || link.classList.contains('no-preloader')) {
				return;
			}

			// Skip WooCommerce AJAX action buttons or WP admin bar / login links cleanly.
			if (link.classList.contains('ajax_add_to_cart') || link.classList.contains('add_to_cart_button') || link.closest('#wpadminbar')) {
				return;
			}

			var targetAttr = (link.getAttribute('target') || '').toLowerCase();
			if (targetAttr && targetAttr !== '_self') {
				return;
			}

			var rawHref = link.getAttribute('href') || '';
			if (!rawHref || rawHref.charAt(0) === '#' || /^(mailto:|tel:|javascript:)/i.test(rawHref)) {
				return;
			}

			var destUrl;
			try {
				destUrl = new URL(link.href, window.location.href);
			} catch (err) {
				return;
			}

			if (destUrl.origin !== window.location.origin) {
				return;
			}

			// Same-page hash navigation: skip full-screen overlay.
			if (destUrl.pathname === window.location.pathname && destUrl.search === window.location.search && destUrl.hash) {
				return;
			}

			// Skip WordPress admin & login URLs.
			if ((cfg.adminUrl && link.href.indexOf(cfg.adminUrl) === 0) || (cfg.loginUrl && link.href.indexOf(cfg.loginUrl) === 0)) {
				return;
			}

			e.preventDefault();

			var existing = document.querySelector('.velox-transition-overlay');
			if (!existing) {
				var transOverlay = document.createElement('div');
				transOverlay.className = 'velox-preloader velox-entering velox-transition-overlay';
				var backdrop = document.createElement('div');
				backdrop.className = 'velox-preloader-backdrop';
				transOverlay.appendChild(backdrop);
				document.body.appendChild(transOverlay);
			}

			setTimeout(function () {
				window.location.href = destUrl.href;
			}, 180);
		});
	}

	// Browser bfcache (Back/Forward) safety: ensure no overlay remains stuck when navigating back.
	window.addEventListener('pageshow', function (event) {
		document.querySelectorAll('.velox-transition-overlay').forEach(removeOverlayElement);
		if (event.persisted) {
			document.querySelectorAll('.velox-preloader').forEach(removeOverlayElement);
			isDismissed = true;
		}
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			setupPreloaderLifecycle();
			setupSmoothPageTransitions();
		});
	} else {
		setupPreloaderLifecycle();
		setupSmoothPageTransitions();
	}
})();
