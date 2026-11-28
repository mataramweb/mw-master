<?php
/**
 * Single Portfolio (kerja) template loader and project data helper.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Single
 */
class MW_Master_Single {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Single|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Single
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
		add_filter( 'template_include', array( $this, 'template_include' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_head', array( $this, 'output_service_schema' ), 30 );
	}

	/**
	 * Use the bundled detail template unless the theme provides its own.
	 *
	 * @param string $template Resolved template path.
	 * @return string
	 */
	public function template_include( $template ) {
		$type = '';

		if ( is_singular( 'kerja' ) ) {
			$type = 'kerja';
		} elseif ( is_singular( 'service' ) ) {
			$type = 'service';
		}

		if ( '' === $type ) {
			return $template;
		}

		$theme_template = locate_template( array( 'single-' . $type . '.php' ) );
		if ( $theme_template ) {
			return $theme_template;
		}

		$plugin_template = MW_MASTER_PATH . 'templates/single-' . $type . '.php';

		return file_exists( $plugin_template ) ? $plugin_template : $template;
	}

	/**
	 * Enqueue detail page styles.
	 */
	public function enqueue_assets() {
		if ( ! is_singular( 'kerja' ) && ! is_singular( 'service' ) ) {
			return;
		}

		wp_enqueue_style(
			'mw-master-single',
			MW_MASTER_URL . 'assets/css/single-portfolio.css',
			array(),
			MW_MASTER_VERSION
		);
	}

	/**
	 * Collect everything the detail template needs for a project.
	 *
	 * @param int $post_id Portfolio post ID.
	 * @return array
	 */
	public function get_project_data( $post_id ) {
		$post_id = (int) $post_id;

		$terms    = wp_get_post_terms( $post_id, 'kategori-portofolio' );
		$category = ! is_wp_error( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;

		$website = $this->get_website_url( $post_id );

		$facts = array();

		foreach ( array(
			'engine'          => __( 'Engine', 'mw-master' ),
			'template'        => __( 'Template', 'mw-master' ),
			'plugin'          => __( 'Plugin', 'mw-master' ),
			'tingkat-costum-' => __( 'Tingkat Custom', 'mw-master' ),
		) as $key => $label ) {
			$value = $this->get_meta_text( $post_id, $key );

			if ( $value !== '' ) {
				$facts[] = array(
					'key'   => $key,
					'label' => $label,
					'value' => $value,
				);
			}
		}

		return array(
			'category' => $category,
			'website'  => $website,
			'facts'    => $facts,
			'price'    => $this->get_meta_text( $post_id, 'range-harga' ),
			'date'     => (string) get_the_date( '', $post_id ),
			'datetime' => (string) get_the_date( 'c', $post_id ),
		);
	}

	/**
	 * Collect everything the service detail template needs.
	 *
	 * @param int $post_id Service post ID.
	 * @return array
	 */
	public function get_service_data( $post_id ) {
		$post_id = (int) $post_id;

		$terms    = wp_get_post_terms( $post_id, 'kategori-service' );
		$category = ! is_wp_error( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;

		$facts = array();

		if ( $category instanceof WP_Term ) {
			$facts[] = array(
				'key'   => 'kategori',
				'label' => __( 'Kategori', 'mw-master' ),
				'value' => $category->name,
			);
		}

		return array(
			'category' => $category,
			'price'    => $this->get_meta_text( $post_id, 'price' ),
			'facts'    => $facts,
			'date'     => (string) get_the_date( '', $post_id ),
			'datetime' => (string) get_the_date( 'c', $post_id ),
		);
	}

	/**
	 * Related portfolio IDs: same category first, topped up with latest projects.
	 *
	 * @param int $post_id Current portfolio ID.
	 * @param int $limit   Maximum number of IDs.
	 * @return int[]
	 */
	public function get_related_ids( $post_id, $limit = 3 ) {
		return $this->get_related_post_ids( (int) $post_id, 'kerja', 'kategori-portofolio', $limit );
	}

	/**
	 * Related service IDs: same category first, topped up with latest services.
	 *
	 * @param int $post_id Current service ID.
	 * @param int $limit   Maximum number of IDs.
	 * @return int[]
	 */
	public function get_related_service_ids( $post_id, $limit = 3 ) {
		return $this->get_related_post_ids( (int) $post_id, 'service', 'kategori-service', $limit );
	}

	/**
	 * Query related post IDs for a detail page.
	 *
	 * @param int    $post_id  Current post ID.
	 * @param string $post_type Post type slug.
	 * @param string $taxonomy  Category taxonomy.
	 * @param int    $limit     Maximum number of IDs.
	 * @return int[]
	 */
	private function get_related_post_ids( $post_id, $post_type, $taxonomy, $limit ) {
		$limit = max( 1, min( 6, (int) $limit ) );

		$args = array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'post__not_in'        => array( $post_id ),
			'fields'              => 'ids',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);

		$ids      = array();
		$term_ids = wp_get_post_terms( $post_id, $taxonomy, array( 'fields' => 'ids' ) );

		if ( ! is_wp_error( $term_ids ) && ! empty( $term_ids ) ) {
			$ids = array_map( 'intval', get_posts( array_merge( $args, array(
				'tax_query' => array(
					array(
						'taxonomy' => $taxonomy,
						'field'    => 'term_id',
						'terms'    => array_map( 'intval', $term_ids ),
					),
				),
			) ) ) );
		}

		if ( count( $ids ) < $limit ) {
			$extra = get_posts( array_merge( $args, array(
				'posts_per_page' => $limit - count( $ids ),
				'post__not_in'   => array_merge( array( $post_id ), $ids ),
			) ) );

			$ids = array_merge( $ids, array_map( 'intval', $extra ) );
		}

		return array_values( array_unique( $ids ) );
	}

	/**
	 * Print Service structured data for service detail pages.
	 */
	public function output_service_schema() {
		if ( ! is_singular( 'service' ) ) {
			return;
		}

		$post_id = (int) get_queried_object_id();
		if ( $post_id <= 0 ) {
			return;
		}

		$data        = $this->get_service_data( $post_id );
		$description = wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $post_id ) ), 45, '…' );

		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => wp_strip_all_tags( get_the_title( $post_id ) ),
			'url'         => (string) get_permalink( $post_id ),
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => wp_strip_all_tags( (string) get_bloginfo( 'name' ) ),
				'url'   => home_url( '/' ),
			),
		);

		if ( '' !== $description ) {
			$schema['description'] = $description;
		}

		if ( $data['category'] instanceof WP_Term ) {
			$schema['serviceType'] = $data['category']->name;
		}

		$price = $this->parse_price( $data['price'] );
		if ( $price > 0 ) {
			$schema['offers'] = array(
				'@type'         => 'Offer',
				'price'         => $price,
				'priceCurrency' => 'IDR',
				'url'           => (string) get_permalink( $post_id ),
			);
		}

		$image = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( is_string( $image ) && '' !== $image ) {
			$schema['image'] = $image;
		}

		$schema = apply_filters( 'mw_master_service_schema', $schema, $post_id );
		$json   = wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );

		if ( is_string( $json ) && '' !== $json ) {
			wp_print_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
		}
	}

	/**
	 * Extract a numeric price from strings such as "Rp 350.000 / sesi".
	 *
	 * @param string $value Raw price.
	 * @return int
	 */
	private function parse_price( $value ) {
		if ( preg_match( '/\d[\d.,]*/', (string) $value, $matches ) ) {
			return (int) preg_replace( '/\D/', '', $matches[0] );
		}

		return 0;
	}

	/**
	 * Read a meta value as plain text, flattening JetEngine-style arrays.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @return string
	 */
	private function get_meta_text( $post_id, $key ) {
		$value = get_post_meta( (int) $post_id, $key, true );

		if ( is_array( $value ) ) {
			$value = reset( $value );
		}

		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}

	/**
	 * Validate the external project URL.
	 *
	 * @param int $post_id Post ID.
	 * @return string Empty string when unavailable or invalid.
	 */
	private function get_website_url( $post_id ) {
		$url = $this->get_meta_text( $post_id, 'astra-site-url' );

		if ( $url === '' ) {
			return '';
		}

		if ( ! preg_match( '#^https?://#i', $url ) ) {
			$url = 'https://' . ltrim( $url, '/' );
		}

		$url = esc_url_raw( $url );

		return wp_http_validate_url( $url ) ? $url : '';
	}
}
