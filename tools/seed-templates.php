<?php


/**
 * Seed the Template catalogue with the MW Themes products.
 *
 * Usage:
 *   php wp-content/plugins/mw-master/tools/seed-templates.php
 *   php wp-content/plugins/mw-master/tools/seed-templates.php --force
 *   php wp-content/plugins/mw-master/tools/seed-templates.php --no-images
 *
 * @package MW_Master
 */

$_SERVER['HTTP_HOST']   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_SERVER['REQUEST_URI'] = $_SERVER['REQUEST_URI'] ?? '/mwengine/';

require_once dirname(__DIR__, 4) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

if (!post_type_exists('template')) {
	fwrite(STDERR, "Post type 'template' belum terdaftar. Aktifkan plugin MW Master terlebih dahulu.\n");
	exit(1);
}

$force     = in_array('--force', $argv, true);
$no_images = in_array('--no-images', $argv, true);

$terms = array(
	'travel-transport'   => array(
		'name'        => 'Travel & Transport',
		'description' => 'Untuk agen tour, travel, open trip, liveaboard, dan rental kendaraan di Indonesia.',
	),
	'sekolah-pendidikan' => array(
		'name'        => 'Sekolah & Pendidikan',
		'description' => 'Untuk sekolah, madrasah, pesantren, lembaga kursus, dan kampus.',
	),
	'otomotif-dealer'    => array(
		'name'        => 'Otomotif & Dealer',
		'description' => 'Untuk dealer mobil dan motor, showroom, bengkel, serta layanan kredit kendaraan.',
	),
	'website-berita'     => array(
		'name'        => 'Website Berita',
		'description' => 'Untuk portal berita, media online, majalah digital, dan komunitas.',
	),
	'property'           => array(
		'name'        => 'Property',
		'description' => 'Untuk agen properti, developer, dan pemasaran listing rumah.',
	),
	'umkm-kuliner'       => array(
		'name'        => 'UMKM & Kuliner',
		'description' => 'Untuk kafe, restoran, katering, toko online, dan usaha mikro lainnya.',
	),
	'klinik-kesehatan'   => array(
		'name'        => 'Klinik & Kesehatan',
		'description' => 'Untuk klinik, apotek, dokter praktik, dan layanan kesehatan.',
	),
	'jasa-perusahaan'    => array(
		'name'        => 'Jasa & Perusahaan',
		'description' => 'Untuk company profile, konsultan, agensi, dan penyedia jasa profesional.',
	),
	'sistem-aplikasi'    => array(
		'name'        => 'Sistem Aplikasi',
		'description' => 'Aplikasi siap pakai untuk operasional sekolah, instansi, dan bisnis.',
	),
);

$products = array(
	array(
		'title'        => 'MW Travel — Template Agen Tour & Rental',
		'slug'         => 'mw-travel',
		'category'     => 'travel-transport',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/5ed9f093990fe4ad_800.webp',
		'alt'          => 'Pratinjau template WordPress MW Travel untuk agen tour dan rental',
		'tagline'      => 'Website travel yang siap menerima pesanan, bukan sekadar brosur online.',
		'excerpt'      => 'Template WordPress untuk agen perjalanan, tour, dan sewa mobil. Struktur halaman jelas, katalog paket mudah dipindai, dan CTA pemesanan langsung ke WhatsApp.',
		'price'        => 500000,
		'price_label'  => 'Mulai Rp500.000',
		'badge'        => 'populer',
		'featured'     => 1,
		'demo'         => 'https://mwthemes.co.id/demo/mwtravel',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mwtravel',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 1,
		'features'     => array(
			'Katalog paket tour',
			'Halaman detail paket',
			'Galeri destinasi',
			'Tombol pemesanan WhatsApp',
			'Halaman armada & transport',
			'Struktur konten SEO-friendly',
		),
		'content'      => array(
			'MW Travel dirancang untuk agen perjalanan yang ingin terlihat profesional sejak kunjungan pertama. Halaman beranda menonjolkan paket unggulan, galeri destinasi, dan alasan memilih agen Anda.',
			'Pengunjung dapat melihat detail paket, armada, dan menghubungi tim melalui tombol pemesanan. Semua halaman responsif dan disusun agar mudah dipindai di HP maupun desktop.',
			'Template ini paling pas untuk travel agent, tour operator, penyedia open trip, dan rental kendaraan yang ingin fokus pada pemesanan, bukan sekadar tampilan.',
		),
	),
	array(
		'title'        => 'MW Sekolah — Template Website Sekolah',
		'slug'         => 'mw-sekolah',
		'category'     => 'sekolah-pendidikan',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/52f833ff5087d29b_800.webp',
		'alt'          => 'Pratinjau template website sekolah MW Sekolah',
		'tagline'      => 'Website sekolah yang informatif, rapi, dan siap menerima pendaftaran.',
		'excerpt'      => 'Template resmi untuk SD, SMP, SMA, dan madrasah: profil sekolah, program, berita, galeri, serta halaman PPDB/SPMB yang jelas.',
		'price'        => 400000,
		'price_label'  => 'Mulai Rp400.000',
		'badge'        => 'populer',
		'featured'     => 1,
		'demo'         => 'https://mwthemes.co.id/demo/website-sekolah',
		'buy'          => 'https://mwthemes.co.id/wp-theme/website-sekolah',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 2,
		'features'     => array(
			'Profil & sambutan kepala sekolah',
			'Halaman program dan ekstrakurikuler',
			'Informasi PPDB/SPMB',
			'Berita & pengumuman',
			'Galeri kegiatan',
			'Struktur responsif untuk orang tua',
		),
		'content'      => array(
			'MW Sekolah membantu sekolah tampil sebagai institusi yang terpercaya. Informasi penting seperti profil, program, berita, dan agenda disusun agar mudah ditemukan orang tua dan calon siswa.',
			'Halaman pendaftaran menjadi titik fokus: alur PPDB/SPMB dijelaskan bertahap, dengan tautan dan kontak yang jelas sehingga calon pendaftar tidak perlu menebak langkah berikutnya.',
			'Cocok untuk SD, SMP, SMA, madrasah, pesantren, dan lembaga kursus yang ingin website resmi tanpa proses pengembangan yang berlarut-larut.',
		),
	),
	array(
		'title'        => 'MW Komodo — Template Tour Labuan Bajo',
		'slug'         => 'mw-komodo',
		'category'     => 'travel-transport',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/77b3f572035f90d0_800.webp',
		'alt'          => 'Pratinjau template WordPress MW Komodo untuk tour Labuan Bajo',
		'tagline'      => 'Tampilkan open trip, liveaboard, dan speedboat dengan percaya diri.',
		'excerpt'      => 'Template khusus operator tour Labuan Bajo: open trip, liveaboard, dan sewa speedboat dengan galeri destinasi yang kuat.',
		'price'        => 800000,
		'price_label'  => 'Mulai Rp800.000',
		'badge'        => 'baru',
		'featured'     => 0,
		'demo'         => 'https://mwthemes.co.id/demo/mw-komodo',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mw-komodo',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 3,
		'features'     => array(
			'Katalog open trip & liveaboard',
			'Galeri destinasi Labuan Bajo',
			'Halaman detail paket',
			'CTA pemesanan cepat',
			'Profil operator & kapal',
			'Tampilan responsif di HP',
		),
		'content'      => array(
			'MW Komodo dibuat untuk operator yang menjual pengalaman, bukan sekadar daftar harga. Foto destinasi, detail kapal, dan itinerary ditata agar calon tamu bisa membayangkan perjalanannya.',
			'Struktur halaman mengarahkan pengunjung dari inspirasi menuju pemesanan: lihat paket, pahami fasilitas, lalu hubungi tim melalui tombol yang selalu mudah dijangkau.',
		),
	),
	array(
		'title'        => 'MM OTO — Template Dealer & Showroom Mobil',
		'slug'         => 'mm-oto',
		'category'     => 'otomotif-dealer',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/8ab6a633cb7660d3_800.webp',
		'alt'          => 'Pratinjau template WordPress MM OTO untuk dealer mobil',
		'tagline'      => 'Katalog unit, promo bulanan, dan simulasi kredit dalam satu alur.',
		'excerpt'      => 'Template untuk dealer mobil: katalog unit, promo, halaman detail, dan tombol minta hitungan kredit langsung ke WhatsApp.',
		'price'        => 500000,
		'price_label'  => 'Mulai Rp500.000',
		'badge'        => 'baru',
		'featured'     => 0,
		'demo'         => 'https://mwthemes.co.id/demo/mwoto',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mwoto',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 4,
		'features'     => array(
			'Katalog unit mobil',
			'Halaman detail unit',
			'Promo bulanan',
			'Simulasi kredit via WhatsApp',
			'Halaman dealer & kontak',
			'Desain responsif',
		),
		'content'      => array(
			'MM OTO mengubah katalog unit menjadi pengalaman belanja yang jelas. Pengunjung dapat membandingkan model, melihat promo berjalan, dan meminta hitungan kredit tanpa berpindah aplikasi.',
			'Alur konversi dibuat pendek: temukan unit, pahami penawaran, lalu hubungi sales melalui tombol yang tercatat sebagai prospek.',
		),
	),
	array(
		'title'        => 'MW News — Template Portal Berita',
		'slug'         => 'mw-news',
		'category'     => 'website-berita',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/fc8aa51c7177f957_800.webp',
		'alt'          => 'Pratinjau template WordPress MW News untuk portal berita',
		'tagline'      => 'Portal berita multi-kanal dengan hierarki konten yang jelas.',
		'excerpt'      => 'Template portal berita untuk media online: headline, kategori, berita terkait, halaman penulis, dan ruang iklan yang siap dikembangkan.',
		'price'        => 400000,
		'price_label'  => 'Mulai Rp400.000',
		'badge'        => 'populer',
		'featured'     => 0,
		'demo'         => 'https://mwthemes.co.id/demo/mw-news',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mw-news',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 5,
		'features'     => array(
			'Beranda multi-kanal',
			'Kategori berita',
			'Headline & berita terkait',
			'Halaman penulis',
			'Ruang iklan',
			'Struktur SEO berita',
		),
		'content'      => array(
			'MW News menempatkan berita terpenting di depan tanpa mengorbankan keterbacaan. Kategori, headline, dan berita terkait membantu pembaca menemukan konteks berikutnya.',
			'Template ini cocok untuk media online lokal, majalah digital, dan komunitas yang ingin tampil seperti portal berita profesional sejak hari pertama.',
		),
	),
	array(
		'title'        => 'MW Property — Template Agen Properti',
		'slug'         => 'mw-property',
		'category'     => 'property',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/f878e52777589c1c_800.webp',
		'alt'          => 'Pratinjau template WordPress MW Property untuk agen properti',
		'tagline'      => 'Listing properti yang mudah dipindai dan cepat ditindaklanjuti.',
		'excerpt'      => 'Template untuk agen properti dan developer: katalog listing, detail unit, profil agen, dan jalur kontak yang jelas.',
		'price'        => 500000,
		'price_label'  => 'Mulai Rp500.000',
		'badge'        => '',
		'featured'     => 0,
		'demo'         => 'https://mwthemes.co.id/demo/mw-property',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mw-property',
		'tech'         => 'WordPress, Elementor',
		'menu_order'   => 6,
		'features'     => array(
			'Katalog listing properti',
			'Pencarian & filter listing',
			'Halaman detail unit',
			'Profil agen',
			'Kontak minat via WhatsApp',
		),
		'content'      => array(
			'MW Property membantu agen menampilkan listing secara terstruktur: foto, lokasi, harga, dan informasi unit tersusun dalam halaman yang mudah dibaca.',
			'Fokusnya adalah tindak lanjut. Setiap listing mengarahkan calon pembeli ke agen melalui jalur kontak yang singkat dan terukur.',
		),
	),
	array(
		'title'        => 'MW Engine Starter — Template Travel & Transport (Gratis)',
		'slug'         => 'mw-engine-starter',
		'category'     => 'jasa-perusahaan',
		'image'        => 'https://mwthemes.co.id/assets/img/products/placeholder-4x3.webp',
		'alt'          => 'Pratinjau template gratis MW Engine Starter',
		'tagline'      => 'Titik awal cepat untuk website travel dan sewa kendaraan.',
		'excerpt'      => 'Template gratis berbasis MW Engine: beranda tour & transport, katalog paket, armada, dan import demo sekali klik.',
		'price'        => 0,
		'price_label'  => 'Gratis',
		'badge'        => '',
		'featured'     => 0,
		'demo'         => 'https://mwthemes.co.id/demo/mw-engine-starter',
		'buy'          => 'https://mwthemes.co.id/wp-theme/mw-engine-starter',
		'tech'         => 'WordPress, MW Engine',
		'menu_order'   => 7,
		'features'     => array(
			'Dua beranda: tour & transport',
			'Paket tour & armada',
			'Import demo sekali klik',
			'Ringan tanpa page builder berat',
			'Gratis untuk dicoba',
		),
		'content'      => array(
			'MW Engine Starter adalah cara tercepat mengenal ekosistem MW Engine. Pasang tema, impor demo, lalu ganti konten dengan informasi bisnis Anda.',
			'Cocok untuk yang ingin membangun fondasi website travel sebelum beralih ke template yang lebih lengkap.',
		),
	),
	array(
		'title'        => 'Aplikasi SPMB — Sistem Penerimaan Murid Baru',
		'slug'         => 'aplikasi-spmb',
		'category'     => 'sistem-aplikasi',
		'image'        => 'https://mwthemes.co.id/uploads/2026/11/2863c3d0f742619b_800.webp',
		'alt'          => 'Pratinjau Aplikasi SPMB untuk penerimaan murid baru',
		'tagline'      => 'Pendaftaran siswa baru yang rapi dari HP, tanpa antre berkas.',
		'excerpt'      => 'Sistem penerimaan murid baru untuk sekolah: form pendaftaran online, unggah berkas, verifikasi, dan pengumuman hasil seleksi.',
		'price'        => 1000000,
		'price_label'  => 'Mulai Rp1.000.000',
		'badge'        => 'sistem',
		'featured'     => 1,
		'demo'         => 'https://mwthemes.co.id/demo/aplikasi-spmb',
		'buy'          => 'https://mwthemes.co.id/sistem/aplikasi-spmb',
		'tech'         => 'WordPress',
		'menu_order'   => 8,
		'features'     => array(
			'Form pendaftaran online',
			'Unggah & verifikasi berkas',
			'Pengumuman hasil seleksi',
			'Dashboard panitia',
			'Responsif di ponsel',
		),
		'content'      => array(
			'Aplikasi SPMB memindahkan proses pendaftaran ke satu alur digital: calon siswa mengisi data, mengunggah berkas, dan memantau status tanpa datang berulang kali.',
			'Panitia mendapatkan tampilan terpusat untuk memverifikasi data dan mengumumkan hasil. Cocok untuk sekolah yang ingin mengurangi antrean dan salah input.',
		),
	),
);

/**
 * Sideload a featured image.
 *
 * @param int    $post_id Post ID.
 * @param string $url     Image URL.
 * @param string $alt     Alt text.
 * @return int Attachment ID or 0.
 */
function mwt_seed_image(int $post_id, string $url, string $alt): int {
	$existing = (int) get_post_thumbnail_id($post_id);

	if ($existing > 0) {
		return $existing;
	}

	$attachment_id = media_sideload_image($url, $post_id, $alt, 'id');

	if (is_wp_error($attachment_id)) {
		fwrite(STDERR, '  ! gambar gagal: ' . $attachment_id->get_error_message() . "\n");
		return 0;
	}

	$attachment_id = (int) $attachment_id;
	update_post_meta($attachment_id, '_wp_attachment_image_alt', sanitize_text_field($alt));
	set_post_thumbnail($post_id, $attachment_id);

	return $attachment_id;
}

/**
 * Render body copy as paragraphs.
 *
 * @param string[] $paragraphs Paragraphs.
 * @return string
 */
function mwt_seed_content(array $paragraphs): string {
	$html = '';

	foreach ($paragraphs as $paragraph) {
		$html .= '<p>' . esc_html($paragraph) . '</p>' . "\n";
	}

	return $html;
}

$term_ids = array();

foreach ($terms as $slug => $term) {
	$existing = term_exists($slug, 'template_category');

	if ($existing) {
		$term_id = (int) (is_array($existing) ? $existing['term_id'] : $existing);
		wp_update_term(
			$term_id,
			'template_category',
			array(
				'name'        => $term['name'],
				'description' => $term['description'],
			)
		);
	} else {
		$created = wp_insert_term(
			$term['name'],
			'template_category',
			array(
				'slug'        => $slug,
				'description' => $term['description'],
			)
		);

		if (is_wp_error($created)) {
			fwrite(STDERR, '  ! kategori gagal: ' . $created->get_error_message() . "\n");
			continue;
		}

		$term_id = (int) $created['term_id'];
	}

	$term_ids[$slug] = $term_id;
	echo "Kategori: {$term['name']} (#{$term_id})\n";
}

foreach ($products as $product) {
	$existing = get_page_by_path($product['slug'], OBJECT, 'template');

	if ($existing instanceof WP_Post && !$force) {
		echo "Lewati: {$product['title']} (#{$existing->ID}) — sudah ada\n";
		continue;
	}

	$postarr = array(
		'post_type'    => 'template',
		'post_status'  => 'publish',
		'post_title'   => $product['title'],
		'post_name'    => $product['slug'],
		'post_excerpt' => $product['excerpt'],
		'post_content' => mwt_seed_content($product['content']),
		'menu_order'   => (int) $product['menu_order'],
	);

	if ($existing instanceof WP_Post) {
		$postarr['ID'] = $existing->ID;
		$post_id       = (int) wp_update_post($postarr);
		echo "Perbarui: {$product['title']} (#{$post_id})\n";
	} else {
		$post_id = (int) wp_insert_post($postarr, true);

		if (is_wp_error($post_id) || 0 === $post_id) {
			$message = is_wp_error($post_id) ? $post_id->get_error_message() : 'ID 0';
			fwrite(STDERR, "  ! gagal membuat {$product['title']}: {$message}\n");
			continue;
		}

		echo "Buat: {$product['title']} (#{$post_id})\n";
	}

	if (isset($term_ids[$product['category']])) {
		wp_set_object_terms($post_id, array($term_ids[$product['category']]), 'template_category', false);
	}

	$meta = array(
		'mwt_tagline'     => $product['tagline'],
		'mwt_demo_url'    => $product['demo'],
		'mwt_buy_url'     => $product['buy'],
		'mwt_price'       => (string) $product['price'],
		'mwt_price_label' => $product['price_label'],
		'mwt_badge'       => $product['badge'],
		'mwt_featured'    => $product['featured'] ? '1' : '',
		'mwt_tech'        => $product['tech'],
		'mwt_features'    => implode("\n", $product['features']),
	);

	foreach ($meta as $key => $value) {
		if ('' === (string) $value) {
			delete_post_meta($post_id, $key);
		} else {
			update_post_meta($post_id, $key, $value);
		}
	}

	if (!$no_images && '' !== $product['image']) {
		mwt_seed_image($post_id, $product['image'], $product['alt']);
	}
}

echo "\nSelesai. Total template terbit: " . (int) wp_count_posts('template')->publish . "\n";
echo "Buka arsip: " . get_post_type_archive_link('template') . "\n";
