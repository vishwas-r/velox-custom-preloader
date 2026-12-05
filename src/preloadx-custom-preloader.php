<?php
/**
 * Plugin Name:       VeloX – Custom Preloader
 * Plugin URI:        https://veloxsoft.net/
 * Description:       Fast pure-CSS WordPress preloader with 21 styles, frosted glass backdrop blur, full-screen live preview, smooth page transitions, and smart display rules.
 * Version:           2.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Vishwas R
 * Author URI:        https://vishwas.me/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       preloadx-custom-preloader
 * Domain Path:       /languages
 *
 * @package VeloX\Preloader
 */

use VeloX\Preloader\Plugin;

defined( 'ABSPATH' ) || exit;

define( 'VELOX_PRELOADER_VERSION', '2.0.0' );
define( 'VELOX_PRELOADER_FILE', __FILE__ );
define( 'VELOX_PRELOADER_DIR', plugin_dir_path( __FILE__ ) );
define( 'VELOX_PRELOADER_URL', plugin_dir_url( __FILE__ ) );
define( 'VELOX_PRELOADER_BASENAME', plugin_basename( __FILE__ ) );

// Preserve legacy v1.x version constant safely if third-party code inspects it.
if ( ! defined( 'PRELOADX_CUSTOM_PRELOADER_VERSION' ) ) {
	define( 'PRELOADX_CUSTOM_PRELOADER_VERSION', VELOX_PRELOADER_VERSION ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Legacy v1.x constant alias.
}

/**
 * Built-in PSR-4 autoloader for VeloX\Preloader\ namespace.
 * Enables zero-dependency execution without running Composer in production.
 */
spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix   = 'VeloX\\Preloader\\';
		$base_dir = VELOX_PRELOADER_DIR . 'includes/';
		$len      = strlen( $prefix );

		if ( strncmp( $prefix, $class_name, $len ) !== 0 ) {
			return;
		}

		$relative_class = substr( $class_name, $len );
		$file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
);

register_activation_hook( VELOX_PRELOADER_FILE, array( Plugin::class, 'activate' ) );

if ( ! function_exists( 'velox_preloader' ) ) {
	/**
	 * Main plugin instance accessor.
	 *
	 * @return Plugin
	 */
	function velox_preloader(): Plugin {
		return Plugin::instance();
	}
}

add_action(
	'plugins_loaded',
	static function (): void {
		velox_preloader()->boot();
	}
);
