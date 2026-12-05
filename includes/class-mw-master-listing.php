<?php
/**
 * Listing Grid renderer and [mw_master_listing] shortcode.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Listing
 */
class MW_Master_Listing {

	/**
	 * Singleton instance.
	 *
	 * @var MW_Master_Listing|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return MW_Master_Listing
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
		add_shortcode( 'mw_master_listing', array( $this, 'shortcode' ) );
	}

	/**
	 * Handle the [mw_master_listing] shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( $this->defaults(), $atts, 'mw_master_listing' );

		ob_start();
		$this->render_listing( $atts );
		return (string) ob_get_clean();
	}

	/**
	 * Default arguments shared by the shortcode and the Elementor widget.
	 *
	 * @return array
	 */
	public function defaults() {
		return array(
			'post_type'     => 'kerja',
			'style'         => 'card',
			'columns'       => '3',
			'limit'         => '6',
			'category'      => '',
			'orderby'       => 'date',
			'order'         => 'DESC',
			'offset'        => '0',
			'ids'           => '',
			'exclude'       => '0',
			'show_category' => '1',
			'show_excerpt'  => '1',
			'show_meta'     => '1',
			'show_cta'      => '1',
			'title_tag'     => 'h3',
			'image_size'    => 'full',
			'class'         => '',
		);
	}

	/**
	 * Render the listing grid.
	 *
	 * @param array $args Listing arguments.
	 */
	public function render_listing( $args ) {
		$args  = $this->normalize_args( $args );
		$query = new WP_Query( $this->build_query_args( $args ) );
		$posts = $query->posts;

		wp_reset_postdata();

		$this->render_posts( $posts, $args );
	}

	/**
	 * Render a listing grid from an existing set of posts.
	 *
	 * @param array $posts WP_Post objects (for example the main archive query).
	 * @param array $args  Listing arguments.
	 */
	public function render_posts( $posts, $args = array() ) {
		$args = $this->normalize_args( $args );

		wp_enqueue_style(
			'mw-master-listing',
			MW_MASTER_URL . 'assets/css/listing.css',
			array(),
			MW_MASTER_VERSION
		);

		$posts = array_values( array_filter( (array) $posts, static function ( $post ) {
			return $post instanceof WP_Post;
		} ) );

		$classes = array(
			'mwm-listing',
			'mwm-listing--' . $args['style'],
			'mwm-listing--cols-' . $args['columns'],
			'mwm-listing--' . $args['post_type'],
		);

		$classes = array_unique( array_filter( array_merge( $classes, $args['classes'] ) ) );
		$class   = implode( ' ', $classes );

		if ( empty( $posts ) ) {
			echo '<div class="' . esc_attr( $class ) . '"><p class="mwm-listing__empty">' . esc_html( $this->get_empty_text( $args['post_type'] ) ) . '</p></div>';
			return;
		}

		echo '<div class="' . esc_attr( $class ) . '">';

		foreach ( $posts as $post ) {
			$this->render_item( $post, $args );
		}

		echo '</div>';
	}

	/**
	 * Sanitize and normalize listing arguments.
	 *
	 * @param array $args Raw arguments.
	 * @return array
	 */
	private function normalize_args( $args ) {
		$args = wp_parse_args( $args, $this->defaults() );

		$post_type = in_array( $args['post_type'], array( 'kerja', 'service' ), true ) ? $args['post_type'] : 'kerja';
		$style     = in_array( $args['style'], array( 'card', 'overlay', 'minimal', 'featured' ), true ) ? $args['style'] : 'card';
		$orderby   = in_array( $args['orderby'], array( 'date', 'modified', 'title', 'menu_order', 'rand', 'ID' ), true ) ? $args['orderby'] : 'date';

		$category = sanitize_text_field( (string) $args['category'] );
		$terms    = array_filter( array_map( 'trim', explode( ',', $category ) ) );
		$terms    = array_values( array_map( 'sanitize_text_field', $terms ) );
		$field    = 'slug';

		if ( ! empty( $terms ) ) {
			$field = 'term_id';
			foreach ( $terms as $term ) {
				if ( ! ctype_digit( $term ) ) {
					$field = 'slug';
					break;
				}
			}
		}

		$class_string = is_array( $args['class'] ) ? implode( ' ', $args['class'] ) : (string) $args['class'];
		$classes      = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $class_string ) ) ) );

		$title_tag = strtolower( sanitize_key( (string) ( isset( $args['title_tag'] ) ? $args['title_tag'] : 'h3' ) ) );
		if ( ! in_array( $title_tag, array( 'h2', 'h3', 'h4', 'p', 'div' ), true ) ) {
			$title_tag = 'h3';
		}

		$image_size = sanitize_key( (string) $args['image_size'] );

		$ids_string  = is_array( $args['ids'] ) ? implode( ',', $args['ids'] ) : (string) $args['ids'];
		$include_ids = array_slice( array_values( array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $ids_string ) ) ) ) ), 0, 24 );

		return array(
			'post_type'     => $post_type,
			'style'         => $style,
			'columns'       => max( 2, min( 4, (int) $args['columns'] ) ),
			'limit'         => max( 1, min( 24, (int) $args['limit'] ) ),
			'include_ids'   => $include_ids,
			'category_term' => $terms,
			'category_by'   => $field,
			'orderby'       => $orderby,
			'order'         => 'ASC' === strtoupper( (string) $args['order'] ) ? 'ASC' : 'DESC',
			'offset'        => absint( $args['offset'] ),
			'exclude_id'    => absint( $args['exclude'] ),
			'show_category' => wp_validate_boolean( $args['show_category'] ),
			'show_excerpt'  => wp_validate_boolean( $args['show_excerpt'] ),
			'show_meta'     => wp_validate_boolean( $args['show_meta'] ),
			'show_cta'      => wp_validate_boolean( $args['show_cta'] ),
			'title_tag'     => $title_tag,
			'image_size'    => '' !== $image_size ? $image_size : 'full',
			'classes'       => $classes,
		);
	}

	/**
	 * Build WP_Query arguments from normalized arguments.
	 *
	 * @param array $args Normalized arguments.
	 * @return array
	 */
	private function build_query_args( $args ) {
		$query_args = array(
			'post_type'           => $args['post_type'],
			'post_status'         => 'publish',
			'posts_per_page'      => $args['limit'],
			'orderby'             => $args['orderby'],
			'order'               => $args['order'],
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		if ( $args['offset'] > 0 ) {
			$query_args['offset'] = $args['offset'];
		}

		if ( $args['exclude_id'] > 0 ) {
			$query_args['post__not_in'] = array( $args['exclude_id'] );
		}

		if ( ! empty( $args['include_ids'] ) ) {
			$query_args['post__in']       = $args['include_ids'];
			$query_args['orderby']        = 'post__in';
			$query_args['posts_per_page'] = count( $args['include_ids'] );
		}

		if ( ! empty( $args['category_term'] ) ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => $this->get_taxonomy( $args['post_type'] ),
					'field'    => $args['category_by'],
					'terms'    => $args['category_term'],
				),
			);
		}

		return $query_args;
	}

	/**
	 * Render a single listing item.
	 *
	 * @param WP_Post $post Current post.
	 * @param array   $args Normalized arguments.
	 */
	private function render_item( $post, $args ) {
		$permalink = get_permalink( $post );
		$title     = get_the_title( $post );

		if ( '' === $title ) {
			$title = __( '(Tanpa judul)', 'mw-master' );
		}

		$thumbnail = get_the_post_thumbnail(
			$post,
			$args['image_size'],
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);

		$term_badge   = $args['show_category'] ? $this->get_term_badge( $post->ID, $args['post_type'] ) : '';
		$excerpt_html = $args['show_excerpt'] ? $this->get_excerpt_html( $post ) : '';
		$meta_html    = $args['show_meta'] ? $this->get_meta_html( $post->ID, $args['post_type'] ) : '';
		$cta_html     = $args['show_cta'] ? $this->get_cta_html( $post, $args['post_type'] ) : '';
		?>
		<article class="mwm-listing__item">
			<a class="mwm-listing__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" tabindex="-1">
				<?php echo $thumbnail ? $thumbnail : '<span class="mwm-listing__placeholder" aria-hidden="true"></span>'; ?>
			</a>
			<div class="mwm-listing__body">
				<?php echo $term_badge; ?>
				<<?php echo tag_escape( $args['title_tag'] ); ?> class="mwm-listing__title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
				</<?php echo tag_escape( $args['title_tag'] ); ?>>
				<?php echo $excerpt_html; ?>
				<?php echo $meta_html; ?>
				<?php echo $cta_html; ?>
			</div>
		</article>
		<?php
	}

	/**
	 * Build the category badge markup.
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $post_type Post type.
	 * @return string
	 */
	private function get_term_badge( $post_id, $post_type ) {
		$terms = get_the_terms( $post_id, $this->get_taxonomy( $post_type ) );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}

		$term = reset( $terms );
		$link = get_term_link( $term );

		if ( is_wp_error( $link ) ) {
			return '<span class="mwm-listing__term">' . esc_html( $term->name ) . '</span>';
		}

		return '<a class="mwm-listing__term" href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a>';
	}

	/**
	 * Build the excerpt markup.
	 *
	 * @param WP_Post $post Current post.
	 * @return string
	 */
	private function get_excerpt_html( $post ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $post ) ), 18, '…' );

		if ( '' === trim( $excerpt ) ) {
			return '';
		}

		return '<p class="mwm-listing__excerpt">' . esc_html( $excerpt ) . '</p>';
	}

	/**
	 * Build the meta items markup.
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $post_type Post type.
	 * @return string
	 */
	private function get_meta_html( $post_id, $post_type ) {
		$items = $this->get_meta_items( $post_id, $post_type );
		$html  = '';

		foreach ( $items as $item ) {
			$html .= '<span class="mwm-listing__meta-item">'
				. '<span class="mwm-listing__meta-label">' . esc_html( $item['label'] ) . '</span>'
				. '<span class="mwm-listing__meta-value">' . esc_html( $item['value'] ) . '</span>'
				. '</span>';
		}

		if ( '' === $html ) {
			return '';
		}

		return '<div class="mwm-listing__meta">' . $html . '</div>';
	}

	/**
	 * Collect non-empty meta rows for a listing item.
	 *
	 * @param int    $post_id   Post ID.
	 * @param string $post_type Post type.
	 * @return array
	 */
	private function get_meta_items( $post_id, $post_type ) {
		if ( 'service' === $post_type ) {
			$definitions = array(
				array(
					'label' => __( 'Harga', 'mw-master' ),
					'key'   => 'price',
				),
			);
		} else {
			$definitions = array(
				array(
					'label' => __( 'Engine', 'mw-master' ),
					'key'   => 'engine',
				),
				array(
					'label' => __( 'Template', 'mw-master' ),
					'key'   => 'template',
				),
				array(
					'label' => __( 'Range Harga', 'mw-master' ),
					'key'   => 'range-harga',
				),
			);
		}

		$items = array();

		foreach ( $definitions as $definition ) {
			$value = $this->get_meta_text( $post_id, $definition['key'] );

			if ( '' !== $value ) {
				$items[] = array(
					'label' => $definition['label'],
					'value' => $value,
				);
			}
		}

		return apply_filters( 'mw_master_listing_meta_items', $items, $post_id, $post_type );
	}

	/**
	 * Build the CTA markup.
	 *
	 * @param WP_Post $post      Current post.
	 * @param string  $post_type Post type.
	 * @return string
	 */
	private function get_cta_html( $post, $post_type ) {
		$url      = get_permalink( $post );
		$label    = __( 'Lihat Detail', 'mw-master' );
		$external = false;

		if ( 'kerja' === $post_type ) {
			$website = esc_url_raw( $this->get_meta_text( $post->ID, 'astra-site-url' ) );

			if ( '' !== $website ) {
				$url      = $website;
				$label    = __( 'Lihat Website', 'mw-master' );
				$external = true;
			}
		}

		$target = $external ? ' target="_blank" rel="noopener noreferrer nofollow"' : '';

		return '<a class="mwm-listing__cta" href="' . esc_url( $url ) . '"' . $target . '>'
			. esc_html( $label )
			. ' <span class="mwm-listing__cta-arrow" aria-hidden="true">&rarr;</span>'
			. '</a>';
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
	 * Get the taxonomy associated with a post type.
	 *
	 * @param string $post_type Post type.
	 * @return string
	 */
	private function get_taxonomy( $post_type ) {
		return 'service' === $post_type ? 'kategori-service' : 'kategori-portofolio';
	}

	/**
	 * Empty state text.
	 *
	 * @param string $post_type Post type.
	 * @return string
	 */
	private function get_empty_text( $post_type ) {
		return 'service' === $post_type
			? __( 'Belum ada Service yang dipublikasikan.', 'mw-master' )
			: __( 'Belum ada Portofolio yang dipublikasikan.', 'mw-master' );
	}
}
