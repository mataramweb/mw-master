<?php
/**
 * Self-hosted GitHub Releases auto-updater for MW Master.
 *
 * Checks the latest GitHub Release of `mataramweb/mw-master` and surfaces
 * native WordPress update notifications in wp-admin/plugins.php.
 *
 * For private repositories, define `MW_MASTER_GITHUB_TOKEN` in wp-config.php
 * (a fine-grained Personal Access Token with Contents: Read-only access).
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Updater
 */
class MW_Master_Updater {

	/**
	 * GitHub repository in owner/repo format.
	 */
	const REPO = 'mataramweb/mw-master';

	/**
	 * Transient key for caching GitHub release metadata.
	 */
	const CACHE_KEY = 'mw_master_github_release';

	/**
	 * Cache lifetime in seconds for successful release lookups.
	 */
	const CACHE_TTL = 21600; // 6 hours.

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Plugin basename (e.g. mw-master/mw-master.php).
	 *
	 * @var string
	 */
	private $basename;

	/**
	 * Plugin directory slug (e.g. mw-master).
	 *
	 * @var string
	 */
	private $slug;

	/**
	 * Get singleton instance.
	 *
	 * @return self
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
		$this->basename = plugin_basename( MW_MASTER_FILE );
		$dir            = dirname( $this->basename );
		$this->slug     = ( '.' === $dir || '' === $dir ) ? 'mw-master' : $dir;

		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check_for_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
		add_filter( 'http_request_args', array( $this, 'authorize_download' ), 10, 2 );
		add_filter( 'upgrader_source_selection', array( $this, 'normalize_source_dir' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'purge_cache_on_upgrade' ), 10, 2 );
		add_filter( 'plugin_action_links_' . $this->basename, array( $this, 'add_check_update_link' ) );
		add_action( 'admin_init', array( $this, 'handle_manual_check' ) );
	}

	/**
	 * Get the GitHub API token for private repository access, if configured.
	 *
	 * @return string
	 */
	private function get_token() {
		$token = defined( 'MW_MASTER_GITHUB_TOKEN' ) ? (string) MW_MASTER_GITHUB_TOKEN : '';

		/**
		 * Filter the GitHub token used by the MW Master plugin updater.
		 *
		 * @param string $token GitHub personal access token.
		 */
		return trim( (string) apply_filters( 'mw_master_github_token', $token ) );
	}

	/**
	 * Fetch latest release metadata from GitHub (cached via site transient).
	 *
	 * @param bool $force Bypass cache when true.
	 * @return array|null
	 */
	private function get_latest_release( $force = false ) {
		if ( ! $force ) {
			$cached = get_site_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				return ! empty( $cached['version'] ) ? $cached : null;
			}
		}

		$url     = sprintf( 'https://api.github.com/repos/%s/releases/latest', self::REPO );
		$headers = array(
			'Accept'               => 'application/vnd.github+json',
			'User-Agent'           => 'MW-Master/' . MW_MASTER_VERSION . '; ' . home_url( '/' ),
			'X-GitHub-Api-Version' => '2022-11-28',
		);

		$token = $this->get_token();
		if ( '' !== $token ) {
			$headers['Authorization'] = 'Bearer ' . $token;
		}

		$response = wp_safe_remote_get(
			$url,
			array(
				'timeout'   => 15,
				'sslverify' => true,
				'headers'   => $headers,
			)
		);

		if ( '' !== $token && ( is_wp_error( $response ) || in_array( (int) wp_remote_retrieve_response_code( $response ), array( 401, 403 ), true ) ) ) {
			unset( $headers['Authorization'] );
			$token    = '';
			$response = wp_safe_remote_get(
				$url,
				array(
					'timeout'   => 15,
					'sslverify' => true,
					'headers'   => $headers,
				)
			);
		}

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			// Cache negative result briefly to avoid hammering GitHub on every page load.
			set_site_transient( self::CACHE_KEY, array( 'error' => true ), 15 * MINUTE_IN_SECONDS );
			return null;
		}

		$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
			set_site_transient( self::CACHE_KEY, array( 'error' => true ), 15 * MINUTE_IN_SECONDS );
			return null;
		}

		$version = ltrim( trim( (string) $body['tag_name'] ), 'vV' );
		$package = $this->resolve_package_url( $body, '' !== $token );

		if ( '' === $version || '' === $package ) {
			set_site_transient( self::CACHE_KEY, array( 'error' => true ), 15 * MINUTE_IN_SECONDS );
			return null;
		}

		$release = array(
			'version'      => $version,
			'tag'          => (string) $body['tag_name'],
			'name'         => ! empty( $body['name'] ) ? (string) $body['name'] : 'MW Master ' . $version,
			'url'          => ! empty( $body['html_url'] ) ? (string) $body['html_url'] : 'https://github.com/' . self::REPO,
			'published_at' => ! empty( $body['published_at'] ) ? (string) $body['published_at'] : '',
			'body'         => ! empty( $body['body'] ) ? (string) $body['body'] : '',
			'package'      => $package,
		);

		set_site_transient( self::CACHE_KEY, $release, self::CACHE_TTL );

		return $release;
	}

	/**
	 * Pick the downloadable zip URL from a GitHub release payload.
	 *
	 * For private repositories, GitHub requires downloading release assets via
	 * the API asset URL with `Accept: application/octet-stream` and Bearer auth.
	 *
	 * @param array $release   Decoded GitHub release JSON.
	 * @param bool  $has_token Whether a GitHub token is configured.
	 * @return string
	 */
	private function resolve_package_url( array $release, $has_token ) {
		if ( ! empty( $release['assets'] ) && is_array( $release['assets'] ) ) {
			foreach ( $release['assets'] as $asset ) {
				if ( ! is_array( $asset ) || empty( $asset['name'] ) ) {
					continue;
				}

				if ( '.zip' !== strtolower( substr( (string) $asset['name'], -4 ) ) ) {
					continue;
				}

				if ( $has_token && ! empty( $asset['url'] ) ) {
					return (string) $asset['url'];
				}

				if ( ! empty( $asset['browser_download_url'] ) ) {
					return (string) $asset['browser_download_url'];
				}
			}
		}

		return ! empty( $release['zipball_url'] ) ? (string) $release['zipball_url'] : '';
	}

	/**
	 * Inject update info into WordPress's `update_plugins` site transient.
	 *
	 * @param object $transient Update plugins transient.
	 * @return object
	 */
	public function check_for_update( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$force   = ! empty( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$release = $this->get_latest_release( $force );

		if ( null === $release ) {
			return $transient;
		}

		$current_version = isset( $transient->checked[ $this->basename ] )
			? (string) $transient->checked[ $this->basename ]
			: MW_MASTER_VERSION;

		$item = (object) array(
			'id'           => 'https://github.com/' . self::REPO,
			'slug'         => $this->slug,
			'plugin'       => $this->basename,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'icons'        => array(),
			'banners'      => array(),
			'tested'       => get_bloginfo( 'version' ),
			'requires'     => '5.8',
			'requires_php' => '7.4',
		);

		if ( version_compare( $release['version'], $current_version, '>' ) ) {
			$transient->response[ $this->basename ] = $item;
			unset( $transient->no_update[ $this->basename ] );
		} else {
			$transient->no_update[ $this->basename ] = $item;
			unset( $transient->response[ $this->basename ] );
		}

		return $transient;
	}

	/**
	 * Provide plugin details for the WordPress "View version details" modal.
	 *
	 * @param false|object|array $result The result object or array.
	 * @param string             $action The type of information being requested.
	 * @param object             $args   Plugin API arguments.
	 * @return false|object|array
	 */
	public function plugin_info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || $args->slug !== $this->slug ) {
			return $result;
		}

		$release = $this->get_latest_release();
		if ( null === $release ) {
			return $result;
		}

		$changelog = '' !== $release['body']
			? nl2br( esc_html( $release['body'] ) )
			: esc_html__( 'Pembaruan terbaru dari GitHub Releases.', 'mw-master' );

		return (object) array(
			'name'          => 'MW Master',
			'slug'          => $this->slug,
			'version'       => $release['version'],
			'author'        => '<a href="https://mataramweb.com">Mataram Web</a>',
			'homepage'      => 'https://mataramweb.com',
			'requires'      => '5.8',
			'requires_php'  => '7.4',
			'tested'        => get_bloginfo( 'version' ),
			'last_updated'  => $release['published_at'],
			'download_link' => $release['package'],
			'sections'      => array(
				'description' => esc_html__( 'Registrasi post type Portofolio, Service & Template (katalog MW Themes), taksonomi kategori, custom field native, showcase template siap jual, dan widget Elementor Template Grid.', 'mw-master' ),
				'changelog'   => '<h4>' . esc_html( $release['name'] ) . '</h4><p>' . $changelog . '</p>',
			),
		);
	}

	/**
	 * Attach GitHub authentication headers when WordPress downloads the release zip.
	 *
	 * @param array  $args HTTP request arguments.
	 * @param string $url  Request URL.
	 * @return array
	 */
	public function authorize_download( $args, $url ) {
		$prefix = sprintf( 'https://api.github.com/repos/%s/', self::REPO );

		if ( 0 !== strpos( (string) $url, $prefix ) ) {
			return $args;
		}

		$token = $this->get_token();

		if ( ! isset( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
			$args['headers'] = array();
		}

		$args['headers']['User-Agent'] = 'MW-Master/' . MW_MASTER_VERSION . '; ' . home_url( '/' );

		if ( '' !== $token ) {
			$args['headers']['Authorization'] = 'Bearer ' . $token;
		}

		if ( false !== strpos( (string) $url, '/releases/assets/' ) ) {
			$args['headers']['Accept'] = 'application/octet-stream';
		}

		return $args;
	}

	/**
	 * Ensure the extracted upgrade directory matches the installed plugin folder name.
	 *
	 * Handles release zips or GitHub zipballs whose top-level folder name differs
	 * (for example `mw-master-1.4.9/` or `mataramweb-mw-master-abc1234/`).
	 *
	 * @param string      $source        File source location.
	 * @param string      $remote_source Remote file source location.
	 * @param WP_Upgrader $upgrader      WP_Upgrader instance.
	 * @param array       $hook_extra    Extra arguments passed to hooked filters.
	 * @return string|WP_Error
	 */
	public function normalize_source_dir( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( empty( $hook_extra['plugin'] ) || $hook_extra['plugin'] !== $this->basename ) {
			return $source;
		}

		if ( ! $wp_filesystem ) {
			return $source;
		}

		$expected = trailingslashit( $remote_source ) . $this->slug . '/';
		if ( trailingslashit( $source ) === $expected ) {
			return $source;
		}

		if ( $wp_filesystem->move( $source, $expected, true ) ) {
			return $expected;
		}

		return new WP_Error(
			'mw_master_rename_failed',
			__( 'Gagal menyesuaikan nama folder plugin MW Master saat update.', 'mw-master' )
		);
	}

	/**
	 * Clear cached release data after upgrading plugins.
	 *
	 * @param WP_Upgrader $upgrader   WP_Upgrader instance.
	 * @param array       $hook_extra Extra info about the upgrade.
	 */
	public function purge_cache_on_upgrade( $upgrader, $hook_extra ) {
		if ( isset( $hook_extra['action'], $hook_extra['type'] ) && 'update' === $hook_extra['action'] && 'plugin' === $hook_extra['type'] ) {
			delete_site_transient( self::CACHE_KEY );
		}
	}

	/**
	 * Add a "Cek Update" action link to the plugin row in wp-admin/plugins.php.
	 *
	 * @param array $links Existing action links.
	 * @return array
	 */
	public function add_check_update_link( $links ) {
		if ( ! current_user_can( 'update_plugins' ) ) {
			return $links;
		}

		$url = wp_nonce_url(
			add_query_arg(
				array(
					'mw_master_check_update' => '1',
				),
				admin_url( 'plugins.php' )
			),
			'mw_master_check_update'
		);

		$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Cek Update', 'mw-master' ) . '</a>';

		return $links;
	}

	/**
	 * Handle clicking the "Cek Update" action link in wp-admin/plugins.php.
	 */
	public function handle_manual_check() {
		if ( empty( $_GET['mw_master_check_update'] ) || ! current_user_can( 'update_plugins' ) ) {
			return;
		}

		check_admin_referer( 'mw_master_check_update' );

		delete_site_transient( self::CACHE_KEY );
		delete_site_transient( 'update_plugins' );

		wp_safe_redirect( admin_url( 'plugins.php' ) );
		exit;
	}
}
