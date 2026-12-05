<?php
/**
 * Settings repository for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Class Repository
 *
 * Manages reading, saving, and resetting consolidated plugin settings.
 */
class Repository {

	/**
	 * Request-level cache.
	 *
	 * @var array<string, mixed>|null
	 */
	private $cache = null;

	/**
	 * Returns all settings merged with v2.0.0 schema defaults.
	 *
	 * @return array<string, mixed>
	 */
	public function all(): array {
		if ( null === $this->cache ) {
			$stored      = get_option( Schema::OPTION_NAME, array() );
			$stored      = is_array( $stored ) ? $stored : array();
			$this->cache = wp_parse_args( $stored, Schema::get_defaults() );
		}

		return $this->cache;
	}

	/**
	 * Reads a single setting key with optional fallback.
	 *
	 * @param string $key      Setting key.
	 * @param mixed  $fallback Fallback value.
	 * @return mixed
	 */
	public function get( string $key, $fallback = null ) {
		$all = $this->all();
		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}
		return $fallback;
	}

	/**
	 * Sanitizes and saves settings.
	 *
	 * @param array<string, mixed> $raw_input Candidate settings array.
	 * @return array<string, mixed>
	 */
	public function save( array $raw_input ): array {
		$sanitized = Sanitizer::sanitize( $raw_input );
		update_option( Schema::OPTION_NAME, $sanitized );
		update_option( Schema::VERSION_OPTION, VELOX_PRELOADER_VERSION );
		$this->cache = $sanitized;

		return $sanitized;
	}

	/**
	 * Flushes in-memory settings cache.
	 *
	 * @return void
	 */
	public function flush_cache(): void {
		$this->cache = null;
	}
}
