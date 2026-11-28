<?php
/**
 * Custom post types: Portofolio (`kerja`) and Service (`service`).
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Post_Types
 */
class MW_Master_Post_Types {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Post_Types|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Post_Types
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
		add_action( 'init', array( $this, 'register_post_types' ), 5 );
	}

	/**
	 * Register both post types.
	 */
	public function register_post_types() {
		$this->register_kerja();
		$this->register_service();
	}

	/**
	 * Register `kerja` (Portofolio).
	 */
	private function register_kerja() {
		$labels = array(
			'name'                  => _x( 'Portofolio', 'Post type general name', 'mw-master' ),
			'singular_name'         => _x( 'Portofolio', 'Post type singular name', 'mw-master' ),
			'menu_name'             => _x( 'Portofolio', 'Admin Menu text', 'mw-master' ),
			'name_admin_bar'        => _x( 'Portofolio', 'Add New on Toolbar', 'mw-master' ),
			'archives'              => __( 'Arsip Portofolio', 'mw-master' ),
			'add_new'               => __( 'Tambah Baru', 'mw-master' ),
			'add_new_item'          => __( 'Tambah Portofolio Baru', 'mw-master' ),
			'new_item'              => __( 'Portofolio Baru', 'mw-master' ),
			'edit_item'             => __( 'Edit Portofolio', 'mw-master' ),
			'view_item'             => __( 'Lihat Portofolio', 'mw-master' ),
			'all_items'             => __( 'Semua Portofolio', 'mw-master' ),
			'search_items'          => __( 'Cari Portofolio', 'mw-master' ),
			'not_found'             => __( 'Portofolio tidak ditemukan.', 'mw-master' ),
			'not_found_in_trash'    => __( 'Tidak ada Portofolio di tong sampah.', 'mw-master' ),
			'featured_image'        => __( 'Gambar Utama', 'mw-master' ),
			'set_featured_image'    => __( 'Pilih Gambar Utama', 'mw-master' ),
			'remove_featured_image' => __( 'Hapus Gambar Utama', 'mw-master' ),
			'use_featured_image'    => __( 'Gunakan sebagai Gambar Utama', 'mw-master' ),
		);

		register_post_type(
			'kerja',
			array(
				'labels'              => $labels,
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => true,
				'show_in_rest'        => true,
				'query_var'           => true,
				'rewrite'             => array(
					'slug'       => 'portofolio',
					'with_front' => false,
				),
				'has_archive'         => true,
				'hierarchical'        => false,
				'exclude_from_search' => false,
				'capability_type'     => 'post',
				'menu_icon'           => 'dashicons-format-gallery',
				'supports'            => array( 'title', 'editor', 'thumbnail' ),
			)
		);
	}

	/**
	 * Register `service` (Service).
	 */
	private function register_service() {
		$labels = array(
			'name'                  => _x( 'Service', 'Post type general name', 'mw-master' ),
			'singular_name'         => _x( 'Service', 'Post type singular name', 'mw-master' ),
			'menu_name'             => _x( 'Service', 'Admin Menu text', 'mw-master' ),
			'name_admin_bar'        => _x( 'Service', 'Add New on Toolbar', 'mw-master' ),
			'archives'              => __( 'Arsip Service', 'mw-master' ),
			'add_new'               => __( 'Tambah Baru', 'mw-master' ),
			'add_new_item'          => __( 'Tambah Service Baru', 'mw-master' ),
			'new_item'              => __( 'Service Baru', 'mw-master' ),
			'edit_item'             => __( 'Edit Service', 'mw-master' ),
			'view_item'             => __( 'Lihat Service', 'mw-master' ),
			'all_items'             => __( 'Semua Service', 'mw-master' ),
			'search_items'          => __( 'Cari Service', 'mw-master' ),
			'not_found'             => __( 'Service tidak ditemukan.', 'mw-master' ),
			'not_found_in_trash'    => __( 'Tidak ada Service di tong sampah.', 'mw-master' ),
			'featured_image'        => __( 'Gambar Utama', 'mw-master' ),
			'set_featured_image'    => __( 'Pilih Gambar Utama', 'mw-master' ),
			'remove_featured_image' => __( 'Hapus Gambar Utama', 'mw-master' ),
			'use_featured_image'    => __( 'Gunakan sebagai Gambar Utama', 'mw-master' ),
		);

		register_post_type(
			'service',
			array(
				'labels'              => $labels,
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => true,
				'show_in_rest'        => true,
				'query_var'           => true,
				'rewrite'             => array(
					'slug'       => 'service',
					'with_front' => false,
				),
				'has_archive'         => true,
				'hierarchical'        => false,
				'exclude_from_search' => false,
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'menu_icon'           => 'dashicons-laptop',
				'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			)
		);
	}
}
