<?php
/**
 * Uninstall routine for VeloX – Custom Preloader.
 *
 * Cleans up both v2.0.0 options and all legacy v1.x PreloadX options upon plugin deletion.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$velox_preloader_cleanup = static function (): void {
	delete_option( 'velox_preloader_settings' );
	delete_option( 'velox_preloader_version' );
	delete_transient( 'velox_preloader_migrated_notice' );

	$legacy_keys = array(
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

	foreach ( $legacy_keys as $legacy_key ) {
		delete_option( $legacy_key );
	}
};

if ( is_multisite() ) {
	$velox_preloader_site_ids = get_sites( array( 'fields' => 'ids' ) );
	foreach ( $velox_preloader_site_ids as $velox_preloader_site_id ) {
		switch_to_blog( (int) $velox_preloader_site_id );
		$velox_preloader_cleanup();
		restore_current_blog();
	}
} else {
	$velox_preloader_cleanup();
}
