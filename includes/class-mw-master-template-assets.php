<?php


/**
 * Frontend assets, template routing, and archive query defaults.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

/**
 * Handles template loading and assets.
 */
class MW_Master_Template_Assets {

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
		add_action('after_setup_theme', array($this, 'register_image_sizes'), 20);
		add_filter('template_include', array($this, 'template_include'), 20);
		add_action('wp_enqueue_scripts', array($this, 'enqueue'));
		add_action('pre_get_posts', array($this, 'archive_query'));
		add_filter('body_class', array($this, 'body_class'));
	}

	/**
	 * Register dedicated thumbnail sizes for template showcase cards (including tall Kirki-style preview).
	 */
	public function register_image_sizes(): void {
		add_image_size('mwt_thumb_1200x900', 1200, 900, array('center', 'top'));
		add_image_size('mwt_thumb_tall', 1200, 2500, array('center', 'top'));
	}

	/**
	 * Load the bundled archive/single templates unless the theme overrides them.
	 *
	 * @param string $template Resolved template path.
	 * @return string
	 */
	public function template_include(string $template): string {
		$file = '';

		if (is_post_type_archive('template')) {
			$file = 'archive-template.php';
		} elseif (is_singular('template')) {
			$file = 'single-template.php';
		}

		if ('' === $file) {
			return $template;
		}

		$theme_template = locate_template(array($file));

		if ($theme_template) {
			return $theme_template;
		}

		$plugin_template = MW_MASTER_PATH . 'templates/' . $file;

		return is_file($plugin_template) ? $plugin_template : $template;
	}

	/**
	 * Enqueue showcase assets where needed.
	 */
	public function enqueue(): void {
		if (!is_post_type_archive('template') && !is_singular('template')) {
			return;
		}

		$this->enqueue_styles();
		$this->enqueue_archive_script();

		if (is_post_type_archive("template")) {
			$this->enqueue_motion();
		}
	}

	/**
	 * Enqueue the shared stylesheet.
	 */
	public function enqueue_styles(): void {
		$path = MW_MASTER_PATH . 'assets/css/templates.css';

		wp_enqueue_style(
			'mw-master-templates',
			MW_MASTER_URL . 'assets/css/templates.css',
			array(),
			is_file($path) ? (string) filemtime($path) : MW_MASTER_VERSION
		);
	}

	/**
	 * Enqueue the archive filter/sort & scroll-preview script.
	 */
	public function enqueue_archive_script(): void {
		$path = MW_MASTER_PATH . 'assets/js/templates.js';

		wp_enqueue_script(
			'mw-master-templates',
			MW_MASTER_URL . 'assets/js/templates.js',
			array(),
			is_file($path) ? (string) filemtime($path) : MW_MASTER_VERSION,
			true
		);
	}

	/**
	 * Enqueue the Motion library and the card animation script.
	 */
	public function enqueue_motion(): void {
		$vendor = MW_MASTER_PATH . 'assets/js/vendor/motion.min.js';
		$script = MW_MASTER_PATH . 'assets/js/templates-motion.js';

		if (!is_file($vendor) || !is_file($script)) {
			return;
		}

		wp_enqueue_script(
			'mw-master-motion',
			MW_MASTER_URL . 'assets/js/vendor/motion.min.js',
			array(),
			(string) filemtime($vendor),
			true
		);

		wp_enqueue_script(
			'mw-master-templates-motion',
			MW_MASTER_URL . 'assets/js/templates-motion.js',
			array('mw-master-motion'),
			(string) filemtime($script),
			true
		);
	}

	/**
	 * Archive defaults: show the full catalogue in a predictable order.
	 *
	 * @param \WP_Query $query Current query.
	 */
	public function archive_query(\WP_Query $query): void {
		if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('template')) {
			return;
		}

		$query->set('posts_per_page', 24);
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			)
		);
	}

	/**
	 * Add a stable body class for styling hooks.
	 *
	 * @param string[] $classes Existing classes.
	 * @return string[]
	 */
	public function body_class(array $classes): array {
		if (is_post_type_archive('template')) {
			$classes[] = 'mwt-is-archive';
		} elseif (is_singular('template')) {
			$classes[] = 'mwt-is-single';
		}

		return $classes;
	}
}
