<?php
/**
 * Native Domain Availability Checker (RDAP over HTTPS + DNS fallback).
 * Zero third-party plugin dependency, OWASP-hardened, antivirus-safe.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MW_Master_Domain_Checker
 */
class MW_Master_Domain_Checker {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Whether localized config has been attached to the script handle.
	 *
	 * @var bool
	 */
	private $localized = false;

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
		add_shortcode( 'mw_domain_checker', array( $this, 'shortcode' ) );
		add_action( 'wp_ajax_mw_master_check_domain', array( $this, 'ajax_check_domain' ) );
		add_action( 'wp_ajax_nopriv_mw_master_check_domain', array( $this, 'ajax_check_domain' ) );
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Register public REST API route for domain availability checking.
	 */
	public function register_rest_routes() {
		register_rest_route(
			'mw-master/v1',
			'/check-domain',
			array(
				'methods'             => array( 'POST', 'GET' ),
				'callback'            => array( $this, 'rest_check_domain' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Register frontend JS asset and localize endpoint/i18n configuration once.
	 */
	public function register_assets() {
		$js = MW_Master_Template_Assets::resolve_asset( 'assets/js/domain-checker.js' );

		wp_register_script(
			'mw-master-domain-checker',
			$js['url'],
			array(),
			$js['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		if ( ! $this->localized ) {
			$this->localized = true;
			wp_localize_script(
				'mw-master-domain-checker',
				'mwDomainChecker',
				array(
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'restUrl' => esc_url_raw( rest_url( 'mw-master/v1/check-domain' ) ),
					'i18n'    => array(
						'checking'  => __( 'Mengecek ketersediaan domain...', 'mw-master' ),
						'invalid'   => __( 'Masukkan nama domain yang valid, contoh: namabisnis.com', 'mw-master' ),
						'error'     => __( 'Gagal mengecek domain saat ini. Silakan coba lagi.', 'mw-master' ),
						'orderWa'   => __( 'Pesan via WhatsApp', 'mw-master' ),
						'orderLink' => __( 'Order di Portal', 'mw-master' ),
						'tryAlt'    => __( 'Coba ekstensi lain:', 'mw-master' ),
					),
				)
			);
		}
	}

	/**
	 * Enqueue required CSS & JS.
	 */
	public function enqueue_assets() {
		$this->register_assets();

		$css = MW_Master_Template_Assets::resolve_asset( 'assets/css/unslop-widgets.css' );
		wp_enqueue_style(
			'mw-master-unslop-widgets',
			$css['url'],
			array(),
			$css['version']
		);

		wp_enqueue_script( 'mw-master-domain-checker' );
	}

	/**
	 * Render shortcode [mw_domain_checker].
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function shortcode( $atts = array() ) {
		$atts = shortcode_atts(
			array(
				'title'       => '',
				'placeholder' => 'namabisnis.com',
				'button'      => 'Cek Domain',
				'wa_number'   => '6285739473500',
				'order_url'   => 'https://my.mataramweb.com',
				'tlds'        => '.com,.id,.co.id,.my.id,.sch.id',
			),
			$atts,
			'mw_domain_checker'
		);

		return $this->render( $atts );
	}

	/**
	 * Render the domain checker UI.
	 *
	 * @param array $args Render arguments.
	 * @return string
	 */
	public function render( array $args = array() ): string {
		$this->enqueue_assets();

		static $instance_count = 0;
		++$instance_count;
		$input_id = 1 === $instance_count ? 'mw-dc-input' : 'mw-dc-input-' . $instance_count;

		$title       = sanitize_text_field( (string) ( $args['title'] ?? '' ) );
		$placeholder = sanitize_text_field( (string) ( $args['placeholder'] ?? 'namabisnis.com' ) );
		$button      = sanitize_text_field( (string) ( $args['button'] ?? 'Cek Domain' ) );
		$wa_number   = preg_replace( '/\D+/', '', (string) ( $args['wa_number'] ?? '6285739473500' ) );
		$order_url   = esc_url( (string) ( $args['order_url'] ?? 'https://my.mataramweb.com' ) );
		$tlds_raw    = (string) ( $args['tlds'] ?? '.com,.id,.co.id,.my.id,.sch.id' );
		$tlds        = array_values(
			array_filter(
				array_map(
					static function ( $t ) {
						$t = strtolower( trim( $t ) );
						if ( '' !== $t && '.' !== $t[0] ) {
							$t = '.' . $t;
						}
						return preg_match( '/^\.[a-z]{2,12}(\.[a-z]{2,6})?$/', $t ) ? $t : '';
					},
					explode( ',', $tlds_raw )
				)
			)
		);

		ob_start();
		?>
		<div
			class="mw-us-w mw-dc"
			data-mw-dc
			data-wa="<?php echo esc_attr( $wa_number ); ?>"
			data-order-url="<?php echo esc_attr( $order_url ); ?>"
			data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
			data-rest-url="<?php echo esc_url( rest_url( 'mw-master/v1/check-domain' ) ); ?>"
		>
			<?php if ( '' !== $title ) : ?>
				<p class="mw-dc__title"><?php echo esc_html( $title ); ?></p>
			<?php endif; ?>

			<form class="mw-dc__form" data-mw-dc-form novalidate>
				<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php esc_html_e( 'Masukkan nama domain', 'mw-master' ); ?></label>
				<input
					id="<?php echo esc_attr( $input_id ); ?>"
					type="text"
					class="mw-dc__input"
					name="domain"
					placeholder="<?php echo esc_attr( $placeholder ); ?>"
					autocomplete="off"
					autocapitalize="none"
					spellcheck="false"
					required
				>
				<button type="submit" class="mw-dc__submit" data-mw-dc-btn>
					<?php echo esc_html( '' !== $button ? $button : 'Cek Domain' ); ?>
				</button>
			</form>

			<?php if ( ! empty( $tlds ) ) : ?>
				<div class="mw-dc__tlds" aria-label="<?php esc_attr_e( 'Pilihan ekstensi populer', 'mw-master' ); ?>">
					<?php foreach ( $tlds as $tld ) : ?>
						<button type="button" class="mw-dc__tld" data-mw-dc-tld="<?php echo esc_attr( $tld ); ?>">
							<?php echo esc_html( $tld ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="mw-dc__result" data-mw-dc-result aria-live="polite" hidden></div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Verify that requests supplying Origin or Referer come from this site.
	 *
	 * @return bool
	 */
	private function is_same_site_request(): bool {
		$source = '';

		if ( ! empty( $_SERVER['HTTP_ORIGIN'] ) ) {
			$source = sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_ORIGIN'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_REFERER'] ) ) {
			$source = sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_REFERER'] ) );
		}

		if ( '' === $source ) {
			return true;
		}

		$site_host = (string) preg_replace( '/^www\./i', '', strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
		if ( '' === $site_host ) {
			return true;
		}

		$req_host = (string) preg_replace( '/^www\./i', '', strtolower( (string) wp_parse_url( $source, PHP_URL_HOST ) ) );

		return $req_host === $site_host;
	}

	/**
	 * Resolve client IP address, preferring Cloudflare's CF-Connecting-IP header when valid.
	 *
	 * @return string
	 */
	private function get_client_ip(): string {
		if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
			$cf_ip = trim( sanitize_text_field( wp_unslash( (string) $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) );
			if ( false !== filter_var( $cf_ip, FILTER_VALIDATE_IP ) ) {
				return $cf_ip;
			}
		}

		if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$remote_ip = trim( sanitize_text_field( wp_unslash( (string) $_SERVER['REMOTE_ADDR'] ) ) );
			if ( false !== filter_var( $remote_ip, FILTER_VALIDATE_IP ) ) {
				return $remote_ip;
			}
		}

		return 'unknown';
	}

	/**
	 * Enforce fixed-window per-IP rate limiting (max 40 requests per minute).
	 *
	 * @return bool True if allowed, false if rate-limited.
	 */
	private function check_rate_limit(): bool {
		$rl_key = 'mwm_dc_rl_v2_' . md5( $this->get_client_ip() );
		$bucket = get_transient( $rl_key );
		$now    = time();

		if ( ! is_array( $bucket ) || empty( $bucket['reset'] ) || (int) $bucket['reset'] <= $now ) {
			$bucket = array(
				'count' => 0,
				'reset' => $now + MINUTE_IN_SECONDS,
			);
		}

		if ( (int) $bucket['count'] >= 40 ) {
			return false;
		}

		$bucket['count'] = (int) $bucket['count'] + 1;
		set_transient( $rl_key, $bucket, max( 1, (int) $bucket['reset'] - $now ) );

		return true;
	}

	/**
	 * Validate, rate-limit, and execute a domain lookup with transient caching.
	 *
	 * @param string $raw Raw domain input.
	 * @return array<string, mixed>|\WP_Error
	 */
	private function process_domain_check( string $raw ) {
		if ( ! $this->is_same_site_request() ) {
			return new \WP_Error(
				'forbidden',
				__( 'Permintaan tidak diizinkan.', 'mw-master' ),
				array( 'status' => 403 )
			);
		}

		if ( ! $this->check_rate_limit() ) {
			return new \WP_Error(
				'rate_limited',
				__( 'Terlalu banyak permintaan. Silakan tunggu sebentar lalu coba lagi.', 'mw-master' ),
				array( 'status' => 429 )
			);
		}

		$domain = $this->normalize_domain( $raw );

		if ( '' === $domain ) {
			return new \WP_Error(
				'invalid_domain',
				__( 'Format nama domain tidak valid. Contoh yang benar: bisnisanda.com', 'mw-master' ),
				array( 'status' => 400 )
			);
		}

		$cache_key = 'mwm_dc_res_v3_' . md5( $domain );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$result = $this->lookup_domain( $domain );
		$ttl    = ( isset( $result['method'] ) && 'rdap' === $result['method'] ) ? 5 * MINUTE_IN_SECONDS : MINUTE_IN_SECONDS;
		set_transient( $cache_key, $result, $ttl );

		return $result;
	}

	/**
	 * AJAX handler for checking domain availability (cache-safe without static session nonce).
	 */
	public function ajax_check_domain() {
		$raw = isset( $_REQUEST['domain'] ) ? sanitize_text_field( wp_unslash( (string) $_REQUEST['domain'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only domain lookup protected by same-site check and per-IP rate limiting.
		$res = $this->process_domain_check( $raw );

		if ( is_wp_error( $res ) ) {
			$data   = $res->get_error_data();
			$status = ( is_array( $data ) && ! empty( $data['status'] ) ) ? (int) $data['status'] : 400;
			wp_send_json_error( array( 'message' => $res->get_error_message() ), $status );
		}

		wp_send_json_success( $res );
	}

	/**
	 * REST API callback for checking domain availability.
	 *
	 * @param \WP_REST_Request $request REST request object.
	 * @return \WP_REST_Response
	 */
	public function rest_check_domain( \WP_REST_Request $request ) {
		$raw = sanitize_text_field( (string) $request->get_param( 'domain' ) );
		$res = $this->process_domain_check( $raw );

		$headers = array(
			'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
		);

		if ( is_wp_error( $res ) ) {
			$data   = $res->get_error_data();
			$status = ( is_array( $data ) && ! empty( $data['status'] ) ) ? (int) $data['status'] : 400;

			return new \WP_REST_Response(
				array(
					'success' => false,
					'data'    => array(
						'message' => $res->get_error_message(),
					),
				),
				$status,
				$headers
			);
		}

		return new \WP_REST_Response(
			array(
				'success' => true,
				'data'    => $res,
			),
			200,
			$headers
		);
	}

	/**
	 * Normalize and validate a domain name. Defaults bare names to .com.
	 *
	 * @param string $raw Raw user input.
	 * @return string Normalized lowercase domain or empty string if invalid.
	 */
	private function normalize_domain( string $raw ): string {
		$d = strtolower( trim( $raw ) );
		$d = (string) preg_replace( '#^https?://#', '', $d );
		$d = (string) preg_replace( '#^www\.#', '', $d );
		$d = (string) strtok( $d, '/?#' );
		$d = trim( $d, " .\t\n\r" );

		if ( '' === $d || strlen( $d ) > 120 ) {
			return '';
		}

		// If user typed only a brand name without extension, default to .com.
		if ( false === strpos( $d, '.' ) ) {
			$d .= '.com';
		}

		if ( ! preg_match( '/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,12}$/', $d ) ) {
			return '';
		}

		return $d;
	}

	/**
	 * Lookup domain availability via RDAP over HTTPS with DNS fallback.
	 *
	 * @param string $domain Validated domain.
	 * @return array<string, mixed>
	 */
	private function lookup_domain( string $domain ): array {
		$parts = explode( '.', $domain );
		$tld   = end( $parts );
		$label = $parts[0];

		$rdap_url = $this->resolve_rdap_url( $domain, $tld );
		$status   = 'unknown';
		$method   = 'rdap';
		$whois    = array();

		if ( '' !== $rdap_url ) {
			$resp = wp_safe_remote_get(
				$rdap_url,
				array(
					'timeout'   => 6,
					'sslverify' => true,
					'headers'   => array(
						'Accept'     => 'application/rdap+json, application/json',
						'User-Agent' => 'MW-Master-DomainChecker/' . MW_MASTER_VERSION,
					),
				)
			);

			if ( ! is_wp_error( $resp ) ) {
				$code = (int) wp_remote_retrieve_response_code( $resp );
				if ( 200 === $code ) {
					$status = 'taken';
					$body   = json_decode( (string) wp_remote_retrieve_body( $resp ), true );
					if ( is_array( $body ) ) {
						$whois = $this->parse_rdap_whois( $body );
					}
				} elseif ( 404 === $code ) {
					$status = 'available';
				}
			}
		}

		// DNS fallback if RDAP server did not return definitive 200/404.
		if ( 'unknown' === $status ) {
			$method = 'dns';
			$has_ns = function_exists( 'checkdnsrr' ) && (
				checkdnsrr( $domain . '.', 'NS' )
				|| checkdnsrr( $domain . '.', 'A' )
				|| checkdnsrr( $domain . '.', 'AAAA' )
				|| checkdnsrr( $domain . '.', 'MX' )
				|| checkdnsrr( $domain . '.', 'SOA' )
			);
			$status = $has_ns ? 'taken' : 'available';
			if ( 'taken' === $status && function_exists( 'dns_get_record' ) ) {
				$ns_recs = @dns_get_record( $domain, DNS_NS );
				if ( is_array( $ns_recs ) && ! empty( $ns_recs ) ) {
					$ns_list = array();
					foreach ( $ns_recs as $rec ) {
						if ( ! empty( $rec['target'] ) ) {
							$ns_list[] = strtolower( (string) $rec['target'] );
						}
					}
					if ( ! empty( $ns_list ) ) {
						$whois['nameservers'] = array_values( array_unique( $ns_list ) );
					}
				}
			}
		}

		$alternatives = array();
		if ( 'taken' === $status ) {
			foreach ( array( '.com', '.id', '.co.id', '.my.id', '.net' ) as $ext ) {
				$cand = $label . $ext;
				if ( $cand !== $domain ) {
					$alternatives[] = $cand;
				}
			}
		}

		return array(
			'domain'       => $domain,
			'available'    => ( 'available' === $status ),
			'status'       => $status,
			'method'       => $method,
			'message'      => ( 'available' === $status )
				/* translators: %s: domain name */
				? sprintf( __( 'Selamat, domain %s tersedia dan bisa langsung didaftarkan.', 'mw-master' ), $domain )
				/* translators: %s: domain name */
				: sprintf( __( 'Mohon maaf, domain %s sudah terdaftar. Silakan coba variasi nama atau ekstensi lain.', 'mw-master' ), $domain ),
			'alternatives' => array_slice( $alternatives, 0, 4 ),
			'whois'        => $whois,
		);
	}

	/**
	 * Format an ISO/RDAP date string into DD/MM/YYYY (tgl/bulan/tahun).
	 *
	 * @param string $raw Raw date string.
	 * @return string
	 */
	private function format_whois_date( string $raw ): string {
		$raw = trim( $raw );
		if ( '' === $raw ) {
			return '';
		}

		if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})/', $raw, $m ) ) {
			return $m[3] . '/' . $m[2] . '/' . $m[1];
		}

		$ts = strtotime( $raw );
		if ( false !== $ts ) {
			return gmdate( 'd/m/Y', $ts );
		}

		return substr( $raw, 0, 10 );
	}

	/**
	 * Extract structured WHOIS fields from an RDAP JSON payload.
	 *
	 * @param array<string, mixed> $body Decoded RDAP JSON.
	 * @return array<string, mixed>
	 */
	private function parse_rdap_whois( array $body ): array {
		$whois = array(
			'registrar'   => '',
			'registered'  => '',
			'expires'     => '',
			'updated'     => '',
			'nameservers' => array(),
			'statuses'    => array(),
		);

		if ( ! empty( $body['entities'] ) && is_array( $body['entities'] ) ) {
			foreach ( $body['entities'] as $ent ) {
				if ( ! is_array( $ent ) || empty( $ent['roles'] ) || ! in_array( 'registrar', (array) $ent['roles'], true ) ) {
					continue;
				}
				if ( ! empty( $ent['vcardArray'][1] ) && is_array( $ent['vcardArray'][1] ) ) {
					foreach ( $ent['vcardArray'][1] as $prop ) {
						if ( is_array( $prop ) && isset( $prop[0], $prop[3] ) && 'fn' === $prop[0] && is_string( $prop[3] ) ) {
							$whois['registrar'] = trim( $prop[3] );
							break;
						}
					}
				}
				if ( '' === $whois['registrar'] && ! empty( $ent['handle'] ) && is_string( $ent['handle'] ) ) {
					$whois['registrar'] = trim( $ent['handle'] );
				}
				if ( '' !== $whois['registrar'] ) {
					break;
				}
			}
		}

		$fallback_updated = '';

		if ( ! empty( $body['events'] ) && is_array( $body['events'] ) ) {
			foreach ( $body['events'] as $ev ) {
				if ( ! is_array( $ev ) || empty( $ev['eventAction'] ) || empty( $ev['eventDate'] ) ) {
					continue;
				}
				$action = strtolower( (string) $ev['eventAction'] );
				$date   = $this->format_whois_date( (string) $ev['eventDate'] );
				if ( 'registration' === $action && '' === $whois['registered'] ) {
					$whois['registered'] = $date;
				} elseif ( 'expiration' === $action && '' === $whois['expires'] ) {
					$whois['expires'] = $date;
				} elseif ( 'last changed' === $action && '' === $whois['updated'] ) {
					$whois['updated'] = $date;
				} elseif ( 'last update of rdap database' === $action && '' === $fallback_updated ) {
					$fallback_updated = $date;
				}
			}
		}

		if ( '' === $whois['updated'] && '' !== $fallback_updated ) {
			$whois['updated'] = $fallback_updated;
		}

		if ( ! empty( $body['nameservers'] ) && is_array( $body['nameservers'] ) ) {
			foreach ( $body['nameservers'] as $ns ) {
				if ( is_array( $ns ) && ! empty( $ns['ldhName'] ) && is_string( $ns['ldhName'] ) ) {
					$whois['nameservers'][] = strtolower( trim( $ns['ldhName'] ) );
				}
			}
			$whois['nameservers'] = array_values( array_unique( array_slice( $whois['nameservers'], 0, 6 ) ) );
		}

		if ( ! empty( $body['status'] ) && is_array( $body['status'] ) ) {
			foreach ( $body['status'] as $st ) {
				if ( is_string( $st ) && '' !== trim( $st ) ) {
					$whois['statuses'][] = trim( $st );
				}
			}
			$whois['statuses'] = array_values( array_unique( array_slice( $whois['statuses'], 0, 4 ) ) );
		}

		return array_filter(
			$whois,
			static function ( $v ) {
				return is_array( $v ) ? ! empty( $v ) : '' !== $v;
			}
		);
	}

	/**
	 * Map common TLDs to direct authoritative RDAP endpoints (with rdap.org bootstrap fallback).
	 *
	 * @param string $domain Full domain name.
	 * @param string $tld    Top-level domain.
	 * @return string
	 */
	private function resolve_rdap_url( string $domain, string $tld ): string {
		$encoded = rawurlencode( $domain );

		$map = array(
			'com' => 'https://rdap.verisign.com/com/v1/domain/' . $encoded,
			'net' => 'https://rdap.verisign.com/net/v1/domain/' . $encoded,
			'org' => 'https://rdap.publicinterestregistry.org/rdap/domain/' . $encoded,
			'id'  => 'https://rdap.pandi.id/rdap/domain/' . $encoded,
		);

		if ( isset( $map[ $tld ] ) ) {
			return $map[ $tld ];
		}

		$centralnic_tlds = array( 'xyz', 'online', 'site', 'store', 'tech', 'space', 'website', 'fun', 'host', 'press' );
		if ( in_array( $tld, $centralnic_tlds, true ) ) {
			return 'https://rdap.centralnic.com/' . $tld . '/domain/' . $encoded;
		}

		$identity_digital_tlds = array( 'info', 'biz', 'mobi', 'pro', 'asia', 'digital', 'agency', 'studio', 'company', 'solutions', 'services', 'media', 'group', 'live', 'today', 'world' );
		if ( in_array( $tld, $identity_digital_tlds, true ) ) {
			return 'https://rdap.identitydigital.services/rdap/domain/' . $encoded;
		}

		$google_tlds = array( 'app', 'dev', 'page' );
		if ( in_array( $tld, $google_tlds, true ) ) {
			return 'https://pubapi.registry.google/rdap/domain/' . $encoded;
		}

		return 'https://rdap.org/domain/' . $encoded;
	}
}
