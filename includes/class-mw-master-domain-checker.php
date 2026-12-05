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
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
		add_action( 'wp_ajax_mw_master_check_domain', array( $this, 'ajax_check_domain' ) );
		add_action( 'wp_ajax_nopriv_mw_master_check_domain', array( $this, 'ajax_check_domain' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Register cache-proof read-only REST endpoint for domain availability checks.
	 */
	public function register_rest_routes() {
		register_rest_route(
			'mw-master/v1',
			'/check-domain',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'rest_check_domain' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'domain' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	/**
	 * Register frontend JS asset.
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
	}

	/**
	 * Enqueue required CSS & JS and pass localized AJAX config.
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
		wp_localize_script(
			'mw-master-domain-checker',
			'mwDomainChecker',
			array(
				'restUrl' => esc_url_raw( rest_url( 'mw-master/v1/check-domain' ) ),
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'mw_master_domain_check' ),
				'i18n'    => array(
					'checking'   => __( 'Mengecek ketersediaan domain...', 'mw-master' ),
					'invalid'    => __( 'Masukkan nama domain yang valid, contoh: namabisnis.com', 'mw-master' ),
					'error'      => __( 'Gagal mengecek domain saat ini. Silakan coba lagi.', 'mw-master' ),
					'orderWa'    => __( 'Pesan via WhatsApp', 'mw-master' ),
					'orderLink'  => __( 'Order di Portal', 'mw-master' ),
					'tryAlt'     => __( 'Coba ekstensi lain:', 'mw-master' ),
				),
			)
		);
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
		<div class="mw-us-w mw-dc" data-mw-dc data-wa="<?php echo esc_attr( $wa_number ); ?>" data-order-url="<?php echo esc_attr( $order_url ); ?>">
			<?php if ( '' !== $title ) : ?>
				<p class="mw-dc__title"><?php echo esc_html( $title ); ?></p>
			<?php endif; ?>

			<form class="mw-dc__form" data-mw-dc-form novalidate>
				<label class="screen-reader-text" for="mw-dc-input"><?php esc_html_e( 'Masukkan nama domain', 'mw-master' ); ?></label>
				<input
					id="mw-dc-input"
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
	 * Cache-proof REST handler for checking domain availability (works across MW Cache & Cloudflare).
	 *
	 * @param \WP_REST_Request $request REST request.
	 * @return \WP_REST_Response
	 */
	public function rest_check_domain( $request ) {
		$raw = (string) $request->get_param( 'domain' );
		$out = $this->handle_lookup_request( $raw );

		$resp = new \WP_REST_Response( $out['body'], $out['status'] );
		$resp->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
		return $resp;
	}

	/**
	 * AJAX handler for checking domain availability (fallback when REST is blocked).
	 */
	public function ajax_check_domain() {
		$raw = isset( $_POST['domain'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['domain'] ) ) : '';
		$out = $this->handle_lookup_request( $raw );

		if ( ! empty( $out['body']['success'] ) ) {
			wp_send_json_success( $out['body']['data'] );
		}

		wp_send_json_error(
			array( 'message' => (string) ( $out['body']['data']['message'] ?? __( 'Gagal mengecek domain.', 'mw-master' ) ) ),
			$out['status']
		);
	}

	/**
	 * Shared rate-limited, cached domain lookup handler.
	 *
	 * @param string $raw Raw domain string.
	 * @return array{status: int, body: array<string, mixed>}
	 */
	private function handle_lookup_request( string $raw ): array {
		// Basic IP rate limiting: max 25 requests per minute per IP.
		$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( (string) $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rl_key   = 'mwm_dc_rl_' . md5( $ip );
		$rl_count = (int) get_transient( $rl_key );
		if ( $rl_count >= 25 ) {
			return array(
				'status' => 429,
				'body'   => array(
					'success' => false,
					'data'    => array( 'message' => __( 'Terlalu banyak permintaan. Silakan tunggu sebentar lalu coba lagi.', 'mw-master' ) ),
				),
			);
		}
		set_transient( $rl_key, $rl_count + 1, MINUTE_IN_SECONDS );

		$domain = $this->normalize_domain( $raw );
		if ( '' === $domain ) {
			return array(
				'status' => 400,
				'body'   => array(
					'success' => false,
					'data'    => array( 'message' => __( 'Format nama domain tidak valid. Contoh yang benar: bisnisanda.com', 'mw-master' ) ),
				),
			);
		}

		$cache_key = 'mwm_dc_res_v3_' . md5( $domain );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return array(
				'status' => 200,
				'body'   => array(
					'success' => true,
					'data'    => $cached,
				),
			);
		}

		$result = $this->lookup_domain( $domain );
		set_transient( $cache_key, $result, 5 * MINUTE_IN_SECONDS );

		return array(
			'status' => 200,
			'body'   => array(
				'success' => true,
				'data'    => $result,
			),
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
					'timeout'   => 8,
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
			$has_ns = function_exists( 'checkdnsrr' ) && ( checkdnsrr( $domain . '.', 'NS' ) || checkdnsrr( $domain . '.', 'A' ) || checkdnsrr( $domain . '.', 'SOA' ) );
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

		if ( ! empty( $body['events'] ) && is_array( $body['events'] ) ) {
			foreach ( $body['events'] as $ev ) {
				if ( ! is_array( $ev ) || empty( $ev['eventAction'] ) || empty( $ev['eventDate'] ) ) {
					continue;
				}
				$action = strtolower( (string) $ev['eventAction'] );
				$iso    = substr( (string) $ev['eventDate'], 0, 10 );
				$date   = (string) preg_replace( '/^(\d{4})-(\d{2})-(\d{2})$/', '$3/$2/$1', $iso );
				if ( 'registration' === $action && '' === $whois['registered'] ) {
					$whois['registered'] = $date;
				} elseif ( 'expiration' === $action && '' === $whois['expires'] ) {
					$whois['expires'] = $date;
				} elseif ( ( 'last changed' === $action || 'last update of rdap database' === $action ) && '' === $whois['updated'] ) {
					$whois['updated'] = $date;
				}
			}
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
			'com'  => 'https://rdap.verisign.com/com/v1/domain/' . $encoded,
			'net'  => 'https://rdap.verisign.com/net/v1/domain/' . $encoded,
			'org'  => 'https://rdap.publicinterestregistry.org/rdap/domain/' . $encoded,
			'id'   => 'https://rdap.pandi.id/rdap/domain/' . $encoded,
			'xyz'  => 'https://rdap.centralnic.com/xyz/domain/' . $encoded,
			'info' => 'https://rdap.identitydigital.services/rdap/domain/' . $encoded,
		);

		if ( isset( $map[ $tld ] ) ) {
			return $map[ $tld ];
		}

		return 'https://rdap.org/domain/' . $encoded;
	}
}
