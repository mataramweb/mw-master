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
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_preview_styles' ) );
		add_action( 'elementor/preview/enqueue_scripts', array( $this, 'enqueue_preview_scripts' ) );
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
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-listing-grid-widget.php'  => 'MW_Master_Listing_Grid_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-template-grid-widget.php' => 'MW_Master_Template_Grid_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-about-hero-widget.php'    => 'MW_Master_About_Hero_Widget',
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
	 * Register stylesheets for Elementor style dependencies.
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

		$about_hero_path = MW_MASTER_PATH . 'assets/css/about-hero.css';

		wp_register_style(
			'mw-master-about-hero',
			MW_MASTER_URL . 'assets/css/about-hero.css',
			array(),
			is_file( $about_hero_path ) ? (string) filemtime( $about_hero_path ) : MW_MASTER_VERSION
		);
	}

	/**
	 * Register scripts for Elementor script dependencies.
	 */
	public function register_scripts() {
		$gsap_handle = 'mwe-gsap';
		$st_handle   = 'mwe-gsap-scrolltrigger';

		if ( ! wp_script_is( $gsap_handle, 'registered' ) ) {
			$gsap_handle = 'mw-master-gsap';
			wp_register_script(
				$gsap_handle,
				'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js',
				array(),
				'3.13.0',
				true
			);
		}

		if ( ! wp_script_is( $st_handle, 'registered' ) ) {
			$st_handle = 'mw-master-gsap-scrolltrigger';
			wp_register_script(
				$st_handle,
				'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js',
				array( $gsap_handle ),
				'3.13.0',
				true
			);
		}

		$about_hero_js = MW_MASTER_PATH . 'assets/js/about-hero.js';

		wp_register_script(
			'mw-master-about-hero',
			MW_MASTER_URL . 'assets/js/about-hero.js',
			array( $gsap_handle, $st_handle ),
			is_file( $about_hero_js ) ? (string) filemtime( $about_hero_js ) : MW_MASTER_VERSION,
			true
		);
	}

	/**
	 * Load widget styles inside the Elementor editor preview.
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

		$about_hero_path = MW_MASTER_PATH . 'assets/css/about-hero.css';

		wp_enqueue_style(
			'mw-master-about-hero',
			MW_MASTER_URL . 'assets/css/about-hero.css',
			array(),
			is_file( $about_hero_path ) ? (string) filemtime( $about_hero_path ) : MW_MASTER_VERSION
		);
	}

	/**
	 * Load widget scripts inside the Elementor editor preview.
	 */
	public function enqueue_preview_scripts() {
		$this->register_scripts();
		wp_enqueue_script( 'mw-master-about-hero' );
	}
}
