<?php
/**
 * Unified settings sanitizer and validator for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Class Sanitizer
 *
 * Single authoritative sanitizer used across WP Settings API submissions,
 * Admin AJAX saves, and v1.x -> v2.0.0 migrations.
 */
class Sanitizer {

	/**
	 * Sanitizes a full preloader settings payload against the v2.0.0 schema.
	 *
	 * @param mixed $input Raw input array.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ): array {
		if ( ! is_array( $input ) ) {
			return Schema::get_defaults();
		}

		$defaults   = Schema::get_defaults();
		$loaders    = array_keys( Schema::get_preloaders() );
		$bg_types   = array_keys( Schema::get_background_types() );
		$exits      = array_keys( Schema::get_exit_animations() );
		$freq_modes = array_keys( Schema::get_frequency_modes() );
		$scopes     = array_keys( Schema::get_scope_modes() );

		$sanitized = array();

		// Preloader & Dimensions.
		$sanitized['selected']         = self::sanitize_enum( $input['selected'] ?? $defaults['selected'], $loaders, $defaults['selected'] );
		$sanitized['color']            = self::sanitize_hex( $input['color'] ?? $defaults['color'], $defaults['color'] );
		$unit                          = self::sanitize_enum( $input['loader_size_unit'] ?? $defaults['loader_size_unit'], array( '%', 'px' ), $defaults['loader_size_unit'] );
		$sanitized['loader_size_unit'] = $unit;

		$raw_size                 = isset( $input['loader_size'] ) ? absint( $input['loader_size'] ) : (int) $defaults['loader_size'];
		$min_size                 = '%' === $unit ? 10 : 20;
		$max_size                 = '%' === $unit ? 200 : 400;
		$sanitized['loader_size'] = min( $max_size, max( $min_size, $raw_size ) );

		$raw_radius                 = isset( $input['loader_radius'] ) ? absint( $input['loader_radius'] ) : (int) $defaults['loader_radius'];
		$sanitized['loader_radius'] = min( 40, max( 0, $raw_radius ) );

		$raw_font               = isset( $input['font_size'] ) ? absint( $input['font_size'] ) : (int) $defaults['font_size'];
		$sanitized['font_size'] = min( 48, max( 12, $raw_font ) );

		$sanitized['custom_image']          = isset( $input['custom_image'] ) ? esc_url_raw( trim( (string) $input['custom_image'] ) ) : '';
		$sanitized['text_reveal_text']      = isset( $input['text_reveal_text'] ) ? sanitize_text_field( (string) $input['text_reveal_text'] ) : $defaults['text_reveal_text'];
		$sanitized['loading_message']       = isset( $input['loading_message'] ) ? sanitize_text_field( (string) $input['loading_message'] ) : '';
		$sanitized['loading_message_color'] = self::sanitize_hex( $input['loading_message_color'] ?? $defaults['loading_message_color'], $defaults['loading_message_color'] );

		// Background & Frosted Glass.
		$sanitized['bg_type']     = self::sanitize_enum( $input['bg_type'] ?? $defaults['bg_type'], $bg_types, $defaults['bg_type'] );
		$sanitized['bg_color']    = self::sanitize_hex( $input['bg_color'] ?? $defaults['bg_color'], $defaults['bg_color'] );
		$sanitized['bg_gradient'] = self::sanitize_css_gradient( $input['bg_gradient'] ?? $defaults['bg_gradient'], $defaults['bg_gradient'] );
		$sanitized['bg_image']    = isset( $input['bg_image'] ) ? esc_url_raw( trim( (string) $input['bg_image'] ) ) : '';

		$raw_opacity             = isset( $input['bg_opacity'] ) ? absint( $input['bg_opacity'] ) : (int) $defaults['bg_opacity'];
		$sanitized['bg_opacity'] = min( 100, max( 20, $raw_opacity ) );

		$raw_blur                   = isset( $input['backdrop_blur'] ) ? absint( $input['backdrop_blur'] ) : (int) $defaults['backdrop_blur'];
		$sanitized['backdrop_blur'] = min( 24, max( 0, $raw_blur ) );

		// Display Rules & Frequency.
		$sanitized['frequency_mode']  = self::sanitize_enum( $input['frequency_mode'] ?? $defaults['frequency_mode'], $freq_modes, $defaults['frequency_mode'] );
		$raw_hours                    = isset( $input['frequency_hours'] ) ? absint( $input['frequency_hours'] ) : (int) $defaults['frequency_hours'];
		$sanitized['frequency_hours'] = min( 720, max( 1, $raw_hours ) );

		$sanitized['scope_mode']    = self::sanitize_enum( $input['scope_mode'] ?? $defaults['scope_mode'], $scopes, $defaults['scope_mode'] );
		$sanitized['include_paths'] = self::sanitize_path_list( $input['include_paths'] ?? '' );
		$sanitized['exclude_paths'] = self::sanitize_path_list( $input['exclude_paths'] ?? '' );

		$sanitized['hide_mobile']         = ! empty( $input['hide_mobile'] ) ? 1 : 0;
		$raw_bp                           = isset( $input['mobile_breakpoint'] ) ? absint( $input['mobile_breakpoint'] ) : (int) $defaults['mobile_breakpoint'];
		$sanitized['mobile_breakpoint']   = min( 1024, max( 480, $raw_bp ) );
		$sanitized['exclude_logged_in']   = ! empty( $input['exclude_logged_in'] ) ? 1 : 0;
		$sanitized['exclude_woocommerce'] = ! empty( $input['exclude_woocommerce'] ) ? 1 : 0;
		$sanitized['exclude_builders']    = ! empty( $input['exclude_builders'] ) ? 1 : 0;

		// Transitions & Behavior.
		$sanitized['exit_animation']          = self::sanitize_enum( $input['exit_animation'] ?? $defaults['exit_animation'], $exits, $defaults['exit_animation'] );
		$raw_min_load                         = isset( $input['min_load_time'] ) ? absint( $input['min_load_time'] ) : (int) $defaults['min_load_time'];
		$sanitized['min_load_time']           = min( 10000, max( 0, $raw_min_load ) );
		$sanitized['enable_page_transitions'] = ! empty( $input['enable_page_transitions'] ) ? 1 : 0;
		$sanitized['close_button']            = ! empty( $input['close_button'] ) ? 1 : 0;

		return $sanitized;
	}

	/**
	 * Sanitizes an enum value against an allowlist.
	 *
	 * @param mixed             $value    Candidate value.
	 * @param array<int,string> $allowed  Allowed keys.
	 * @param string            $fallback Fallback value.
	 * @return string
	 */
	public static function sanitize_enum( $value, array $allowed, string $fallback ): string {
		$trimmed = trim( (string) $value );
		return in_array( $trimmed, $allowed, true ) ? $trimmed : $fallback;
	}

	/**
	 * Normalizes hex colors (expands 3-char #000 to 6-char #000000 for HTML color inputs).
	 *
	 * @param mixed  $value    Candidate hex string.
	 * @param string $fallback Fallback hex color.
	 * @return string
	 */
	public static function sanitize_hex( $value, string $fallback ): string {
		$raw = trim( (string) $value );
		if ( preg_match( '/^#([a-fA-F0-9]{3})$/', $raw, $matches ) ) {
			$hex = strtolower( $matches[1] );
			return '#' . $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		if ( preg_match( '/^#([a-fA-F0-9]{6})$/', $raw ) ) {
			return strtolower( $raw );
		}

		return $fallback;
	}

	/**
	 * Validates a CSS gradient expression safely (prevents CSS/HTML tag injection).
	 *
	 * @param mixed  $value    Raw gradient input.
	 * @param string $fallback Default safe gradient.
	 * @return string
	 */
	public static function sanitize_css_gradient( $value, string $fallback ): string {
		$raw = trim( sanitize_text_field( (string) $value ) );
		if ( '' === $raw ) {
			return '';
		}

		// Reject dangerous CSS/HTML delimiters or URL/expression calls inside gradients.
		if ( preg_match( '/[;{}<>]|url\s*\(|expression\s*\(|javascript:/i', $raw ) ) {
			return $fallback;
		}

		// Allow clean linear-gradient / radial-gradient / conic-gradient expressions.
		if ( ! preg_match( '/^(repeating-)?(linear|radial|conic)-gradient\([a-zA-Z0-9\s,#.%()-]+\)$/i', $raw ) ) {
			return $fallback;
		}

		return $raw;
	}

	/**
	 * Normalizes multiline URL path rules cleanly (one normalized path pattern per line).
	 *
	 * @param mixed $raw Raw textarea or string input.
	 * @return string
	 */
	public static function sanitize_path_list( $raw ): string {
		$text  = sanitize_textarea_field( (string) $raw );
		$lines = preg_split( '/\r\n|\r|\n/', $text );
		if ( ! is_array( $lines ) ) {
			return '';
		}

		$clean = array();
		foreach ( $lines as $line ) {
			$pattern = trim( $line );
			if ( '' === $pattern ) {
				continue;
			}
			// Keep printable URL path characters and wildcards cleanly.
			$pattern = preg_replace( '/[^a-zA-Z0-9\-._~\/\*]/', '', $pattern );
			$pattern = is_string( $pattern ) ? trim( $pattern ) : '';
			if ( '' === $pattern ) {
				continue;
			}
			if ( '/' !== $pattern[0] ) {
				$pattern = '/' . $pattern;
			}
			if ( '/' !== $pattern ) {
				$pattern = rtrim( $pattern, '/' );
				if ( '' === $pattern ) {
					$pattern = '/';
				}
			}
			$clean[ $pattern ] = true;
		}

		return implode( "\n", array_keys( $clean ) );
	}
}
