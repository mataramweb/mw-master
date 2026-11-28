<?php
/**
 * Custom taxonomies and the "Gambar" term field for Kategori Portofolio.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Taxonomies
 */
class MW_Master_Taxonomies {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Taxonomies|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Taxonomies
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
		add_action( 'init', array( $this, 'register_taxonomies' ), 5 );
		add_action( 'init', array( $this, 'register_term_meta' ) );

		add_action( 'kategori-portofolio_add_form_fields', array( $this, 'add_term_image_field' ) );
		add_action( 'kategori-portofolio_edit_form_fields', array( $this, 'edit_term_image_field' ), 10, 2 );
		add_action( 'created_kategori-portofolio', array( $this, 'save_term_image_field' ) );
		add_action( 'edited_kategori-portofolio', array( $this, 'save_term_image_field' ) );

		add_filter( 'manage_edit-kategori-portofolio_columns', array( $this, 'term_columns' ) );
		add_filter( 'manage_kategori-portofolio_custom_column', array( $this, 'term_column_content' ), 10, 3 );
	}

	/**
	 * Register `kategori-portofolio` and `kategori-service`.
	 */
	public function register_taxonomies() {
		register_taxonomy(
			'kategori-portofolio',
			// Post type legacy ikut dipertahankan agar relasi data lama tetap terbaca.
			array( 'kerja', 'portofolio', 'astra-portfolio' ),
			array(
				'labels'             => array(
					'name'              => _x( 'Kategori Portofolio', 'taxonomy general name', 'mw-master' ),
					'singular_name'     => _x( 'Kategori Portofolio', 'taxonomy singular name', 'mw-master' ),
					'menu_name'         => __( 'Kategori Portofolio', 'mw-master' ),
					'all_items'         => __( 'Semua Kategori Portofolio', 'mw-master' ),
					'edit_item'         => __( 'Edit Kategori Portofolio', 'mw-master' ),
					'view_item'         => __( 'Lihat Kategori Portofolio', 'mw-master' ),
					'update_item'       => __( 'Update Kategori Portofolio', 'mw-master' ),
					'add_new_item'      => __( 'Tambah Kategori Portofolio Baru', 'mw-master' ),
					'new_item_name'     => __( 'Nama Kategori Portofolio Baru', 'mw-master' ),
					'parent_item'       => __( 'Kategori Induk', 'mw-master' ),
					'parent_item_colon' => __( 'Kategori Induk:', 'mw-master' ),
					'search_items'      => __( 'Cari Kategori Portofolio', 'mw-master' ),
					'popular_items'     => __( 'Kategori Portofolio Populer', 'mw-master' ),
					'not_found'         => __( 'Kategori Portofolio tidak ditemukan.', 'mw-master' ),
				),
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'hierarchical'       => true,
				'show_admin_column'  => false,
				'query_var'          => false,
				'rewrite'            => array(
					'slug'       => 'kategori-portofolio',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			'kategori-service',
			array( 'service' ),
			array(
				'labels'             => array(
					'name'              => _x( 'Kategori Service', 'taxonomy general name', 'mw-master' ),
					'singular_name'     => _x( 'Kategori Service', 'taxonomy singular name', 'mw-master' ),
					'menu_name'         => __( 'Kategori Service', 'mw-master' ),
					'all_items'         => __( 'Semua Kategori Service', 'mw-master' ),
					'edit_item'         => __( 'Edit Kategori Service', 'mw-master' ),
					'view_item'         => __( 'Lihat Kategori Service', 'mw-master' ),
					'update_item'       => __( 'Update Kategori Service', 'mw-master' ),
					'add_new_item'      => __( 'Tambah Kategori Service Baru', 'mw-master' ),
					'new_item_name'     => __( 'Nama Kategori Service Baru', 'mw-master' ),
					'parent_item'       => __( 'Kategori Induk', 'mw-master' ),
					'parent_item_colon' => __( 'Kategori Induk:', 'mw-master' ),
					'search_items'      => __( 'Cari Kategori Service', 'mw-master' ),
					'popular_items'     => __( 'Kategori Service Populer', 'mw-master' ),
					'not_found'         => __( 'Kategori Service tidak ditemukan.', 'mw-master' ),
				),
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'hierarchical'       => true,
				'show_admin_column'  => false,
				'query_var'          => false,
				'rewrite'            => array(
					'slug'       => 'kategori-service',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Register `gambar` term meta so it is available through REST.
	 */
	public function register_term_meta() {
		register_term_meta(
			'kategori-portofolio',
			'gambar',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => function () {
					return current_user_can( 'manage_categories' );
				},
			)
		);
	}

	/**
	 * Render the "Gambar" field on the add-term screen.
	 */
	public function add_term_image_field() {
		wp_nonce_field( 'mwm_save_term_gambar', 'mwm_term_gambar_nonce' );
		?>
		<div class="form-field mwm-term-gambar-field">
			<label for="mwm-term-gambar"><?php esc_html_e( 'Gambar', 'mw-master' ); ?></label>
			<input type="hidden" id="mwm-term-gambar" class="mwm-term-gambar-input" name="gambar" value="" />
			<div class="mwm-term-gambar-preview"></div>
			<p class="mwm-term-gambar-actions">
				<button type="button" class="button mwm-term-gambar-upload">
					<span class="dashicons dashicons-format-image" style="vertical-align:text-top;"></span>
					<span class="mwm-term-gambar-button-text"><?php esc_html_e( 'Pilih Gambar', 'mw-master' ); ?></span>
				</button>
				<button type="button" class="button button-link-delete mwm-term-gambar-remove" style="display:none;">
					<?php esc_html_e( 'Hapus', 'mw-master' ); ?>
				</button>
			</p>
			<p class="description"><?php esc_html_e( 'Gambar kategori portofolio (disimpan sebagai URL).', 'mw-master' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the "Gambar" field on the edit-term screen.
	 *
	 * @param WP_Term $term     Current term.
	 * @param string  $taxonomy Current taxonomy slug.
	 */
	public function edit_term_image_field( $term, $taxonomy ) {
		wp_nonce_field( 'mwm_save_term_gambar', 'mwm_term_gambar_nonce' );
		$value   = (string) get_term_meta( $term->term_id, 'gambar', true );
		$preview = self::resolve_image_url( $value );
		?>
		<tr class="form-field mwm-term-gambar-field">
			<th scope="row">
				<label for="mwm-term-gambar"><?php esc_html_e( 'Gambar', 'mw-master' ); ?></label>
			</th>
			<td>
				<input type="hidden" id="mwm-term-gambar" class="mwm-term-gambar-input" name="gambar" value="<?php echo esc_attr( $value ); ?>" />
				<div class="mwm-term-gambar-preview">
					<?php if ( $preview ) : ?>
						<img src="<?php echo esc_url( $preview ); ?>" alt="" />
					<?php endif; ?>
				</div>
				<p class="mwm-term-gambar-actions">
					<button type="button" class="button mwm-term-gambar-upload">
						<span class="dashicons dashicons-format-image" style="vertical-align:text-top;"></span>
						<span class="mwm-term-gambar-button-text"><?php esc_html_e( 'Ganti Gambar', 'mw-master' ); ?></span>
					</button>
					<button type="button" class="button button-link-delete mwm-term-gambar-remove" style="<?php echo $preview ? '' : 'display:none;'; ?>">
						<?php esc_html_e( 'Hapus', 'mw-master' ); ?>
					</button>
				</p>
				<p class="description"><?php esc_html_e( 'Gambar kategori portofolio (disimpan sebagai URL).', 'mw-master' ); ?></p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save the "Gambar" term meta.
	 *
	 * @param int $term_id Term ID.
	 */
	public function save_term_image_field( $term_id ) {
		if ( ! isset( $_POST['mwm_term_gambar_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mwm_term_gambar_nonce'] ) ), 'mwm_save_term_gambar' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_categories' ) ) {
			return;
		}

		if ( ! isset( $_POST['gambar'] ) ) {
			return;
		}

		$value = trim( (string) wp_unslash( $_POST['gambar'] ) );

		if ( '' === $value ) {
			delete_term_meta( $term_id, 'gambar' );
			return;
		}

		$url = esc_url_raw( $value );

		if ( $url ) {
			update_term_meta( $term_id, 'gambar', $url );
		} else {
			delete_term_meta( $term_id, 'gambar' );
		}
	}

	/**
	 * Add a "Gambar" column to the Kategori Portofolio list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function term_columns( $columns ) {
		$new_columns = array();

		foreach ( $columns as $key => $label ) {
			$new_columns[ $key ] = $label;
			if ( 'name' === $key ) {
				$new_columns['mwm_gambar'] = __( 'Gambar', 'mw-master' );
			}
		}

		return $new_columns;
	}

	/**
	 * Render the "Gambar" column content.
	 *
	 * @param string $content     Column output.
	 * @param string $column_name Column key.
	 * @param int    $term_id     Term ID.
	 * @return string
	 */
	public function term_column_content( $content, $column_name, $term_id ) {
		if ( 'mwm_gambar' !== $column_name ) {
			return $content;
		}

		$url = self::resolve_image_url( get_term_meta( $term_id, 'gambar', true ) );

		if ( $url ) {
			return '<img src="' . esc_url( $url ) . '" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;" />';
		}

		return '<span style="color:#c3c4c7;">&mdash;</span>';
	}

	/**
	 * Resolve a stored term image value (URL or attachment ID) to a displayable URL.
	 *
	 * @param mixed $value Raw term meta value.
	 * @return string
	 */
	private static function resolve_image_url( $value ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return '';
		}

		if ( is_numeric( $value ) ) {
			$url = wp_get_attachment_image_url( (int) $value, 'medium' );
			return $url ? $url : '';
		}

		return esc_url_raw( $value );
	}
}
