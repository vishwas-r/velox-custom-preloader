<?php
/**
 * Main plugin container for VeloX – Custom Preloader.
 *
 * @package VeloX\Preloader
 * @since   2.0.0
 */

namespace VeloX\Preloader;

use VeloX\Preloader\Admin\AdminController;
use VeloX\Preloader\Admin\SuiteMenu;
use VeloX\Preloader\Frontend\PreloaderRenderer;
use VeloX\Preloader\Migration\SettingsMigrator;
use VeloX\Preloader\Settings\Repository;

defined( 'ABSPATH' ) || exit;

/**
 * Class Plugin
 *
 * Singleton bootstrap wiring settings migration, frontend preloader renderer,
 * Studio admin controller, and shared VeloX Suite hub navigation.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Settings repository.
	 *
	 * @var Repository|null
	 */
	private $repository = null;

	/**
	 * Frontend renderer.
	 *
	 * @var PreloaderRenderer|null
	 */
	private $renderer = null;

	/**
	 * Whether services have been initialized.
	 *
	 * @var bool
	 */
	private $booted = false;

	/**
	 * Private constructor.
	 */
	private function __construct() {}

	/**
	 * Returns singleton instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Runs migration/seeding on plugin activation.
	 *
	 * @return void
	 */
	public static function activate(): void {
		SettingsMigrator::maybe_migrate();
	}

	/**
	 * Boots migration, frontend hooks, and admin Studio services.
	 *
	 * @return void
	 */
	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		SettingsMigrator::maybe_migrate();

		$this->repository = new Repository();
		$this->renderer   = new PreloaderRenderer( $this->repository );
		$this->renderer->register_hooks();

		if ( is_admin() ) {
			$admin_controller = new AdminController( $this->repository, $this->renderer );
			$admin_controller->register_hooks();

			$suite_menu = new SuiteMenu( $this->repository, $admin_controller );
			$suite_menu->register_hooks();
		}
	}

	/**
	 * Returns settings repository.
	 *
	 * @return Repository
	 */
	public function repository(): Repository {
		if ( null === $this->repository ) {
			$this->repository = new Repository();
		}
		return $this->repository;
	}

	/**
	 * Returns preloader renderer.
	 *
	 * @return PreloaderRenderer
	 */
	public function renderer(): PreloaderRenderer {
		if ( null === $this->renderer ) {
			$this->renderer = new PreloaderRenderer( $this->repository() );
		}
		return $this->renderer;
	}
}
