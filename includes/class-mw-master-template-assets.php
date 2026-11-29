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
		add_image_size('mwt_thumb_card', 600, 1250, array('center', 'top'));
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
	 * Resolve asset path/URL preferring minified builds when fresh and SCRIPT_DEBUG is off.
	 *
	 * @param string $relative Relative path inside plugin (e.g. assets/css/templates.css).
	 * @return array{url: string, version: string, exists: bool}
	 */
	public static function resolve_asset(string $relative): array {
		$relative = ltrim($relative, '/');
		$source   = MW_MASTER_PATH . $relative;
		$chosen   = $relative;

		if (!(defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) && preg_match('/\.(css|js)$/', $relative, $m)) {
			$min_rel  = (string) preg_replace('/\.' . $m[1] . '$/', '.min.' . $m[1], $relative);
			$min_path = MW_MASTER_PATH . $min_rel;
			if (is_file($min_path) && (!is_file($source) || filemtime($min_path) >= filemtime($source))) {
				$chosen = $min_rel;
			}
		}

		$full = MW_MASTER_PATH . $chosen;

		return array(
			'url'     => MW_MASTER_URL . $chosen,
			'version' => is_file($full) ? (string) filemtime($full) : MW_MASTER_VERSION,
			'exists'  => is_file($full),
		);
	}

	/**
	 * Enqueue the shared stylesheet.
	 */
	public function enqueue_styles(): void {
		$asset = self::resolve_asset('assets/css/templates.css');

		wp_enqueue_style(
			'mw-master-templates',
			$asset['url'],
			array(),
			$asset['version']
		);
	}

	/**
	 * Enqueue the archive filter/sort & scroll-preview script.
	 */
	public function enqueue_archive_script(): void {
		$asset = self::resolve_asset('assets/js/templates.js');

		wp_enqueue_script(
			'mw-master-templates',
			$asset['url'],
			array(),
			$asset['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Enqueue the lightweight native card animation script (no 140 KB vendor bundle required).
	 */
	public function enqueue_motion(): void {
		$asset = self::resolve_asset('assets/js/templates-motion.js');

		if (!$asset['exists']) {
			return;
		}

		wp_enqueue_script(
			'mw-master-templates-motion',
			$asset['url'],
			array(),
			$asset['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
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
