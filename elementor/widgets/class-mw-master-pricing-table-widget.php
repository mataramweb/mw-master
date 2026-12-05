<?php
/**
 * Elementor Free Widget: MW Pricing Comparison Table (Unslop).
 * 4-column feature comparison table with grouped sections, smart check/dash tokens,
 * highlighted column, and footer CTAs.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

/**
 * Class MW_Master_Pricing_Table_Widget
 */
class MW_Master_Pricing_Table_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_pricing_table';
	}

	public function get_title() {
		return __( 'MW Pricing Comparison Table (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'pricing', 'table', 'tabel', 'harga', 'perbandingan', 'paket', 'unslop', 'mw master' );
	}

	public function get_style_depends() {
		return array( 'mw-master-unslop-widgets' );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => __( 'Judul & Kolom Paket', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Judul Atas Tabel (Opsional)', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => __( 'Perbandingan lengkap paket website', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag Heading Judul', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'feature_col_label',
			array(
				'label'   => __( 'Label Kolom Fitur', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Fitur & Spesifikasi Layanan', 'mw-master' ),
			)
		);

		$this->add_control(
			'highlight_col',
			array(
				'label'   => __( 'Kolom Sorotan (Paling Populer)', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'0' => __( 'Tidak ada', 'mw-master' ),
					'1' => __( 'Paket 1', 'mw-master' ),
					'2' => __( 'Paket 2', 'mw-master' ),
					'3' => __( 'Paket 3', 'mw-master' ),
					'4' => __( 'Paket 4', 'mw-master' ),
				),
			)
		);

		$this->add_control(
			'highlight_badge',
			array(
				'label'   => __( 'Teks Badge Sorotan', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Paling Populer', 'mw-master' ),
			)
		);

		$plans_defaults = array(
			1 => array(
				'name'  => 'Landing Page',
				'price' => 'Rp 950.000',
				'cta'   => 'Pilih 950rb',
				'url'   => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20memilih%20paket%20Landing%20Page%20(Rp%20950.000).',
			),
			2 => array(
				'name'  => 'Company Profile',
				'price' => 'Rp 1.500.000',
				'cta'   => 'Pilih 1,5 Jt',
				'url'   => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20memilih%20paket%20Company%20Profile%20(Rp%201.500.000).',
			),
			3 => array(
				'name'  => 'Multi Page / Bisnis',
				'price' => 'Rp 2.500.000',
				'cta'   => 'Pilih 2,5 Jt →',
				'url'   => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20memilih%20paket%20Multi%20Page%20%2F%20Bisnis%20(Rp%202.500.000).',
			),
			4 => array(
				'name'  => 'Custom / Enterprise',
				'price' => 'Mulai Rp 3.500.000',
				'cta'   => 'Konsultasi',
				'url'   => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20konsultasi%20paket%20Custom%20%2F%20Enterprise.',
			),
		);

		foreach ( $plans_defaults as $i => $def ) {
			$this->add_control(
				'plan_' . $i . '_heading',
				array(
					'label'     => sprintf( __( 'Paket %d', 'mw-master' ), $i ),
					'type'      => Controls_Manager::HEADING,
					'separator' => 'before',
				)
			);
			$this->add_control(
				'plan_' . $i . '_name',
				array(
					'label'   => __( 'Nama Paket', 'mw-master' ),
					'type'    => Controls_Manager::TEXT,
					'default' => $def['name'],
				)
			);
			$this->add_control(
				'plan_' . $i . '_price',
				array(
					'label'   => __( 'Harga', 'mw-master' ),
					'type'    => Controls_Manager::TEXT,
					'default' => $def['price'],
				)
			);
			$this->add_control(
				'plan_' . $i . '_cta',
				array(
					'label'   => __( 'Teks Tombol CTA', 'mw-master' ),
					'type'    => Controls_Manager::TEXT,
					'default' => $def['cta'],
				)
			);
			$this->add_control(
				'plan_' . $i . '_url',
				array(
					'label'   => __( 'Link Tombol CTA', 'mw-master' ),
					'type'    => Controls_Manager::URL,
					'default' => array(
						'url'         => $def['url'],
						'is_external' => true,
					),
				)
			);
		}

		$this->end_controls_section();

		$this->start_controls_section(
			'section_rows',
			array(
				'label' => __( 'Baris Fitur & Grup', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'row_type',
			array(
				'label'   => __( 'Jenis Baris', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'feature',
				'options' => array(
					'group'   => __( 'Judul Grup', 'mw-master' ),
					'feature' => __( 'Baris Fitur', 'mw-master' ),
				),
			)
		);
		$repeater->add_control(
			'title',
			array(
				'label'   => __( 'Judul Fitur / Grup', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Nama Fitur', 'mw-master' ),
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'     => __( 'Keterangan Singkat', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => array( 'row_type' => 'feature' ),
			)
		);
		$repeater->add_control(
			'col_1',
			array(
				'label'       => __( 'Nilai Paket 1 (tulis ✓ atau — atau teks)', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '✓',
				'condition'   => array( 'row_type' => 'feature' ),
			)
		);
		$repeater->add_control(
			'col_2',
			array(
				'label'     => __( 'Nilai Paket 2', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '✓',
				'condition' => array( 'row_type' => 'feature' ),
			)
		);
		$repeater->add_control(
			'col_3',
			array(
				'label'     => __( 'Nilai Paket 3', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '✓',
				'condition' => array( 'row_type' => 'feature' ),
			)
		);
		$repeater->add_control(
			'col_4',
			array(
				'label'     => __( 'Nilai Paket 4', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '✓',
				'condition' => array( 'row_type' => 'feature' ),
			)
		);

		$this->add_control(
			'rows',
			array(
				'label'       => __( 'Daftar Grup & Fitur', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ row_type === "group" ? "▸ " : "" }}}{{{ title }}}',
				'default'     => $this->default_rows(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_footer',
			array(
				'label' => __( 'Baris Footer CTA', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_footer',
			array(
				'label'        => __( 'Tampilkan Baris Tombol Bawah', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'footer_title',
			array(
				'label'     => __( 'Judul Kiri Footer', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Siap Mulai?', 'mw-master' ),
				'condition' => array( 'show_footer' => 'yes' ),
			)
		);

		$this->add_control(
			'footer_desc',
			array(
				'label'     => __( 'Deskripsi Kiri Footer', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Klik untuk konsultasi & amankan slot pengerjaan', 'mw-master' ),
				'condition' => array( 'show_footer' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default comparison rows pre-populated with Mataram Web pricing specs.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function default_rows(): array {
		return array(
			array( 'row_type' => 'group', 'title' => '1. Harga, Perpanjangan & Estimasi Pengerjaan' ),
			array(
				'row_type' => 'feature',
				'title'    => 'Harga Pembuatan Awal',
				'desc'     => 'Sudah terima beres siap online',
				'col_1'    => 'Rp 950.000',
				'col_2'    => 'Rp 1.500.000',
				'col_3'    => 'Rp 2.500.000',
				'col_4'    => 'Mulai Rp 3.500.000',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Estimasi Perpanjangan / Tahun',
				'desc'     => 'Domain + Hosting + SSL + Maintenance dasar',
				'col_1'    => 'Mulai Rp 500rb/thn',
				'col_2'    => 'Mulai Rp 700rb/thn',
				'col_3'    => 'Mulai Rp 950rb/thn',
				'col_4'    => 'Sesuai resource server',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Skema Pembayaran',
				'desc'     => 'Aman & bertahap sesuai progres',
				'col_1'    => 'DP 50% · Pelunasan saat live',
				'col_2'    => 'DP 50% · Pelunasan saat live',
				'col_3'    => 'DP 50% · Pelunasan saat live',
				'col_4'    => 'DP 50% / Termin Proyek',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Estimasi Lama Pengerjaan',
				'desc'     => 'Setelah materi & logo lengkap diterima',
				'col_1'    => '2 – 3 Hari Kerja',
				'col_2'    => '3 – 5 Hari Kerja',
				'col_3'    => '5 – 7 Hari Kerja',
				'col_4'    => '7 – 14+ Hari Kerja',
			),
			array( 'row_type' => 'group', 'title' => '2. Desain, Struktur Halaman & Konten' ),
			array(
				'row_type' => 'feature',
				'title'    => 'Jumlah Halaman Utama',
				'desc'     => 'Struktur menu & arsitektur konten',
				'col_1'    => '1 Halaman Penjualan',
				'col_2'    => 'Maks. 5 Halaman Inti',
				'col_3'    => 'Multi Halaman (Unik/Hal)',
				'col_4'    => 'Unlimited & Custom Page',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Desain Responsif Desktop & Mobile',
				'desc'     => 'Nyaman dibuka di HP, tablet, dan laptop',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓',
				'col_4'    => '✓',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Penyesuaian Warna & Identitas Brand',
				'desc'     => 'Logo, palet warna & tipografi bisnis Anda',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓',
				'col_4'    => '✓ (100% Eksklusif)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Halaman Profil, Layanan, Galeri & Kontak',
				'desc'     => 'Beranda, Tentang, Portofolio/Galeri, Kontak',
				'col_1'    => 'Ringkas 1 Halaman',
				'col_2'    => '✓',
				'col_3'    => '✓ (Multi Layanan)',
				'col_4'    => '✓ (Bebas Kustom)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Optimasi Copywriting Penjualan',
				'desc'     => 'Headline, CTA & struktur konversi',
				'col_1'    => '✓ (Fokus Iklan)',
				'col_2'    => '✓',
				'col_3'    => '✓',
				'col_4'    => '✓',
			),
			array( 'row_type' => 'group', 'title' => '3. Domain, Hosting, Email & Keamanan' ),
			array(
				'row_type' => 'feature',
				'title'    => 'Gratis Domain Tahun Pertama',
				'desc'     => 'Resmi atas nama bisnis/usaha Anda',
				'col_1'    => '.com / .my.id',
				'col_2'    => '.com / .id / .co.id*',
				'col_3'    => '.com / .id / .co.id*',
				'col_4'    => '.com / .id / .sch.id*',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Kapasitas Cloud Hosting SSD Cepat',
				'desc'     => 'Ringan diakses & siap trafik iklan',
				'col_1'    => 'Standar (500 MB – 1 GB)',
				'col_2'    => 'Bisnis (1 – 2 GB)',
				'col_3'    => 'Pro (2 – 5 GB)',
				'col_4'    => 'High Performance (5 GB+)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Sertifikat Keamanan SSL (HTTPS)',
				'desc'     => 'Gembok aman & dipercaya Google Chrome',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓',
				'col_4'    => '✓',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Email Bisnis Domain Sendiri',
				'desc'     => 'Contoh: info@namabisnis.com',
				'col_1'    => '1 Akun Email',
				'col_2'    => 'Hingga 3 Akun',
				'col_3'    => 'Hingga 5 Akun',
				'col_4'    => 'Unlimited Akun',
			),
			array( 'row_type' => 'group', 'title' => '4. Fitur Bisnis, E-Commerce, SEO & Tracking' ),
			array(
				'row_type' => 'feature',
				'title'    => 'Integrasi Tombol WhatsApp & Form Prospek',
				'desc'     => 'Pesan otomatis masuk ke WA CS Anda',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓ (Multi Agen)',
				'col_4'    => '✓ (Custom Flow)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Dukungan Toko Online / WooCommerce',
				'desc'     => 'Keranjang, katalog produk & ongkir kecamatan',
				'col_1'    => '—',
				'col_2'    => 'Katalog Sederhana',
				'col_3'    => '✓ (WooCommerce)',
				'col_4'    => '✓ (Full + Midtrans)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Custom Post Type & Modul Plugin Khusus',
				'desc'     => 'Booking, properti, paket tour, sistem khusus',
				'col_1'    => '—',
				'col_2'    => '—',
				'col_3'    => 'Modul Standar',
				'col_4'    => '✓ (Custom Penuh)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Integrasi Meta/FB Pixel, GSC & Analytics',
				'desc'     => 'Siap ukur performa iklan & pencarian Google',
				'col_1'    => 'Opsional / Pasang Pixel',
				'col_2'    => 'SEO On-Page Dasar',
				'col_3'    => '✓ (Lengkap)',
				'col_4'    => '✓ (Lengkap + Audit)',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Optimasi Kecepatan WebP & Schema SEO',
				'desc'     => 'Gambar ringan WebP + structured data',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓',
				'col_4'    => '✓ (Core Web Vitals)',
			),
			array( 'row_type' => 'group', 'title' => '5. Revisi, Pelatihan & Garansi Support' ),
			array(
				'row_type' => 'feature',
				'title'    => 'Revisi Desain Sebelum Online',
				'desc'     => 'Pastikan tampilan 100% sesuai selera Anda',
				'col_1'    => '2x Revisi Minor',
				'col_2'    => '3x Revisi',
				'col_3'    => 'Revisi Fleksibel',
				'col_4'    => 'Revisi Prioritas',
			),
			array(
				'row_type' => 'feature',
				'title'    => 'Panduan Pengelolaan & Support Selamanya',
				'desc'     => 'Pendampingan teknis tanpa batas waktu',
				'col_1'    => '✓',
				'col_2'    => '✓',
				'col_3'    => '✓ (Full Support)',
				'col_4'    => '✓ (Prioritas VIP)',
			),
		);
	}

	/**
	 * Render a single cell value with smart ✓ check and — dash formatting.
	 *
	 * @param string $raw Raw cell value.
	 * @return string Escaped HTML.
	 */
	private function format_cell( string $raw ): string {
		$val = trim( $raw );
		if ( '' === $val || '—' === $val || '-' === $val ) {
			return '<span class="mw-pt__dash" aria-label="' . esc_attr__( 'Tidak termasuk', 'mw-master' ) . '">—</span>';
		}

		$check_icon = '<span class="mw-pt__check" aria-hidden="true"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>';

		if ( '✓' === $val || 0 === strcasecmp( $val, 'yes' ) ) {
			return '<span class="mw-pt__val">' . $check_icon . '<span class="screen-reader-text">' . esc_html__( 'Termasuk', 'mw-master' ) . '</span></span>';
		}

		if ( 0 === strpos( $val, '✓' ) ) {
			$rest = trim( mb_substr( $val, 1 ) );
			return '<span class="mw-pt__val">' . $check_icon . '<span class="mw-pt__note">' . esc_html( $rest ) . '</span></span>';
		}

		return '<span class="mw-pt__text mw-us-num">' . esc_html( $val ) . '</span>';
	}

	protected function render() {
		$s             = $this->get_settings_for_display();
		$title_tag     = strtolower( sanitize_key( (string) ( $s['title_tag'] ?? 'h2' ) ) );
		if ( ! in_array( $title_tag, array( 'h2', 'h3', 'div' ), true ) ) {
			$title_tag = 'h2';
		}
		$highlight_col = (int) ( $s['highlight_col'] ?? 3 );
		$badge         = sanitize_text_field( (string) ( $s['highlight_badge'] ?? 'Paling Populer' ) );
		$rows          = ! empty( $s['rows'] ) && is_array( $s['rows'] ) ? $s['rows'] : array();
		$show_footer   = isset( $s['show_footer'] ) && 'yes' === $s['show_footer'];
		?>
		<div class="mw-us-w mw-pt">
			<?php if ( ! empty( $s['heading'] ) ) : ?>
				<<?php echo tag_escape( $title_tag ); ?> class="mw-us-h2 mw-pt__heading"><?php echo esc_html( (string) $s['heading'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
			<?php endif; ?>

			<div class="mw-pt__scroll" role="region" aria-label="<?php esc_attr_e( 'Tabel perbandingan paket layanan', 'mw-master' ); ?>" tabindex="0">
				<table class="mw-pt__table">
					<thead>
						<tr>
							<th scope="col" class="mw-pt__th mw-pt__th--feature">
								<?php echo esc_html( (string) ( $s['feature_col_label'] ?? 'Fitur & Spesifikasi Layanan' ) ); ?>
							</th>
							<?php for ( $i = 1; $i <= 4; $i++ ) :
								$is_hi = ( $highlight_col === $i );
								$name  = (string) ( $s[ 'plan_' . $i . '_name' ] ?? '' );
								$price = (string) ( $s[ 'plan_' . $i . '_price' ] ?? '' );
								?>
								<th scope="col" class="mw-pt__th<?php echo $is_hi ? ' is-featured' : ''; ?>">
									<?php if ( $is_hi && '' !== $badge ) : ?>
										<span class="mw-pt__badge"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
									<span class="mw-pt__plan-name"><?php echo esc_html( $name ); ?></span>
									<span class="mw-pt__plan-price mw-us-num"><?php echo esc_html( $price ); ?></span>
								</th>
							<?php endfor; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) :
							$type = (string) ( $row['row_type'] ?? 'feature' );
							if ( 'group' === $type ) :
								?>
								<tr class="mw-pt__group-row">
									<th scope="colgroup" colspan="5"><?php echo esc_html( (string) ( $row['title'] ?? '' ) ); ?></th>
								</tr>
							<?php else : ?>
								<tr class="mw-pt__row">
									<th scope="row" class="mw-pt__feat-cell">
										<span class="mw-pt__feat-title"><?php echo esc_html( (string) ( $row['title'] ?? '' ) ); ?></span>
										<?php if ( ! empty( $row['desc'] ) ) : ?>
											<span class="mw-pt__feat-desc"><?php echo esc_html( (string) $row['desc'] ); ?></span>
										<?php endif; ?>
									</th>
									<?php for ( $i = 1; $i <= 4; $i++ ) :
										$is_hi = ( $highlight_col === $i );
										$val   = (string) ( $row[ 'col_' . $i ] ?? '' );
										?>
										<td class="mw-pt__cell<?php echo $is_hi ? ' is-featured' : ''; ?>">
											<?php echo $this->format_cell( $val ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside format_cell. ?>
										</td>
									<?php endfor; ?>
								</tr>
							<?php endif; ?>
						<?php endforeach; ?>
					</tbody>
					<?php if ( $show_footer ) : ?>
						<tfoot>
							<tr class="mw-pt__foot-row">
								<th scope="row" class="mw-pt__feat-cell">
									<span class="mw-pt__feat-title"><?php echo esc_html( (string) ( $s['footer_title'] ?? 'Siap Mulai?' ) ); ?></span>
									<?php if ( ! empty( $s['footer_desc'] ) ) : ?>
										<span class="mw-pt__feat-desc"><?php echo esc_html( (string) $s['footer_desc'] ); ?></span>
									<?php endif; ?>
								</th>
								<?php for ( $i = 1; $i <= 4; $i++ ) :
									$is_hi   = ( $highlight_col === $i );
									$cta_txt = (string) ( $s[ 'plan_' . $i . '_cta' ] ?? 'Pilih' );
									$cta_url = ! empty( $s[ 'plan_' . $i . '_url' ]['url'] ) ? (string) $s[ 'plan_' . $i . '_url' ]['url'] : '#';
									$cta_ext = ! empty( $s[ 'plan_' . $i . '_url' ]['is_external'] );
									?>
									<td class="mw-pt__cell<?php echo $is_hi ? ' is-featured' : ''; ?>">
										<a class="mw-us-btn mw-pt__cta <?php echo $is_hi ? 'mw-us-btn--primary' : 'mw-us-btn--quiet'; ?>" href="<?php echo esc_url( $cta_url ); ?>"<?php echo $cta_ext ? ' target="_blank" rel="noopener"' : ''; ?>>
											<?php echo esc_html( $cta_txt ); ?>
										</a>
									</td>
								<?php endfor; ?>
							</tr>
						</tfoot>
					<?php endif; ?>
				</table>
			</div>
		</div>
		<?php
	}
}
