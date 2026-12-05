<?php
/**
 * Self-contained behavioral verification suite for VeloX – Custom Preloader v2.0.0.
 *
 * Run via CLI: D:\Softwares\Others\xampp\php\php.exe tests\verify_preloader.php
 *
 * @package VeloX\Preloader
 */

declare(strict_types=1);

error_reporting( E_ALL );

define( 'ABSPATH', __DIR__ . '/../src/' );
define( 'DAY_IN_SECONDS', 86400 );

$velox_test_state = array(
	'options'   => array(),
	'transients' => array(),
	'filters'   => array(),
	'actions'   => array(),
	'styles'    => array(),
	'inline_css' => array(),
	'scripts'   => array(),
	'localized' => array(),
	'logged_in' => false,
	'caps'      => array( 'manage_options' => true ),
);

// Minimal WordPress API shims for isolated deterministic testing.
function defined_wp_shim() {}

function plugin_dir_path( string $file ): string {
	return trailingslashit( dirname( $file ) );
}
function plugin_dir_url( string $file ): string {
	return 'https://example.test/wp-content/plugins/preloadx-custom-preloader/';
}
function plugin_basename( string $file ): string {
	return 'preloadx-custom-preloader/' . basename( $file );
}
function trailingslashit( string $s ): string {
	return rtrim( $s, '/\\' ) . '/';
}
function untrailingslashit( string $s ): string {
	return rtrim( $s, '/\\' );
}
function register_activation_hook( string $file, $callback ): void {}
function add_action( string $tag, $cb, int $prio = 10, int $args = 1 ): void {
	global $velox_test_state;
	$velox_test_state['actions'][ $tag ][ $prio ][] = $cb;
}
function add_filter( string $tag, $cb, int $prio = 10, int $args = 1 ): void {
	global $velox_test_state;
	$velox_test_state['filters'][ $tag ][ $prio ][] = $cb;
}
function apply_filters( string $tag, $val ) {
	global $velox_test_state;
	if ( empty( $velox_test_state['filters'][ $tag ] ) ) {
		return $val;
	}
	ksort( $velox_test_state['filters'][ $tag ] );
	foreach ( $velox_test_state['filters'][ $tag ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			$val = $cb( $val );
		}
	}
	return $val;
}
function do_action( string $tag ): void {
	global $velox_test_state;
	if ( empty( $velox_test_state['actions'][ $tag ] ) ) {
		return;
	}
	ksort( $velox_test_state['actions'][ $tag ] );
	foreach ( $velox_test_state['actions'][ $tag ] as $cbs ) {
		foreach ( $cbs as $cb ) {
			$cb();
		}
	}
}
function get_option( string $key, $default = false ) {
	global $velox_test_state;
	return array_key_exists( $key, $velox_test_state['options'] ) ? $velox_test_state['options'][ $key ] : $default;
}
function update_option( string $key, $val ): bool {
	global $velox_test_state;
	$velox_test_state['options'][ $key ] = $val;
	return true;
}
function delete_option( string $key ): bool {
	global $velox_test_state;
	unset( $velox_test_state['options'][ $key ] );
	return true;
}
function set_transient( string $k, $v, int $ttl ): bool {
	global $velox_test_state;
	$velox_test_state['transients'][ $k ] = $v;
	return true;
}
function get_transient( string $k ) {
	global $velox_test_state;
	return $velox_test_state['transients'][ $k ] ?? false;
}
function delete_transient( string $k ): bool {
	global $velox_test_state;
	unset( $velox_test_state['transients'][ $k ] );
	return true;
}
function wp_parse_args( $args, array $defaults = array() ): array {
	return is_array( $args ) ? array_merge( $defaults, $args ) : $defaults;
}
function wp_parse_url( string $url, int $component = -1 ) {
	return parse_url( $url, $component );
}
function absint( $val ): int {
	return abs( (int) $val );
}
function sanitize_text_field( string $str ): string {
	return trim( preg_replace( '/[\r\n\t]+/', ' ', strip_tags( $str ) ) );
}
function sanitize_textarea_field( string $str ): string {
	return trim( strip_tags( $str ) );
}
function sanitize_key( string $key ): string {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
}
function wp_strip_all_tags( string $text ): string {
	return trim( strip_tags( $text ) );
}
function esc_url_raw( string $url ): string {
	$u = filter_var( trim( $url ), FILTER_SANITIZE_URL );
	return is_string( $u ) ? $u : '';
}
function esc_url( string $url ): string {
	return htmlspecialchars( esc_url_raw( $url ), ENT_QUOTES, 'UTF-8' );
}
function esc_html( string $text ): string {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}
function esc_attr( string $text ): string {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}
function esc_textarea( string $text ): string {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}
function __( string $t, string $d = '' ): string { return $t; }
function esc_html__( string $t, string $d = '' ): string { return esc_html( $t ); }
function esc_attr__( string $t, string $d = '' ): string { return esc_attr( $t ); }
function esc_html_e( string $t, string $d = '' ): void { echo esc_html( $t ); }
function esc_attr_e( string $t, string $d = '' ): void { echo esc_attr( $t ); }
function _n( string $s, string $p, int $n, string $d = '' ): string { return 1 === $n ? $s : $p; }
function wp_kses( string $html, array $allowed ): string { return $html; }
function wp_unslash( $val ) { return $val; }
function is_admin(): bool { return false; }
function is_user_logged_in(): bool { global $velox_test_state; return $velox_test_state['logged_in']; }
function current_user_can( string $cap ): bool { global $velox_test_state; return ! empty( $velox_test_state['caps'][ $cap ] ); }
function is_multisite(): bool { return false; }
function wp_doing_ajax(): bool { return false; }
function admin_url( string $path = '' ): string { return 'https://example.test/wp-admin/' . ltrim( $path, '/' ); }
function wp_login_url(): string { return 'https://example.test/wp-login.php'; }
function wp_enqueue_style( string $h, string $src = '', array $d = array(), $v = false, string $m = 'all' ): void {
	global $velox_test_state;
	$velox_test_state['styles'][ $h ] = $src;
}
function wp_add_inline_style( string $h, string $css ): void {
	global $velox_test_state;
	$velox_test_state['inline_css'][ $h ] = $css;
}
function wp_enqueue_script( string $h, string $src = '', array $d = array(), $v = false, bool $f = false ): void {
	global $velox_test_state;
	$velox_test_state['scripts'][ $h ] = $src;
}
function wp_localize_script( string $h, string $name, array $data ): void {
	global $velox_test_state;
	$velox_test_state['localized'][ $h ] = array( 'name' => $name, 'data' => $data );
}
function wp_print_inline_script_tag( string $js, array $attrs = array() ): void {}

require_once __DIR__ . '/../src/preloadx-custom-preloader.php';

$assertions = 0;
function assert_true( bool $cond, string $msg ): void {
	global $assertions;
	if ( ! $cond ) {
		fwrite( STDERR, "ASSERT_TRUE_FAILED: {$msg}\n" );
		exit( 1 );
	}
	++$assertions;
}
function assert_same( $expected, $actual, string $msg ): void {
	global $assertions;
	if ( $expected !== $actual ) {
		fwrite( STDERR, "ASSERT_SAME_FAILED: {$msg}\nExpected: " . var_export( $expected, true ) . "\nActual: " . var_export( $actual, true ) . "\n" );
		exit( 1 );
	}
	++$assertions;
}

use VeloX\Preloader\Admin\AdminController;
use VeloX\Preloader\Admin\SuiteMenu;
use VeloX\Preloader\Frontend\PreloaderRenderer;
use VeloX\Preloader\Frontend\RuleEvaluator;
use VeloX\Preloader\Migration\SettingsMigrator;
use VeloX\Preloader\Plugin;
use VeloX\Preloader\Settings\Schema;

// 1. Fresh install seeding & schema counts.
Plugin::activate();
$fresh = get_option( Schema::OPTION_NAME );
assert_true( is_array( $fresh ), 'Fresh install seeds array option' );
assert_same( 'none', $fresh['selected'], 'Fresh install defaults to none (Disabled)' );
assert_same( 21, count( Schema::get_preloaders() ), 'Exactly 21 preloaders registered (none + 20 active styles)' );
assert_same( 6, count( Schema::get_gradient_presets() ), '6 curated gradient presets registered' );
assert_same( 5, count( Schema::get_exit_animations() ), '5 exit animations registered' );
assert_same( 3, count( Schema::get_frequency_modes() ), '3 display frequency modes registered' );
assert_same( 3, count( Schema::get_scope_modes() ), '3 scope targeting modes registered' );

// 2. Legacy v1.x -> v2.0.0 migration.
$velox_test_state['options']    = array(
	'preloadx_selected'         => 'orbital-ring',
	'preloadx_color'            => '#ff5500',
	'preloadx_bgcolor'          => '#000',
	'preloadx_bgtype'           => 'color',
	'preloadx_loader_size_unit' => 'px',
	'preloadx_loader_size'      => '120',
	'preloadx_homepage_only'    => '1',
	'preloadx_hide_mobile'      => '1',
	'preloadx_close_button'     => '1',
	'preloadx_exit_animation'   => 'diagonal-wipe',
	'preloadx_min_load_time'    => '900',
);
$velox_test_state['transients'] = array();
SettingsMigrator::maybe_migrate();
$migrated = get_option( Schema::OPTION_NAME );
assert_same( 'orbital-ring', $migrated['selected'], 'Legacy selected loader preserved' );
assert_same( '#000000', $migrated['bg_color'], 'Legacy 3-char hex #000 expanded cleanly to #000000' );
assert_same( '#ff5500', $migrated['color'], 'Legacy accent color preserved' );
assert_same( 'px', $migrated['loader_size_unit'], 'Legacy unit preserved' );
assert_same( 120, $migrated['loader_size'], 'Legacy loader pixel size preserved' );
assert_same( 'homepage_only', $migrated['scope_mode'], 'Legacy homepage_only mapped to scope_mode=homepage_only' );
assert_same( 1, $migrated['hide_mobile'], 'Legacy hide_mobile preserved' );
assert_same( 1, $migrated['close_button'], 'Legacy close_button preserved' );
assert_same( 'diagonal-wipe', $migrated['exit_animation'], 'Legacy exit_animation preserved' );
assert_same( 900, $migrated['min_load_time'], 'Legacy min_load_time preserved' );
assert_same( 1, get_transient( Schema::MIGRATION_NOTICE_TRANSIENT ), 'Migration notice transient created' );

// 3. Sanitizer security & range clamping.
$bad = array(
	'selected'         => 'not-a-valid-style',
	'bg_gradient'      => 'linear-gradient(135deg, red, blue); background-image: url(evil.svg); } body{display:none',
	'bg_opacity'       => 5,
	'backdrop_blur'    => 99,
	'loader_size_unit' => '%',
	'loader_size'      => 999,
	'frequency_hours'  => 0,
	'exclude_paths'    => "checkout/*\n/cart/\n<script>",
);
$clean = VeloX\Preloader\Settings\Sanitizer::sanitize( $bad );
assert_same( 'none', $clean['selected'], 'Invalid loader falls back to none' );
assert_same( Schema::get_defaults()['bg_gradient'], $clean['bg_gradient'], 'Malicious CSS gradient injection rejected safely' );
assert_same( 20, $clean['bg_opacity'], 'Opacity clamped at lower bound 20' );
assert_same( 24, $clean['backdrop_blur'], 'Backdrop blur clamped at upper bound 24' );
assert_same( 200, $clean['loader_size'], 'Percentage loader size clamped at 200' );
assert_same( 1, $clean['frequency_hours'], 'Frequency hours clamped to min 1' );
assert_same( "/checkout/*\n/cart", $clean['exclude_paths'], 'Paths normalized with leading slashes and stripped tags' );

// 4. RuleEvaluator display & exclusion rules.
$rule_settings = array_merge( Schema::get_defaults(), array( 'selected' => 'dual-arcs' ) );
assert_true( RuleEvaluator::should_render( $rule_settings, array( 'request_uri' => '/about' ) ), 'Renders on normal frontend path' );
assert_true( ! RuleEvaluator::should_render( Schema::get_defaults(), array( 'request_uri' => '/about' ) ), 'Does not render when selected=none' );
assert_true( ! RuleEvaluator::should_render( $rule_settings, array( 'request_uri' => '/about', 'query_params' => array( 'elementor-preview' => '42' ) ) ), 'Skipped inside Elementor preview' );
assert_true( ! RuleEvaluator::should_render( $rule_settings, array( 'request_uri' => '/about', 'query_params' => array( 'wc-ajax' => 'checkout' ) ) ), 'Skipped during WooCommerce AJAX' );
assert_true( ! RuleEvaluator::should_render( $rule_settings, array( 'request_uri' => '/checkout/pay', 'is_wc_excluded' => true ) ), 'Skipped on WooCommerce transactional route' );

$logged_out_only = array_merge( $rule_settings, array( 'exclude_logged_in' => 1 ) );
assert_true( ! RuleEvaluator::should_render( $logged_out_only, array( 'request_uri' => '/', 'is_logged_in' => true ) ), 'Skipped for signed-in users when exclude_logged_in=1' );

$home_only = array_merge( $rule_settings, array( 'scope_mode' => 'homepage_only' ) );
assert_true( RuleEvaluator::should_render( $home_only, array( 'is_front_page' => true, 'request_uri' => '/' ) ), 'Homepage-only renders on front page' );
assert_true( ! RuleEvaluator::should_render( $home_only, array( 'is_front_page' => false, 'request_uri' => '/blog' ) ), 'Homepage-only skips inner subpage' );

$targeted = array_merge( $rule_settings, array( 'scope_mode' => 'specific_paths', 'include_paths' => "/shop/*\n/landing", 'exclude_paths' => '/shop/cart*' ) );
assert_true( RuleEvaluator::should_render( $targeted, array( 'request_uri' => '/shop/hoodie/' ) ), 'Wildcard include rule matches sub-product' );
assert_true( ! RuleEvaluator::should_render( $targeted, array( 'request_uri' => '/shop/cart-review' ) ), 'Exclude rule overrides matching include wildcard' );
assert_true( ! RuleEvaluator::should_render( $targeted, array( 'request_uri' => '/about-us' ) ), 'Unlisted path skipped in specific_paths mode' );

// 5. PreloaderRenderer output across all 21 styles & CSS bugfix check.
$renderer = velox_preloader()->renderer();
$svg_settings = array_merge(
	Schema::get_defaults(),
	array(
		'selected'        => 'svg-outline',
		'custom_image'    => 'https://example.test/logo.svg',
		'loading_message' => 'Booting Store…',
		'bg_color'        => '#0f172a',
		'bg_opacity'      => 80,
		'backdrop_blur'   => 10,
		'hide_mobile'     => 1,
		'mobile_breakpoint' => 767,
		'close_button'    => 1,
	)
);
$dyn_css = $renderer->build_dynamic_css( $svg_settings );
assert_true( false === strpos( $dyn_css, '&#039;' ), 'Dynamic CSS never leaks HTML-escaped quotes' );
assert_true( false !== strpos( $dyn_css, '--velox-svg-mask:url("https://example.test/logo.svg")' ), 'SVG mask URL delivered safely via CSS custom property instead of wp_kses-stripped inline style' );
assert_true( false !== strpos( $dyn_css, 'backdrop-filter:blur(10px)' ), 'Backdrop blur included cleanly' );
assert_true( false !== strpos( $dyn_css, 'rgba(15,23,42,0.8)' ), 'Solid background opacity converted accurately to rgba()' );
assert_true( false !== strpos( $dyn_css, '@media screen and (max-width:767px)' ), 'Cache-safe mobile media query included' );

foreach ( array_keys( Schema::get_preloaders() ) as $loader_key ) {
	$markup = $renderer->render_loader_inner_html( $loader_key, $svg_settings );
	assert_true( '' !== $markup, "Renderer produces non-empty markup for {$loader_key}" );
}
$overlay_html = $renderer->render_overlay_html( $svg_settings, false );
assert_true( false !== strpos( $overlay_html, 'Booting Store…' ), 'Loading tagline rendered cleanly' );
assert_true( false !== strpos( $overlay_html, 'velox-preloader-close-btn' ), 'Fallback close button rendered when enabled' );

$sess_js  = $renderer->build_head_frequency_script( 'session', 24 );
$daily_js = $renderer->build_head_frequency_script( 'daily', 12 );
assert_true( false !== strpos( $sess_js, 'sessionStorage' ), 'Session frequency uses synchronous sessionStorage' );
assert_true( false !== strpos( $daily_js, (string) ( 12 * 3600000 ) ), 'Cooldown frequency converts hours to ms' );

// 6. VeloX Suite Overview hub integration.
do_action( 'plugins_loaded' );
add_filter(
	'velox_suite_plugins',
	static function ( array $plugins ): array {
		$plugins['post-duplicatex'] = array(
			'id'          => 'post-duplicatex',
			'name'        => 'VeloX Post Duplicator',
			'slug'        => 'post-duplicatex',
			'version'     => '2.0.0',
			'active'      => true,
			'priority'    => 20,
			'description' => 'Clone posts and pages.',
			'settings_url' => 'https://example.test/wp-admin/admin.php?page=velox-post-duplicator',
		);
		return $plugins;
	}
);
$suite = new SuiteMenu(
	velox_preloader()->repository(),
	new AdminController( velox_preloader()->repository(), $renderer )
);
$suite->register_hooks();
ob_start();
$suite->render_suite_page();
$suite_html = (string) ob_get_clean();
assert_true( false !== strpos( $suite_html, 'VeloX Custom Preloader' ), 'Suite Overview self-registers Custom Preloader card' );
assert_true( false !== strpos( $suite_html, 'VeloX Post Duplicator' ), 'Suite Overview displays active sibling VeloX plugin' );
assert_true( false !== strpos( $suite_html, '2 VeloX Plugins Active' ), 'Suite Overview counts active plugins dynamically' );
assert_true( false !== strpos( $suite_html, 'https://vishwas.me/' ), 'Suite Overview footer links to vishwas.me' );
assert_true( false !== strpos( $suite_html, '&lt;/&gt; VR' ) || false !== strpos( $suite_html, '</> VR' ), 'Suite Overview footer displays </> VR' );

// 7. Clean uninstall removal of v2 + all legacy v1 keys.
define( 'WP_UNINSTALL_PLUGIN', 'preloadx-custom-preloader/preloadx-custom-preloader.php' );
require __DIR__ . '/../src/uninstall.php';
assert_same( '__gone__', get_option( Schema::OPTION_NAME, '__gone__' ), 'Uninstall removes consolidated v2 option' );
assert_same( '__gone__', get_option( 'preloadx_selected', '__gone__' ), 'Uninstall cleans up legacy preloadx_* keys' );

echo "ALL_TESTS_PASSED ASSERTIONS={$assertions}\n";
