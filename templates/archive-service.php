<?php
/**
 * Service archive template — grouped by Kategori Service on a single page.
 *
 * Theme overrides: create archive-service.php in the active theme.
 *
 * @package MW_Master
 */

defined( 'ABSPATH' ) || exit;

get_header();

$archives      = MW_Master_Archives::instance();
$contact_url   = $archives->get_contact_url();
$portfolio_url = get_post_type_archive_link( 'kerja' );
$title         = wp_strip_all_tags( (string) post_type_archive_title( '', false ) );
$title         = '' !== $title ? $title : __( 'Service', 'mw-master' );

$wa_message  = __( 'Halo Mataram Web, saya ingin berkonsultasi mengenai layanan website & digital yang sesuai dengan kebutuhan bisnis saya.', 'mw-master' );
$consult_url = class_exists( 'MW_Master_Template_Data' )
	? MW_Master_Template_Data::consultation_url( $wa_message )
	: $contact_url;
$is_wa_url   = false !== strpos( (string) $consult_url, 'wa.me/' );

// Ensure all published services are loaded on this single page.
$all_posts = array_values(
	array_filter(
		(array) ( $GLOBALS['wp_query']->posts ?? array() ),
		static function ( $item ) {
			return $item instanceof WP_Post;
		}
	)
);

if ( isset( $GLOBALS['wp_query'] ) && (int) $GLOBALS['wp_query']->max_num_pages > 1 ) {
	$all_posts = get_posts(
		array(
			'post_type'      => 'service',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

$total_services = count( $all_posts );

// Fetch and sort categories (primary categories first, "lainnya" always last).
$raw_terms = get_terms(
	array(
		'taxonomy'   => 'kategori-service',
		'hide_empty' => true,
	)
);

$terms = is_array( $raw_terms ) ? $raw_terms : array();

usort(
	$terms,
	static function ( $a, $b ) {
		$tail_slugs = array( 'lainnya', 'other', 'others', 'umum' );
		$a_tail     = in_array( strtolower( $a->slug ), $tail_slugs, true ) ? 1 : 0;
		$b_tail     = in_array( strtolower( $b->slug ), $tail_slugs, true ) ? 1 : 0;

		if ( $a_tail !== $b_tail ) {
			return $a_tail - $b_tail;
		}

		if ( (int) $b->count !== (int) $a->count ) {
			return (int) $b->count - (int) $a->count;
		}

		return strcasecmp( $a->name, $b->name );
	}
);

// Helper: contextual category icon SVG.
$get_category_icon = static function ( $slug ) {
	$slug = strtolower( (string) $slug );

	if ( false !== strpos( $slug, 'web' ) || false !== strpos( $slug, 'toko' ) || false !== strpos( $slug, 'landing' ) ) {
		return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="14" rx="2"></rect><path d="M8 21h8"></path><path d="M12 17v4"></path></svg>';
	}

	if ( false !== strpos( $slug, 'seo' ) || false !== strpos( $slug, 'ads' ) || false !== strpos( $slug, 'marketing' ) ) {
		return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-3 3"></path></svg>';
	}

	if ( false !== strpos( $slug, 'desain' ) || false !== strpos( $slug, 'design' ) || false !== strpos( $slug, 'brand' ) ) {
		return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path></svg>';
	}

	if ( false !== strpos( $slug, 'host' ) || false !== strpos( $slug, 'server' ) || false !== strpos( $slug, 'maint' ) ) {
		return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="2" width="20" height="8" rx="2"></rect><rect x="2" y="14" width="20" height="8" rx="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line></svg>';
	}

	return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>';
};

// Helper: fallback description if term description is blank.
$get_category_desc = static function ( $term ) {
	if ( $term instanceof WP_Term && '' !== trim( (string) $term->description ) ) {
		return trim( (string) $term->description );
	}

	$slug = $term instanceof WP_Term ? strtolower( $term->slug ) : '';

	if ( 'website' === $slug ) {
		return __( 'Layanan pembuatan, pengembangan, perbaikan, dan perawatan website profesional untuk berbagai kebutuhan bisnis, UMKM, sekolah, hingga instansi.', 'mw-master' );
	}

	if ( in_array( $slug, array( 'lainnya', 'other', 'others' ), true ) ) {
		return __( 'Layanan digital pendukung untuk mempercepat pertumbuhan brand Anda — mulai dari hosting, SEO, iklan Google Ads, desain grafis, hingga fotografi.', 'mw-master' );
	}

	return __( 'Pilihan layanan profesional terkurasi yang dirancang terima beres untuk mendukung target bisnis Anda.', 'mw-master' );
};

// Helper: format service starting price cleanly.
$format_price = static function ( $post_id ) {
	$raw = get_post_meta( (int) $post_id, 'price', true );
	if ( is_array( $raw ) ) {
		$raw = reset( $raw );
	}
	$raw = is_scalar( $raw ) ? trim( (string) $raw ) : '';

	if ( '' === $raw ) {
		return '';
	}

	if ( preg_match( '/^\d/', $raw ) ) {
		return 'Rp ' . $raw;
	}

	return $raw;
};

// Group services by category term.
$groups = array();
foreach ( $terms as $term ) {
	$groups[ $term->slug ] = array(
		'slug'  => $term->slug,
		'name'  => $term->name,
		'desc'  => $get_category_desc( $term ),
		'icon'  => $get_category_icon( $term->slug ),
		'posts' => array(),
	);
}

$uncategorized = array();

foreach ( $all_posts as $service_post ) {
	$post_terms = get_the_terms( $service_post->ID, 'kategori-service' );

	if ( empty( $post_terms ) || is_wp_error( $post_terms ) ) {
		$uncategorized[] = $service_post;
		continue;
	}

	$placed = false;
	foreach ( $post_terms as $pt ) {
		if ( isset( $groups[ $pt->slug ] ) ) {
			$groups[ $pt->slug ]['posts'][] = $service_post;
			$placed = true;
		}
	}

	if ( ! $placed ) {
		$uncategorized[] = $service_post;
	}
}

// Drop any empty groups just in case.
$groups = array_filter(
	$groups,
	static function ( $group ) {
		return ! empty( $group['posts'] );
	}
);

if ( ! empty( $uncategorized ) ) {
	$groups['umum'] = array(
		'slug'  => 'umum',
		'name'  => __( 'Layanan Lainnya', 'mw-master' ),
		'desc'  => __( 'Pilihan layanan tambahan yang siap disesuaikan dengan kebutuhan proyek Anda.', 'mw-master' ),
		'icon'  => $get_category_icon( 'lainnya' ),
		'posts' => $uncategorized,
	);
}

$total_categories = count( $groups );
$card_counter     = 0;
?>

<main id="primary" class="mw-main mwm-archive mwm-archive--service">

	<section class="mwm-svc-hero">
		<div class="mw-container">
			<nav class="mwm-svc-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'mw-master' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'mw-master' ); ?></a>
				<span class="mwm-svc-crumbs__sep" aria-hidden="true">/</span>
				<span class="mwm-svc-crumbs__current" aria-current="page"><?php echo esc_html( $title ); ?></span>
			</nav>

			<div class="mwm-svc-hero__grid">
				<div class="mwm-svc-hero__copy">
					<span class="mwm-svc-kicker"><?php esc_html_e( 'Layanan Profesional Mataram Web', 'mw-master' ); ?></span>
					<h1 class="mwm-svc-hero__title">
						<?php
						printf(
							/* translators: %s: highlighted phrase. */
							esc_html__( 'Solusi layanan digital agar bisnis Anda %s', 'mw-master' ),
							'<span class="mwm-svc-hero__accent">' . esc_html__( 'tumbuh lebih cepat.', 'mw-master' ) . '</span>'
						);
						?>
					</h1>
					<p class="mwm-svc-hero__desc">
						<?php esc_html_e( 'Temukan seluruh layanan kami dalam satu halaman — mulai dari pembuatan website berbagai industri, optimasi SEO & Google Ads, hingga hosting, desain brand, dan perawatan website terima beres.', 'mw-master' ); ?>
					</p>

					<ul class="mwm-svc-hero__points">
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<span><?php esc_html_e( 'Terima beres & mudah dikelola', 'mw-master' ); ?></span>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<span><?php esc_html_e( 'Harga transparan (DP 50%)', 'mw-master' ); ?></span>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<span><?php esc_html_e( 'Full support selamanya', 'mw-master' ); ?></span>
						</li>
					</ul>

					<div class="mwm-svc-hero__actions">
						<?php if ( '' !== $consult_url ) : ?>
							<a
								class="mwm-svc-btn mwm-svc-btn--primary"
								href="<?php echo esc_url( $consult_url ); ?>"
								<?php echo $is_wa_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<span><?php esc_html_e( 'Konsultasi Gratis', 'mw-master' ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="M5 12h14"></path>
									<path d="m13 6 6 6-6 6"></path>
								</svg>
							</a>
						<?php endif; ?>

						<a class="mwm-svc-btn mwm-svc-btn--ghost" href="#daftar-layanan">
							<span><?php esc_html_e( 'Jelajahi Semua Layanan', 'mw-master' ); ?></span>
						</a>
					</div>
				</div>

				<aside class="mwm-svc-hero__aside" aria-label="<?php esc_attr_e( 'Ringkasan kategori layanan', 'mw-master' ); ?>">
					<span class="mwm-svc-hero__aside-label"><?php esc_html_e( 'Ringkasan Layanan', 'mw-master' ); ?></span>

					<div class="mwm-svc-hero__stats">
						<div class="mwm-svc-stat">
							<strong><?php echo esc_html( number_format_i18n( $total_services ) ); ?></strong>
							<span><?php esc_html_e( 'layanan tersedia', 'mw-master' ); ?></span>
						</div>
						<div class="mwm-svc-stat">
							<strong><?php echo esc_html( number_format_i18n( $total_categories ) ); ?></strong>
							<span><?php esc_html_e( 'kategori utama', 'mw-master' ); ?></span>
						</div>
					</div>

					<?php if ( ! empty( $groups ) ) : ?>
						<div class="mwm-svc-hero__cats">
							<span class="mwm-svc-hero__cats-label"><?php esc_html_e( 'Lompat langsung ke kategori:', 'mw-master' ); ?></span>
							<div class="mwm-svc-hero__cat-list">
								<?php foreach ( $groups as $group ) : ?>
									<a
										class="mwm-svc-hero__cat-link"
										href="#kategori-<?php echo esc_attr( $group['slug'] ); ?>"
										data-mwm-svc-jump="<?php echo esc_attr( $group['slug'] ); ?>"
									>
										<span class="mwm-svc-hero__cat-left">
											<span class="mwm-svc-hero__cat-icon"><?php echo $group['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?></span>
											<span class="mwm-svc-hero__cat-name"><?php echo esc_html( $group['name'] ); ?></span>
										</span>
										<span class="mwm-svc-hero__cat-right">
											<span class="mwm-svc-hero__cat-count">
												<?php
												printf(
													/* translators: %s: service count. */
													esc_html__( '%s layanan', 'mw-master' ),
													esc_html( number_format_i18n( count( $group['posts'] ) ) )
												);
												?>
											</span>
											<svg class="mwm-svc-hero__cat-arrow" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
												<path d="M5 12h14"></path>
												<path d="m13 6 6 6-6 6"></path>
											</svg>
										</span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $groups ) ) : ?>
		<div id="daftar-layanan" class="mwm-svc-toolbar-wrap">
			<div class="mw-container">
				<div class="mwm-svc-toolbar">
					<div class="mwm-svc-tabs" role="group" aria-label="<?php esc_attr_e( 'Filter kategori layanan', 'mw-master' ); ?>">
						<button type="button" class="mwm-svc-tab" data-mwm-svc-filter="all" aria-pressed="true">
							<span><?php esc_html_e( 'Semua Kategori', 'mw-master' ); ?></span>
							<span class="mwm-svc-tab__count"><?php echo esc_html( number_format_i18n( $total_services ) ); ?></span>
						</button>

						<?php foreach ( $groups as $group ) : ?>
							<button type="button" class="mwm-svc-tab" data-mwm-svc-filter="<?php echo esc_attr( $group['slug'] ); ?>" aria-pressed="false">
								<span><?php echo esc_html( $group['name'] ); ?></span>
								<span class="mwm-svc-tab__count"><?php echo esc_html( number_format_i18n( count( $group['posts'] ) ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="mwm-svc-search">
						<svg class="mwm-svc-search__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<circle cx="11" cy="11" r="8"></circle>
							<path d="m21 21-4.3-4.3"></path>
						</svg>
						<input
							type="search"
							class="mwm-svc-search__input"
							placeholder="<?php esc_attr_e( 'Cari layanan (mis. sekolah, SEO, toko online)...', 'mw-master' ); ?>"
							aria-label="<?php esc_attr_e( 'Cari layanan', 'mw-master' ); ?>"
							data-mwm-svc-search
						>
						<button type="button" class="mwm-svc-search__clear" aria-label="<?php esc_attr_e( 'Hapus pencarian', 'mw-master' ); ?>" data-mwm-svc-clear hidden>
							<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M18 6 6 18"></path>
								<path d="m6 6 12 12"></path>
							</svg>
						</button>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<section class="mwm-svc-body">
		<div class="mw-container">
			<?php if ( ! empty( $groups ) ) : ?>
				<div class="mwm-svc-groups">
					<?php
					$group_index = 0;
					foreach ( $groups as $group ) :
						$group_index++;
						$group_num = str_pad( (string) $group_index, 2, '0', STR_PAD_LEFT );
						?>
						<section
							id="kategori-<?php echo esc_attr( $group['slug'] ); ?>"
							class="mwm-svc-group"
							data-mwm-svc-group="<?php echo esc_attr( $group['slug'] ); ?>"
						>
							<header class="mwm-svc-group__head">
								<div class="mwm-svc-group__intro">
									<span class="mwm-svc-group__icon" aria-hidden="true">
										<?php echo $group['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?>
									</span>
									<div>
										<span class="mwm-svc-group__kicker">
											<?php
											printf(
												/* translators: %s: two-digit category index. */
												esc_html__( 'Kategori %s', 'mw-master' ),
												esc_html( $group_num )
											);
											?>
										</span>
										<h2 class="mwm-svc-group__title"><?php echo esc_html( $group['name'] ); ?></h2>
										<?php if ( '' !== $group['desc'] ) : ?>
											<p class="mwm-svc-group__desc"><?php echo esc_html( $group['desc'] ); ?></p>
										<?php endif; ?>
									</div>
								</div>

								<span class="mwm-svc-group__badge">
									<strong data-mwm-svc-group-count><?php echo esc_html( number_format_i18n( count( $group['posts'] ) ) ); ?></strong>
									<span><?php esc_html_e( 'Layanan', 'mw-master' ); ?></span>
								</span>
							</header>

							<div class="mwm-svc-grid">
								<?php
								foreach ( $group['posts'] as $service_post ) :
									$card_counter++;
									$permalink   = (string) get_permalink( $service_post );
									$post_title  = trim( (string) get_the_title( $service_post ) );
									$post_title  = '' !== $post_title ? $post_title : __( '(Tanpa judul)', 'mw-master' );
									$excerpt_raw = wp_strip_all_tags( (string) get_the_excerpt( $service_post ) );
									$excerpt     = wp_trim_words( $excerpt_raw, 20, '…' );
									$price_text  = $format_price( $service_post->ID );
									$is_eager    = $card_counter <= 3;

									$thumb_html = get_the_post_thumbnail(
										$service_post,
										'medium_large',
										array(
											'alt'           => $post_title,
											'loading'       => $is_eager ? 'eager' : 'lazy',
											'decoding'      => 'async',
											'fetchpriority' => $is_eager ? 'high' : 'auto',
										)
									);

									$haystack = strtolower( $post_title . ' ' . $excerpt . ' ' . $group['name'] );
									?>
									<article
										class="mwm-svc-card"
										data-mwm-svc-card
										data-mwm-svc-haystack="<?php echo esc_attr( $haystack ); ?>"
									>
										<a class="mwm-svc-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $post_title ); ?>" tabindex="-1">
											<span class="mwm-svc-card__chip"><?php echo esc_html( $group['name'] ); ?></span>
											<?php if ( '' !== $thumb_html ) : ?>
												<?php echo $thumb_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core generated image markup. ?>
											<?php else : ?>
												<span class="mwm-svc-card__placeholder" aria-hidden="true">
													<?php echo $group['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG. ?>
												</span>
											<?php endif; ?>
										</a>

										<div class="mwm-svc-card__body">
											<h3 class="mwm-svc-card__title">
												<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $post_title ); ?></a>
											</h3>

											<?php if ( '' !== $excerpt ) : ?>
												<p class="mwm-svc-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
											<?php endif; ?>

											<div class="mwm-svc-card__foot">
												<div class="mwm-svc-card__price">
													<?php if ( '' !== $price_text ) : ?>
														<span class="mwm-svc-card__price-label"><?php esc_html_e( 'Mulai dari', 'mw-master' ); ?></span>
														<span class="mwm-svc-card__price-val mwm-svc-card__price-val--accent"><?php echo esc_html( $price_text ); ?></span>
													<?php else : ?>
														<span class="mwm-svc-card__price-label"><?php esc_html_e( 'Investasi', 'mw-master' ); ?></span>
														<span class="mwm-svc-card__price-val"><?php esc_html_e( 'Sesuai Kebutuhan', 'mw-master' ); ?></span>
													<?php endif; ?>
												</div>

												<a class="mwm-svc-card__cta" href="<?php echo esc_url( $permalink ); ?>">
													<span><?php esc_html_e( 'Detail', 'mw-master' ); ?></span>
													<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
														<path d="M5 12h14"></path>
														<path d="m13 6 6 6-6 6"></path>
													</svg>
												</a>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endforeach; ?>
				</div>

				<div class="mwm-svc-empty" data-mwm-svc-empty hidden>
					<h3 class="mwm-svc-empty__title"><?php esc_html_e( 'Layanan yang Anda cari tidak ditemukan', 'mw-master' ); ?></h3>
					<p class="mwm-svc-empty__desc"><?php esc_html_e( 'Coba gunakan kata kunci lain atau tampilkan semua kategori layanan.', 'mw-master' ); ?></p>
					<button type="button" class="mwm-svc-empty__btn" data-mwm-svc-reset><?php esc_html_e( 'Tampilkan Semua Layanan', 'mw-master' ); ?></button>
				</div>
			<?php else : ?>
				<div class="mwm-svc-empty">
					<h3 class="mwm-svc-empty__title"><?php esc_html_e( 'Belum ada layanan yang dipublikasikan.', 'mw-master' ); ?></h3>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( '' !== $consult_url || $portfolio_url ) : ?>
		<section class="mwm-archive-cta">
			<div class="mw-container">
				<div class="mwm-archive-cta__box">
					<div class="mwm-archive-cta__copy">
						<span class="mwm-archive-kicker mwm-archive-kicker--light"><?php esc_html_e( 'Konsultasi Gratis', 'mw-master' ); ?></span>
						<h2 class="mwm-archive-cta__title"><?php esc_html_e( 'Belum yakin layanan mana yang paling pas untuk bisnis Anda?', 'mw-master' ); ?></h2>
						<p class="mwm-archive-cta__desc">
							<?php esc_html_e( 'Ceritakan kebutuhan serta target bisnis Anda kepada tim kami. Kami bantu rekomendasikan paket dan solusi yang paling efisien.', 'mw-master' ); ?>
						</p>
					</div>

					<div class="mwm-archive-cta__actions">
						<?php if ( '' !== $consult_url ) : ?>
							<a
								class="mwm-archive-btn mwm-archive-btn--light"
								href="<?php echo esc_url( $consult_url ); ?>"
								<?php echo $is_wa_url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<span><?php esc_html_e( 'Konsultasi via WhatsApp', 'mw-master' ); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
									<path d="M5 12h14"></path>
									<path d="m13 6 6 6-6 6"></path>
								</svg>
							</a>
						<?php endif; ?>

						<?php if ( $portfolio_url ) : ?>
							<a class="mwm-archive-btn mwm-archive-btn--outline" href="<?php echo esc_url( $portfolio_url ); ?>">
								<span><?php esc_html_e( 'Lihat Portofolio', 'mw-master' ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
