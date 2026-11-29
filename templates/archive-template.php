<?php


/**
 * Template catalogue archive.
 *
 * Theme overrides: create archive-template.php in the active theme.
 *
 * @package MW_Master
 */


defined('ABSPATH') || exit;

$mwt_archive_title = __('Template & Contoh Desain Website Bisnis', 'mw-master');
$mwt_archive_desc  = __('Galeri template dan contoh desain website siap pakai untuk toko online, travel, sekolah, properti, kontraktor & bisnis Anda. Coba live demo sekarang.', 'mw-master');

$mwt_queried_type = get_queried_object();
if ($mwt_queried_type instanceof WP_Post_Type && 'template' === $mwt_queried_type->name) {
	$mwt_queried_type->description = $mwt_archive_desc;
}

add_filter(
	'document_title_parts',
	static function (array $parts) use ($mwt_archive_title): array {
		if (is_post_type_archive('template')) {
			$parts['title'] = $mwt_archive_title;
		}
		return $parts;
	},
	20
);

$mwt_faqs = array(
	array(
		'q' => __('Apakah template dan contoh desain website di sini bisa disesuaikan dengan brand saya?', 'mw-master'),
		'a' => __('Ya. Semua contoh desain di galeri ini dapat disesuaikan penuh mulai dari logo, palet warna, tipografi, foto produk, struktur menu, hingga fitur tambahan agar selaras dengan karakter bisnis Anda.', 'mw-master'),
	),
	array(
		'q' => __('Apakah halaman ini menjual file tema atau termasuk jasa pembuatan website terima beres?', 'mw-master'),
		'a' => __('Galeri ini adalah produk display referensi untuk layanan jasa pembuatan website terima beres Mataram Web — sudah termasuk setup domain, hosting, SSL, pengisian konten awal, dan pendampingan hingga website siap online.', 'mw-master'),
	),
	array(
		'q' => __('Berapa lama waktu pengerjaan website setelah memilih contoh desain?', 'mw-master'),
		'a' => __('Rata-rata pengerjaan memakan waktu 3 sampai 7 hari kerja setelah materi konten dan kebutuhan fitur disepakati. Proyek dengan fitur custom khusus akan diberikan jadwal pengerjaan yang transparan sejak awal.', 'mw-master'),
	),
	array(
		'q' => __('Apakah semua contoh desain website sudah mobile-friendly dan ramah SEO Google?', 'mw-master'),
		'a' => __('Ya. Setiap template dibangun dengan struktur heading yang rapi, kecepatan muat ringan di layar HP maupun desktop, dukungan schema SEO, serta integrasi WhatsApp untuk memudahkan konversi pelanggan.', 'mw-master'),
	),
	array(
		'q' => __('Bagaimana jika jenis usaha saya belum tercantum di daftar kategori demo ini?', 'mw-master'),
		'a' => __('Anda tetap bisa memilih layout yang paling mendekati alur bisnis Anda atau meminta desain custom penuh. Tim Mataram Web akan menyesuaikan struktur halaman dan fiturnya sesuai kebutuhan industri Anda.', 'mw-master'),
	),
);

add_action(
	'wp_head',
	static function () use ($mwt_faqs): void {
		if (!is_post_type_archive('template') || empty($mwt_faqs)) {
			return;
		}

		$entities = array();
		foreach ($mwt_faqs as $item) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		}

		$faq_schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		);

		$json = wp_json_encode(
			$faq_schema,
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		if (false !== $json) {
			echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with hex flags.
		}
	},
	35
);

get_header();

$showcase      = MW_Master_Template_Showcase::instance();
$posts         = (array) $GLOBALS['wp_query']->posts;
$total         = (int) wp_count_posts('template')->publish;
$category_qty  = wp_count_terms(
	array(
		'taxonomy'   => 'template_category',
		'hide_empty' => true,
	)
);
$category_qty  = is_wp_error($category_qty) ? 0 : (int) $category_qty;
$consult_url   = MW_Master_Template_Data::consultation_url();
$contact_url   = MW_Master_Template_Data::contact_url();
$portfolio_url = home_url('/portofolio/');
$service_url   = (string) get_post_type_archive_link('service');
$custom_url    = '' !== $service_url ? $service_url : $contact_url;
$wa_label      = MW_Master_Template_Data::whatsapp_number() !== '' ? __('Konsultasi via WhatsApp', 'mw-master') : __('Hubungi Kami', 'mw-master');

$niche_services = array();
if (post_type_exists('service')) {
	$all_services = get_posts(
		array(
			'post_type'           => 'service',
			'post_status'         => 'publish',
			'posts_per_page'      => 24,
			'orderby'             => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);

	foreach ($all_services as $svc) {
		if (!$svc instanceof WP_Post) {
			continue;
		}
		$haystack = strtolower($svc->post_name . ' ' . $svc->post_title);
		if (preg_match('/\b(web|website|landing|toko|travel|sekolah|properti|berita|dinas|mobil|ekspor|company)\b/i', $haystack)) {
			$niche_services[] = $svc;
		}
	}

	if (empty($niche_services)) {
		$niche_services = array_slice($all_services, 0, 10);
	}
}
?>

<main id="primary" class="mw-main mwt-archive">

	<section class="mwt-hero">
		<div class="mw-container">
			<nav class="mwt-crumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'mw-master'); ?>">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'mw-master'); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php esc_html_e('Template & Demo Website', 'mw-master'); ?></span>
			</nav>

			<div class="mwt-hero__grid">
				<div class="mwt-hero__copy">
					<span class="mwt-kicker mwt-kicker--hero"><?php esc_html_e('Galeri Template & Produk Display', 'mw-master'); ?></span>
					<h1 class="mwt-hero__title">
						<?php
						printf(
							/* translators: %s: highlighted phrase. */
							esc_html__('Template & contoh desain website siap pakai untuk %s', 'mw-master'),
							'<span class="mwt-accent">' . esc_html__('bisnis Anda.', 'mw-master') . '</span>'
						);
						?>
					</h1>
					<p class="mwt-hero__desc">
						<?php
						printf(
							/* translators: %s: link to main web development service page. */
							esc_html__('Selain halaman portofolio klien, galeri ini menampilkan berbagai template dan contoh desain website yang bisa Anda coba langsung demonya sebagai referensi layanan %s kami.', 'mw-master'),
							'<a href="' . esc_url(home_url('/')) . '" style="color:inherit;text-decoration:underline;text-underline-offset:3px;">' . esc_html__('jasa pembuatan website', 'mw-master') . '</a>'
						);
						?>
					</p>

					<ul class="mwt-hero__points">
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<?php esc_html_e('Live demo interaktif HP & desktop', 'mw-master'); ?>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<?php esc_html_e('Bisa disesuaikan warna & brand Anda', 'mw-master'); ?>
						</li>
						<li>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"></path></svg>
							<?php esc_html_e('Dikerjakan terima beres oleh Mataram Web', 'mw-master'); ?>
						</li>
					</ul>

					<div class="mwt-hero__actions">
						<a class="mwt-btn mwt-btn--light mwt-btn--lg" href="#katalog">
							<?php esc_html_e('Jelajahi Contoh Demo', 'mw-master'); ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
						</a>
						<a class="mwt-btn mwt-btn--ghost mwt-btn--lg" href="<?php echo esc_url($portfolio_url); ?>">
							<?php esc_html_e('Lihat Portofolio Klien', 'mw-master'); ?>
						</a>
					</div>
				</div>

				<aside class="mwt-hero__aside" aria-label="<?php esc_attr_e('Ringkasan galeri demo', 'mw-master'); ?>">
					<span class="mwt-hero__aside-label"><?php esc_html_e('Sekilas galeri demo', 'mw-master'); ?></span>
					<div class="mwt-stats">
						<div class="mwt-stat">
							<strong><?php echo esc_html(number_format_i18n($total)); ?></strong>
							<span><?php esc_html_e('template website aktif', 'mw-master'); ?></span>
						</div>
						<div class="mwt-stat">
							<strong><?php echo esc_html(number_format_i18n($category_qty)); ?></strong>
							<span><?php esc_html_e('kategori industri', 'mw-master'); ?></span>
						</div>
					</div>
					<div class="mwt-stat-price">
						<div class="mwt-stat-price__meta">
							<span class="mwt-stat-price__label"><?php esc_html_e('Produk Display', 'mw-master'); ?></span>
							<span class="mwt-stat-price__sub"><?php esc_html_e('Khusus demo & referensi desain', 'mw-master'); ?></span>
						</div>
						<strong class="mwt-stat-price__val"><?php esc_html_e('100% Live', 'mw-master'); ?></strong>
					</div>
					<p class="mwt-hero__note">
						<?php esc_html_e('Suka dengan salah satu tampilan di bawah? Kirimkan nama demonya ke tim Mataram Web — kami bantu wujudkan website bisnis Anda terima beres.', 'mw-master'); ?>
					</p>
				</aside>
			</div>
		</div>
	</section>

	<section id="katalog" class="mwt-catalog">
		<div class="mw-container">
			<?php if (!empty($posts)) : ?>
				<header class="mwt-section-head mwt-section-head--split">
					<div>
						<span class="mwt-kicker"><?php esc_html_e('Galeri Template & Demo', 'mw-master'); ?></span>
						<h2 class="mwt-section-title"><?php esc_html_e('Pilih template dan contoh website sesuai bidang usaha Anda', 'mw-master'); ?></h2>
						<p class="mwt-section-desc">
							<?php esc_html_e('Semua contoh sudah diuji di layar HP maupun desktop. Gunakan filter kategori atau pencarian, lalu klik “Live Demo” untuk mencoba pengalaman aslinya.', 'mw-master'); ?>
						</p>
					</div>
					<a class="mwt-text-link" href="<?php echo esc_url($portfolio_url); ?>">
						<?php esc_html_e('Lihat portofolio klien', 'mw-master'); ?>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
					</a>
				</header>

				<?php $showcase->render_toolbar($posts); ?>

				<div class="mwt-grid mwt-grid--cols-3" data-mwt-grid>
					<?php
					foreach ($posts as $index => $post) {
						if ($post instanceof WP_Post) {
							$showcase->render_card($post, array('eager' => $index < 3));
						}
					}
					?>
				</div>

				<p class="mwt-empty" data-mwt-empty hidden><?php esc_html_e('Tidak ada contoh website yang sesuai filter atau pencarian Anda.', 'mw-master'); ?></p>

				<?php
				$pagination = paginate_links(
					array(
						'type'      => 'array',
						'mid_size'  => 1,
						'prev_text' => '&larr;',
						'next_text' => '&rarr;',
					)
				);

				if (!empty($pagination)) :
					?>
					<nav class="mwt-pagination" aria-label="<?php esc_attr_e('Navigasi halaman', 'mw-master'); ?>">
						<?php foreach ($pagination as $link) : ?>
							<?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core pagination markup. ?>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="mwt-empty-state">
					<span class="mwt-empty-state__icon" aria-hidden="true">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M8 20h8"></path><path d="M12 16v4"></path></svg>
					</span>
					<h2><?php esc_html_e('Galeri demo sedang disiapkan', 'mw-master'); ?></h2>
					<p><?php esc_html_e('Contoh demo website akan tampil di sini. Sementara itu, Anda dapat melihat portofolio klien kami atau berkonsultasi langsung.', 'mw-master'); ?></p>
					<a class="mwt-btn mwt-btn--primary" href="<?php echo esc_url($consult_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wa_label); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="mwt-included">
		<div class="mw-container">
			<header class="mwt-section-head mwt-section-head--center">
				<span class="mwt-kicker"><?php esc_html_e('Referensi Desain', 'mw-master'); ?></span>
				<h2 class="mwt-section-title"><?php esc_html_e('Lebih mudah membayangkan hasil akhir website Anda', 'mw-master'); ?></h2>
				<p class="mwt-section-desc"><?php esc_html_e('Galeri ini disiapkan sebagai produk display agar Anda dapat mencoba langsung tampilan dan alur halaman sebelum mulai pengerjaan.', 'mw-master'); ?></p>
			</header>

			<div class="mwt-feature-grid">
				<article class="mwt-feature">
					<span class="mwt-feature__icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="m8.5 12.5 2.5 2.5 4.5-5"></path></svg>
					</span>
					<h3><?php esc_html_e('Coba live demo langsung', 'mw-master'); ?></h3>
					<p><?php esc_html_e('Buka setiap contoh langsung di HP atau desktop untuk melihat navigasi, kecepatan muat, dan struktur halamannya secara nyata.', 'mw-master'); ?></p>
				</article>

				<article class="mwt-feature">
					<span class="mwt-feature__icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M7 9h6"></path><path d="M7 13h4"></path><path d="M16 10.5v3"></path><path d="M14.5 12h3"></path></svg>
					</span>
					<h3><?php esc_html_e('Sesuaikan identitas brand', 'mw-master'); ?></h3>
					<p><?php esc_html_e('Logo, warna utama, foto produk, hingga struktur menu akan kami sesuaikan penuh agar mencerminkan karakter bisnis Anda.', 'mw-master'); ?></p>
				</article>

				<article class="mwt-feature">
					<span class="mwt-feature__icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"></path><path d="M21 3v6h-6"></path></svg>
					</span>
					<h3><?php esc_html_e('Dikerjakan terima beres', 'mw-master'); ?></h3>
					<p><?php esc_html_e('Anda tidak perlu mengurus instalasi teknis. Tim Mataram Web menangani domain, hosting, setup, hingga website siap menerima pelanggan.', 'mw-master'); ?></p>
				</article>

				<article class="mwt-feature">
					<span class="mwt-feature__icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5V6a2 2 0 0 1 2-2h13v14H6a2 2 0 0 0-2 2Z"></path><path d="M8 8h7"></path><path d="M8 12h5"></path></svg>
					</span>
					<h3><?php esc_html_e('Pelengkap portofolio klien', 'mw-master'); ?></h3>
					<p><?php esc_html_e('Selain hasil proyek yang sudah berjalan di halaman portofolio, galeri ini memberi lebih banyak inspirasi layout untuk berbagai industri.', 'mw-master'); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="mwt-steps">
		<div class="mw-container">
			<div class="mwt-steps__grid">
				<div class="mwt-steps__copy">
					<span class="mwt-kicker"><?php esc_html_e('Alur pembuatan', 'mw-master'); ?></span>
					<h2 class="mwt-section-title"><?php esc_html_e('Dari pilih contoh sampai website Anda online.', 'mw-master'); ?></h2>
					<p class="mwt-section-desc"><?php esc_html_e('Cukup pilih tampilan yang paling mendekati gambaran Anda. Tim kami bantu menyusun fitur, konten, dan jadwal pengerjaan yang jelas.', 'mw-master'); ?></p>
					<a class="mwt-btn mwt-btn--ghost" href="<?php echo esc_url($consult_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wa_label); ?></a>
				</div>

				<ol class="mwt-steps__list">
					<li>
						<span class="mwt-steps__num" aria-hidden="true">01</span>
						<div>
							<h3><?php esc_html_e('Coba demo & pilih referensi', 'mw-master'); ?></h3>
							<p><?php esc_html_e('Buka beberapa live demo di galeri ini, lalu catat contoh desain yang tata letak dan fiturnya paling sesuai dengan bisnis Anda.', 'mw-master'); ?></p>
						</div>
					</li>
					<li>
						<span class="mwt-steps__num" aria-hidden="true">02</span>
						<div>
							<h3><?php esc_html_e('Konsultasi kebutuhan & fitur', 'mw-master'); ?></h3>
							<p><?php esc_html_e('Hubungi kami via WhatsApp dan sebutkan contoh pilihan Anda. Kami bantu rekomendasi paket layanan dan penyesuaian fitur yang diperlukan.', 'mw-master'); ?></p>
						</div>
					</li>
					<li>
						<span class="mwt-steps__num" aria-hidden="true">03</span>
						<div>
							<h3><?php esc_html_e('Kami bangun terima beres', 'mw-master'); ?></h3>
							<p><?php esc_html_e('Tim Mataram Web menyiapkan domain, hosting, pengisian konten, dan penyesuaian tampilan hingga website bisnis Anda siap tayang.', 'mw-master'); ?></p>
						</div>
					</li>
				</ol>
			</div>
		</div>
	</section>

	<?php if (!empty($niche_services)) : ?>
		<section class="mwt-included">
			<div class="mw-container">
				<header class="mwt-section-head mwt-section-head--center">
					<span class="mwt-kicker"><?php esc_html_e('Layanan per Bidang Usaha', 'mw-master'); ?></span>
					<h2 class="mwt-section-title"><?php esc_html_e('Jelajahi paket jasa pembuatan website sesuai industri Anda', 'mw-master'); ?></h2>
					<p class="mwt-section-desc"><?php esc_html_e('Butuh rincian fitur, harga, dan ruang lingkup pengerjaan? Lihat halaman layanan spesifik berikut sesuai jenis website yang ingin Anda bangun.', 'mw-master'); ?></p>
				</header>

				<nav aria-label="<?php esc_attr_e('Layanan pembuatan website per industri', 'mw-master'); ?>" style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:20px;">
					<a class="mwt-btn mwt-btn--ghost" href="<?php echo esc_url(home_url('/')); ?>">
						<?php esc_html_e('Jasa Pembuatan Website', 'mw-master'); ?>
					</a>
					<?php foreach ($niche_services as $svc) : ?>
						<a class="mwt-btn mwt-btn--ghost" href="<?php echo esc_url((string) get_permalink($svc)); ?>">
							<?php echo esc_html(get_the_title($svc)); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			</div>
		</section>
	<?php endif; ?>

	<section class="mwt-included">
		<div class="mw-container">
			<header class="mwt-section-head mwt-section-head--center">
				<span class="mwt-kicker"><?php esc_html_e('Pertanyaan Umum', 'mw-master'); ?></span>
				<h2 class="mwt-section-title"><?php esc_html_e('FAQ seputar template & contoh desain website', 'mw-master'); ?></h2>
				<p class="mwt-section-desc"><?php esc_html_e('Jawaban singkat mengenai penyesuaian desain, estimasi pengerjaan, dan alur pemesanan website di Mataram Web.', 'mw-master'); ?></p>
			</header>

			<div class="mwt-faq" style="max-width:860px;margin:24px auto 0;padding-top:0;border-top:0;">
				<div class="mwt-faq__list">
					<?php foreach ($mwt_faqs as $faq_index => $faq) : ?>
						<details class="mwt-faq__item"<?php echo 0 === $faq_index ? ' open' : ''; ?>>
							<summary>
								<span><?php echo esc_html($faq['q']); ?></span>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
							</summary>
							<p><?php echo esc_html($faq['a']); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="mwt-cta">
		<div class="mw-container">
			<div class="mwt-cta__box">
				<div class="mwt-cta__copy">
					<span class="mwt-kicker mwt-kicker--light"><?php esc_html_e('Siap punya website sendiri?', 'mw-master'); ?></span>
					<h2><?php esc_html_e('Ingin tampilan seperti salah satu demo, atau desain custom penuh?', 'mw-master'); ?></h2>
					<p><?php esc_html_e('Ceritakan kebutuhan bisnis Anda. Tim Mataram Web siap membantu dari pemilihan konsep desain hingga website Anda online.', 'mw-master'); ?></p>
				</div>
				<div class="mwt-cta__actions">
					<a class="mwt-btn mwt-btn--light mwt-btn--lg" href="<?php echo esc_url($consult_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($wa_label); ?></a>
					<a class="mwt-btn mwt-btn--outline-light mwt-btn--lg" href="<?php echo esc_url($custom_url); ?>"><?php esc_html_e('Lihat Layanan Website', 'mw-master'); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
