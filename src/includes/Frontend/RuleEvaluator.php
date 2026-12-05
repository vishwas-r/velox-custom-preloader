<?php
/**
 * Frontend display rule and exclusion evaluator for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Class RuleEvaluator
 *
 * Determines whether the preloader should render on the current request based
 * on scope targeting, URL include/exclude patterns, page builders, WooCommerce
 * transactional routes, and user login state.
 */
class RuleEvaluator {

	/**
	 * Evaluates whether the preloader should render for the active request/context.
	 *
	 * @param array<string, mixed> $settings Sanitized plugin settings.
	 * @param array<string, mixed> $context  Optional explicit request context for unit testing.
	 * @return bool
	 */
	public static function should_render( array $settings, array $context = array() ): bool {
		$selected = isset( $settings['selected'] ) ? (string) $settings['selected'] : 'none';
		if ( '' === $selected || 'none' === $selected ) {
			return false;
		}

		$is_admin = array_key_exists( 'is_admin', $context ) ? (bool) $context['is_admin'] : is_admin();
		if ( $is_admin ) {
			return false;
		}

		$is_feed = array_key_exists( 'is_feed', $context )
			? (bool) $context['is_feed']
			: ( function_exists( 'is_feed' ) && is_feed() );
		if ( $is_feed ) {
			return false;
		}

		if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
			return false;
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return false;
		}

		// Query parameters (used for page builder & WC AJAX detection).
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only request route inspection.
		$query_params = isset( $context['query_params'] ) && is_array( $context['query_params'] ) ? $context['query_params'] : $_GET;

		// Exclude Page Builders / Customizer / Gutenberg Preview when enabled.
		if ( ! empty( $settings['exclude_builders'] ) && self::is_builder_context( $query_params, $context ) ) {
			return false;
		}

		// Exclude Logged-in users when enabled.
		if ( ! empty( $settings['exclude_logged_in'] ) ) {
			$logged_in = array_key_exists( 'is_logged_in', $context )
				? (bool) $context['is_logged_in']
				: ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() );
			if ( $logged_in ) {
				return false;
			}
		}

		// Exclude WooCommerce transactional pages when enabled.
		if ( ! empty( $settings['exclude_woocommerce'] ) && self::is_woocommerce_excluded( $query_params, $context ) ) {
			return false;
		}

		$request_uri = isset( $context['request_uri'] )
			? (string) $context['request_uri']
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Parsed cleanly via wp_parse_url into normalized path only.
			: ( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/' );
		$current_path = self::normalize_path( $request_uri );

		$scope_mode = isset( $settings['scope_mode'] ) ? (string) $settings['scope_mode'] : 'entire_site';

		if ( 'homepage_only' === $scope_mode ) {
			$is_home = array_key_exists( 'is_front_page', $context )
				? (bool) $context['is_front_page']
				: ( ( function_exists( 'is_front_page' ) && is_front_page() ) || ( function_exists( 'is_home' ) && is_home() ) );
			if ( ! $is_home ) {
				return false;
			}
		} elseif ( 'specific_paths' === $scope_mode ) {
			$include_patterns = isset( $settings['include_paths'] ) ? (string) $settings['include_paths'] : '';
			if ( ! self::path_matches_any( $current_path, $include_patterns ) ) {
				return false;
			}
		}

		// Exclusions always win over scope target.
		$exclude_patterns = isset( $settings['exclude_paths'] ) ? (string) $settings['exclude_paths'] : '';
		if ( '' !== trim( $exclude_patterns ) && self::path_matches_any( $current_path, $exclude_patterns ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Checks whether the current request is inside a visual page builder or preview frame.
	 *
	 * @param array<string|int, mixed> $query_params Query variables.
	 * @param array<string, mixed>     $context      Test context overrides.
	 * @return bool
	 */
	public static function is_builder_context( array $query_params, array $context = array() ): bool {
		if ( ! empty( $context['is_builder'] ) ) {
			return true;
		}

		if ( function_exists( 'is_customize_preview' ) && is_customize_preview() ) {
			return true;
		}

		if ( function_exists( 'is_preview' ) && is_preview() ) {
			return true;
		}

		$builder_keys = array(
			'elementor-preview',
			'fl_builder',
			'et_fb',
			'bricks',
			'ct_builder',
			'vc_editable',
			'tve',
			'cornerstone_preview',
		);

		foreach ( $builder_keys as $key ) {
			if ( array_key_exists( $key, $query_params ) ) {
				return true;
			}
		}

		return isset( $query_params['preview'] ) && 'true' === (string) $query_params['preview'];
	}

	/**
	 * Checks whether the current request targets a WooCommerce checkout/cart/account flow.
	 *
	 * @param array<string|int, mixed> $query_params Query variables.
	 * @param array<string, mixed>     $context      Test context overrides.
	 * @return bool
	 */
	public static function is_woocommerce_excluded( array $query_params, array $context = array() ): bool {
		if ( ! empty( $context['is_wc_excluded'] ) ) {
			return true;
		}

		if ( isset( $query_params['wc-ajax'] ) ) {
			return true;
		}

		if ( function_exists( 'is_cart' ) && is_cart() ) {
			return true;
		}

		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			return true;
		}

		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			return true;
		}

		return false;
	}

	/**
	 * Normalizes a request URI into a clean leading-slash path (trailing slash stripped except root).
	 *
	 * @param string $uri Raw request URI or path.
	 * @return string
	 */
	public static function normalize_path( string $uri ): string {
		$path = wp_parse_url( $uri, PHP_URL_PATH );
		if ( ! is_string( $path ) || '' === $path ) {
			return '/';
		}

		$path = '/' . ltrim( $path, '/' );
		if ( '/' !== $path ) {
			$path = untrailingslashit( $path );
		}

		return strtolower( $path );
	}

	/**
	 * Tests whether a normalized path matches any newline-separated wildcard rule.
	 *
	 * @param string $path          Normalized request path.
	 * @param string $patterns_text Newline-separated path patterns (supports `*` wildcards).
	 * @return bool
	 */
	public static function path_matches_any( string $path, string $patterns_text ): bool {
		$lines = preg_split( '/\r\n|\r|\n/', $patterns_text );
		if ( ! is_array( $lines ) ) {
			return false;
		}

		foreach ( $lines as $raw_pattern ) {
			$pattern = strtolower( trim( $raw_pattern ) );
			if ( '' === $pattern ) {
				continue;
			}

			$pattern = '/' . ltrim( $pattern, '/' );
			if ( '/' !== $pattern ) {
				$pattern = untrailingslashit( $pattern );
			}

			$quoted = preg_quote( $pattern, '#' );
			$regex  = '#^' . str_replace( '\*', '.*', $quoted ) . '$#i';
			if ( 1 === preg_match( $regex, $path ) ) {
				return true;
			}
		}

		return false;
	}
}
