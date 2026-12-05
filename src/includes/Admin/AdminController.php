<?php
/**
 * Admin Studio controller for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Admin;

use VeloX\Preloader\Frontend\PreloaderRenderer;
use VeloX\Preloader\Settings\Repository;
use VeloX\Preloader\Settings\Sanitizer;
use VeloX\Preloader\Settings\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * Class AdminController
 *
 * Coordinates Preloader Studio rendering, WP Settings registration, AJAX saves
 * (zero-jQuery + legacy alias), media library assets, and migration notices.
 */
class AdminController {

	/**
	 * Settings repository.
	 *
	 * @var Repository
	 */
	private $repository;

	/**
	 * Preloader renderer.
	 *
	 * @var PreloaderRenderer
	 */
	private $renderer;

	/**
	 * Constructor.
	 *
	 * @param Repository        $repository Settings repository.
	 * @param PreloaderRenderer $renderer   Preloader renderer.
	 */
	public function __construct( Repository $repository, PreloaderRenderer $renderer ) {
		$this->repository = $repository;
		$this->renderer   = $renderer;
	}

	/**
	 * Registers admin hooks strictly needed inside WP Admin.
	 *
	 * @return void
	 */
	public function register_hooks(): void {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'admin_notices', array( $this, 'display_migration_notice' ) );

		add_action( 'wp_ajax_velox_preloader_save_settings', array( $this, 'ajax_save_settings' ) );
	}

	/**
	 * Registers consolidated v2.0.0 WordPress Settings API option group.
	 *
	 * @return void
	 */
	public function register_settings(): void {
		register_setting(
			'velox_preloader_settings_group',
			Schema::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Sanitizer::class, 'sanitize' ),
				'default'           => Schema::get_defaults(),
			)
		);
	}

	/**
	 * Enqueues Studio / Suite assets strictly on VeloX admin pages.
	 *
	 * @param string $hook Current admin screen hook suffix.
	 * @return void
	 */
	public function enqueue_admin_assets( string $hook ): void {
		$is_studio = false !== strpos( $hook, SuiteMenu::PRELOADER_SLUG );
		$is_suite  = false !== strpos( $hook, SuiteMenu::SUITE_SLUG );

		if ( ! $is_studio && ! $is_suite ) {
			return;
		}

		wp_enqueue_style(
			'velox-preloader-admin',
			VELOX_PRELOADER_URL . 'admin/css/velox-preloader-admin.css',
			array(),
			VELOX_PRELOADER_VERSION
		);

		if ( ! $is_studio ) {
			return;
		}

		// Load WP Media picker + shared core loader styles & animations cleanly.
		wp_enqueue_media();
		$settings = $this->repository->all();
		$this->renderer->enqueue_core_style( $settings );

		wp_enqueue_script(
			'velox-preloader-admin',
			VELOX_PRELOADER_URL . 'admin/js/velox-preloader-admin.js',
			array(),
			VELOX_PRELOADER_VERSION,
			true
		);

		wp_localize_script(
			'velox-preloader-admin',
			'veloxPreloaderAdmin',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'nonce'           => wp_create_nonce( 'velox_preloader_nonce_action' ),
				'gradientPresets' => Schema::get_gradient_presets(),
				'loaderLabels'    => array_map(
					static function ( array $item ): string {
						return $item['label'];
					},
					Schema::get_preloaders()
				),
				'i18n'            => array(
					'saving'          => __( 'Saving…', 'preloadx-custom-preloader' ),
					'saveChanges'     => __( 'Save Changes', 'preloadx-custom-preloader' ),
					'savedSuccess'    => __( 'Settings saved successfully!', 'preloadx-custom-preloader' ),
					'saveError'       => __( 'Could not save settings. Please try again.', 'preloadx-custom-preloader' ),
					'mediaTitleBg'    => __( 'Select Preloader Background Image', 'preloadx-custom-preloader' ),
					'mediaTitleLogo'  => __( 'Select Custom Logo or SVG Mask Image', 'preloadx-custom-preloader' ),
					'mediaUseImage'   => __( 'Use This Image', 'preloadx-custom-preloader' ),
					'pctHint'         => __( 'Responsive percentage scale (10% to 200%).', 'preloadx-custom-preloader' ),
					'pxHint'          => __( 'Fixed pixel dimension (20px to 400px).', 'preloadx-custom-preloader' ),
					'previewDisabled' => __( 'Select any animation style (other than None) to run a full-screen preview.', 'preloadx-custom-preloader' ),
					'exitPreviewHint' => __( 'Testing exit animation… Click anywhere or press Esc to close immediately.', 'preloadx-custom-preloader' ),
					'fullscreenHint'  => __( 'Live Full-Screen Preview — Press Esc or click "Exit Preview" to return to Studio.', 'preloadx-custom-preloader' ),
					'exitPreviewBtn'  => __( 'Exit Preview', 'preloadx-custom-preloader' ),
					'replayExitBtn'   => __( 'Replay Exit Transition', 'preloadx-custom-preloader' ),
					'uploadMaskText'  => __( 'Upload SVG / Mask', 'preloadx-custom-preloader' ),
					'customLogoText'  => __( 'Custom Logo', 'preloadx-custom-preloader' ),
				),
			)
		);
	}

	/**
	 * Shows a one-time notice when legacy v1.x PreloadX settings were automatically migrated.
	 *
	 * @return void
	 */
	public function display_migration_notice(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || false === strpos( $screen->id, SuiteMenu::PRELOADER_SLUG ) ) {
			return;
		}

		if ( ! get_transient( Schema::MIGRATION_NOTICE_TRANSIENT ) ) {
			return;
		}

		delete_transient( Schema::MIGRATION_NOTICE_TRANSIENT );
		?>
		<div class="notice notice-info is-dismissible">
			<p>
				<?php esc_html_e( 'Welcome to VeloX – Custom Preloader v2.0.0! Your previous PreloadX settings have been seamlessly migrated.', 'preloadx-custom-preloader' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Handles AJAX saving of consolidated v2.0.0 Studio settings.
	 *
	 * @return void
	 */
	public function ajax_save_settings(): void {
		$nonce = isset( $_POST['velox_preloader_nonce_field'] )
			? sanitize_text_field( wp_unslash( $_POST['velox_preloader_nonce_field'] ) )
			: '';

		if ( '' === $nonce || ! wp_verify_nonce( $nonce, 'velox_preloader_nonce_action' ) ) {
			wp_send_json_error( __( 'Security verification failed. Please reload the page and try again.', 'preloadx-custom-preloader' ), 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You do not have permission to update preloader settings.', 'preloadx-custom-preloader' ), 403 );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized field-by-field inside Sanitizer::sanitize().
		$raw_settings = isset( $_POST['settings'] ) && is_array( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : array();

		$saved = $this->repository->save( $raw_settings );

		wp_send_json_success(
			array(
				'message'  => __( 'Settings saved successfully!', 'preloadx-custom-preloader' ),
				'settings' => $saved,
			)
		);
	}

	/**
	 * Renders the VeloX – Custom Preloader Studio settings page.
	 *
	 * @return void
	 */
	public function render_studio_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$velox_preloader_settings = $this->repository->all();
		$velox_preloader_renderer = $this->renderer;

		include VELOX_PRELOADER_DIR . 'admin/partials/velox-preloader-admin-display.php';
	}
}
