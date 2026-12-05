<?php
/**
 * Legacy v1.x PreloadX -> v2.0.0 VeloX settings migrator.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Migration;

use VeloX\Preloader\Settings\Sanitizer;
use VeloX\Preloader\Settings\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * Class SettingsMigrator
 *
 * Performs clean, idempotent one-time migration from individual v1.x `preloadx_*`
 * options into the consolidated `velox_preloader_settings` array.
 */
class SettingsMigrator {

	/**
	 * Runs migration or initial seeding when needed.
	 *
	 * @return void
	 */
	public static function maybe_migrate(): void {
		$installed_version = (string) get_option( Schema::VERSION_OPTION, '' );
		$current_settings  = get_option( Schema::OPTION_NAME, null );

		if ( is_array( $current_settings ) && '' !== $installed_version && version_compare( $installed_version, VELOX_PRELOADER_VERSION, '>=' ) ) {
			return;
		}

		if ( ! is_array( $current_settings ) ) {
			$legacy_values = self::collect_legacy_options();

			if ( ! empty( $legacy_values ) ) {
				$mapped   = self::map_legacy_to_v2( $legacy_values );
				$migrated = Sanitizer::sanitize( $mapped );

				update_option( Schema::OPTION_NAME, $migrated );
				update_option( Schema::VERSION_OPTION, VELOX_PRELOADER_VERSION );
				set_transient( Schema::MIGRATION_NOTICE_TRANSIENT, 1, DAY_IN_SECONDS * 14 );
				return;
			}

			// Brand new install: keep 'none' (Disabled) cleanly.
			update_option( Schema::OPTION_NAME, Schema::get_defaults() );
			update_option( Schema::VERSION_OPTION, VELOX_PRELOADER_VERSION );
			return;
		}

		// Schema bump on existing v2 install: backfill new keys safely.
		$merged = Sanitizer::sanitize( wp_parse_args( $current_settings, Schema::get_defaults() ) );
		update_option( Schema::OPTION_NAME, $merged );
		update_option( Schema::VERSION_OPTION, VELOX_PRELOADER_VERSION );
	}

	/**
	 * Collects any present v1.x `preloadx_*` options from wp_options.
	 *
	 * @return array<string, mixed>
	 */
	public static function collect_legacy_options(): array {
		$found = array();
		foreach ( Schema::LEGACY_KEYS as $legacy_key ) {
			$sentinel = '__velox_missing__';
			$value    = get_option( $legacy_key, $sentinel );
			if ( $sentinel !== $value ) {
				$found[ $legacy_key ] = $value;
			}
		}
		return $found;
	}

	/**
	 * Maps legacy v1.x key/value map onto v2.0.0 settings structure.
	 *
	 * @param array<string, mixed> $legacy Legacy option key => value map.
	 * @return array<string, mixed>
	 */
	public static function map_legacy_to_v2( array $legacy ): array {
		$mapped = Schema::get_defaults();

		// Preserve v1.x #000 background / #3498db accent defaults when upgrading if not explicitly set.
		$mapped['bg_color'] = '#000000';
		$mapped['color']    = '#3498db';

		$direct_map = array(
			'preloadx_selected'         => 'selected',
			'preloadx_color'            => 'color',
			'preloadx_bgcolor'          => 'bg_color',
			'preloadx_bggradient'       => 'bg_gradient',
			'preloadx_bgimage'          => 'bg_image',
			'preloadx_bgtype'           => 'bg_type',
			'preloadx_loader_size_unit' => 'loader_size_unit',
			'preloadx_loader_size'      => 'loader_size',
			'preloadx_loader_radius'    => 'loader_radius',
			'preloadx_font_size'        => 'font_size',
			'preloadx_custom_image'     => 'custom_image',
			'preloadx_text_reveal_text' => 'text_reveal_text',
			'preloadx_exit_animation'   => 'exit_animation',
			'preloadx_min_load_time'    => 'min_load_time',
		);

		foreach ( $direct_map as $old_key => $new_key ) {
			if ( array_key_exists( $old_key, $legacy ) ) {
				$mapped[ $new_key ] = $legacy[ $old_key ];
			}
		}

		if ( isset( $legacy['preloadx_hide_mobile'] ) ) {
			$mapped['hide_mobile'] = '1' === (string) $legacy['preloadx_hide_mobile'] ? 1 : 0;
		}
		if ( isset( $legacy['preloadx_close_button'] ) ) {
			$mapped['close_button'] = '1' === (string) $legacy['preloadx_close_button'] ? 1 : 0;
		}
		if ( ! empty( $legacy['preloadx_homepage_only'] ) && '1' === (string) $legacy['preloadx_homepage_only'] ) {
			$mapped['scope_mode'] = 'homepage_only';
		}

		// Existing v1.x stores relied on wp_is_mobile() without explicit builder/WC toggles; keep safe defaults.
		return $mapped;
	}
}
