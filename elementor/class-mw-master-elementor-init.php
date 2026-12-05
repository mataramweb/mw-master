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
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-listing-grid-widget.php'     => 'MW_Master_Listing_Grid_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-template-grid-widget.php'    => 'MW_Master_Template_Grid_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-about-hero-widget.php'       => 'MW_Master_About_Hero_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-studio-hero-widget.php'      => 'MW_Master_Studio_Hero_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-editorial-ledger-widget.php' => 'MW_Master_Editorial_Ledger_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-studio-pricing-widget.php'   => 'MW_Master_Studio_Pricing_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-studio-faq-cta-widget.php'   => 'MW_Master_Studio_Faq_Cta_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-domain-checker-widget.php'   => 'MW_Master_Domain_Checker_Widget',
			MW_MASTER_PATH . 'elementor/widgets/class-mw-master-pricing-table-widget.php'    => 'MW_Master_Pricing_Table_Widget',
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
		$listing   = MW_Master_Template_Assets::resolve_asset( 'assets/css/listing.css' );
		$templates = MW_Master_Template_Assets::resolve_asset( 'assets/css/templates.css' );

		wp_register_style(
			'mw-master-listing',
			$listing['url'],
			array(),
			$listing['version']
		);

		wp_register_style(
			'mw-master-templates',
			$templates['url'],
			array(),
			$templates['version']
		);

		$about_hero = MW_Master_Template_Assets::resolve_asset( 'assets/css/about-hero.css' );

		wp_register_style(
			'mw-master-about-hero',
			$about_hero['url'],
			array(),
			$about_hero['version']
		);

		$unslop_widgets = MW_Master_Template_Assets::resolve_asset( 'assets/css/unslop-widgets.css' );

		wp_register_style(
			'mw-master-unslop-widgets',
			$unslop_widgets['url'],
			array(),
			$unslop_widgets['version']
		);
	}

	/**
	 * Register scripts for Elementor script dependencies (zero external CDN GSAP bundle).
	 */
	public function register_scripts() {
		$about_hero_js = MW_Master_Template_Assets::resolve_asset( 'assets/js/about-hero.js' );

		wp_register_script(
			'mw-master-about-hero',
			$about_hero_js['url'],
			array(),
			$about_hero_js['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		MW_Master_Domain_Checker::instance()->register_assets();
	}

	/**
	 * Load widget styles inside the Elementor editor preview.
	 */
	public function enqueue_preview_styles() {
		$listing    = MW_Master_Template_Assets::resolve_asset( 'assets/css/listing.css' );
		$templates  = MW_Master_Template_Assets::resolve_asset( 'assets/css/templates.css' );
		$about_hero = MW_Master_Template_Assets::resolve_asset( 'assets/css/about-hero.css' );

		wp_enqueue_style(
			'mw-master-listing',
			$listing['url'],
			array(),
			$listing['version']
		);

		wp_enqueue_style(
			'mw-master-templates',
			$templates['url'],
			array(),
			$templates['version']
		);

		wp_enqueue_style(
			'mw-master-about-hero',
			$about_hero['url'],
			array(),
			$about_hero['version']
		);

		$unslop_widgets = MW_Master_Template_Assets::resolve_asset( 'assets/css/unslop-widgets.css' );

		wp_enqueue_style(
			'mw-master-unslop-widgets',
			$unslop_widgets['url'],
			array(),
			$unslop_widgets['version']
		);
	}

	/**
	 * Load widget scripts inside the Elementor editor preview.
	 */
	public function enqueue_preview_scripts() {
		$this->register_scripts();
		wp_enqueue_script( 'mw-master-about-hero' );
		MW_Master_Domain_Checker::instance()->enqueue_assets();
	}
}
