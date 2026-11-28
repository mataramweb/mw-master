<?php


/**
 * Data helpers shared by admin, archive, single, shortcode, and schema.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Reads and formats Template metadata.
 */
class MW_Master_Template_Data {

	/**
	 * Read a meta value as a trimmed string.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @param string $default Fallback value.
	 * @return string
	 */
	public static function meta(int $post_id, string $key, string $default = ''): string {
		$value = get_post_meta($post_id, $key, true);

		if (is_array($value)) {
			$value = reset($value);
		}

		if (!is_scalar($value)) {
			return $default;
		}

		$value = trim((string) $value);

		return '' !== $value ? $value : $default;
	}

	/**
	 * Raw numeric price.
	 *
	 * @param int $post_id Post ID.
	 * @return float
	 */
	public static function price(int $post_id): float {
		$raw = self::meta($post_id, 'mwt_price');

		if ('' === $raw) {
			return 0.0;
		}

		$raw = (string) preg_replace('/[^0-9.]/', '', $raw);

		return max(0.0, (float) $raw);
	}

	/**
	 * Price formatted for display, using the manual label when provided.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function price_html(int $post_id): string {
		$label = self::meta($post_id, 'mwt_price_label');

		if ('' !== $label) {
			return $label;
		}

		$price = self::price($post_id);

		if ($price <= 0) {
			return __('Gratis', 'mw-master');
		}

		return sprintf(
			/* translators: %s: formatted price. */
			__('Mulai Rp%s', 'mw-master'),
			number_format_i18n($price, 0)
		);
	}

	/**
	 * Whether the template is offered for free.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function is_free(int $post_id): bool {
		return 0.0 >= self::price($post_id) && '' === self::meta($post_id, 'mwt_price');
	}

	/**
	 * Feature list from the textarea field (one feature per line).
	 *
	 * @param int $post_id Post ID.
	 * @return string[]
	 */
	public static function features(int $post_id): array {
		$raw = self::meta($post_id, 'mwt_features');

		if ('' === $raw) {
			return array();
		}

		$lines = preg_split('/\r\n|\r|\n/', $raw) ?: array();
		$lines = array_map('trim', $lines);

		return array_values(
			array_filter(
				$lines,
				static function ($line) {
					return '' !== $line;
				}
			)
		);
	}

	/**
	 * Technology tags from a comma separated field.
	 *
	 * @param int $post_id Post ID.
	 * @return string[]
	 */
	public static function tech(int $post_id): array {
		$raw = self::meta($post_id, 'mwt_tech');

		if ('' === $raw) {
			return array();
		}

		$tags = array_map('trim', explode(',', $raw));

		return array_values(
			array_filter(
				$tags,
				static function ($tag) {
					return '' !== $tag;
				}
			)
		);
	}

	/**
	 * Demo URL, tagged for analytics.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function demo_url(int $post_id): string {
		$url = esc_url_raw(self::meta($post_id, 'mwt_demo_url'));

		if ('' === $url) {
			return '';
		}

		return add_query_arg(
			array(
				'utm_source'   => 'mataramweb.com',
				'utm_medium'   => 'template_showcase',
				'utm_campaign' => get_post_field('post_name', $post_id),
				'utm_content'  => 'demo',
			),
			$url
		);
	}

	/**
	 * Purchase URL, tagged for analytics.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function buy_url(int $post_id): string {
		$url = esc_url_raw(self::meta($post_id, 'mwt_buy_url'));

		if ('' === $url) {
			return self::demo_url($post_id);
		}

		return add_query_arg(
			array(
				'utm_source'   => 'mataramweb.com',
				'utm_medium'   => 'template_showcase',
				'utm_campaign' => get_post_field('post_name', $post_id),
				'utm_content'  => 'buy',
			),
			$url
		);
	}

	/**
	 * Badge label for the current template.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function badge(int $post_id): string {
		$badges = array(
			'populer'      => __('Populer', 'mw-master'),
			'baru'         => __('Baru', 'mw-master'),
			'nilai-terbaik' => __('Nilai terbaik', 'mw-master'),
			'rekomendasi'  => __('Rekomendasi', 'mw-master'),
			'sistem'       => __('Sistem', 'mw-master'),
		);
		$key = self::meta($post_id, 'mwt_badge');

		return $badges[$key] ?? '';
	}

	/**
	 * Human readable update date.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function updated_label(int $post_id): string {
		$raw = self::meta($post_id, 'mwt_updated');

		if ('' === $raw) {
			return '';
		}

		$timestamp = strtotime($raw);

		if (false === $timestamp) {
			return '';
		}

		return (string) date_i18n('j F Y', $timestamp);
	}

	/**
	 * Primary category of a template.
	 *
	 * @param int $post_id Post ID.
	 * @return \WP_Term|null
	 */
	public static function primary_term(int $post_id): ?\WP_Term {
		$terms = get_the_terms($post_id, 'template_category');

		if (empty($terms) || is_wp_error($terms)) {
			return null;
		}

		$term = reset($terms);

		return $term instanceof \WP_Term ? $term : null;
	}

	/**
	 * Contact page URL.
	 *
	 * @return string
	 */
	public static function contact_url(): string {
		$page = get_page_by_path('kontak');
		$url  = $page instanceof \WP_Post ? (string) get_permalink($page) : '';

		if ('' === $url) {
			$url = home_url('/');
		}

		return (string) apply_filters('mw_master_template_contact_url', $url);
	}

	/**
	 * WhatsApp number configured by the active theme.
	 *
	 * @return string
	 */
	public static function whatsapp_number(): string {
		$number = '';
		$layout = get_option('mwe_theme_layout_options', array());

		if (is_array($layout) && !empty($layout['whatsapp_number'])) {
			$number = (string) $layout['whatsapp_number'];
		}

		if ('' === $number) {
			$travel = get_option('travel_core_settings', array());

			if (is_array($travel) && !empty($travel['whatsapp_number'])) {
				$number = (string) $travel['whatsapp_number'];
			}
		}

		$number = (string) preg_replace('/[^0-9]/', '', $number);

		if (0 === strpos($number, '0')) {
			$number = '62' . substr($number, 1);
		}

		return (string) apply_filters('mw_master_template_whatsapp_number', $number);
	}

	/**
	 * WhatsApp consultation URL for a template, or the contact page as fallback.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	public static function whatsapp_url(int $post_id): string {
		$number = self::whatsapp_number();

		if ('' === $number) {
			return self::contact_url();
		}

		$title   = (string) get_the_title($post_id);
		$message = self::meta($post_id, 'mwt_whatsapp');

		if ('' === $message) {
			$message = sprintf(
				/* translators: 1: template title, 2: template URL. */
				__('Halo Mataram Web, saya tertarik dengan contoh desain website *%1$s* (%2$s). Saya ingin konsultasi pembuatan website dengan tampilan seperti ini.', 'mw-master'),
				$title,
				(string) get_permalink($post_id)
			);
		}

		return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
	}

	/**
	 * General consultation URL for archive and cross-sell CTAs.
	 *
	 * @param string $message Optional prefilled message.
	 * @return string
	 */
	public static function consultation_url(string $message = ''): string {
		$number = self::whatsapp_number();

		if ('' === $number) {
			return self::contact_url();
		}

		if ('' === $message) {
			$message = __('Halo Mataram Web, saya sudah melihat galeri demo contoh website dan ingin konsultasi pembuatan website untuk bisnis saya.', 'mw-master');
		}

		return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
	}

	/**
	 * Thumbnail markup for a card or hero.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $size    Image size.
	 * @param array  $attr    Extra image attributes.
	 * @return string
	 */
	public static function screenshot(int $post_id, string $size = 'mwt_thumb_1200x900', array $attr = array()): string {
		$thumbnail_id = (int) get_post_thumbnail_id($post_id);

		if ($thumbnail_id <= 0) {
			return '';
		}

		$defaults = array(
			'alt'     => (string) get_the_title($post_id),
			'class'   => 'mwt-shot__img',
			'loading' => 'lazy',
		);

		return (string) wp_get_attachment_image($thumbnail_id, $size, false, array_merge($defaults, $attr));
	}
}
