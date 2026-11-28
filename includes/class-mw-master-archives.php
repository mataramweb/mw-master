<?php
/**
 * Post type archive routing and shared archive helpers.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Archives
 */
class MW_Master_Archives {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Archives|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Archives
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
		add_action( 'pre_get_posts', array( $this, 'modify_archive_query' ) );
		add_filter( 'template_include', array( $this, 'template_include' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Check if current query is a portfolio (kerja) archive or search.
	 *
	 * @return bool
	 */
	public function is_kerja_archive(): bool {
		if ( is_post_type_archive( 'kerja' ) ) {
			return true;
		}

		if ( is_search() ) {
			$pt = get_query_var( 'post_type' );
			if ( 'kerja' === $pt || ( is_array( $pt ) && in_array( 'kerja', $pt, true ) ) ) {
				return true;
			}

			$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
			if ( false !== strpos( $req_uri, '/portofolio' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Show all services on a single archive page so category grouping is complete.
	 *
	 * @param WP_Query $query Current query object.
	 */
	public function modify_archive_query( $query ) {
		if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() ) {
			return;
		}

		if ( $query->is_post_type_archive( 'service' ) ) {
			$query->set( 'posts_per_page', -1 );
			$query->set( 'nopaging', true );
			$query->set( 'orderby', array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			) );
		}

		if ( $query->is_search() ) {
			$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
			if ( false !== strpos( $req_uri, '/portofolio' ) && ! $query->get( 'post_type' ) ) {
				$query->set( 'post_type', 'kerja' );
			}
		}
	}

	/**
	 * Use bundled archive templates unless the theme provides its own.
	 *
	 * @param string $template Resolved template path.
	 * @return string
	 */
	public function template_include( $template ) {
		$type = '';

		if ( $this->is_kerja_archive() ) {
			$type = 'kerja';
		} elseif ( is_post_type_archive( 'service' ) ) {
			$type = 'service';
		}

		if ( '' === $type ) {
			return $template;
		}

		$theme_template = locate_template( array( 'archive-' . $type . '.php' ) );
		if ( $theme_template ) {
			return $theme_template;
		}

		$plugin_template = MW_MASTER_PATH . 'templates/archive-' . $type . '.php';

		return file_exists( $plugin_template ) ? $plugin_template : $template;
	}

	/**
	 * Enqueue archive styles.
	 */
	public function enqueue_assets() {
		if ( ! $this->is_kerja_archive() && ! is_post_type_archive( 'service' ) ) {
			return;
		}

		wp_enqueue_style(
			'mw-master-archive',
			MW_MASTER_URL . 'assets/css/archive.css',
			array(),
			MW_MASTER_VERSION
		);

		if ( $this->is_kerja_archive() ) {
			wp_enqueue_style(
				'mw-master-portfolio',
				MW_MASTER_URL . 'assets/css/portfolio.css',
				array( 'mw-master-archive' ),
				MW_MASTER_VERSION
			);

			wp_enqueue_script(
				'mw-master-portfolio-archive',
				MW_MASTER_URL . 'assets/js/portfolio-archive.js',
				array(),
				MW_MASTER_VERSION,
				true
			);

			$this->enqueue_motion_assets( 'mw-master-portfolio-motion', 'assets/js/portfolio-motion.js' );
		} elseif ( is_post_type_archive( 'service' ) ) {
			wp_enqueue_style(
				'mw-master-service-archive',
				MW_MASTER_URL . 'assets/css/service-archive.css',
				array( 'mw-master-archive' ),
				MW_MASTER_VERSION
			);

			wp_enqueue_script(
				'mw-master-service-archive',
				MW_MASTER_URL . 'assets/js/service-archive.js',
				array(),
				MW_MASTER_VERSION,
				true
			);

			$this->enqueue_motion_assets( 'mw-master-service-motion', 'assets/js/service-motion.js' );
		}
	}

	/**
	 * Enqueue the Motion library and an archive card animation script.
	 *
	 * @param string $handle   Script handle for the animation script.
	 * @param string $relative Script path relative to the plugin directory.
	 */
	private function enqueue_motion_assets( string $handle, string $relative ) {
		$vendor = MW_MASTER_PATH . 'assets/js/vendor/motion.min.js';
		$script = MW_MASTER_PATH . $relative;

		if ( ! is_file( $vendor ) || ! is_file( $script ) ) {
			return;
		}

		wp_enqueue_script(
			'mw-master-motion',
			MW_MASTER_URL . 'assets/js/vendor/motion.min.js',
			array(),
			(string) filemtime( $vendor ),
			true
		);

		wp_enqueue_script(
			$handle,
			MW_MASTER_URL . $relative,
			array( 'mw-master-motion' ),
			(string) filemtime( $script ),
			true
		);
	}

	/**
	 * Resolve the contact page URL used by archive and service CTAs.
	 *
	 * @return string
	 */
	public function get_contact_url() {
		$page = get_page_by_path( 'kontak' );
		$url  = $page instanceof WP_Post ? (string) get_permalink( $page ) : '';

		return (string) apply_filters( 'mw_master_contact_url', $url );
	}

	/**
	 * Print numbered pagination for the current archive query.
	 *
	 * @param WP_Query|null $query Query to paginate. Defaults to the main query.
	 */
	public function render_pagination( $query = null ) {
		if ( ! $query instanceof WP_Query ) {
			$query = $GLOBALS['wp_query'] ?? null;
		}

		if ( ! $query instanceof WP_Query || (int) $query->max_num_pages < 2 ) {
			return;
		}

		$links = paginate_links( array(
			'type'      => 'array',
			'total'     => (int) $query->max_num_pages,
			'current'   => max( 1, (int) get_query_var( 'paged' ) ),
			'mid_size'  => 1,
			'prev_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 12H5"></path><path d="m11 18-6-6 6-6"></path></svg><span class="mwm-archive-pag__label">' . esc_html__( 'Sebelumnya', 'mw-master' ) . '</span>',
			'next_text' => '<span class="mwm-archive-pag__label">' . esc_html__( 'Berikutnya', 'mw-master' ) . '</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>',
		) );

		if ( empty( $links ) ) {
			return;
		}
		?>
		<nav class="mwm-archive-pagination" aria-label="<?php esc_attr_e( 'Navigasi halaman', 'mw-master' ); ?>">
			<div class="nav-links">
				<?php
				foreach ( $links as $link ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup generated by paginate_links().
					echo $link;
				}
				?>
			</div>
		</nav>
		<?php
	}
}
