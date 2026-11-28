<?php
/**
 * Portfolio (kerja) single template.
 *
 * Theme overrides: create single-kerja.php in the active theme.
 *
 * @package MW_Master
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$post_id     = (int) get_the_ID();
	$single      = MW_Master_Single::instance();
	$data        = $single->get_project_data( $post_id );
	$category    = $data['category'];
	$archive_url = get_post_type_archive_link( 'kerja' );
	$home_url    = home_url( '/' );

	$category_url = '';
	if ( $category instanceof WP_Term ) {
		$term_link = get_term_link( $category );
		if ( ! is_wp_error( $term_link ) ) {
			$category_url = (string) $term_link;
		}
	}

	$excerpt      = trim( (string) get_the_excerpt() );
	$thumbnail    = has_post_thumbnail()
		? get_the_post_thumbnail( $post_id, 'large', array(
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'async',
		) )
		: '';

	$content = trim( (string) get_the_content() );
	if ( '' === trim( wp_strip_all_tags( $content ) ) ) {
		$content = '' !== $excerpt ? '<p>' . esc_html( $excerpt ) . '</p>' : '';
	}

	$price = $data['price'];
	if ( '' !== $price && preg_match( '/^\d/', $price ) ) {
		$price = 'Rp ' . $price;
	}

	$related_ids = $single->get_related_ids( $post_id, 3 );
	?>

	<main id="primary" class="mw-main mwm-pf mwm-pf--kerja">

		<section class="mwm-pf-hero">
			<div class="mw-container">
				<nav class="mwm-pf-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'mw-master' ); ?>">
					<a href="<?php echo esc_url( $home_url ); ?>"><?php esc_html_e( 'Beranda', 'mw-master' ); ?></a>
					<span class="mwm-pf-crumbs__sep" aria-hidden="true">/</span>
					<?php if ( $archive_url ) : ?>
						<a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Portofolio', 'mw-master' ); ?></a>
						<span class="mwm-pf-crumbs__sep" aria-hidden="true">/</span>
					<?php endif; ?>
					<?php if ( '' !== $category_url ) : ?>
						<a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category->name ); ?></a>
						<span class="mwm-pf-crumbs__sep" aria-hidden="true">/</span>
					<?php endif; ?>
					<span class="mwm-pf-crumbs__current" aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
				</nav>

				<div class="mwm-pf-hero__grid<?php echo '' === $thumbnail ? ' mwm-pf-hero__grid--solo' : ''; ?>">
					<div class="mwm-pf-hero__copy">
						<?php if ( $category instanceof WP_Term ) : ?>
							<a class="mwm-pf-chip" href="<?php echo esc_url( $category_url ); ?>">
								<?php echo esc_html( $category->name ); ?>
							</a>
						<?php endif; ?>

						<h1 class="mwm-pf-title"><?php the_title(); ?></h1>

						<?php if ( '' !== $excerpt ) : ?>
							<p class="mwm-pf-lead"><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>

						<div class="mwm-pf-actions">
							<?php if ( '' !== $data['website'] ) : ?>
								<a class="mwm-pf-btn mwm-pf-btn--primary" href="<?php echo esc_url( $data['website'] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
									<span><?php esc_html_e( 'Kunjungi Website', 'mw-master' ); ?></span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<path d="M7 17 17 7"></path>
										<path d="M8 7h9v9"></path>
									</svg>
								</a>
							<?php endif; ?>

							<?php if ( $archive_url ) : ?>
								<a class="mwm-pf-btn <?php echo '' === $data['website'] ? 'mwm-pf-btn--primary' : 'mwm-pf-btn--ghost'; ?>" href="<?php echo esc_url( $archive_url ); ?>">
									<span><?php esc_html_e( 'Semua Portofolio', 'mw-master' ); ?></span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<path d="M5 12h14"></path>
										<path d="m13 6 6 6-6 6"></path>
									</svg>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<?php if ( '' !== $thumbnail ) : ?>
						<figure class="mwm-pf-hero__media">
							<?php echo $thumbnail; ?>
						</figure>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="mwm-pf-body">
			<div class="mw-container">
				<div class="mwm-pf-layout">
					<div class="mwm-pf-main">
						<?php if ( '' !== $content ) : ?>
							<span class="mwm-pf-kicker"><?php esc_html_e( 'Ringkasan', 'mw-master' ); ?></span>
							<h2 class="mwm-pf-heading"><?php esc_html_e( 'Tentang Proyek', 'mw-master' ); ?></h2>
							<div class="mwm-pf-prose entry-content">
								<?php echo apply_filters( 'the_content', $content ); ?>
							</div>
						<?php endif; ?>
					</div>

					<aside class="mwm-pf-aside">
						<div class="mwm-pf-card">
							<div class="mwm-pf-card__head">
								<span class="mwm-pf-card__icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
										<rect x="3" y="7" width="18" height="13" rx="2"></rect>
										<path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
										<path d="M3 12h18"></path>
									</svg>
								</span>
								<h2 class="mwm-pf-card__title"><?php esc_html_e( 'Detail Proyek', 'mw-master' ); ?></h2>
							</div>

							<dl class="mwm-pf-facts">
								<?php if ( $category instanceof WP_Term ) : ?>
									<div class="mwm-pf-fact">
										<dt><?php esc_html_e( 'Kategori', 'mw-master' ); ?></dt>
										<dd><a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category->name ); ?></a></dd>
									</div>
								<?php endif; ?>

								<?php foreach ( $data['facts'] as $fact ) : ?>
									<div class="mwm-pf-fact">
										<dt><?php echo esc_html( $fact['label'] ); ?></dt>
										<dd><?php echo esc_html( $fact['value'] ); ?></dd>
									</div>
								<?php endforeach; ?>

								<?php if ( '' !== $data['date'] ) : ?>
									<div class="mwm-pf-fact">
										<dt><?php esc_html_e( 'Dipublikasikan', 'mw-master' ); ?></dt>
										<dd><time datetime="<?php echo esc_attr( $data['datetime'] ); ?>"><?php echo esc_html( $data['date'] ); ?></time></dd>
									</div>
								<?php endif; ?>
							</dl>

							<?php if ( '' !== $price ) : ?>
								<div class="mwm-pf-price">
									<span class="mwm-pf-price__label"><?php esc_html_e( 'Range Harga', 'mw-master' ); ?></span>
									<span class="mwm-pf-price__value"><?php echo esc_html( $price ); ?></span>
								</div>
							<?php endif; ?>

							<div class="mwm-pf-card__actions">
								<?php if ( '' !== $data['website'] ) : ?>
									<a class="mwm-pf-btn mwm-pf-btn--primary mwm-pf-btn--block" href="<?php echo esc_url( $data['website'] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
										<span><?php esc_html_e( 'Kunjungi Website', 'mw-master' ); ?></span>
										<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
											<path d="M7 17 17 7"></path>
											<path d="M8 7h9v9"></path>
										</svg>
									</a>
								<?php endif; ?>

								<?php if ( $archive_url ) : ?>
									<a class="<?php echo '' === $data['website'] ? 'mwm-pf-btn mwm-pf-btn--primary mwm-pf-btn--block' : 'mwm-pf-card__link'; ?>" href="<?php echo esc_url( $archive_url ); ?>">
										<span><?php esc_html_e( 'Lihat semua portofolio', 'mw-master' ); ?></span>
										<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
											<path d="M5 12h14"></path>
											<path d="m13 6 6 6-6 6"></path>
										</svg>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</aside>
				</div>

				<?php if ( ! empty( $related_ids ) ) : ?>
					<section class="mwm-pf-related">
						<div class="mwm-pf-related__head">
							<div>
								<span class="mwm-pf-kicker"><?php esc_html_e( 'Lanjut jelajah', 'mw-master' ); ?></span>
								<h2 class="mwm-pf-heading"><?php esc_html_e( 'Portofolio Lainnya', 'mw-master' ); ?></h2>
							</div>

							<?php if ( $archive_url ) : ?>
								<a class="mwm-pf-more" href="<?php echo esc_url( $archive_url ); ?>">
									<span><?php esc_html_e( 'Lihat semua', 'mw-master' ); ?></span>
									<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<path d="M5 12h14"></path>
										<path d="m13 6 6 6-6 6"></path>
									</svg>
								</a>
							<?php endif; ?>
						</div>

						<?php
						MW_Master_Listing::instance()->render_listing( array(
							'post_type'     => 'kerja',
							'style'         => 'card',
							'columns'       => '3',
							'limit'         => count( $related_ids ),
							'ids'           => implode( ',', $related_ids ),
							'show_category' => '1',
							'show_excerpt'  => '1',
							'show_meta'     => '1',
							'show_cta'      => '1',
						) );
						?>
					</section>
				<?php endif; ?>
			</div>
		</section>
	</main>

	<?php
endwhile;

get_footer();
