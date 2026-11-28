<?php
/**
 * Admin list-table columns, taxonomy filter, and admin assets.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Admin
 */
class MW_Master_Admin {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Admin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Admin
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
		add_filter( 'manage_kerja_posts_columns', array( $this, 'kerja_columns' ) );
		add_action( 'manage_kerja_posts_custom_column', array( $this, 'kerja_column_content' ), 10, 2 );
		add_filter( 'manage_service_posts_columns', array( $this, 'service_columns' ) );
		add_action( 'manage_service_posts_custom_column', array( $this, 'service_column_content' ), 10, 2 );

		add_action( 'restrict_manage_posts', array( $this, 'render_kerja_filters' ) );
		add_action( 'pre_get_posts', array( $this, 'filter_kerja_query' ) );

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Add the "Kategori" column to the Portofolio list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function kerja_columns( $columns ) {
		return $this->insert_after_title( $columns, 'mwm_kategori', __( 'Kategori', 'mw-master' ) );
	}

	/**
	 * Add the "Kategori Service" column to the Service list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function service_columns( $columns ) {
		return $this->insert_after_title( $columns, 'mwm_kategori', __( 'Kategori Service', 'mw-master' ) );
	}

	/**
	 * Insert a column right after the title column.
	 *
	 * @param array  $columns Existing columns.
	 * @param string $key     New column key.
	 * @param string $label   New column label.
	 * @return array
	 */
	private function insert_after_title( $columns, $key, $label ) {
		$new_columns = array();

		foreach ( $columns as $column_key => $column_label ) {
			$new_columns[ $column_key ] = $column_label;
			if ( 'title' === $column_key ) {
				$new_columns[ $key ] = $label;
			}
		}

		return $new_columns;
	}

	/**
	 * Render the Portofolio kategori column.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	public function kerja_column_content( $column, $post_id ) {
		if ( 'mwm_kategori' === $column ) {
			$this->render_terms( $post_id, 'kategori-portofolio' );
		}
	}

	/**
	 * Render the Service kategori column.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	public function service_column_content( $column, $post_id ) {
		if ( 'mwm_kategori' === $column ) {
			$this->render_terms( $post_id, 'kategori-service' );
		}
	}

	/**
	 * Output linked terms for a post, or a dash when empty.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy slug.
	 */
	private function render_terms( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			echo '<span style="color:#999;">&mdash;</span>';
			return;
		}

		$links = array();

		foreach ( $terms as $term ) {
			$link = get_term_link( $term );

			if ( is_wp_error( $link ) ) {
				$links[] = esc_html( $term->name );
			} else {
				$links[] = '<a href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a>';
			}
		}

		echo implode( ', ', $links );
	}

	/**
	 * Render the kategori dropdown above the Portofolio list table.
	 */
	public function render_kerja_filters() {
		global $typenow;

		if ( 'kerja' !== $typenow ) {
			return;
		}

		$selected = isset( $_GET['mwm_kategori_portofolio'] ) ? absint( $_GET['mwm_kategori_portofolio'] ) : 0;

		wp_dropdown_categories(
			array(
				'show_option_all' => __( 'Semua Kategori', 'mw-master' ),
				'taxonomy'        => 'kategori-portofolio',
				'name'            => 'mwm_kategori_portofolio',
				'orderby'         => 'name',
				'order'           => 'ASC',
				'selected'        => $selected,
				'hierarchical'    => true,
				'show_count'      => true,
				'hide_empty'      => false,
				'value_field'     => 'term_id',
			)
		);
	}

	/**
	 * Apply the kategori filter to the Portofolio admin query.
	 *
	 * @param WP_Query $query Current query.
	 */
	public function filter_kerja_query( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'kerja' !== $query->get( 'post_type' ) ) {
			return;
		}

		$term_id = isset( $_GET['mwm_kategori_portofolio'] ) ? absint( $_GET['mwm_kategori_portofolio'] ) : 0;

		if ( $term_id <= 0 ) {
			return;
		}

		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'kategori-portofolio',
					'field'    => 'term_id',
					'terms'    => $term_id,
				),
			)
		);
	}

	/**
	 * Enqueue admin styles and the term image picker.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_assets( $hook_suffix ) {
		$screen = get_current_screen();

		if ( ! $screen ) {
			return;
		}

		$is_term_screen = in_array( $hook_suffix, array( 'edit-tags.php', 'term.php' ), true )
			&& isset( $screen->taxonomy )
			&& 'kategori-portofolio' === $screen->taxonomy;

		$is_post_screen = in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true )
			&& in_array( $screen->post_type, array( 'kerja', 'service', 'template' ), true );

		if ( ! $is_term_screen && ! $is_post_screen ) {
			return;
		}

		wp_enqueue_style(
			'mw-master-admin',
			MW_MASTER_URL . 'assets/css/admin.css',
			array(),
			MW_MASTER_VERSION
		);

		if ( $is_term_screen ) {
			wp_enqueue_media();
			wp_enqueue_script(
				'mw-master-term-image',
				MW_MASTER_URL . 'assets/js/term-image.js',
				array( 'jquery' ),
				MW_MASTER_VERSION,
				true
			);
		}
	}
}
