<?php
/**
 * Elementor Free Widget: MW Studio Pricing Grid (Unslop 4-Tier Pricing).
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
 * Class MW_Master_Studio_Pricing_Widget
 */
class MW_Master_Studio_Pricing_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_studio_pricing';
	}

	public function get_title() {
		return __( 'MW Studio Pricing (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'pricing', 'harga', 'paket', 'unslop', 'studio', 'mw master' );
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
				'label' => __( 'Judul Section', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Label Kecil', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Paket harga transparan', 'mw-master' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Section', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Pilih skala website sesuai kebutuhan bisnis Anda', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag Heading', 'mw-master' ),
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
			'subtitle',
			array(
				'label'   => __( 'Deskripsi', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Cukup DP 50% untuk mulai pengerjaan. Semua paket sudah termasuk domain, cloud hosting SSD, SSL, dan support teknis.', 'mw-master' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_plans',
			array(
				'label' => __( 'Daftar Paket', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'name',
			array(
				'label'   => __( 'Nama Paket', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Company Profile',
			)
		);
		$repeater->add_control(
			'featured',
			array(
				'label'        => __( 'Sorot (Paling Dipilih)', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);
		$repeater->add_control(
			'badge',
			array(
				'label'     => __( 'Badge', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Paling dipilih',
				'condition' => array( 'featured' => 'yes' ),
			)
		);
		$repeater->add_control(
			'price',
			array(
				'label'   => __( 'Harga', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Rp 1,5 Juta',
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'   => __( 'Deskripsi Singkat', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Untuk UMKM, CV, PT, klinik, atau agensi yang butuh kredibilitas resmi di Google.',
			)
		);
		$repeater->add_control(
			'features',
			array(
				'label'       => __( 'Daftar Fitur (1 baris per fitur)', 'mw-master' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => "Hingga 5 halaman utama + blog SEO\nDomain .com/.co.id & cloud hosting\nEmail bisnis resmi & Google Maps\nSupport teknis & panduan edit mandiri",
			)
		);
		$repeater->add_control(
			'btn_text',
			array(
				'label'   => __( 'Teks Tombol', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Pilih paket ini',
			)
		);
		$repeater->add_control(
			'btn_url',
			array(
				'label'   => __( 'Link Tombol (WhatsApp)', 'mw-master' ),
				'type'    => Controls_Manager::URL,
				'default' => array(
					'url'         => 'https://wa.me/6285739473500',
					'is_external' => true,
				),
			)
		);

		$this->add_control(
			'plans',
			array(
				'label'       => __( 'Paket Harga', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}} — {{{ price }}}',
				'default'     => array(
					array(
						'name'     => 'Landing Page',
						'featured' => '',
						'price'    => 'Rp 950rb',
						'desc'     => 'Fokus 1 halaman penawaran untuk iklan Meta Ads, Google Ads, atau jasa tunggal.',
						'features' => "1 halaman konversi terstruktur\nGratis domain .com & hosting SSD\nIntegrasi tombol WhatsApp & Pixel\nEstimasi selesai 2–3 hari kerja",
						'btn_text' => 'Pilih Landing Page',
						'btn_url'  => array(
							'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20tertarik%20paket%20Landing%20Page%20(Rp%20950rb).',
							'is_external' => true,
						),
					),
					array(
						'name'     => 'Company Profile',
						'featured' => 'yes',
						'badge'    => 'Paling dipilih',
						'price'    => 'Rp 1,5 Juta',
						'desc'     => 'Untuk UMKM, CV, PT, klinik, atau agensi yang butuh kredibilitas resmi di Google.',
						'features' => "Hingga 5 halaman utama + blog SEO\nDomain .com/.co.id & cloud hosting\nEmail bisnis resmi & Google Maps\nSupport teknis & panduan edit mandiri",
						'btn_text' => 'Pilih Company Profile',
						'btn_url'  => array(
							'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20tertarik%20paket%20Company%20Profile%20(Rp%201%2C5%20Juta).',
							'is_external' => true,
						),
					),
					array(
						'name'     => 'Multi Page / Bisnis',
						'featured' => '',
						'price'    => 'Rp 2,8 Juta',
						'desc'     => 'Untuk katalog produk, properti, travel, sekolah, atau toko online berkembang.',
						'features' => "Halaman katalog, filter & portofolio\nKapasitas cloud hosting lebih lega\nOptimasi kecepatan & schema SEO\nRevisi desain hingga pas sebelum tayang",
						'btn_text' => 'Konsultasi paket ini',
						'btn_url'  => array(
							'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20tertarik%20paket%20Multi%20Page%20%2F%20Bisnis.',
							'is_external' => true,
						),
					),
					array(
						'name'     => 'Custom / Enterprise',
						'featured' => '',
						'price'    => 'Sesuai scope',
						'desc'     => 'Sistem khusus, portal instansi, integrasi API, atau pengembangan tema eksklusif.',
						'features' => "Arsitektur & UI khusus dari nol\nIntegrasi pembayaran / booking / API\nAudit keamanan & performa prioritas\nPendampingan langsung dengan lead dev",
						'btn_text' => 'Diskusikan kebutuhan',
						'btn_url'  => array(
							'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20diskusi%20Website%20Custom%20%2F%20Enterprise.',
							'is_external' => true,
						),
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$title_tag = strtolower( sanitize_key( (string) ( $s['title_tag'] ?? 'h2' ) ) );
		if ( ! in_array( $title_tag, array( 'h2', 'h3', 'div' ), true ) ) {
			$title_tag = 'h2';
		}
		$plans     = ! empty( $s['plans'] ) && is_array( $s['plans'] ) ? $s['plans'] : array();
		$check_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
		?>
		<div class="mw-us-w" id="paket">
			<?php if ( ! empty( $s['kicker'] ) || ! empty( $s['title'] ) ) : ?>
				<div class="mw-us-sec-head">
					<?php if ( ! empty( $s['kicker'] ) ) : ?>
						<span class="mw-us-kicker"><?php echo esc_html( (string) $s['kicker'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $s['title'] ) ) : ?>
						<<?php echo tag_escape( $title_tag ); ?> class="mw-us-h2"><?php echo esc_html( (string) $s['title'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
					<?php endif; ?>
					<?php if ( ! empty( $s['subtitle'] ) ) : ?>
						<p class="mw-us-sub"><?php echo esc_html( (string) $s['subtitle'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="mw-us-pricing">
				<?php
				foreach ( $plans as $p ) :
					$is_feat  = isset( $p['featured'] ) && 'yes' === $p['featured'];
					$features = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $p['features'] ?? '' ) ) ) );
					$url      = ! empty( $p['btn_url']['url'] ) ? (string) $p['btn_url']['url'] : '#';
					$ext      = ! empty( $p['btn_url']['is_external'] );
					?>
					<article class="mw-us-plan<?php echo $is_feat ? ' mw-us-plan--featured' : ''; ?>">
						<div class="mw-us-plan__top">
							<h3 class="mw-us-plan__name"><?php echo esc_html( (string) ( $p['name'] ?? '' ) ); ?></h3>
							<?php if ( $is_feat && ! empty( $p['badge'] ) ) : ?>
								<span class="mw-us-plan__tag"><?php echo esc_html( (string) $p['badge'] ); ?></span>
							<?php endif; ?>
						</div>
						<p class="mw-us-plan__price mw-us-num"><?php echo esc_html( (string) ( $p['price'] ?? '' ) ); ?></p>
						<p class="mw-us-plan__desc"><?php echo esc_html( (string) ( $p['desc'] ?? '' ) ); ?></p>
						<?php if ( ! empty( $features ) ) : ?>
							<ul class="mw-us-plan__list">
								<?php foreach ( $features as $feat ) : ?>
									<li><?php echo $check_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $feat ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<a class="mw-us-btn <?php echo $is_feat ? 'mw-us-btn--primary' : 'mw-us-btn--quiet'; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>>
							<?php echo esc_html( (string) ( $p['btn_text'] ?? 'Pilih paket' ) ); ?>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
