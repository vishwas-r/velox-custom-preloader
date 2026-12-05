/**
 * VeloX – Custom Preloader Admin Studio JS (Zero jQuery dependency; uses wp.media on demand).
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var config = window.veloxPreloaderAdmin || {};
		var i18n = config.i18n || {};
		var form = document.getElementById('velox-preloader-settings-form');
		if (!form) {
			return;
		}

		// Tab navigation.
		var tabs = document.querySelectorAll('.velox-pre-tab');
		var panes = document.querySelectorAll('.velox-pre-tab-pane');
		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var targetId = tab.getAttribute('data-tab');
				tabs.forEach(function (t) { t.classList.remove('is-active'); });
				panes.forEach(function (p) { p.classList.remove('is-active'); });
				tab.classList.add('is-active');
				var target = targetId ? document.getElementById(targetId) : null;
				if (target) {
					target.classList.add('is-active');
				}
			});
		});

		// Category filters on Preloader Gallery.
		var catBtns = document.querySelectorAll('.velox-pre-cat-btn');
		var cards = document.querySelectorAll('.velox-pre-card');
		catBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var cat = btn.getAttribute('data-cat');
				catBtns.forEach(function (b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				cards.forEach(function (card) {
					var cardCat = card.getAttribute('data-category');
					card.style.display = (cat === 'all' || cardCat === cat) ? 'flex' : 'none';
				});
			});
		});

		// Elements & live CSS preview updaters.
		var bgTypeEl = document.getElementById('velox_bg_type');
		var bgColorEl = document.getElementById('velox_bg_color');
		var bgColorHex = document.getElementById('velox_bg_color_hex');
		var bgGradEl = document.getElementById('velox_bg_gradient');
		var bgImageEl = document.getElementById('velox_bg_image');
		var bgOpacityEl = document.getElementById('velox_bg_opacity');
		var bgOpacityBadge = document.getElementById('velox-opacity-badge');
		var blurEl = document.getElementById('velox_backdrop_blur');
		var blurBadge = document.getElementById('velox-blur-badge');
		var colorEl = document.getElementById('velox_color');
		var colorHex = document.getElementById('velox_color_hex');
		var msgInputEl = document.getElementById('velox_loading_message');
		var msgColorEl = document.getElementById('velox_loading_message_color');
		var msgColorHex = document.getElementById('velox_loading_message_color_hex');

		var sizeInput = document.getElementById('velox_loader_size');
		var sizeUnitInput = document.getElementById('velox_loader_size_unit');
		var sizeBadge = document.getElementById('velox-size-badge');
		var sizeHint = document.getElementById('velox-size-hint');
		var unitBtns = document.querySelectorAll('.velox-unit-btn');

		var radiusInput = document.getElementById('velox_loader_radius');
		var radiusBadge = document.getElementById('velox-radius-badge');
		var fontInput = document.getElementById('velox_font_size');
		var fontBadge = document.getElementById('velox-font-badge');

		var customImageEl = document.getElementById('velox_custom_image');
		var textRevealEl = document.getElementById('velox_text_reveal_text');

		var scopeEl = document.getElementById('velox_scope_mode');
		var includePathsBox = document.getElementById('velox-include-paths-box');
		var hideMobileEl = document.getElementById('velox_hide_mobile');
		var mobileBpBox = document.getElementById('velox-mobile-bp-box');
		var mobileBpEl = document.getElementById('velox_mobile_breakpoint');
		var mobileBpBadge = document.getElementById('velox-bp-badge');
		var freqHoursBox = document.getElementById('velox-frequency-hours-box');

		var statusStyleEl = document.getElementById('velox-status-style-name');
		var statusScopeEl = document.getElementById('velox-status-scope-name');
		var statusFreqEl = document.getElementById('velox-status-freq-name');
		var statusDotEl = document.querySelector('.velox-pre-status-dot');

		function hexToRgba(hex, opacityPct) {
			var clean = String(hex || '#0f172a').replace('#', '');
			if (clean.length === 3) {
				clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
			}
			if (clean.length !== 6) {
				return hex || '#0f172a';
			}
			if (opacityPct >= 100) {
				return '#' + clean;
			}
			var r = parseInt(clean.slice(0, 2), 16);
			var g = parseInt(clean.slice(2, 4), 16);
			var b = parseInt(clean.slice(4, 6), 16);
			return 'rgba(' + r + ',' + g + ',' + b + ',' + (opacityPct / 100).toFixed(2) + ')';
		}

		function applyCanvasToPreviewElements() {
			var type = bgTypeEl ? bgTypeEl.value : 'color';
			var colGroup = document.getElementById('velox-bg-color-group');
			var gradGroup = document.getElementById('velox-bg-gradient-group');
			var imgGroup = document.getElementById('velox-bg-image-group');

			if (colGroup) colGroup.style.display = type === 'color' ? 'flex' : 'none';
			if (gradGroup) gradGroup.style.display = type === 'gradient' ? 'block' : 'none';
			if (imgGroup) imgGroup.style.display = type === 'image' ? 'block' : 'none';

			var opacityPct = bgOpacityEl ? parseInt(bgOpacityEl.value, 10) : 100;
			var blurPx = blurEl ? parseInt(blurEl.value, 10) : 0;
			var bgHex = bgColorEl ? bgColorEl.value : '#0f172a';
			var bgGrad = bgGradEl ? bgGradEl.value : '';
			var bgImg = bgImageEl ? bgImageEl.value : '';

			if (bgOpacityBadge) bgOpacityBadge.textContent = opacityPct + '%';
			if (blurBadge) blurBadge.textContent = blurPx + 'px';

			var previews = document.querySelectorAll('.velox-preloader-preview');
			previews.forEach(function (pv) {
				pv.style.backdropFilter = blurPx > 0 ? 'blur(' + blurPx + 'px)' : '';
				pv.style.webkitBackdropFilter = blurPx > 0 ? 'blur(' + blurPx + 'px)' : '';
				var backdrop = pv.querySelector('.velox-preloader-preview-backdrop');
				if (!backdrop) return;

				if (type === 'color') {
					backdrop.style.background = hexToRgba(bgHex, opacityPct);
					backdrop.style.opacity = '1';
				} else if (type === 'gradient') {
					backdrop.style.background = bgGrad || bgHex;
					backdrop.style.opacity = String(opacityPct / 100);
				} else {
					backdrop.style.backgroundColor = bgHex;
					backdrop.style.backgroundImage = bgImg ? 'url("' + bgImg + '")' : 'none';
					backdrop.style.backgroundSize = 'cover';
					backdrop.style.backgroundPosition = 'center center';
					backdrop.style.opacity = String(opacityPct / 100);
				}
			});
		}

		function applyLoaderCssVars() {
			var root = document.documentElement.style;
			if (colorEl) {
				root.setProperty('--preloader-color', colorEl.value);
				if (colorHex) colorHex.textContent = colorEl.value;
			}
			if (msgColorEl) {
				root.setProperty('--velox-msg-color', msgColorEl.value);
				if (msgColorHex) msgColorHex.textContent = msgColorEl.value;
			}
			if (radiusInput) {
				root.setProperty('--preloader-radius', radiusInput.value + 'px');
				if (radiusBadge) radiusBadge.textContent = radiusInput.value + 'px';
			}
			if (fontInput) {
				root.setProperty('--preloader-font-size', fontInput.value + 'px');
				if (fontBadge) fontBadge.textContent = fontInput.value + 'px';
			}
			if (sizeInput && sizeUnitInput) {
				var unit = sizeUnitInput.value || '%';
				var val = parseInt(sizeInput.value, 10) || (unit === '%' ? 100 : 60);
				if (sizeBadge) sizeBadge.textContent = val + unit;
				var previewPx = unit === '%'
					? Math.max(20, Math.min(120, Math.round(60 * (val / 100))))
					: Math.max(20, Math.min(120, val));
				document.querySelectorAll('.velox-preloader-preview').forEach(function (el) {
					el.style.setProperty('--preloader-size', previewPx + 'px');
				});
			}
		}

		function updateCustomAssetCards() {
			var url = customImageEl ? customImageEl.value.trim() : '';
			document.documentElement.style.setProperty('--velox-svg-mask', url ? 'url("' + url + '")' : 'none');

			var svgHolder = document.querySelector('#svg-outline-loader');
			if (svgHolder) {
				svgHolder.innerHTML = url
					? '<div class="px-svg-mask"></div>'
					: '<div class="px-svg-mask-placeholder">' + escapeHtml(i18n.uploadMaskText || 'Upload SVG / Mask') + '</div>';
			}

			var imgHolder = document.querySelector('#custom-image-loader');
			if (imgHolder) {
				if (url) {
					var img = document.createElement('img');
					img.className = 'px-custom-img';
					img.alt = 'Preview';
					img.src = url;
					imgHolder.innerHTML = '';
					imgHolder.appendChild(img);
				} else {
					imgHolder.innerHTML = '<span class="px-custom-img-placeholder">' + escapeHtml(i18n.customLogoText || 'Custom Logo') + '</span>';
				}
			}
		}

		function updateTextRevealCard() {
			var txt = (textRevealEl && textRevealEl.value.trim()) ? textRevealEl.value.trim() : 'LOADING';
			document.querySelectorAll('#text-reveal-loader .px-text-reveal').forEach(function (el) {
				el.setAttribute('data-text', txt);
				el.textContent = txt;
			});
		}

		function escapeHtml(str) {
			return String(str)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;');
		}

		// Unit switch % vs px.
		unitBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var targetUnit = btn.getAttribute('data-unit');
				if (!targetUnit || !sizeUnitInput || sizeUnitInput.value === targetUnit) return;

				unitBtns.forEach(function (b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				sizeUnitInput.value = targetUnit;

				if (sizeInput) {
					var cur = parseInt(sizeInput.value, 10) || 60;
					if (targetUnit === '%') {
						sizeInput.min = '10';
						sizeInput.max = '200';
						sizeInput.value = String(Math.min(200, Math.max(10, Math.round((cur / 60) * 100))));
						if (sizeHint) sizeHint.textContent = i18n.pctHint || 'Responsive percentage scale (10% to 200%).';
					} else {
						sizeInput.min = '20';
						sizeInput.max = '400';
						sizeInput.value = String(Math.min(400, Math.max(20, Math.round(60 * (cur / 100)))));
						if (sizeHint) sizeHint.textContent = i18n.pxHint || 'Fixed pixel dimension (20px to 400px).';
					}
				}
				applyLoaderCssVars();
			});
		});

		// Preloader card clicks & conditional inputs.
		cards.forEach(function (card) {
			card.addEventListener('click', function () {
				var val = card.getAttribute('data-value');
				var radio = card.querySelector('input[type="radio"]');
				if (!radio) return;
				radio.checked = true;

				cards.forEach(function (c) { c.classList.remove('is-selected'); });
				card.classList.add('is-selected');

				var imgBox = document.getElementById('velox-custom-image-box');
				var txtBox = document.getElementById('velox-text-reveal-box');
				if (imgBox) imgBox.style.display = (val === 'custom-image' || val === 'svg-outline') ? 'block' : 'none';
				if (txtBox) txtBox.style.display = val === 'text-reveal' ? 'block' : 'none';

				if (statusStyleEl) {
					var label = (config.loaderLabels && config.loaderLabels[val]) ? config.loaderLabels[val] : val;
					statusStyleEl.textContent = label;
				}
				if (statusDotEl) {
					statusDotEl.classList.toggle('is-muted', val === 'none');
					statusDotEl.classList.toggle('is-live', val !== 'none');
				}
			});
		});

		// Swatch clickers.
		document.querySelectorAll('.velox-pre-swatch').forEach(function (sw) {
			sw.addEventListener('click', function () {
				var g = sw.getAttribute('data-gradient') || '';
				if (bgGradEl) {
					bgGradEl.value = g;
					applyCanvasToPreviewElements();
				}
			});
		});

		// WordPress Media Library Integration.
		document.querySelectorAll('.velox-media-pick-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (typeof window.wp === 'undefined' || !window.wp.media) {
					return;
				}
				var targetId = btn.getAttribute('data-target');
				var mode = btn.getAttribute('data-mode');
				var targetInput = targetId ? document.getElementById(targetId) : null;
				if (!targetInput) return;

				var frame = window.wp.media({
					title: mode === 'bg' ? (i18n.mediaTitleBg || 'Select Background Image') : (i18n.mediaTitleLogo || 'Select Logo'),
					button: { text: i18n.mediaUseImage || 'Use This Image' },
					multiple: false
				});

				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();
					if (attachment && attachment.url) {
						targetInput.value = attachment.url;
						applyCanvasToPreviewElements();
						updateCustomAssetCards();
					}
				});

				frame.open();
			});
		});

		document.querySelectorAll('.velox-media-clear-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var targetId = btn.getAttribute('data-target');
				var targetInput = targetId ? document.getElementById(targetId) : null;
				if (!targetInput) return;
				targetInput.value = '';
				applyCanvasToPreviewElements();
				updateCustomAssetCards();
			});
		});

		// Conditional visibility & status strip listeners.
		if (bgTypeEl) bgTypeEl.addEventListener('change', applyCanvasToPreviewElements);
		if (bgColorEl) {
			bgColorEl.addEventListener('input', function () {
				if (bgColorHex) bgColorHex.textContent = bgColorEl.value;
				applyCanvasToPreviewElements();
			});
		}
		if (bgGradEl) bgGradEl.addEventListener('input', applyCanvasToPreviewElements);
		if (bgImageEl) bgImageEl.addEventListener('input', applyCanvasToPreviewElements);
		if (bgOpacityEl) bgOpacityEl.addEventListener('input', applyCanvasToPreviewElements);
		if (blurEl) blurEl.addEventListener('input', applyCanvasToPreviewElements);

		if (colorEl) colorEl.addEventListener('input', applyLoaderCssVars);
		if (msgColorEl) msgColorEl.addEventListener('input', applyLoaderCssVars);
		if (sizeInput) sizeInput.addEventListener('input', applyLoaderCssVars);
		if (radiusInput) radiusInput.addEventListener('input', applyLoaderCssVars);
		if (fontInput) fontInput.addEventListener('input', applyLoaderCssVars);
		if (customImageEl) customImageEl.addEventListener('input', updateCustomAssetCards);
		if (textRevealEl) textRevealEl.addEventListener('input', updateTextRevealCard);

		if (scopeEl) {
			scopeEl.addEventListener('change', function () {
				if (includePathsBox) {
					includePathsBox.style.display = scopeEl.value === 'specific_paths' ? 'flex' : 'none';
				}
				if (statusScopeEl && scopeEl.selectedOptions && scopeEl.selectedOptions[0]) {
					statusScopeEl.textContent = scopeEl.selectedOptions[0].textContent.trim();
				}
			});
		}

		if (hideMobileEl) {
			hideMobileEl.addEventListener('change', function () {
				if (mobileBpBox) {
					mobileBpBox.style.display = hideMobileEl.checked ? 'block' : 'none';
				}
			});
		}

		if (mobileBpEl) {
			mobileBpEl.addEventListener('input', function () {
				if (mobileBpBadge) mobileBpBadge.textContent = mobileBpEl.value + 'px';
			});
		}

		document.querySelectorAll('input[name="settings[frequency_mode]"]').forEach(function (radio) {
			radio.addEventListener('change', function () {
				document.querySelectorAll('.velox-pre-choice-card').forEach(function (c) {
					c.classList.remove('is-checked');
				});
				var card = radio.closest('.velox-pre-choice-card');
				if (card) card.classList.add('is-checked');
				if (freqHoursBox) {
					freqHoursBox.style.display = radio.value === 'daily' ? 'block' : 'none';
				}
				if (statusFreqEl && card) {
					var titleEl = card.querySelector('strong');
					if (titleEl) statusFreqEl.textContent = titleEl.textContent.trim();
				}
			});
		});

		// Fullscreen Live Preview Stage & Exit Transition Tester.
		var fsStage = document.getElementById('velox-fullscreen-preview-stage');
		var fsMount = document.getElementById('velox-fs-mount');
		var fsHint = document.getElementById('velox-fs-hint');
		var fsClose = document.getElementById('velox-fs-close');
		var fsReplay = document.getElementById('velox-fs-replay');
		var exitTimer = null;
		var cleanupTimer = null;

		function getSelectedLoader() {
			var checked = form.querySelector('input[name="settings[selected]"]:checked');
			return checked ? checked.value : 'none';
		}

		function closeFullscreenPreview() {
			if (exitTimer) clearTimeout(exitTimer);
			if (cleanupTimer) clearTimeout(cleanupTimer);
			if (fsStage) fsStage.style.display = 'none';
			if (fsMount) fsMount.innerHTML = '';
		}

		function buildLivePreviewOverlay() {
			var selected = getSelectedLoader();
			if (selected === 'none') {
				window.alert(i18n.previewDisabled || 'Select an active animation first.');
				return null;
			}

			var sourceCard = form.querySelector('.velox-pre-card[data-value="' + selected + '"] .velox-preloader-stage');
			if (!sourceCard || !fsMount || !fsStage) return null;

			var unit = sizeUnitInput ? sizeUnitInput.value : '%';
			var sizeVal = sizeInput ? (parseInt(sizeInput.value, 10) || 100) : 100;
			var fullSizeCss = unit === '%'
				? 'clamp(24px, calc(15vmin * (' + sizeVal + ' / 100)), 400px)'
				: sizeVal + 'px';

			var overlay = document.createElement('div');
			overlay.className = 'velox-preloader pxpreloader';
			overlay.style.setProperty('--preloader-size', fullSizeCss);
			overlay.style.setProperty('--preloader-color', colorEl ? colorEl.value : '#38bdf8');
			overlay.style.setProperty('--velox-msg-color', msgColorEl ? msgColorEl.value : '#cbd5e1');
			overlay.style.setProperty('--preloader-radius', (radiusInput ? radiusInput.value : '12') + 'px');
			overlay.style.setProperty('--preloader-font-size', (fontInput ? fontInput.value : '18') + 'px');

			var blurPx = blurEl ? parseInt(blurEl.value, 10) : 0;
			overlay.style.backdropFilter = blurPx > 0 ? 'blur(' + blurPx + 'px)' : '';
			overlay.style.webkitBackdropFilter = blurPx > 0 ? 'blur(' + blurPx + 'px)' : '';

			var backdrop = document.createElement('div');
			backdrop.className = 'velox-preloader-backdrop';
			var bgType = bgTypeEl ? bgTypeEl.value : 'color';
			var opacityPct = bgOpacityEl ? parseInt(bgOpacityEl.value, 10) : 100;
			var bgHex = bgColorEl ? bgColorEl.value : '#0f172a';
			if (bgType === 'color') {
				backdrop.style.background = hexToRgba(bgHex, opacityPct);
				backdrop.style.opacity = '1';
			} else if (bgType === 'gradient') {
				backdrop.style.background = (bgGradEl && bgGradEl.value) ? bgGradEl.value : bgHex;
				backdrop.style.opacity = String(opacityPct / 100);
			} else {
				backdrop.style.backgroundColor = bgHex;
				var url = bgImageEl ? bgImageEl.value.trim() : '';
				backdrop.style.backgroundImage = url ? 'url("' + url + '")' : 'none';
				backdrop.style.backgroundSize = 'cover';
				backdrop.style.backgroundPosition = 'center center';
				backdrop.style.opacity = String(opacityPct / 100);
			}

			var stage = document.createElement('div');
			stage.className = 'velox-preloader-stage';
			stage.innerHTML = sourceCard.innerHTML;

			// Make live preview progress bar fill smoothly cleanly.
			var pBar = stage.querySelector('#px-progress-bar');
			var pText = stage.querySelector('#px-progress-text');
			if (pBar && pText) {
				pBar.style.animation = 'none';
				pBar.style.width = '78%';
				pText.textContent = '78%';
			}

			var msgTxt = msgInputEl ? msgInputEl.value.trim() : '';
			if (msgTxt) {
				var msgDiv = document.createElement('div');
				msgDiv.className = 'velox-preloader-message';
				msgDiv.textContent = msgTxt;
				stage.appendChild(msgDiv);
			}

			overlay.appendChild(backdrop);
			overlay.appendChild(stage);
			fsMount.innerHTML = '';
			fsMount.appendChild(overlay);
			return overlay;
		}

		function launchFullscreenPreview(playExitTransition) {
			if (exitTimer) clearTimeout(exitTimer);
			if (cleanupTimer) clearTimeout(cleanupTimer);

			var overlay = buildLivePreviewOverlay();
			if (!overlay) return;

			if (fsClose) fsClose.textContent = i18n.exitPreviewBtn || 'Exit Preview';
			if (fsReplay) fsReplay.textContent = i18n.replayExitBtn || 'Replay Exit Transition';
			if (fsHint) {
				fsHint.textContent = playExitTransition
					? (i18n.exitPreviewHint || 'Playing exit transition…')
					: (i18n.fullscreenHint || 'Live Full-Screen Preview — Press Esc to close.');
			}

			fsStage.style.display = 'block';

			if (playExitTransition) {
				var exitSelect = document.getElementById('velox_exit_animation');
				var exitAnim = exitSelect ? exitSelect.value : 'fade';
				var pBar = overlay.querySelector('#px-progress-bar');
				var pText = overlay.querySelector('#px-progress-text');
				exitTimer = setTimeout(function () {
					if (pBar && pText) {
						pBar.style.width = '100%';
						pText.textContent = '100%';
					}
					overlay.classList.add('exit-' + exitAnim);
					cleanupTimer = setTimeout(closeFullscreenPreview, 900);
				}, 900);
			}
		}

		var fsBtn = document.getElementById('velox-btn-preview-fullscreen');
		var testExitBtn = document.getElementById('velox-btn-test-exit');
		if (fsBtn) {
			fsBtn.addEventListener('click', function () { launchFullscreenPreview(false); });
		}
		if (testExitBtn) {
			testExitBtn.addEventListener('click', function () { launchFullscreenPreview(true); });
		}
		if (fsReplay) {
			fsReplay.addEventListener('click', function () { launchFullscreenPreview(true); });
		}
		if (fsClose) {
			fsClose.addEventListener('click', closeFullscreenPreview);
		}
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && fsStage && fsStage.style.display === 'block') {
				closeFullscreenPreview();
			}
		});

		// AJAX Save Handler (header button + bottom action button share one path).
		var saveMainBtn = document.getElementById('velox-btn-save-main');
		var saveTopBtn = document.getElementById('velox-btn-save-top');
		var feedbackEl = document.getElementById('velox-save-feedback');

		function setSavingState(isSaving) {
			[saveMainBtn, saveTopBtn].forEach(function (btn) {
				if (!btn) return;
				btn.disabled = isSaving;
				var label = btn.querySelector('span:last-child');
				if (label) {
					label.textContent = isSaving ? (i18n.saving || 'Saving…') : (i18n.saveChanges || 'Save Changes');
				}
			});
		}

		function showFeedback(isOk, text) {
			if (!feedbackEl) return;
			feedbackEl.textContent = text;
			feedbackEl.classList.remove('is-success', 'is-error');
			feedbackEl.classList.add(isOk ? 'is-success' : 'is-error');
			feedbackEl.style.display = 'inline-block';
			setTimeout(function () {
				feedbackEl.style.display = 'none';
			}, 5000);
		}

		function submitSettingsForm() {
			setSavingState(true);
			var fd = new FormData(form);
			fd.append('action', 'velox_preloader_save_settings');
			if (config.nonce && !fd.get('velox_preloader_nonce_field')) {
				fd.append('velox_preloader_nonce_field', config.nonce);
			}

			fetch(config.ajaxUrl || window.ajaxurl || 'admin-ajax.php', {
				method: 'POST',
				credentials: 'same-origin',
				body: fd
			})
				.then(function (resp) { return resp.json(); })
				.then(function (payload) {
					if (payload && payload.success) {
						showFeedback(true, (payload.data && payload.data.message) ? payload.data.message : (i18n.savedSuccess || 'Saved!'));
					} else {
						showFeedback(false, (payload && payload.data) ? String(payload.data) : (i18n.saveError || 'Save failed.'));
					}
				})
				.catch(function () {
					showFeedback(false, i18n.saveError || 'Could not save settings. Please try again.');
				})
				.finally(function () {
					setSavingState(false);
				});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			submitSettingsForm();
		});

		if (saveTopBtn) {
			saveTopBtn.addEventListener('click', submitSettingsForm);
		}

		// Initial paint synchronization.
		applyCanvasToPreviewElements();
		applyLoaderCssVars();
	});
})();
