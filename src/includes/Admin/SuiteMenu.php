<?php
/**
 * VeloX Suite unified WordPress admin menu and overview hub.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader\Admin;

use VeloX\Preloader\Settings\Repository;
use VeloX\Preloader\Settings\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * Class SuiteMenu
 *
 * Registers the top-level VeloX menu (when not already registered by another
 * active VeloX plugin) and self-registers Custom Preloader on `velox_suite_plugins`.
 */
class SuiteMenu {

	/**
	 * Top-level VeloX Suite menu slug.
	 */
	const SUITE_SLUG = 'velox-suite';

	/**
	 * Custom Preloader submenu slug.
	 */
	const PRELOADER_SLUG = 'velox-preloader';

	/**
	 * Legacy v1.x admin page slug (gracefully redirected).
	 */
	const LEGACY_SLUG = 'preloadx-custom-preloader';

	/**
	 * Settings repository.
	 *
	 * @var Repository
	 */
	private $repository;

	/**
	 * Admin controller.
	 *
	 * @var AdminController
	 */
	private $admin_controller;

	/**
	 * Constructor.
	 *
	 * @param Repository      $repository       Settings repository.
	 * @param AdminController $admin_controller Admin controller.
	 */
	public function __construct( Repository $repository, AdminController $admin_controller ) {
		$this->repository       = $repository;
		$this->admin_controller = $admin_controller;
	}

	/**
	 * Registers admin menu hooks, legacy page redirect, VeloX Suite registry, and Settings link.
	 *
	 * @return void
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'redirect_legacy_admin_page' ), 1 );
		add_action( 'admin_menu', array( $this, 'register_menus' ), 12 );
		add_filter( 'velox_suite_plugins', array( $this, 'register_suite_plugin' ), 30 );
		add_filter( 'plugin_action_links_' . VELOX_PRELOADER_BASENAME, array( $this, 'add_plugin_action_links' ) );
	}

	/**
	 * Registers VeloX – Custom Preloader dynamically inside the shared VeloX Suite Overview hub.
	 *
	 * @param array<int|string, array<string, mixed>> $plugins Active registered VeloX plugins.
	 * @return array<int|string, array<string, mixed>>
	 */
	public function register_suite_plugin( array $plugins ): array {
		$settings    = $this->repository->all();
		$preloaders  = Schema::get_preloaders();
		$frequencies = Schema::get_frequency_modes();
		$selected    = (string) ( $settings['selected'] ?? 'none' );
		$freq_key    = (string) ( $settings['frequency_mode'] ?? 'always' );
		$style_label = $preloaders[ $selected ]['label'] ?? ucwords( str_replace( '-', ' ', $selected ) );
		$freq_label  = 'always' === $freq_key
			? __( 'Every Load', 'preloadx-custom-preloader' )
			: ( 'session' === $freq_key
				? __( 'Per Session', 'preloadx-custom-preloader' )
				: __( 'Cooldown Window', 'preloadx-custom-preloader' ) );

		$plugins['preloadx-custom-preloader'] = array(
			'id'           => 'preloadx-custom-preloader',
			'name'         => __( 'VeloX Custom Preloader', 'preloadx-custom-preloader' ),
			'slug'         => 'preloadx-custom-preloader',
			'version'      => VELOX_PRELOADER_VERSION,
			'active'       => true,
			'priority'     => 30,
			'icon'         => 'dashicons-controls-repeat',
			'logo_url'     => VELOX_PRELOADER_URL . 'admin/images/preloader-logo.png',
			'accent_bg'    => '#eff6ff',
			'accent_color' => '#2563eb',
			'description'  => __( 'Fast pure-CSS page loaders with frosted glass backdrop blur, full-screen live preview, smooth transitions, and display frequency control.', 'preloadx-custom-preloader' ),
			'settings_url' => admin_url( 'admin.php?page=' . self::PRELOADER_SLUG ),
			'external_url' => 'https://wordpress.org/plugins/preloadx-custom-preloader/',
			'stats'        => array(
				array(
					'label' => __( 'Active Style', 'preloadx-custom-preloader' ),
					'value' => $style_label,
				),
				array(
					'label' => __( 'Frequency', 'preloadx-custom-preloader' ),
					'value' => $freq_label,
				),
			),
		);

		return $plugins;
	}

	/**
	 * Registers top-level VeloX Suite parent (if absent) and Custom Preloader submenu.
	 *
	 * @return void
	 */
	public function register_menus(): void {
		$icon_url = VELOX_PRELOADER_URL . 'admin/images/velox-sidebar-icon.svg';

		if ( ! $this->parent_menu_exists( self::SUITE_SLUG ) ) {
			add_menu_page(
				__( 'VeloX Suite', 'preloadx-custom-preloader' ),
				__( 'VeloX', 'preloadx-custom-preloader' ),
				'manage_options',
				self::SUITE_SLUG,
				array( $this, 'render_suite_page' ),
				$icon_url,
				56
			);

			add_submenu_page(
				self::SUITE_SLUG,
				__( 'VeloX Suite Overview', 'preloadx-custom-preloader' ),
				__( 'Overview', 'preloadx-custom-preloader' ),
				'manage_options',
				self::SUITE_SLUG,
				array( $this, 'render_suite_page' )
			);
		}

		add_submenu_page(
			self::SUITE_SLUG,
			__( 'VeloX – Custom Preloader', 'preloadx-custom-preloader' ),
			__( 'Custom Preloader', 'preloadx-custom-preloader' ),
			'manage_options',
			self::PRELOADER_SLUG,
			array( $this->admin_controller, 'render_studio_page' )
		);
	}

	/**
	 * Redirects legacy v1.x `page=preloadx-custom-preloader` bookmarks to the v2.0.0 submenu.
	 *
	 * @return void
	 */
	public function redirect_legacy_admin_page(): void {
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only redirect check for bookmarked legacy URL.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( self::LEGACY_SLUG === $page ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::PRELOADER_SLUG ) );
			exit;
		}
	}

	/**
	 * Adds a Settings shortcut link on the Plugins list table.
	 *
	 * @param array<int, string> $links Existing plugin action links.
	 * @return array<int, string>
	 */
	public function add_plugin_action_links( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=' . self::PRELOADER_SLUG ) ),
			esc_html__( 'Settings', 'preloadx-custom-preloader' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Checks whether a top-level admin menu slug already exists.
	 *
	 * @param string $slug Top-level menu slug.
	 * @return bool
	 */
	private function parent_menu_exists( string $slug ): bool {
		global $menu;
		if ( ! is_array( $menu ) ) {
			return false;
		}
		foreach ( $menu as $item ) {
			if ( isset( $item[2] ) && $slug === $item[2] ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Renders the VeloX Suite Overview hub dynamically from active VeloX plugins.
	 *
	 * @return void
	 */
	public function render_suite_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Shared cross-plugin VeloX Suite registry filter.
		$raw_plugins = apply_filters( 'velox_suite_plugins', array() );
		$raw_plugins = is_array( $raw_plugins ) ? $raw_plugins : array();

		$suite_plugins = $this->normalize_suite_plugins( $raw_plugins );
		$active_count  = 0;
		foreach ( $suite_plugins as $card ) {
			if ( ! empty( $card['active'] ) ) {
				++$active_count;
			}
		}
		?>
		<div class="wrap velox-suite-wrap">
			<div class="velox-suite-hero">
				<div class="velox-suite-hero-inner">
					<div>
						<h1 class="velox-suite-title">
							<img src="<?php echo esc_url( VELOX_PRELOADER_URL . 'admin/images/velox-brand-logo.png' ); ?>" alt="" class="velox-suite-brand-logo" aria-hidden="true">
							<span><?php esc_html_e( 'VeloX Suite', 'preloadx-custom-preloader' ); ?></span>
							<span class="velox-suite-pill"><?php esc_html_e( 'Ecosystem Hub', 'preloadx-custom-preloader' ); ?></span>
						</h1>
						<p class="velox-suite-subtitle">
							<?php esc_html_e( 'Software engineered for speed, simplicity, and craft across WordPress and WooCommerce.', 'preloadx-custom-preloader' ); ?>
						</p>
					</div>
					<div class="velox-suite-status-chip">
						<span class="velox-suite-dot"></span>
						<span>
							<?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of active VeloX plugins. */
									_n( '%d VeloX Plugin Active', '%d VeloX Plugins Active', $active_count, 'preloadx-custom-preloader' ),
									$active_count
								)
							);
							?>
						</span>
					</div>
				</div>
			</div>

			<div class="velox-suite-body">
				<div class="velox-suite-grid">
					<?php foreach ( $suite_plugins as $card ) : ?>
						<?php $is_active = ! empty( $card['active'] ); ?>
						<div class="velox-suite-card">
							<div class="velox-suite-card-head">
								<div class="velox-suite-card-identity">
									<?php if ( ! empty( $card['logo_url'] ) ) : ?>
										<img src="<?php echo esc_url( $card['logo_url'] ); ?>" alt="" class="velox-suite-product-logo" aria-hidden="true">
									<?php else : ?>
										<div class="velox-suite-icon-tile" style="<?php echo esc_attr( 'background:' . $card['accent_bg'] . ';color:' . $card['accent_color'] . ';' ); ?>">
											<span class="dashicons <?php echo esc_attr( $card['icon'] ); ?>"></span>
										</div>
									<?php endif; ?>
									<div>
										<h2><?php echo esc_html( $card['name'] ); ?></h2>
										<p class="velox-suite-slug">
											<?php
											echo esc_html(
												'' !== $card['version']
													? $card['slug'] . ' · v' . $card['version']
													: $card['slug']
											);
											?>
										</p>
									</div>
								</div>
								<?php if ( $is_active ) : ?>
									<span class="velox-suite-badge is-active"><?php esc_html_e( 'Active', 'preloadx-custom-preloader' ); ?></span>
								<?php else : ?>
									<span class="velox-suite-badge is-available"><?php esc_html_e( 'Ecosystem', 'preloadx-custom-preloader' ); ?></span>
								<?php endif; ?>
							</div>

							<div class="velox-suite-card-content">
								<?php if ( ! empty( $card['stats'] ) ) : ?>
									<div class="velox-suite-stats">
										<?php foreach ( $card['stats'] as $stat ) : ?>
											<div class="velox-suite-stat">
												<div class="velox-suite-stat-val"><?php echo esc_html( $stat['value'] ); ?></div>
												<div class="velox-suite-stat-lbl"><?php echo esc_html( $stat['label'] ); ?></div>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>

								<p class="velox-suite-desc"><?php echo esc_html( $card['description'] ); ?></p>

								<div class="velox-suite-actions">
									<?php if ( $is_active ) : ?>
										<a href="<?php echo esc_url( $card['settings_url'] ); ?>" class="button button-primary velox-suite-btn-primary">
											<span class="dashicons dashicons-admin-settings"></span>
											<span><?php esc_html_e( 'Open Settings', 'preloadx-custom-preloader' ); ?></span>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $card['external_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary velox-suite-btn-primary">
											<span class="dashicons dashicons-external"></span>
											<span><?php esc_html_e( 'Explore Plugin', 'preloadx-custom-preloader' ); ?></span>
										</a>
									<?php endif; ?>
									<a href="<?php echo esc_url( 'https://veloxsoft.net/' ); ?>" target="_blank" rel="noopener noreferrer" class="button velox-suite-btn-secondary">
										<span>veloxsoft.net &rarr;</span>
									</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="velox-suite-footer">
					<span>
						<a href="<?php echo esc_url( 'https://veloxsoft.net/' ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'VeloX Suite', 'preloadx-custom-preloader' ); ?>
						</a>
					</span>
					<span class="velox-suite-footer-right">
						<a href="<?php echo esc_url( 'https://vishwas.me/' ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( '</> VR', 'preloadx-custom-preloader' ); ?>
						</a>
					</span>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Normalizes, deduplicates, and deterministically sorts self-registered VeloX Suite plugins.
	 *
	 * @param array<int|string, mixed> $raw_plugins Plugins collected from `velox_suite_plugins`.
	 * @return array<int, array<string, mixed>>
	 */
	private function normalize_suite_plugins( array $raw_plugins ): array {
		$deduped = array();

		foreach ( $raw_plugins as $key => $entry ) {
			if ( ! is_array( $entry ) || empty( $entry['name'] ) ) {
				continue;
			}

			$slug = ! empty( $entry['slug'] ) ? (string) $entry['slug'] : (string) $key;
			$id   = ! empty( $entry['id'] ) ? (string) $entry['id'] : $slug;

			if ( '' === $id ) {
				continue;
			}

			$deduped[ $id ] = wp_parse_args(
				$entry,
				array(
					'id'           => $id,
					'name'         => '',
					'slug'         => $slug,
					'version'      => '',
					'active'       => true,
					'priority'     => 50,
					'icon'         => 'dashicons-admin-plugins',
					'logo_url'     => '',
					'accent_bg'    => '#eff6ff',
					'accent_color' => '#2563eb',
					'description'  => '',
					'settings_url' => '',
					'external_url' => 'https://veloxsoft.net/',
					'stats'        => array(),
				)
			);
		}

		$normalized = array_values( $deduped );

		usort(
			$normalized,
			static function ( array $a, array $b ): int {
				$pa = (int) ( $a['priority'] ?? 50 );
				$pb = (int) ( $b['priority'] ?? 50 );
				if ( $pa !== $pb ) {
					return $pa <=> $pb;
				}
				return strcasecmp( (string) $a['name'], (string) $b['name'] );
			}
		);

		return $normalized;
	}
}
