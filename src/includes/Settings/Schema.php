<?php
/**
 * Settings schema, defaults, loader registry, and preset definitions.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Class Schema
 *
 * Central registry for VeloX – Custom Preloader options, animations, gradients,
 * frequency options, scope targets, and exit transitions.
 */
class Schema {

	/**
	 * Consolidated v2.0.0 option key in wp_options.
	 */
	const OPTION_NAME = 'velox_preloader_settings';

	/**
	 * Installed schema version option key.
	 */
	const VERSION_OPTION = 'velox_preloader_version';

	/**
	 * Migration admin notice transient key.
	 */
	const MIGRATION_NOTICE_TRANSIENT = 'velox_preloader_migrated_notice';

	/**
	 * Legacy v1.x single option keys mapped on upgrade.
	 */
	const LEGACY_KEYS = array(
		'preloadx_selected',
		'preloadx_color',
		'preloadx_bgcolor',
		'preloadx_bggradient',
		'preloadx_bgimage',
		'preloadx_bgtype',
		'preloadx_loader_size_unit',
		'preloadx_loader_size',
		'preloadx_loader_radius',
		'preloadx_font_size',
		'preloadx_custom_image',
		'preloadx_text_reveal_text',
		'preloadx_hide_mobile',
		'preloadx_homepage_only',
		'preloadx_exit_animation',
		'preloadx_min_load_time',
		'preloadx_close_button',
	);

	/**
	 * Returns complete default settings for v2.0.0.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_defaults(): array {
		return array(
			// Preloader & Dimensions.
			'selected'                => 'none',
			'color'                   => '#38bdf8',
			'loader_size_unit'        => '%',
			'loader_size'             => 100,
			'loader_radius'           => 12,
			'font_size'               => 18,
			'custom_image'            => '',
			'text_reveal_text'        => 'LOADING',
			'loading_message'         => '',
			'loading_message_color'   => '#cbd5e1',

			// Background & Frosted Glass.
			'bg_type'                 => 'color',
			'bg_color'                => '#0f172a',
			'bg_gradient'             => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)',
			'bg_image'                => '',
			'bg_opacity'              => 100,
			'backdrop_blur'           => 0,

			// Display Rules & Frequency.
			'frequency_mode'          => 'always',
			'frequency_hours'         => 24,
			'scope_mode'              => 'entire_site',
			'include_paths'           => '',
			'exclude_paths'           => '',
			'hide_mobile'             => 0,
			'mobile_breakpoint'       => 767,
			'exclude_logged_in'       => 0,
			'exclude_woocommerce'     => 1,
			'exclude_builders'        => 1,

			// Transitions & Behavior.
			'exit_animation'          => 'fade',
			'min_load_time'           => 500,
			'enable_page_transitions' => 0,
			'close_button'            => 0,
		);
	}

	/**
	 * Returns all 21 preloader choices with human labels and category badges.
	 *
	 * @return array<string, array{label: string, category: string, note: string}>
	 */
	public static function get_preloaders(): array {
		return array(
			'none'            => array(
				'label'    => __( 'None (Disabled)', 'preloadx-custom-preloader' ),
				'category' => 'system',
				'note'     => __( 'No overlay rendered on frontend.', 'preloadx-custom-preloader' ),
			),
			'classic-spinner' => array(
				'label'    => __( 'Classic Spinner', 'preloadx-custom-preloader' ),
				'category' => 'minimal',
				'note'     => __( 'Lightweight rotating ring border.', 'preloadx-custom-preloader' ),
			),
			'dual-arcs'       => array(
				'label'    => __( 'Dual Concentric Arcs', 'preloadx-custom-preloader' ),
				'category' => 'minimal',
				'note'     => __( 'Counter-rotating sleek nested arcs.', 'preloadx-custom-preloader' ),
			),
			'pulse-ring'      => array(
				'label'    => __( 'Pulse Ring', 'preloadx-custom-preloader' ),
				'category' => 'minimal',
				'note'     => __( 'Soft expanding radial sonar pulse.', 'preloadx-custom-preloader' ),
			),
			'double-bounce'   => array(
				'label'    => __( 'Double Bounce', 'preloadx-custom-preloader' ),
				'category' => 'minimal',
				'note'     => __( 'Harmonic counter-phase spheres.', 'preloadx-custom-preloader' ),
			),
			'wave-dots'       => array(
				'label'    => __( 'Wave Dots', 'preloadx-custom-preloader' ),
				'category' => 'minimal',
				'note'     => __( 'Three rhythmic bouncing dots.', 'preloadx-custom-preloader' ),
			),
			'spinning-square' => array(
				'label'    => __( 'Spinning Square', 'preloadx-custom-preloader' ),
				'category' => 'geometric',
				'note'     => __( '3D perspective plane flip.', 'preloadx-custom-preloader' ),
			),
			'rotating-chase'  => array(
				'label'    => __( 'Rotating Chase', 'preloadx-custom-preloader' ),
				'category' => 'geometric',
				'note'     => __( 'Orbiting trailing dot ring.', 'preloadx-custom-preloader' ),
			),
			'kinetic-grid'    => array(
				'label'    => __( 'Kinetic Pulse Grid', 'preloadx-custom-preloader' ),
				'category' => 'geometric',
				'note'     => __( 'Staggered 3x3 harmonic block matrix.', 'preloadx-custom-preloader' ),
			),
			'progress-bar'    => array(
				'label'    => __( 'Real Progress Bar', 'preloadx-custom-preloader' ),
				'category' => 'progress',
				'note'     => __( 'Live DOM/resource load bar + %.', 'preloadx-custom-preloader' ),
			),
			'sliding-beam'    => array(
				'label'    => __( 'Indeterminate Beam', 'preloadx-custom-preloader' ),
				'category' => 'progress',
				'note'     => __( 'Minimal sweeping light bar capsule.', 'preloadx-custom-preloader' ),
			),
			'equalizer-wave'  => array(
				'label'    => __( 'Equalizer Wave', 'preloadx-custom-preloader' ),
				'category' => 'motion',
				'note'     => __( 'Rhythmic audio frequency wave bars.', 'preloadx-custom-preloader' ),
			),
			'morphing-blob'   => array(
				'label'    => __( 'Morphing Fluid Blob', 'preloadx-custom-preloader' ),
				'category' => 'motion',
				'note'     => __( 'Organic shape-shifting liquid orb.', 'preloadx-custom-preloader' ),
			),
			'bouncing-shadow' => array(
				'label'    => __( '3D Floating Shadow', 'preloadx-custom-preloader' ),
				'category' => 'motion',
				'note'     => __( 'Levitating tile with dynamic shadow.', 'preloadx-custom-preloader' ),
			),
			'infinity-loop'   => array(
				'label'    => __( 'Infinity Loop', 'preloadx-custom-preloader' ),
				'category' => 'futuristic',
				'note'     => __( 'Luminous SVG laser comet path.', 'preloadx-custom-preloader' ),
			),
			'isometric-cube'  => array(
				'label'    => __( '3D Isometric Cube', 'preloadx-custom-preloader' ),
				'category' => 'futuristic',
				'note'     => __( 'Perspective folding geometric cube.', 'preloadx-custom-preloader' ),
			),
			'orbital-ring'    => array(
				'label'    => __( '3D Celestial Orbit', 'preloadx-custom-preloader' ),
				'category' => 'futuristic',
				'note'     => __( 'Tilted elliptical orbit satellites.', 'preloadx-custom-preloader' ),
			),
			'radar-scanner'   => array(
				'label'    => __( 'Neon Radar Scanner', 'preloadx-custom-preloader' ),
				'category' => 'futuristic',
				'note'     => __( 'Rotating sweep fan & target ring.', 'preloadx-custom-preloader' ),
			),
			'text-reveal'     => array(
				'label'    => __( 'Cinematic Text Reveal', 'preloadx-custom-preloader' ),
				'category' => 'brand',
				'note'     => __( 'Clip-path sweeping brand typography.', 'preloadx-custom-preloader' ),
			),
			'svg-outline'     => array(
				'label'    => __( 'SVG Outline Mask', 'preloadx-custom-preloader' ),
				'category' => 'brand',
				'note'     => __( 'Animated silhouette of custom logo.', 'preloadx-custom-preloader' ),
			),
			'custom-image'    => array(
				'label'    => __( 'Custom Image / Logo', 'preloadx-custom-preloader' ),
				'category' => 'brand',
				'note'     => __( 'Breathing uploaded logo or icon.', 'preloadx-custom-preloader' ),
			),
		);
	}

	/**
	 * Returns supported background types.
	 *
	 * @return array<string, string>
	 */
	public static function get_background_types(): array {
		return array(
			'color'    => __( 'Solid Color', 'preloadx-custom-preloader' ),
			'gradient' => __( 'CSS Gradient', 'preloadx-custom-preloader' ),
			'image'    => __( 'Custom Background Image', 'preloadx-custom-preloader' ),
		);
	}

	/**
	 * Returns one-click curated gradient presets.
	 *
	 * @return array<string, array{label: string, css: string}>
	 */
	public static function get_gradient_presets(): array {
		return array(
			'midnight-ocean' => array(
				'label' => __( 'Midnight Ocean', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)',
			),
			'deep-indigo'    => array(
				'label' => __( 'Deep Indigo', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #090d16 0%, #312e81 100%)',
			),
			'obsidian-frost' => array(
				'label' => __( 'Obsidian Frost', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #111827 0%, #334155 100%)',
			),
			'velvet-emerald' => array(
				'label' => __( 'Velvet Emerald', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #064e3b 0%, #0f172a 100%)',
			),
			'soft-cloud'     => array(
				'label' => __( 'Clean Light Cloud', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #f8fafc 0%, #dbeafe 100%)',
			),
			'sunset-aurora'  => array(
				'label' => __( 'Sunset Aurora', 'preloadx-custom-preloader' ),
				'css'   => 'linear-gradient(135deg, #1e1b4b 0%, #9d174d 100%)',
			),
		);
	}

	/**
	 * Returns supported exit transition animations.
	 *
	 * @return array<string, string>
	 */
	public static function get_exit_animations(): array {
		return array(
			'fade'          => __( 'Fade Out', 'preloadx-custom-preloader' ),
			'slide-up'      => __( 'Slide Up Curtain', 'preloadx-custom-preloader' ),
			'split'         => __( 'Horizontal Center Split', 'preloadx-custom-preloader' ),
			'diagonal-wipe' => __( 'Diagonal Wipe', 'preloadx-custom-preloader' ),
			'scale-out'     => __( 'Scale Out Zoom', 'preloadx-custom-preloader' ),
		);
	}

	/**
	 * Returns display frequency modes.
	 *
	 * @return array<string, string>
	 */
	public static function get_frequency_modes(): array {
		return array(
			'always'  => __( 'Every Page Load', 'preloadx-custom-preloader' ),
			'session' => __( 'Once Per Browser Session', 'preloadx-custom-preloader' ),
			'daily'   => __( 'Cooldown Window (Every N Hours)', 'preloadx-custom-preloader' ),
		);
	}

	/**
	 * Returns page targeting scope modes.
	 *
	 * @return array<string, string>
	 */
	public static function get_scope_modes(): array {
		return array(
			'entire_site'    => __( 'Entire Website (With Optional Exclusions)', 'preloadx-custom-preloader' ),
			'homepage_only'  => __( 'Homepage / Front Page Only', 'preloadx-custom-preloader' ),
			'specific_paths' => __( 'Specific URL Paths Only', 'preloadx-custom-preloader' ),
		);
	}
}
