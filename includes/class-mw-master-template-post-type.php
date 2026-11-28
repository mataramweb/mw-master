<?php


/**
 * Template post type and category taxonomy.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Registers the `template` post type and `template_category` taxonomy.
 */
class MW_Master_Template_Post_Type {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action('init', array($this, 'register_post_type'), 5);
		add_action('init', array($this, 'register_taxonomy'), 5);
		add_filter('enter_title_here', array($this, 'title_placeholder'), 10, 2);
		add_filter('document_title_parts', array($this, 'archive_title_parts'));
	}

	/**
	 * Register the Template post type.
	 */
	public function register_post_type(): void {
		$labels = array(
			'name'                  => _x('Template', 'Post type general name', 'mw-master'),
			'singular_name'         => _x('Template', 'Post type singular name', 'mw-master'),
			'menu_name'             => _x('Template', 'Admin Menu text', 'mw-master'),
			'name_admin_bar'        => _x('Template', 'Add New on Toolbar', 'mw-master'),
			'archives'              => __('Arsip Template', 'mw-master'),
			'all_items'             => __('Semua Template', 'mw-master'),
			'add_new'               => __('Tambah Baru', 'mw-master'),
			'add_new_item'          => __('Tambah Template Baru', 'mw-master'),
			'new_item'              => __('Template Baru', 'mw-master'),
			'edit_item'             => __('Edit Template', 'mw-master'),
			'update_item'           => __('Perbarui Template', 'mw-master'),
			'view_item'             => __('Lihat Template', 'mw-master'),
			'view_items'            => __('Lihat Template', 'mw-master'),
			'search_items'          => __('Cari Template', 'mw-master'),
			'not_found'             => __('Template tidak ditemukan.', 'mw-master'),
			'not_found_in_trash'    => __('Tidak ada Template di tong sampah.', 'mw-master'),
			'featured_image'        => __('Screenshot Template', 'mw-master'),
			'set_featured_image'    => __('Pilih screenshot template', 'mw-master'),
			'remove_featured_image' => __('Hapus screenshot template', 'mw-master'),
			'use_featured_image'    => __('Gunakan sebagai screenshot template', 'mw-master'),
			'item_published'        => __('Template dipublikasikan.', 'mw-master'),
			'item_updated'          => __('Template diperbarui.', 'mw-master'),
		);

		register_post_type(
			'template',
			array(
				'labels'              => $labels,
				'description'         => __('Galeri demo dan contoh tampilan website Mataram Web untuk berbagai industri: travel, sekolah, otomotif, berita, dan properti. Produk display referensi pembuatan website selain halaman portofolio.', 'mw-master'),
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => true,
				'show_in_rest'        => true,
				'rest_base'           => 'mw-templates',
				'query_var'           => true,
				'rewrite'             => array(
					'slug'       => 'template',
					'with_front' => false,
					'feeds'      => false,
					'pages'      => true,
				),
				'has_archive'         => 'template',
				'hierarchical'        => false,
				'exclude_from_search' => false,
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'menu_icon'           => 'dashicons-layout',
				'menu_position'       => 21,
				'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions'),
			)
		);
	}

	/**
	 * Register the Template category taxonomy.
	 */
	public function register_taxonomy(): void {
		register_taxonomy(
			'template_category',
			array('template'),
			array(
				'labels'            => array(
					'name'              => _x('Kategori Template', 'taxonomy general name', 'mw-master'),
					'singular_name'     => _x('Kategori Template', 'taxonomy singular name', 'mw-master'),
					'menu_name'         => __('Kategori Template', 'mw-master'),
					'all_items'         => __('Semua Kategori Template', 'mw-master'),
					'edit_item'         => __('Edit Kategori Template', 'mw-master'),
					'view_item'         => __('Lihat Kategori Template', 'mw-master'),
					'update_item'       => __('Perbarui Kategori Template', 'mw-master'),
					'add_new_item'      => __('Tambah Kategori Template Baru', 'mw-master'),
					'new_item_name'     => __('Nama Kategori Template Baru', 'mw-master'),
					'parent_item'       => __('Kategori Induk', 'mw-master'),
					'parent_item_colon' => __('Kategori Induk:', 'mw-master'),
					'search_items'      => __('Cari Kategori Template', 'mw-master'),
					'popular_items'     => __('Kategori Template Populer', 'mw-master'),
					'not_found'         => __('Kategori Template tidak ditemukan.', 'mw-master'),
				),
				'public'            => true,
				'publicly_queryable' => true,
				'show_ui'           => true,
				'show_in_menu'      => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rest_base'         => 'mw-template-categories',
				'hierarchical'      => true,
				'show_admin_column' => true,
				'query_var'         => true,
				'rewrite'           => array(
					'slug'       => 'kategori-template',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Better title placeholder on the editor screen.
	 *
	 * @param string   $text Existing placeholder.
	 * @param \WP_Post $post Current post.
	 * @return string
	 */
	public function title_placeholder(string $text, \WP_Post $post): string {
		if ('template' === $post->post_type) {
			return __('Contoh: MW Travel — Template Agen Tour & Rental', 'mw-master');
		}

		return $text;
	}

	/**
	 * Sharper document title on the catalogue archive.
	 *
	 * @param array $parts Title parts.
	 * @return array
	 */
	public function archive_title_parts(array $parts): array {
		if (is_post_type_archive('template')) {
			$parts['title'] = __('Galeri Demo & Contoh Website', 'mw-master');
		}

		return $parts;
	}
}
