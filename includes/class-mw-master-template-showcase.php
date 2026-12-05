<?php


/**
 * Showcase cards, archive grid, and the [mw_master_templates] shortcode.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Renders reusable template cards and grids.
 */
class MW_Master_Template_Showcase {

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
		add_shortcode('mw_master_templates', array($this, 'shortcode'));
	}

	/**
	 * Handle the showcase shortcode.
	 *
	 * @param array<string, mixed> $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode(array $atts): string {
		$atts = shortcode_atts(
			array(
				'category'    => '',
				'limit'       => '6',
				'columns'     => '3',
				'featured'    => '0',
				'show_filter' => '0',
				'heading'     => '',
				'title_tag'   => 'h2',
				'intro'       => '',
				'class'       => '',
				'show_more'   => '0',
				'more_text'   => '',
				'eager_first' => '0',
			),
			$atts,
			'mw_master_templates'
		);

		$limit = 'all' === $atts['limit'] ? -1 : max(1, min(24, (int) $atts['limit']));
		$query = $this->query(
			array(
				'category' => sanitize_text_field((string) $atts['category']),
				'limit'    => $limit,
				'featured' => '1' === (string) $atts['featured'],
			)
		);

		if (!$query->have_posts()) {
			return '';
		}

		$columns   = max(2, min(4, (int) $atts['columns']));
		$heading   = sanitize_text_field((string) $atts['heading']);
		$title_tag = strtolower(sanitize_key((string) $atts['title_tag']));
		if (!in_array($title_tag, array('h1', 'h2', 'h3', 'h4', 'p', 'div'), true)) {
			$title_tag = 'h2';
		}
		$intro   = sanitize_text_field((string) $atts['intro']);
		$class   = sanitize_html_class((string) $atts['class']);
		$filter  = '1' === (string) $atts['show_filter'] && -1 === $limit;

		$archive_url = (string) get_post_type_archive_link('template');
		$more_text   = sanitize_text_field((string) $atts['more_text']);
		$more_text   = '' !== $more_text ? $more_text : __('Lihat Lebih Banyak', 'mw-master');
		$show_more   = '1' === (string) $atts['show_more'] && -1 !== $limit && '' !== $archive_url;

		MW_Master_Template_Assets::instance()->enqueue_styles();
		MW_Master_Template_Assets::instance()->enqueue_motion();
		MW_Master_Template_Assets::instance()->enqueue_archive_script();

		$posts = $query->posts;

		if ($show_more) {
			$published = wp_count_posts('template');
			$show_more = isset($published->publish) && (int) $published->publish > count($posts);
		}

		ob_start();
		?>
		<section class="mwt-shortcode <?php echo esc_attr($class); ?>">
			<?php if ('' !== $heading || '' !== $intro) : ?>
				<header class="mwt-section-head">
					<?php if ('' !== $heading) : ?>
						<span class="mwt-kicker"><?php esc_html_e('Template Pilihan', 'mw-master'); ?></span>
						<<?php echo tag_escape($title_tag); ?> class="mwt-section-title"><?php echo esc_html($heading); ?></<?php echo tag_escape($title_tag); ?>>
					<?php endif; ?>
					<?php if ('' !== $intro) : ?>
						<p class="mwt-section-desc"><?php echo esc_html($intro); ?></p>
					<?php endif; ?>
				</header>
			<?php endif; ?>

			<?php if ($filter) : ?>
				<?php $this->render_toolbar($posts); ?>
			<?php endif; ?>

			<div class="mwt-grid mwt-grid--cols-<?php echo esc_attr((string) $columns); ?>" data-mwt-grid>
				<?php
				$eager_first = '1' === (string) $atts['eager_first'];
				foreach ($posts as $index => $post) {
					if ($post instanceof \WP_Post) {
						$this->render_card($post, array('eager' => $eager_first && 0 === $index));
					}
				}
				?>
			</div>

			<p class="mwt-empty" data-mwt-empty hidden><?php esc_html_e('Tidak ada template pada kategori ini.', 'mw-master'); ?></p>

			<?php if ($show_more) : ?>
				<div class="mwt-more">
					<a class="mwt-btn mwt-btn--primary mwt-btn--lg" href="<?php echo esc_url($archive_url . '#katalog'); ?>">
						<?php echo esc_html($more_text); ?>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
					</a>
				</div>
			<?php endif; ?>
		</section>
		<?php
		wp_reset_postdata();

		return (string) ob_get_clean();
	}

	/**
	 * Query templates.
	 *
	 * @param array<string, mixed> $args Query arguments.
	 * @return \WP_Query
	 */
	public function query(array $args = array()): \WP_Query {
		$args = wp_parse_args(
			$args,
			array(
				'category' => '',
				'limit'    => 6,
				'featured' => false,
			)
		);

		$query_args = array(
			'post_type'           => 'template',
			'post_status'         => 'publish',
			'posts_per_page'      => (int) $args['limit'],
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		$category = (string) $args['category'];

		if ('' !== $category) {
			$terms      = array_filter(array_map('trim', explode(',', $category)));
			$tax_query  = array(
				array(
					'taxonomy' => 'template_category',
					'field'    => ctype_digit((string) reset($terms)) ? 'term_id' : 'slug',
					'terms'    => $terms,
				),
			);
			$query_args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}

		if ($args['featured']) {
			$query_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => 'mwt_featured',
					'value' => '1',
				),
			);
		}

		return new \WP_Query($query_args);
	}

	/**
	 * Render the category chips and sort control.
	 *
	 * @param \WP_Post[] $posts Rendered posts.
	 */
	public function render_toolbar(array $posts): void {
		$terms = get_terms(
			array(
				'taxonomy'   => 'template_category',
				'hide_empty' => true,
			)
		);

		if (is_wp_error($terms)) {
			$terms = array();
		}
		?>
		<div class="mwt-toolbar">
			<div class="mwt-toolbar__main">
				<span class="mwt-toolbar__count" data-mwt-count aria-live="polite"><?php echo esc_html(number_format_i18n(count($posts))); ?></span>
				<div class="mwt-tabs" role="group" aria-label="<?php esc_attr_e('Filter kategori template', 'mw-master'); ?>" data-mwt-filter>
					<button type="button" class="mwt-tab is-active" data-mwt-filter-value="all" aria-pressed="true">
						<?php esc_html_e('Semua', 'mw-master'); ?>
					</button>
					<?php foreach ($terms as $term) : ?>
						<?php if (!$term instanceof \WP_Term) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<button type="button" class="mwt-tab" data-mwt-filter-value="<?php echo esc_attr($term->slug); ?>" aria-pressed="false">
							<?php echo esc_html($term->name); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="mwt-toolbar__aside">
				<label class="mwt-search">
					<span class="mwt-search__label"><?php esc_html_e('Cari Template', 'mw-master'); ?></span>
					<input type="search" class="mwt-search__input" data-mwt-search placeholder="<?php esc_attr_e('Cari template...', 'mw-master'); ?>" autocomplete="off">
				</label>
				<label class="mwt-sort">
					<span class="screen-reader-text"><?php esc_html_e('Urutkan contoh website', 'mw-master'); ?></span>
					<select data-mwt-sort>
						<option value="featured"><?php esc_html_e('Populer', 'mw-master'); ?></option>
						<option value="newest"><?php esc_html_e('Terbaru', 'mw-master'); ?></option>
						<option value="title-asc"><?php esc_html_e('Nama A–Z', 'mw-master'); ?></option>
					</select>
				</label>
			</div>
		</div>
		<?php
	}

	/**
	 * Render one template card (Kirki-style tall scrollable thumbnail + clean caption bar).
	 *
	 * @param \WP_Post             $post Template post.
	 * @param array<string, mixed> $args Card arguments.
	 */
	public function render_card(\WP_Post $post, array $args = array()): void {
		$args = wp_parse_args(
			$args,
			array(
				'eager' => false,
			)
		);

		$post_id     = (int) $post->ID;
		$title       = get_the_title($post);
		$title       = '' !== $title ? $title : __('(Tanpa judul)', 'mw-master');
		$decoded     = html_entity_decode($title, ENT_QUOTES, 'UTF-8');
		$title_parts = preg_split('/\s+(?:—|–|-)\s+/u', $decoded, 2);
		$short_title = (!empty($title_parts[0]) && '' !== trim($title_parts[0])) ? trim($title_parts[0]) : $title;
		$permalink   = (string) get_permalink($post);
		$demo_url    = MW_Master_Template_Data::demo_url($post_id);
		$term        = MW_Master_Template_Data::primary_term($post_id);
		$tagline     = MW_Master_Template_Data::meta($post_id, 'mwt_tagline');
		$excerpt     = $tagline;

		if ('' === $excerpt) {
			$excerpt = wp_trim_words(wp_strip_all_tags((string) get_the_excerpt($post)), 14, '…');
		}

		$tech  = array_slice(MW_Master_Template_Data::tech($post_id), 0, 3);
		$terms = get_the_terms($post_id, 'template_category');

		$cat_slugs = array();

		if (!empty($terms) && !is_wp_error($terms)) {
			foreach ($terms as $cat) {
				$cat_slugs[] = $cat->slug;
			}
		}

		$attr = array(
			'loading'  => $args['eager'] ? 'eager' : 'lazy',
			'decoding' => 'async',
			'sizes'    => '(max-width: 640px) 88vw, (max-width: 880px) 44vw, (max-width: 1180px) 30vw, 360px',
		);

		if ($args['eager']) {
			$attr['fetchpriority'] = 'high';
		}

		// Cap srcset candidates to <= 768w for 360px grid cards so high-DPR screens
		// pick 492x1024 (~62 KB) or 768x1600 instead of the 243 KB 1200x2500 full file.
		$cap_srcset_width = static function (): int {
			return 768;
		};
		add_filter('max_srcset_image_width', $cap_srcset_width, 99);

		$screenshot = MW_Master_Template_Data::screenshot(
			$post_id,
			'large',
			$attr
		);

		remove_filter('max_srcset_image_width', $cap_srcset_width, 99);

		$search_haystack = trim($decoded . ' ' . ($term instanceof \WP_Term ? $term->name : '') . ' ' . $tagline . ' ' . implode(' ', $tech));
		?>
		<article
			class="mwt-card mwt-card--wp mwt-card--kirki"
			data-mwt-item
			data-category="<?php echo esc_attr(implode(' ', $cat_slugs)); ?>"
			data-search="<?php echo esc_attr(strtolower($search_haystack)); ?>"
			data-title="<?php echo esc_attr(strtolower($short_title)); ?>"
			data-date="<?php echo esc_attr((string) get_post_time('U', true, $post)); ?>"
			data-featured="<?php echo esc_attr(MW_Master_Template_Data::meta($post_id, 'mwt_featured') === '1' ? '1' : '0'); ?>"
		>
			<div class="mwt-card__media">
				<a class="mwt-card__screen" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($decoded); ?>" data-mwt-scroll-screen>
					<?php if ('' !== $screenshot) : ?>
						<?php echo $screenshot; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup generated by core. ?>
					<?php else : ?>
						<span class="mwt-shot__placeholder" aria-hidden="true">
							<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">
								<rect x="3" y="4" width="18" height="12" rx="2"></rect>
								<path d="M8 20h8"></path>
								<path d="M12 16v4"></path>
							</svg>
						</span>
					<?php endif; ?>
				</a>
			</div>

			<div class="mwt-card__bar">
				<div class="mwt-card__head">
					<h3 class="mwt-card__title">
						<a href="<?php echo esc_url($permalink); ?>" title="<?php echo esc_attr($decoded); ?>"><?php echo esc_html($short_title); ?></a>
					</h3>
					<?php if ('' !== $demo_url) : ?>
						<a class="mwt-card__demo-link" href="<?php echo esc_url($demo_url); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e('Live Demo', 'mw-master'); ?>
							<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg>
						</a>
					<?php else : ?>
						<a class="mwt-card__demo-link" href="<?php echo esc_url($permalink); ?>"><?php esc_html_e('Detail', 'mw-master'); ?></a>
					<?php endif; ?>
				</div>
				<?php if ('' !== $excerpt) : ?>
					<p class="mwt-card__subtitle"><?php echo esc_html($excerpt); ?></p>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
}
