<?php
/**
 * Elementor integration for MW Master listing widgets.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Elementor_Init
 */
class MW_Master_Elementor_Init {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Elementor_Init|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Elementor_Init
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_styles' ) );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_preview_styles' ) );
	}

	/**
	 * Register the "MW Master Addons" widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_widget_category( $elements_manager ) {
		$elements_manager->add_category(
			'mw-master-addons',
			array(
				'title' => __( 'MW Master Addons', 'mw-master' ),
				'icon'  => 'eicon-gallery-grid',
			)
		);
	}

	/**
	 * Register listing widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		$widgets = array(
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-listing-grid-widget.php' => 'MW_Master_Listing_Grid_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-template-grid-widget.php' => 'MW_Master_Template_Grid_Widget',
		);

		foreach ( $widgets as $path => $class ) {
			if ( ! file_exists( $path ) ) {
				continue;
			}

			require_once $path;

			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}

	/**
	 * Register the listing stylesheet for Elementor style dependencies.
	 */
	public function register_styles() {
		wp_register_style(
			'mw-master-listing',
			MW_MASTER_URL . 'assets/css/listing.css',
			array(),
			MW_MASTER_VERSION
		);

		$templates_path = MW_MASTER_PATH . 'assets/css/templates.css';

		wp_register_style(
			'mw-master-templates',
			MW_MASTER_URL . 'assets/css/templates.css',
			array(),
			is_file( $templates_path ) ? (string) filemtime( $templates_path ) : MW_MASTER_VERSION
		);
	}

	/**
	 * Load listing styles inside the Elementor editor preview.
	 */
	public function enqueue_preview_styles() {
		wp_enqueue_style(
			'mw-master-listing',
			MW_MASTER_URL . 'assets/css/listing.css',
			array(),
			MW_MASTER_VERSION
		);

		$templates_path = MW_MASTER_PATH . 'assets/css/templates.css';

		wp_enqueue_style(
			'mw-master-templates',
			MW_MASTER_URL . 'assets/css/templates.css',
			array(),
			is_file( $templates_path ) ? (string) filemtime( $templates_path ) : MW_MASTER_VERSION
		);
	}
}
