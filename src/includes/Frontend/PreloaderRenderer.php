<?php
/**
 * Preloader markup, critical inline CSS/frequency guard, and asset renderer.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Frontend;

use VeloX\Preloader\Settings\Repository;
use VeloX\Preloader\Settings\Sanitizer;

defined( 'ABSPATH' ) || exit;

/**
 * Class PreloaderRenderer
 *
 * Renders the pure-CSS preloader overlay, critical head styles, frequency guard,
 * and shared HTML markup across frontend requests and admin live previews.
 */
class PreloaderRenderer {

	/**
	 * Settings repository.
	 *
	 * @var Repository
	 */
	private $repository;

	/**
	 * Request-level cache of RuleEvaluator result.
	 *
	 * @var bool|null
	 */
	private $should_render_cache = null;

	/**
	 * Constructor.
	 *
	 * @param Repository $repository Settings repository.
	 */
	public function __construct( Repository $repository ) {
		$this->repository = $repository;
	}

	/**
	 * Registers public WordPress hooks.
	 *
	 * @return void
	 */
	public function register_hooks(): void {
		add_action( 'wp_head', array( $this, 'render_head_shield' ), 1 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ), 1 );
		add_action( 'wp_body_open', array( $this, 'render_body_preloader' ), 1 );
	}

	/**
	 * Determines whether the preloader should execute on the current frontend request.
	 *
	 * @return bool
	 */
	public function should_render(): bool {
		if ( null === $this->should_render_cache ) {
			$this->should_render_cache = RuleEvaluator::should_render( $this->repository->all() );
		}

		return $this->should_render_cache;
	}

	/**
	 * Prints lightweight noscript fallback and synchronous frequency skip shield early in <head>
	 * to prevent white flash (FOUC) or single-frame flicker when returning within cooldown windows.
	 *
	 * @return void
	 */
	public function render_head_shield(): void {
		if ( ! $this->should_render() ) {
			return;
		}

		$settings       = $this->repository->all();
		$frequency_mode = (string) ( $settings['frequency_mode'] ?? 'always' );
		$frequency_hrs  = max( 1, absint( $settings['frequency_hours'] ?? 24 ) );

		echo '<noscript><style>.velox-preloader,.pxpreloader{display:none!important;}</style></noscript>' . "\n";

		if ( 'always' !== $frequency_mode ) {
			$script = $this->build_head_frequency_script( $frequency_mode, $frequency_hrs );
			if ( function_exists( 'wp_print_inline_script_tag' ) ) {
				wp_print_inline_script_tag( $script, array( 'id' => 'velox-preloader-freq-guard' ) );
			}
		}
	}

	/**
	 * Enqueues public stylesheet, inline dynamic variables, and zero-jQuery public script.
	 *
	 * @return void
	 */
	public function enqueue_public_assets(): void {
		$settings    = $this->repository->all();
		$render_load = $this->should_render();
		$transitions = ! empty( $settings['enable_page_transitions'] ) && 'none' !== (string) $settings['selected'];

		if ( ! $render_load && ! $transitions ) {
			return;
		}

		$this->enqueue_core_style( $settings );

		wp_enqueue_script(
			'velox-preloader-public',
			VELOX_PRELOADER_URL . 'public/js/velox-preloader.js',
			array(),
			VELOX_PRELOADER_VERSION,
			true
		);

		wp_localize_script(
			'velox-preloader-public',
			'veloxPreloaderConfig',
			array(
				'selected'        => (string) ( $settings['selected'] ?? 'none' ),
				'exitAnimation'   => (string) ( $settings['exit_animation'] ?? 'fade' ),
				'minLoadTime'     => absint( $settings['min_load_time'] ?? 500 ),
				'closeButton'     => ! empty( $settings['close_button'] ),
				'hideMobile'      => ! empty( $settings['hide_mobile'] ),
				'mobileBp'        => absint( $settings['mobile_breakpoint'] ?? 767 ),
				'pageTransitions' => $transitions,
				'frequencyMode'   => (string) ( $settings['frequency_mode'] ?? 'always' ),
				'frequencyHours'  => max( 1, absint( $settings['frequency_hours'] ?? 24 ) ),
				'adminUrl'        => admin_url(),
				'loginUrl'        => wp_login_url(),
			)
		);
	}

	/**
	 * Outputs preloader overlay HTML directly at wp_body_open when active for this page.
	 *
	 * @return void
	 */
	public function render_body_preloader(): void {
		if ( ! $this->should_render() ) {
			return;
		}

		$settings = $this->repository->all();
		$html     = $this->render_overlay_html( $settings, false );

		echo wp_kses( $html, self::get_allowed_html_tags() );
	}

	/**
	 * Enqueues shared core CSS stylesheet and attaches dynamic CSS custom properties.
	 * Used by both public frontend and WP Admin live gallery/studio preview.
	 *
	 * @param array<string, mixed> $settings Sanitized plugin settings.
	 * @return void
	 */
	public function enqueue_core_style( array $settings ): void {
		wp_enqueue_style(
			'velox-preloader-core',
			VELOX_PRELOADER_URL . 'public/css/velox-preloader.css',
			array(),
			VELOX_PRELOADER_VERSION,
			'all'
		);

		$inline_css = $this->build_dynamic_css( $settings );
		wp_add_inline_style( 'velox-preloader-core', $inline_css );
	}

	/**
	 * Builds synchronous head JS snippet enforcing once-per-session or cooldown frequency rules.
	 *
	 * @param string $mode  Frequency mode ('session' or 'daily').
	 * @param int    $hours Cooldown duration in hours.
	 * @return string
	 */
	public function build_head_frequency_script( string $mode, int $hours ): string {
		if ( 'session' === $mode ) {
			return '(function(){try{'
				. 'if(window.sessionStorage&&sessionStorage.getItem("velox_preloader_seen")==="1"){'
				. 'document.documentElement.classList.add("velox-preloader-skip");'
				. '}else if(window.sessionStorage){sessionStorage.setItem("velox_preloader_seen","1");}'
				. '}catch(e){}})();';
		}

		$ms = max( 1, $hours ) * 3600000;
		return '(function(){try{'
			. 'if(!window.localStorage)return;'
			. 'var k="velox_preloader_ts",now=Date.now(),prev=parseInt(localStorage.getItem(k)||"0",10);'
			. 'if(prev&&(now-prev)<' . $ms . '){'
			. 'document.documentElement.classList.add("velox-preloader-skip");'
			. '}else{localStorage.setItem(k,String(now));}'
			. '}catch(e){}})();';
	}

	/**
	 * Builds complete dynamic CSS custom properties and background styling cleanly.
	 * Fixes legacy v1.1.0 esc_attr() CSS quoting issues completely.
	 *
	 * @param array<string, mixed> $settings Sanitized settings.
	 * @return string
	 */
	public function build_dynamic_css( array $settings ): string {
		$color        = Sanitizer::sanitize_hex( $settings['color'] ?? '#38bdf8', '#38bdf8' );
		$msg_color    = Sanitizer::sanitize_hex( $settings['loading_message_color'] ?? '#cbd5e1', '#cbd5e1' );
		$size_unit    = '%' === ( $settings['loader_size_unit'] ?? '%' ) ? '%' : 'px';
		$size_val     = absint( $settings['loader_size'] ?? ( '%' === $size_unit ? 100 : 60 ) );
		$radius       = absint( $settings['loader_radius'] ?? 12 );
		$font_size    = absint( $settings['font_size'] ?? 18 );
		$blur_px      = absint( $settings['backdrop_blur'] ?? 0 );
		$bg_props     = $this->build_canvas_background_css( $settings );
		$mask_raw     = isset( $settings['custom_image'] ) ? esc_url_raw( (string) $settings['custom_image'] ) : '';
		$mask_safe    = str_replace( array( "'", '"', '(', ')', '\\' ), '', $mask_raw );
		$mask_css_val = '' !== $mask_safe ? 'url("' . $mask_safe . '")' : 'none';

		if ( '%' === $size_unit ) {
			$public_size  = 'clamp(24px, calc(15vmin * (' . $size_val . ' / 100)), 400px)';
			$preview_size = 'clamp(20px, calc(60px * (' . $size_val . ' / 100)), 120px)';
		} else {
			$public_size  = $size_val . 'px';
			$preview_size = 'clamp(20px, ' . $size_val . 'px, 120px)';
		}

		$css = 'html.velox-preloader-skip .velox-preloader,html.velox-preloader-skip .pxpreloader{display:none!important;}'
			. ':root{'
			. '--preloader-color:' . $color . ';'
			. '--velox-msg-color:' . $msg_color . ';'
			. '--preloader-size:' . $public_size . ';'
			. '--preloader-radius:' . $radius . 'px;'
			. '--preloader-font-size:' . $font_size . 'px;'
			. '--velox-svg-mask:' . $mask_css_val . ';'
			. '}'
			. '.velox-preloader-preview,.pxpreloader-preview{--preloader-size:' . $preview_size . ';}'
			. '.velox-preloader,.velox-preloader-preview{-webkit-backdrop-filter:blur(' . $blur_px . 'px);backdrop-filter:blur(' . $blur_px . 'px);}'
			. '.velox-preloader-backdrop,.velox-preloader-preview-backdrop{' . $bg_props . '}';

		if ( ! empty( $settings['hide_mobile'] ) ) {
			$bp   = min( 1024, max( 480, absint( $settings['mobile_breakpoint'] ?? 767 ) ) );
			$css .= '@media screen and (max-width:' . $bp . 'px){.velox-preloader,.pxpreloader{display:none!important;}}';
		}

		return wp_strip_all_tags( $css );
	}

	/**
	 * Builds sanitized CSS declarations for background color, gradient, image, and opacity.
	 *
	 * @param array<string, mixed> $settings Sanitized settings.
	 * @return string
	 */
	public function build_canvas_background_css( array $settings ): string {
		$bg_type  = (string) ( $settings['bg_type'] ?? 'color' );
		$bg_color = Sanitizer::sanitize_hex( $settings['bg_color'] ?? '#0f172a', '#0f172a' );
		$opacity  = min( 100, max( 20, absint( $settings['bg_opacity'] ?? 100 ) ) );

		if ( 'color' === $bg_type ) {
			return 'background:' . self::hex_to_rgba( $bg_color, $opacity ) . ';opacity:1;';
		}

		$alpha = round( $opacity / 100, 2 );

		if ( 'gradient' === $bg_type ) {
			$grad = Sanitizer::sanitize_css_gradient( $settings['bg_gradient'] ?? '', 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)' );
			return 'background:' . ( '' !== $grad ? $grad : $bg_color ) . ';opacity:' . $alpha . ';';
		}

		$raw_url   = isset( $settings['bg_image'] ) ? esc_url_raw( (string) $settings['bg_image'] ) : '';
		$safe_url  = str_replace( array( "'", '"', '(', ')', '\\' ), '', $raw_url );
		$bg_output = 'background-color:' . $bg_color . ';';

		if ( '' !== $safe_url ) {
			$bg_output .= 'background-image:url("' . $safe_url . '");background-size:cover;background-position:center center;background-repeat:no-repeat;';
		}

		return $bg_output . 'opacity:' . $alpha . ';';
	}

	/**
	 * Converts 6-digit hex color to CSS hex or rgba() according to percentage opacity.
	 *
	 * @param string $hex     Hex color string.
	 * @param int    $opacity Opacity percentage (20-100).
	 * @return string
	 */
	public static function hex_to_rgba( string $hex, int $opacity ): string {
		$hex = Sanitizer::sanitize_hex( $hex, '#0f172a' );
		if ( $opacity >= 100 ) {
			return $hex;
		}

		$clean = ltrim( $hex, '#' );
		$r     = hexdec( substr( $clean, 0, 2 ) );
		$g     = hexdec( substr( $clean, 2, 2 ) );
		$b     = hexdec( substr( $clean, 4, 2 ) );
		$alpha = round( $opacity / 100, 2 );

		return sprintf( 'rgba(%d,%d,%d,%s)', $r, $g, $b, (string) $alpha );
	}

	/**
	 * Renders full overlay wrapper HTML for either public site or admin card/fullscreen preview.
	 *
	 * @param array<string, mixed> $settings   Plugin settings.
	 * @param bool                 $is_preview Whether rendering inside WP Admin preview.
	 * @param string|null          $override   Optional loader key override (e.g. for gallery cards).
	 * @return string
	 */
	public function render_overlay_html( array $settings, bool $is_preview = false, ?string $override = null ): string {
		$selected = null !== $override ? $override : (string) ( $settings['selected'] ?? 'none' );
		$wrapper  = $is_preview ? 'velox-preloader-preview pxpreloader-preview' : 'velox-preloader pxpreloader';
		$bg_class = $is_preview ? 'velox-preloader-preview-backdrop' : 'velox-preloader-backdrop';

		$inner = $this->render_loader_inner_html( $selected, $settings );
		$msg   = isset( $settings['loading_message'] ) ? trim( (string) $settings['loading_message'] ) : '';

		$msg_html = '';
		if ( '' !== $msg && 'none' !== $selected && ! $is_preview ) {
			$msg_html = '<div class="velox-preloader-message">' . esc_html( $msg ) . '</div>';
		}

		$close_html = '';
		if ( ! $is_preview && ! empty( $settings['close_button'] ) ) {
			$close_html = '<button type="button" id="velox-preloader-close-btn" class="velox-preloader-close-btn" style="display:none;" aria-label="' . esc_attr__( 'Dismiss preloader', 'preloadx-custom-preloader' ) . '">'
				. esc_html__( 'Close', 'preloadx-custom-preloader' )
				. '</button>';
		}

		$attrs = $is_preview
			? ''
			: ' role="status" aria-live="polite" aria-label="' . esc_attr__( 'Page loading', 'preloadx-custom-preloader' ) . '"';

		return '<div class="' . esc_attr( $wrapper ) . '"' . $attrs . '>'
			. '<div class="' . esc_attr( $bg_class ) . '" aria-hidden="true"></div>'
			. '<div class="velox-preloader-stage">' . $inner . $msg_html . '</div>'
			. $close_html
			. '</div>';
	}

	/**
	 * Generates inner HTML markup for any of the 21 preloader options.
	 *
	 * @param string               $selected Loader identifier.
	 * @param array<string, mixed> $settings Sanitized settings.
	 * @return string
	 */
	public function render_loader_inner_html( string $selected, array $settings ): string {
		$text_reveal  = isset( $settings['text_reveal_text'] ) && '' !== trim( (string) $settings['text_reveal_text'] )
			? (string) $settings['text_reveal_text']
			: 'LOADING';
		$custom_image = isset( $settings['custom_image'] ) ? trim( (string) $settings['custom_image'] ) : '';

		switch ( $selected ) {
			case 'none':
				return '<div id="no-loader" class="velox-no-loader"><span class="velox-none-label">' . esc_html__( 'Disabled', 'preloadx-custom-preloader' ) . '</span></div>';

			case 'classic-spinner':
				return '<div id="classic-spinner-loader"><div class="px-classic-spinner"></div></div>';

			case 'dual-arcs':
				return '<div id="dual-arcs-loader"><div class="vx-dual-arcs"><span class="vx-arc-outer"></span><span class="vx-arc-inner"></span></div></div>';

			case 'pulse-ring':
				return '<div id="pulse-ring-loader"><div class="px-pulse-ring"></div></div>';

			case 'double-bounce':
				return '<div id="double-bounce-loader"><div class="px-double-bounce1"></div><div class="px-double-bounce2"></div></div>';

			case 'wave-dots':
				return '<div id="wave-dots-loader"><div class="px-wave-dot"></div><div class="px-wave-dot"></div><div class="px-wave-dot"></div></div>';

			case 'spinning-square':
				return '<div id="spinning-square-loader"><div class="px-spinning-square"></div></div>';

			case 'rotating-chase':
				return '<div id="rotating-chase-loader">'
					. '<div class="px-chase-dot"></div><div class="px-chase-dot"></div><div class="px-chase-dot"></div>'
					. '<div class="px-chase-dot"></div><div class="px-chase-dot"></div><div class="px-chase-dot"></div>'
					. '</div>';

			case 'kinetic-grid':
				return '<div id="kinetic-grid-loader"><div class="vx-kinetic-grid">'
					. '<span></span><span></span><span></span>'
					. '<span></span><span></span><span></span>'
					. '<span></span><span></span><span></span>'
					. '</div></div>';

			case 'progress-bar':
				return '<div id="progress-bar-loader">'
					. '<div class="px-progress-track"><div class="px-progress-fill" id="px-progress-bar"></div></div>'
					. '<div class="px-progress-text" id="px-progress-text">0%</div>'
					. '</div>';

			case 'sliding-beam':
				return '<div id="sliding-beam-loader"><div class="vx-beam-track"><div class="vx-beam-bar"></div></div></div>';

			case 'equalizer-wave':
				return '<div id="equalizer-wave-loader"><div class="px-equalizer">'
					. '<span class="px-eq-bar"></span><span class="px-eq-bar"></span><span class="px-eq-bar"></span>'
					. '<span class="px-eq-bar"></span><span class="px-eq-bar"></span>'
					. '</div></div>';

			case 'morphing-blob':
				return '<div id="morphing-blob-loader"><div class="px-blob"></div></div>';

			case 'bouncing-shadow':
				return '<div id="bouncing-shadow-loader"><div class="vx-float-wrap"><div class="vx-float-cube"></div><div class="vx-float-shadow"></div></div></div>';

			case 'infinity-loop':
				return '<div id="infinity-loop-loader"><svg class="px-infinity-svg" viewBox="0 0 100 50">'
					. '<path class="px-inf-bg" d="M 50,25 C 65,10 90,10 90,25 C 90,40 65,40 50,25 C 35,10 10,10 10,25 C 10,40 35,40 50,25 Z" />'
					. '<path class="px-inf-trail" d="M 50,25 C 65,10 90,10 90,25 C 90,40 65,40 50,25 C 35,10 10,10 10,25 C 10,40 35,40 50,25 Z" />'
					. '<path class="px-inf-head" d="M 50,25 C 65,10 90,10 90,25 C 90,40 65,40 50,25 C 35,10 10,10 10,25 C 10,40 35,40 50,25 Z" />'
					. '</svg></div>';

			case 'isometric-cube':
				return '<div id="isometric-cube-loader"><div class="px-iso-cube">'
					. '<div class="px-iso-side px-iso-top"></div>'
					. '<div class="px-iso-side px-iso-left"></div>'
					. '<div class="px-iso-side px-iso-right"></div>'
					. '</div></div>';

			case 'orbital-ring':
				return '<div id="orbital-ring-loader"><div class="px-orbit-wrap">'
					. '<div class="px-orbit-nucleus"></div>'
					. '<div class="px-orbit-track px-orbit-track-1"><div class="px-orbit-satellite"></div></div>'
					. '<div class="px-orbit-track px-orbit-track-2"><div class="px-orbit-satellite"></div></div>'
					. '<div class="px-orbit-track px-orbit-track-3"><div class="px-orbit-satellite"></div></div>'
					. '</div></div>';

			case 'radar-scanner':
				return '<div id="radar-scanner-loader"><div class="px-radar">'
					. '<div class="px-radar-sweep"></div><div class="px-radar-ring"></div><div class="px-radar-center"></div>'
					. '</div></div>';

			case 'text-reveal':
				return '<div id="text-reveal-loader"><div class="px-text-reveal" data-text="' . esc_attr( $text_reveal ) . '">' . esc_html( $text_reveal ) . '</div></div>';

			case 'svg-outline':
				if ( '' !== $custom_image ) {
					return '<div id="svg-outline-loader"><div class="px-svg-mask"></div></div>';
				}
				return '<div id="svg-outline-loader"><div class="px-svg-mask-placeholder">' . esc_html__( 'Upload SVG / Mask', 'preloadx-custom-preloader' ) . '</div></div>';

			case 'custom-image':
				if ( '' !== $custom_image ) {
					return '<div id="custom-image-loader"><img src="' . esc_url( $custom_image ) . '" alt="' . esc_attr__( 'Loading…', 'preloadx-custom-preloader' ) . '" class="px-custom-img" /></div>';
				}
				return '<div id="custom-image-loader"><span class="px-custom-img-placeholder">' . esc_html__( 'Custom Logo', 'preloadx-custom-preloader' ) . '</span></div>';

			default:
				return '';
		}
	}

	/**
	 * Returns strict wp_kses() allowlist covering all CSS, SVG, message, and dismiss controls.
	 *
	 * @return array<string, array<string, array<int, string>>>
	 */
	public static function get_allowed_html_tags(): array {
		return array(
			'div'    => array(
				'class'       => array(),
				'id'          => array(),
				'style'       => array(),
				'data-text'   => array(),
				'role'        => array(),
				'aria-live'   => array(),
				'aria-label'  => array(),
				'aria-hidden' => array(),
			),
			'span'   => array(
				'class' => array(),
				'style' => array(),
			),
			'button' => array(
				'type'       => array(),
				'id'         => array(),
				'class'      => array(),
				'style'      => array(),
				'aria-label' => array(),
			),
			'img'    => array(
				'src'   => array(),
				'alt'   => array(),
				'class' => array(),
				'style' => array(),
			),
			'svg'    => array(
				'class'               => array(),
				'viewBox'             => array(),
				'preserveAspectRatio' => array(),
				'xmlns'               => array(),
				'style'               => array(),
			),
			'g'      => array(
				'transform' => array(),
				'style'     => array(),
			),
			'path'   => array(
				'id'                => array(),
				'class'             => array(),
				'stroke-dasharray'  => array(),
				'stroke-dashoffset' => array(),
				'd'                 => array(),
				'style'             => array(),
				'stroke-width'      => array(),
				'stroke-linecap'    => array(),
				'stroke-linejoin'   => array(),
				'pathLength'        => array(),
				'fill'              => array(),
				'stroke'            => array(),
				'opacity'           => array(),
			),
		);
	}
}
