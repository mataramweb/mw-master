<?php
/**
 * Plugin Name:       MW Master
 * Plugin URI:        https://mataramweb.com
 * Description:       Registrasi post type Portofolio, Service & Template (katalog MW Themes), taksonomi kategori, custom field native, showcase template siap jual, dan widget Elementor Template Grid.
 * Version:           1.9.1
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mataram Web
 * Author URI:        https://mataramweb.com
 * Update URI:        https://github.com/mataramweb/mw-master
 * Text Domain:       mw-master
 * Domain Path:       /languages
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MW_MASTER_VERSION', '1.9.1' );
define( 'MW_MASTER_FILE', __FILE__ );
define( 'MW_MASTER_PATH', plugin_dir_path( __FILE__ ) );
define( 'MW_MASTER_URL', plugin_dir_url( __FILE__ ) );

require_once MW_MASTER_PATH . 'includes/class-mw-master-post-types.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-taxonomies.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-fields.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-admin.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-listing.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-single.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-archives.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-data.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-post-type.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-fields.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-assets.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-showcase.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-template-schema.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-updater.php';
require_once MW_MASTER_PATH . 'includes/class-mw-master-domain-checker.php';
require_once MW_MASTER_PATH . 'elementor/class-mw-master-elementor-init.php';

/**
 * Main plugin bootstrap.
 */
final class MW_Master_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Plugin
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
		MW_Master_Post_Types::instance();
		MW_Master_Taxonomies::instance();
		MW_Master_Fields::instance();
		MW_Master_Admin::instance();
		MW_Master_Listing::instance();
		MW_Master_Single::instance();
		MW_Master_Archives::instance();
		MW_Master_Template_Post_Type::instance();
		MW_Master_Template_Fields::instance();
		MW_Master_Template_Assets::instance();
		MW_Master_Template_Showcase::instance();
		MW_Master_Template_Schema::instance();
		MW_Master_Updater::instance();
		MW_Master_Domain_Checker::instance();
		MW_Master_Elementor_Init::instance();

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_site_unslop_styles' ), 35 );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_site_unslop_styles' ), 35 );
	}

	/**
	 * Enqueue Mataram Web global Unslop design layer (replaces child theme CSS).
	 * Never loaded inside the Elementor editor panel shell.
	 */
	public function enqueue_site_unslop_styles() {
		if ( wp_style_is( 'mw-engine-mataramweb-unslop', 'enqueued' ) ) {
			return;
		}

		$asset = MW_Master_Template_Assets::resolve_asset( 'assets/css/mataramweb-unslop.css' );
		if ( ! $asset['exists'] ) {
			return;
		}

		wp_enqueue_style(
			'mw-master-site-unslop',
			$asset['url'],
			array(),
			$asset['version']
		);
	}
}

MW_Master_Plugin::instance();

/**
 * Register post types and taxonomies before flushing rewrite rules on activation.
 */
function mw_master_activate() {
	MW_Master_Post_Types::instance()->register_post_types();
	MW_Master_Taxonomies::instance()->register_taxonomies();
	MW_Master_Template_Post_Type::instance()->register_post_type();
	MW_Master_Template_Post_Type::instance()->register_taxonomy();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mw_master_activate' );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
