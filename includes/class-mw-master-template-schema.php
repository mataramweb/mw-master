<?php


/**
 * Product and breadcrumb structured data for Template pages.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Prints JSON-LD on single Template pages.
 */
class MW_Master_Template_Schema {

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
		add_action('wp_head', array($this, 'output'), 30);
	}

	/**
	 * Output JSON-LD for a single template.
	 */
	public function output(): void {
		if (!is_singular('template')) {
			return;
		}

		$post_id = (int) get_queried_object_id();
		$post    = get_post($post_id);

		if (!$post instanceof \WP_Post) {
			return;
		}

		$title       = (string) get_the_title($post);
		$description = MW_Master_Template_Data::meta($post_id, 'mwt_tagline');

		if ('' === $description) {
			$description = wp_trim_words(wp_strip_all_tags((string) get_the_excerpt($post)), 32, '…');
		}

		$demo_url = MW_Master_Template_Data::demo_url($post_id);
		$image    = (string) get_the_post_thumbnail_url($post_id, 'mwt_thumb_1200x900');
		$term     = MW_Master_Template_Data::primary_term($post_id);

		$showcase_item = array(
			'@type'       => 'CreativeWork',
			'name'        => $title,
			'description' => $description,
			'creator'     => array(
				'@type' => 'Organization',
				'name'  => 'Mataram Web',
				'url'   => home_url('/'),
			),
			'url'         => (string) get_permalink($post),
		);

		if ('' !== $image) {
			$showcase_item['image'] = array($image);
		}

		if ($term instanceof \WP_Term) {
			$showcase_item['genre'] = $term->name;
		}

		if ('' !== $demo_url) {
			$showcase_item['sameAs'] = $demo_url;
		}

		$crumbs = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __('Beranda', 'mw-master'),
				'item'     => home_url('/'),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => __('Demo Website', 'mw-master'),
				'item'     => (string) get_post_type_archive_link('template'),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => $title,
				'item'     => (string) get_permalink($post),
			),
		);

		$schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				$showcase_item,
				array(
					'@type'           => 'BreadcrumbList',
					'itemListElement' => $crumbs,
				),
			),
		);

		$json = wp_json_encode(
			$schema,
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		if (false === $json) {
			return;
		}

		echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with hex flags.
	}
}
