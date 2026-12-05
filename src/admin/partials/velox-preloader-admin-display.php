<?php
/**
 * Admin Studio view for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

use VeloX\Preloader\Admin\SuiteMenu;
use VeloX\Preloader\Frontend\PreloaderRenderer;
use VeloX\Preloader\Settings\Schema;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template-scope view variables.

$settings          = isset( $velox_preloader_settings ) && is_array( $velox_preloader_settings ) ? $velox_preloader_settings : Schema::get_defaults();
$renderer          = isset( $velox_preloader_renderer ) && ( $velox_preloader_renderer instanceof PreloaderRenderer ) ? $velox_preloader_renderer : null;
$preloaders        = Schema::get_preloaders();
$bg_types          = Schema::get_background_types();
$gradient_presets  = Schema::get_gradient_presets();
$exit_animations   = Schema::get_exit_animations();
$frequency_modes   = Schema::get_frequency_modes();
$scope_modes       = Schema::get_scope_modes();
$selected          = (string) ( $settings['selected'] ?? 'none' );
$size_unit         = '%' === ( $settings['loader_size_unit'] ?? '%' ) ? '%' : 'px';
$loader_size       = absint( $settings['loader_size'] ?? ( '%' === $size_unit ? 100 : 60 ) );
$min_size          = '%' === $size_unit ? 10 : 20;
$max_size          = '%' === $size_unit ? 200 : 400;
$bg_type           = (string) ( $settings['bg_type'] ?? 'color' );
$scope_mode        = (string) ( $settings['scope_mode'] ?? 'entire_site' );
$frequency_mode    = (string) ( $settings['frequency_mode'] ?? 'always' );
$hide_mobile       = ! empty( $settings['hide_mobile'] );
$active_style_info = $preloaders[ $selected ] ?? $preloaders['none'];

$categories = array(
	'all'        => __( 'All (21)', 'preloadx-custom-preloader' ),
	'minimal'    => __( 'Minimal', 'preloadx-custom-preloader' ),
	'geometric'  => __( 'Geometric', 'preloadx-custom-preloader' ),
	'progress'   => __( 'Progress', 'preloadx-custom-preloader' ),
	'motion'     => __( 'Motion', 'preloadx-custom-preloader' ),
	'futuristic' => __( 'Futuristic & 3D', 'preloadx-custom-preloader' ),
	'brand'      => __( 'Logo & Typography', 'preloadx-custom-preloader' ),
);
?>
<div class="wrap velox-pre-wrap">
	<!-- Studio Header -->
	<div class="velox-pre-header">
		<div class="velox-pre-brand">
			<img src="<?php echo esc_url( VELOX_PRELOADER_URL . 'admin/images/preloader-logo.png' ); ?>" alt="" class="velox-pre-brand-logo" aria-hidden="true">
			<div>
				<h1><?php esc_html_e( 'VeloX – Custom Preloader', 'preloadx-custom-preloader' ); ?></h1>
				<p class="velox-pre-tagline">
					<?php esc_html_e( 'Pure-CSS animated loaders, frosted glass canvas, full-screen live preview, and smart display rules.', 'preloadx-custom-preloader' ); ?>
				</p>
			</div>
			<span class="velox-pre-badge"><?php echo esc_html( 'v' . VELOX_PRELOADER_VERSION ); ?></span>
		</div>

		<div class="velox-pre-header-actions">
			<button type="button" id="velox-btn-preview-fullscreen" class="button velox-pre-btn-secondary">
				<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Preview Fullscreen', 'preloadx-custom-preloader' ); ?></span>
			</button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . SuiteMenu::SUITE_SLUG ) ); ?>" class="button velox-pre-btn-secondary">
				<span class="dashicons dashicons-grid-view" aria-hidden="true"></span>
				<span><?php esc_html_e( 'VeloX Suite', 'preloadx-custom-preloader' ); ?></span>
			</a>
			<button type="button" id="velox-btn-save-top" class="button button-primary velox-pre-btn-primary">
				<span class="dashicons dashicons-saved" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Save Changes', 'preloadx-custom-preloader' ); ?></span>
			</button>
		</div>
	</div>

	<!-- Status Strip -->
	<div class="velox-pre-status-strip">
		<div class="velox-pre-status-item">
			<span class="velox-pre-status-dot <?php echo 'none' === $selected ? 'is-muted' : 'is-live'; ?>"></span>
			<span class="velox-pre-status-label"><?php esc_html_e( 'Active Style:', 'preloadx-custom-preloader' ); ?></span>
			<strong id="velox-status-style-name"><?php echo esc_html( $active_style_info['label'] ); ?></strong>
		</div>
		<div class="velox-pre-status-item">
			<span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span>
			<span class="velox-pre-status-label"><?php esc_html_e( 'Scope:', 'preloadx-custom-preloader' ); ?></span>
			<strong id="velox-status-scope-name"><?php echo esc_html( $scope_modes[ $scope_mode ] ?? $scope_modes['entire_site'] ); ?></strong>
		</div>
		<div class="velox-pre-status-item">
			<span class="dashicons dashicons-clock" aria-hidden="true"></span>
			<span class="velox-pre-status-label"><?php esc_html_e( 'Frequency:', 'preloadx-custom-preloader' ); ?></span>
			<strong id="velox-status-freq-name"><?php echo esc_html( $frequency_modes[ $frequency_mode ] ?? $frequency_modes['always'] ); ?></strong>
		</div>
	</div>

	<div class="velox-pre-main-card">
		<nav class="velox-pre-tabs" id="velox-pre-tabs" aria-label="<?php esc_attr_e( 'Preloader Studio Sections', 'preloadx-custom-preloader' ); ?>">
			<button type="button" class="velox-pre-tab is-active" data-tab="tab-styles">
				<span class="dashicons dashicons-images-alt2" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Preloader Gallery & Sizing', 'preloadx-custom-preloader' ); ?></span>
			</button>
			<button type="button" class="velox-pre-tab" data-tab="tab-canvas">
				<span class="dashicons dashicons-art" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Canvas & Frosted Glass', 'preloadx-custom-preloader' ); ?></span>
			</button>
			<button type="button" class="velox-pre-tab" data-tab="tab-rules">
				<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Display Rules & Frequency', 'preloadx-custom-preloader' ); ?></span>
			</button>
			<button type="button" class="velox-pre-tab" data-tab="tab-transitions">
				<span class="dashicons dashicons-controls-forward" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Transitions & Behavior', 'preloadx-custom-preloader' ); ?></span>
			</button>
		</nav>

		<form method="post" id="velox-preloader-settings-form">
			<?php wp_nonce_field( 'velox_preloader_nonce_action', 'velox_preloader_nonce_field' ); ?>

			<!-- ==================== TAB 1: PRELOADER GALLERY & SIZING ==================== -->
			<div id="tab-styles" class="velox-pre-tab-pane is-active">
				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Choose Preloader Style', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Click any card to select it, preview live changes in real time, and filter by category.', 'preloadx-custom-preloader' ); ?></p>
					</div>
					<div class="velox-pre-cat-pills" id="velox-pre-cat-pills">
						<?php foreach ( $categories as $cat_slug => $cat_label ) : ?>
							<button type="button" class="velox-pre-cat-btn <?php echo 'all' === $cat_slug ? 'is-active' : ''; ?>" data-cat="<?php echo esc_attr( $cat_slug ); ?>">
								<?php echo esc_html( $cat_label ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div id="velox-preloader-gallery" class="velox-pre-gallery">
					<?php foreach ( $preloaders as $key => $meta ) : ?>
						<?php $is_selected = ( $selected === $key ); ?>
						<div
							class="velox-pre-card <?php echo $is_selected ? 'is-selected' : ''; ?>"
							data-value="<?php echo esc_attr( $key ); ?>"
							data-category="<?php echo esc_attr( $meta['category'] ); ?>"
						>
							<div class="velox-pre-card-check" aria-hidden="true">✓</div>
							<div class="velox-pre-card-stage">
								<?php
								if ( $renderer ) {
									echo wp_kses( $renderer->render_overlay_html( $settings, true, $key ), PreloaderRenderer::get_allowed_html_tags() );
								}
								?>
							</div>
							<div class="velox-pre-card-foot">
								<input
									type="radio"
									id="velox-loader-<?php echo esc_attr( $key ); ?>"
									name="settings[selected]"
									value="<?php echo esc_attr( $key ); ?>"
									<?php checked( $selected, $key ); ?>
									class="velox-pre-hidden-radio"
								/>
								<span class="velox-pre-card-title"><?php echo esc_html( $meta['label'] ); ?></span>
								<span class="velox-pre-card-note"><?php echo esc_html( $meta['note'] ); ?></span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<!-- Conditional Fields: Custom Image / SVG Mask -->
				<div class="velox-pre-conditional" id="velox-custom-image-box" style="<?php echo in_array( $selected, array( 'custom-image', 'svg-outline' ), true ) ? '' : 'display:none;'; ?>">
					<div class="velox-pre-field">
						<label for="velox_custom_image"><?php esc_html_e( 'Custom Image / Logo or SVG Mask URL', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-media-row">
							<input
								type="url"
								id="velox_custom_image"
								name="settings[custom_image]"
								value="<?php echo esc_attr( (string) ( $settings['custom_image'] ?? '' ) ); ?>"
								placeholder="https://example.com/logo.svg"
								class="velox-pre-input"
							/>
							<button type="button" class="button velox-pre-btn-secondary velox-media-pick-btn" data-target="velox_custom_image" data-mode="logo">
								<span class="dashicons dashicons-format-image" aria-hidden="true"></span>
								<span><?php esc_html_e( 'Media Library', 'preloadx-custom-preloader' ); ?></span>
							</button>
							<button type="button" class="button velox-pre-btn-ghost velox-media-clear-btn" data-target="velox_custom_image">
								<?php esc_html_e( 'Clear', 'preloadx-custom-preloader' ); ?>
							</button>
						</div>
						<span class="velox-pre-hint"><?php esc_html_e( 'Displayed directly for Custom Image / Logo, or used as a crisp silhouette mask for SVG Outline Mask.', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>

				<!-- Conditional Field: Text Reveal Wordmark -->
				<div class="velox-pre-conditional" id="velox-text-reveal-box" style="<?php echo 'text-reveal' === $selected ? '' : 'display:none;'; ?>">
					<div class="velox-pre-field">
						<label for="velox_text_reveal_text"><?php esc_html_e( 'Reveal Headline Text', 'preloadx-custom-preloader' ); ?></label>
						<input
							type="text"
							id="velox_text_reveal_text"
							name="settings[text_reveal_text]"
							value="<?php echo esc_attr( (string) ( $settings['text_reveal_text'] ?? 'LOADING' ) ); ?>"
							placeholder="LOADING"
							class="velox-pre-input"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Word or brand name animated with a metallic clip-path sweep.', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>

				<hr class="velox-pre-divider" />

				<!-- Accent Color, Optional Tagline & Dimensions -->
				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Accent Color, Optional Tagline & Dimensions', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Adjust loader size, border radius, font scale, accent color, and an optional subtitle shown below any active animation.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-3">
					<div class="velox-pre-field">
						<label for="velox_color"><?php esc_html_e( 'Loader Accent Color', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-color-row">
							<input type="color" id="velox_color" name="settings[color]" value="<?php echo esc_attr( (string) ( $settings['color'] ?? '#38bdf8' ) ); ?>" class="velox-pre-color" />
							<span class="velox-pre-hex" id="velox_color_hex"><?php echo esc_html( (string) ( $settings['color'] ?? '#38bdf8' ) ); ?></span>
						</div>
					</div>

					<div class="velox-pre-field">
						<label for="velox_loading_message"><?php esc_html_e( 'Optional Loading Tagline / Subtitle', 'preloadx-custom-preloader' ); ?></label>
						<input
							type="text"
							id="velox_loading_message"
							name="settings[loading_message]"
							value="<?php echo esc_attr( (string) ( $settings['loading_message'] ?? '' ) ); ?>"
							placeholder="<?php esc_attr_e( 'e.g. Preparing your store…', 'preloadx-custom-preloader' ); ?>"
							class="velox-pre-input"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Displayed subtly beneath any active preloader. Leave blank to hide.', 'preloadx-custom-preloader' ); ?></span>
					</div>

					<div class="velox-pre-field">
						<label for="velox_loading_message_color"><?php esc_html_e( 'Tagline Text Color', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-color-row">
							<input type="color" id="velox_loading_message_color" name="settings[loading_message_color]" value="<?php echo esc_attr( (string) ( $settings['loading_message_color'] ?? '#cbd5e1' ) ); ?>" class="velox-pre-color" />
							<span class="velox-pre-hex" id="velox_loading_message_color_hex"><?php echo esc_html( (string) ( $settings['loading_message_color'] ?? '#cbd5e1' ) ); ?></span>
						</div>
					</div>
				</div>

				<div class="velox-pre-grid-3" style="margin-top:20px;">
					<div class="velox-pre-field">
						<div class="velox-pre-slider-top">
							<label for="velox_loader_size"><?php esc_html_e( 'Loader Size', 'preloadx-custom-preloader' ); ?></label>
							<div class="velox-pre-unit-switch">
								<button type="button" class="velox-unit-btn <?php echo '%' === $size_unit ? 'is-active' : ''; ?>" data-unit="%">%</button>
								<button type="button" class="velox-unit-btn <?php echo 'px' === $size_unit ? 'is-active' : ''; ?>" data-unit="px">px</button>
								<input type="hidden" id="velox_loader_size_unit" name="settings[loader_size_unit]" value="<?php echo esc_attr( $size_unit ); ?>" />
							</div>
							<span class="velox-pre-slider-val" id="velox-size-badge"><?php echo esc_html( $loader_size . $size_unit ); ?></span>
						</div>
						<input
							type="range"
							id="velox_loader_size"
							name="settings[loader_size]"
							min="<?php echo esc_attr( (string) $min_size ); ?>"
							max="<?php echo esc_attr( (string) $max_size ); ?>"
							step="1"
							value="<?php echo esc_attr( (string) $loader_size ); ?>"
							class="velox-pre-range"
						/>
						<span class="velox-pre-hint" id="velox-size-hint">
							<?php
							echo esc_html(
								'%' === $size_unit
									? __( 'Responsive percentage scale (10% to 200%).', 'preloadx-custom-preloader' )
									: __( 'Fixed pixel dimension (20px to 400px).', 'preloadx-custom-preloader' )
							);
							?>
						</span>
					</div>

					<div class="velox-pre-field">
						<div class="velox-pre-slider-top">
							<label for="velox_loader_radius"><?php esc_html_e( 'Corner Radius', 'preloadx-custom-preloader' ); ?></label>
							<span class="velox-pre-slider-val" id="velox-radius-badge"><?php echo esc_html( (string) absint( $settings['loader_radius'] ?? 12 ) ); ?>px</span>
						</div>
						<input
							type="range"
							id="velox_loader_radius"
							name="settings[loader_radius]"
							min="0"
							max="40"
							step="1"
							value="<?php echo esc_attr( (string) absint( $settings['loader_radius'] ?? 12 ) ); ?>"
							class="velox-pre-range"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Applies to square, cube, kinetic grid, progress bars, and logos.', 'preloadx-custom-preloader' ); ?></span>
					</div>

					<div class="velox-pre-field">
						<div class="velox-pre-slider-top">
							<label for="velox_font_size"><?php esc_html_e( 'Typography Scale', 'preloadx-custom-preloader' ); ?></label>
							<span class="velox-pre-slider-val" id="velox-font-badge"><?php echo esc_html( (string) absint( $settings['font_size'] ?? 18 ) ); ?>px</span>
						</div>
						<input
							type="range"
							id="velox_font_size"
							name="settings[font_size]"
							min="12"
							max="48"
							step="1"
							value="<?php echo esc_attr( (string) absint( $settings['font_size'] ?? 18 ) ); ?>"
							class="velox-pre-range"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Controls Text Reveal headline and Progress % typography.', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>
			</div>

			<!-- ==================== TAB 2: CANVAS & FROSTED GLASS ==================== -->
			<div id="tab-canvas" class="velox-pre-tab-pane">
				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Backdrop Canvas Styling', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Customize solid backgrounds, curated gradients, full-screen images, translucency, and frosted glass backdrop blur.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-2">
					<div class="velox-pre-field">
						<label for="velox_bg_type"><?php esc_html_e( 'Background Type', 'preloadx-custom-preloader' ); ?></label>
						<select id="velox_bg_type" name="settings[bg_type]" class="velox-pre-select">
							<?php foreach ( $bg_types as $type_key => $type_label ) : ?>
								<option value="<?php echo esc_attr( $type_key ); ?>" <?php selected( $bg_type, $type_key ); ?>>
									<?php echo esc_html( $type_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="velox-pre-field" id="velox-bg-color-group" style="<?php echo 'color' === $bg_type ? '' : 'display:none;'; ?>">
						<label for="velox_bg_color"><?php esc_html_e( 'Background Color', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-color-row">
							<input type="color" id="velox_bg_color" name="settings[bg_color]" value="<?php echo esc_attr( (string) ( $settings['bg_color'] ?? '#0f172a' ) ); ?>" class="velox-pre-color" />
							<span class="velox-pre-hex" id="velox_bg_color_hex"><?php echo esc_html( (string) ( $settings['bg_color'] ?? '#0f172a' ) ); ?></span>
						</div>
					</div>
				</div>

				<div id="velox-bg-gradient-group" style="margin-top:20px;<?php echo 'gradient' === $bg_type ? '' : 'display:none;'; ?>">
					<label class="velox-pre-block-label"><?php esc_html_e( 'One-Click Curated Gradients', 'preloadx-custom-preloader' ); ?></label>
					<div class="velox-pre-swatch-row">
						<?php foreach ( $gradient_presets as $preset_key => $preset ) : ?>
							<button
								type="button"
								class="velox-pre-swatch"
								data-gradient="<?php echo esc_attr( $preset['css'] ); ?>"
								title="<?php echo esc_attr( $preset['label'] ); ?>"
								style="<?php echo esc_attr( 'background:' . $preset['css'] . ';' ); ?>"
							>
								<span><?php echo esc_html( $preset['label'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="velox-pre-field" style="margin-top:16px;">
						<label for="velox_bg_gradient"><?php esc_html_e( 'Custom CSS Gradient', 'preloadx-custom-preloader' ); ?></label>
						<input
							type="text"
							id="velox_bg_gradient"
							name="settings[bg_gradient]"
							value="<?php echo esc_attr( (string) ( $settings['bg_gradient'] ?? '' ) ); ?>"
							placeholder="linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)"
							class="velox-pre-input"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Supports CSS linear-gradient(), radial-gradient(), or conic-gradient().', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>

				<div id="velox-bg-image-group" style="margin-top:20px;<?php echo 'image' === $bg_type ? '' : 'display:none;'; ?>">
					<div class="velox-pre-field">
						<label for="velox_bg_image"><?php esc_html_e( 'Background Image URL', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-media-row">
							<input
								type="url"
								id="velox_bg_image"
								name="settings[bg_image]"
								value="<?php echo esc_attr( (string) ( $settings['bg_image'] ?? '' ) ); ?>"
								placeholder="https://example.com/backdrop.jpg"
								class="velox-pre-input"
							/>
							<button type="button" class="button velox-pre-btn-secondary velox-media-pick-btn" data-target="velox_bg_image" data-mode="bg">
								<span class="dashicons dashicons-format-image" aria-hidden="true"></span>
								<span><?php esc_html_e( 'Select from Media Library', 'preloadx-custom-preloader' ); ?></span>
							</button>
							<button type="button" class="button velox-pre-btn-ghost velox-media-clear-btn" data-target="velox_bg_image">
								<?php esc_html_e( 'Clear', 'preloadx-custom-preloader' ); ?>
							</button>
						</div>
					</div>
				</div>

				<hr class="velox-pre-divider" />

				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Frosted Glass & Overlay Translucency', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Lower canvas opacity below 100% paired with Backdrop Blur to let page content shine smoothly through a frosted glass overlay.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-2">
					<div class="velox-pre-field">
						<div class="velox-pre-slider-top">
							<label for="velox_bg_opacity"><?php esc_html_e( 'Canvas Opacity', 'preloadx-custom-preloader' ); ?></label>
							<span class="velox-pre-slider-val" id="velox-opacity-badge"><?php echo esc_html( (string) absint( $settings['bg_opacity'] ?? 100 ) ); ?>%</span>
						</div>
						<input
							type="range"
							id="velox_bg_opacity"
							name="settings[bg_opacity]"
							min="20"
							max="100"
							step="1"
							value="<?php echo esc_attr( (string) absint( $settings['bg_opacity'] ?? 100 ) ); ?>"
							class="velox-pre-range"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( '100% is solid opaque. 75%–90% creates a modern glassmorphic veil.', 'preloadx-custom-preloader' ); ?></span>
					</div>

					<div class="velox-pre-field">
						<div class="velox-pre-slider-top">
							<label for="velox_backdrop_blur"><?php esc_html_e( 'Backdrop Glass Blur', 'preloadx-custom-preloader' ); ?></label>
							<span class="velox-pre-slider-val" id="velox-blur-badge"><?php echo esc_html( (string) absint( $settings['backdrop_blur'] ?? 0 ) ); ?>px</span>
						</div>
						<input
							type="range"
							id="velox_backdrop_blur"
							name="settings[backdrop_blur]"
							min="0"
							max="24"
							step="1"
							value="<?php echo esc_attr( (string) absint( $settings['backdrop_blur'] ?? 0 ) ); ?>"
							class="velox-pre-range"
						/>
						<span class="velox-pre-hint" id="velox-blur-hint"><?php esc_html_e( 'Applies CSS backdrop-filter blur while keeping your animation crisp on top.', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>
			</div>

			<!-- ==================== TAB 3: DISPLAY RULES & FREQUENCY ==================== -->
			<div id="tab-rules" class="velox-pre-tab-pane">
				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Display Frequency', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Evaluated synchronously in <head> before paint to prevent single-frame flashes on repeat visits.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-3">
					<?php foreach ( $frequency_modes as $freq_val => $freq_title ) : ?>
						<label class="velox-pre-choice-card <?php echo $frequency_mode === $freq_val ? 'is-checked' : ''; ?>">
							<input
								type="radio"
								name="settings[frequency_mode]"
								value="<?php echo esc_attr( $freq_val ); ?>"
								<?php checked( $frequency_mode, $freq_val ); ?>
							/>
							<div>
								<strong><?php echo esc_html( $freq_title ); ?></strong>
								<span>
									<?php
									if ( 'always' === $freq_val ) {
										esc_html_e( 'Plays on every matching page load.', 'preloadx-custom-preloader' );
									} elseif ( 'session' === $freq_val ) {
										esc_html_e( 'Shown once per open browser tab session.', 'preloadx-custom-preloader' );
									} else {
										esc_html_e( 'Shown once every N hours per visitor browser.', 'preloadx-custom-preloader' );
									}
									?>
								</span>
							</div>
						</label>
					<?php endforeach; ?>
				</div>

				<div class="velox-pre-conditional" id="velox-frequency-hours-box" style="margin-top:16px;<?php echo 'daily' === $frequency_mode ? '' : 'display:none;'; ?>">
					<div class="velox-pre-field" style="max-width:300px;">
						<label for="velox_frequency_hours"><?php esc_html_e( 'Cooldown Window (Hours)', 'preloadx-custom-preloader' ); ?></label>
						<input
							type="number"
							id="velox_frequency_hours"
							name="settings[frequency_hours]"
							min="1"
							max="720"
							value="<?php echo esc_attr( (string) absint( $settings['frequency_hours'] ?? 24 ) ); ?>"
							class="velox-pre-input"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( '1 to 720 hours (e.g. 24 = once daily per visitor).', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>

				<hr class="velox-pre-divider" />

				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Targeting & Path Rules', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Choose where the preloader runs and exclude checkout flows or page-builder previews.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-2">
					<div class="velox-pre-field">
						<label for="velox_scope_mode"><?php esc_html_e( 'Target Scope', 'preloadx-custom-preloader' ); ?></label>
						<select id="velox_scope_mode" name="settings[scope_mode]" class="velox-pre-select">
							<?php foreach ( $scope_modes as $scope_k => $scope_lbl ) : ?>
								<option value="<?php echo esc_attr( $scope_k ); ?>" <?php selected( $scope_mode, $scope_k ); ?>>
									<?php echo esc_html( $scope_lbl ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="velox-pre-field" id="velox-include-paths-box" style="<?php echo 'specific_paths' === $scope_mode ? '' : 'display:none;'; ?>">
						<label for="velox_include_paths"><?php esc_html_e( 'Include URL Paths (One per line, * wildcards supported)', 'preloadx-custom-preloader' ); ?></label>
						<textarea
							id="velox_include_paths"
							name="settings[include_paths]"
							rows="3"
							class="velox-pre-textarea"
							placeholder="/&#10;/shop*&#10;/portfolio/*"
						><?php echo esc_textarea( (string) ( $settings['include_paths'] ?? '' ) ); ?></textarea>
					</div>

					<div class="velox-pre-field">
						<label for="velox_exclude_paths"><?php esc_html_e( 'Exclude URL Paths (Always skipped, * wildcards supported)', 'preloadx-custom-preloader' ); ?></label>
						<textarea
							id="velox_exclude_paths"
							name="settings[exclude_paths]"
							rows="3"
							class="velox-pre-textarea"
							placeholder="/checkout/*&#10;/cart&#10;/my-account/*"
						><?php echo esc_textarea( (string) ( $settings['exclude_paths'] ?? '' ) ); ?></textarea>
					</div>
				</div>

				<div class="velox-pre-toggles" style="margin-top:20px;">
					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[hide_mobile]" id="velox_hide_mobile" value="1" <?php checked( $hide_mobile ); ?> />
						<div>
							<strong><?php esc_html_e( 'Hide on Mobile Viewports (Cache-Safe CSS)', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Uses CSS media queries instead of server user-agent sniffing so page caching plugins never serve wrong device HTML.', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>

					<div class="velox-pre-conditional" id="velox-mobile-bp-box" style="margin-top:0;<?php echo $hide_mobile ? '' : 'display:none;'; ?>">
						<div class="velox-pre-field" style="max-width:340px;">
							<div class="velox-pre-slider-top">
								<label for="velox_mobile_breakpoint"><?php esc_html_e( 'Mobile Max Width Breakpoint', 'preloadx-custom-preloader' ); ?></label>
								<span class="velox-pre-slider-val" id="velox-bp-badge"><?php echo esc_html( (string) absint( $settings['mobile_breakpoint'] ?? 767 ) ); ?>px</span>
							</div>
							<input
								type="range"
								id="velox_mobile_breakpoint"
								name="settings[mobile_breakpoint]"
								min="480"
								max="1024"
								step="1"
								value="<?php echo esc_attr( (string) absint( $settings['mobile_breakpoint'] ?? 767 ) ); ?>"
								class="velox-pre-range"
							/>
						</div>
					</div>

					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[exclude_woocommerce]" value="1" <?php checked( ! empty( $settings['exclude_woocommerce'] ) ); ?> />
						<div>
							<strong><?php esc_html_e( 'Exclude WooCommerce Cart, Checkout & My Account', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Recommended for faster e-commerce checkouts and clean payment gateway redirects.', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>

					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[exclude_builders]" value="1" <?php checked( ! empty( $settings['exclude_builders'] ) ); ?> />
						<div>
							<strong><?php esc_html_e( 'Exclude Page Builders, Customizer & Previews', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Automatically bypasses Elementor, Divi, Bricks, Beaver Builder, Customizer, and draft preview frames.', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>

					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[exclude_logged_in]" value="1" <?php checked( ! empty( $settings['exclude_logged_in'] ) ); ?> />
						<div>
							<strong><?php esc_html_e( 'Exclude Logged-In WordPress Users', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Skip the preloader for signed-in editors, admins, or store customers.', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>
				</div>
			</div>

			<!-- ==================== TAB 4: TRANSITIONS & BEHAVIOR ==================== -->
			<div id="tab-transitions" class="velox-pre-tab-pane">
				<div class="velox-pre-section-head">
					<div>
						<h2><?php esc_html_e( 'Exit Transitions & Smooth Page Navigation', 'preloadx-custom-preloader' ); ?></h2>
						<p><?php esc_html_e( 'Control how the preloader enters on link clicks and animates off screen once the page finishes loading.', 'preloadx-custom-preloader' ); ?></p>
					</div>
				</div>

				<div class="velox-pre-grid-2">
					<div class="velox-pre-field">
						<label for="velox_exit_animation"><?php esc_html_e( 'Exit Transition Animation', 'preloadx-custom-preloader' ); ?></label>
						<div class="velox-pre-media-row">
							<select id="velox_exit_animation" name="settings[exit_animation]" class="velox-pre-select">
								<?php foreach ( $exit_animations as $exit_k => $exit_lbl ) : ?>
									<option value="<?php echo esc_attr( $exit_k ); ?>" <?php selected( (string) ( $settings['exit_animation'] ?? 'fade' ), $exit_k ); ?>>
										<?php echo esc_html( $exit_lbl ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<button type="button" id="velox-btn-test-exit" class="button velox-pre-btn-secondary">
								<span class="dashicons dashicons-controls-play" aria-hidden="true"></span>
								<span><?php esc_html_e( 'Test Exit', 'preloadx-custom-preloader' ); ?></span>
							</button>
						</div>
						<span class="velox-pre-hint"><?php esc_html_e( 'Test how your selected exit transition sweeps away cleanly in full viewport.', 'preloadx-custom-preloader' ); ?></span>
					</div>

					<div class="velox-pre-field">
						<label for="velox_min_load_time"><?php esc_html_e( 'Minimum Display Duration (milliseconds)', 'preloadx-custom-preloader' ); ?></label>
						<input
							type="number"
							id="velox_min_load_time"
							name="settings[min_load_time]"
							min="0"
							max="10000"
							step="100"
							value="<?php echo esc_attr( (string) absint( $settings['min_load_time'] ?? 500 ) ); ?>"
							class="velox-pre-input"
						/>
						<span class="velox-pre-hint"><?php esc_html_e( 'Prevents jarring micro-flashes on ultra-fast connections (0 to 10000ms).', 'preloadx-custom-preloader' ); ?></span>
					</div>
				</div>

				<div class="velox-pre-toggles" style="margin-top:20px;">
					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[enable_page_transitions]" value="1" <?php checked( ! empty( $settings['enable_page_transitions'] ) ); ?> />
						<div>
							<strong><?php esc_html_e( 'Enable Smooth Internal Page Transitions', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Fades in the overlay cleanly when visitors click internal same-origin links, automatically skipping anchors (#), downloads, new tabs, wp-admin, WooCommerce AJAX buttons, and resetting cleanly on browser Back (bfcache).', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>

					<label class="velox-pre-toggle-card">
						<input type="checkbox" name="settings[close_button]" value="1" <?php checked( ! empty( $settings['close_button'] ) ); ?> />
						<div>
							<strong><?php esc_html_e( 'Enable Fallback "Close" Button', 'preloadx-custom-preloader' ); ?></strong>
							<span><?php esc_html_e( 'Displays a dismiss button in the top-right corner after 5 seconds if a slow external script hangs.', 'preloadx-custom-preloader' ); ?></span>
						</div>
					</label>
				</div>
			</div>

			<!-- Action Bar -->
			<div class="velox-pre-action-bar">
				<button type="submit" id="velox-btn-save-main" class="button button-primary velox-pre-btn-primary">
					<span class="dashicons dashicons-saved" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Save Changes', 'preloadx-custom-preloader' ); ?></span>
				</button>
				<div id="velox-save-feedback" class="velox-pre-feedback" role="status" aria-live="polite" style="display:none;"></div>
			</div>
		</form>
	</div>

	<div class="velox-pre-footer">
		<span>
			<a href="<?php echo esc_url( 'https://veloxsoft.net/' ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'VeloX Suite', 'preloadx-custom-preloader' ); ?>
			</a>
		</span>
		<span>
			<a href="<?php echo esc_url( 'https://vishwas.me/' ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( '</> VR', 'preloadx-custom-preloader' ); ?>
			</a>
		</span>
	</div>
</div>

<!-- Full-Screen Live Preview Overlay -->
<div id="velox-fullscreen-preview-stage" class="velox-pre-fs-stage" style="display:none;" aria-modal="true" role="dialog">
	<div class="velox-pre-fs-toolbar">
		<span id="velox-fs-hint" class="velox-pre-fs-hint"></span>
		<div class="velox-pre-fs-btns">
			<button type="button" id="velox-fs-replay" class="button velox-pre-btn-secondary"></button>
			<button type="button" id="velox-fs-close" class="button button-primary velox-pre-btn-primary"></button>
		</div>
	</div>
	<div id="velox-fs-mount"></div>
</div>
