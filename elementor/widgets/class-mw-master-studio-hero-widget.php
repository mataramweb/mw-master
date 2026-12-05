<?php
/**
 * Elementor Free Widget: MW Studio Hero (Unslop Scene Hero + Rising Proof Bar).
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
 * Class MW_Master_Studio_Hero_Widget
 */
class MW_Master_Studio_Hero_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_studio_hero';
	}

	public function get_title() {
		return __( 'MW Studio Hero (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'hero', 'studio', 'unslop', 'landing', 'mataram', 'mw master' );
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
			'section_hero_content',
			array(
				'label' => __( 'Konten Hero', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'meta_tag',
			array(
				'label'   => __( 'Label Studio', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Studio web Mataram, Lombok · Beroperasi sejak 2012', 'mw-master' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Utama', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Website bisnis yang cepat, rapi, dan siap membawa klien', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag Heading', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Deskripsi Singkat', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Terima beres tanpa repot teknis. Sudah termasuk domain resmi, cloud hosting SSD, SSL, struktur SEO lokal, dan dukungan tim langsung dari Mataram Web dalam 2–7 hari kerja.', 'mw-master' ),
			)
		);

		$this->add_control(
			'hero_image',
			array(
				'label'   => __( 'Gambar Scene Hero (16:9)', 'mw-master' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => MW_MASTER_URL . 'assets/images/unslop-studio-hero.jpg',
				),
			)
		);

		$this->add_control(
			'cta_primary_text',
			array(
				'label'   => __( 'Teks Tombol Utama', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Konsultasi gratis via WA', 'mw-master' ),
			)
		);

		$this->add_control(
			'cta_primary_url',
			array(
				'label'   => __( 'Link Tombol Utama', 'mw-master' ),
				'type'    => Controls_Manager::URL,
				'default' => array(
					'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20konsultasi%20pembuatan%20website.',
					'is_external' => true,
				),
			)
		);

		$this->add_control(
			'cta_secondary_text',
			array(
				'label'   => __( 'Teks Tombol Sekunder', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Lihat paket & harga', 'mw-master' ),
			)
		);

		$this->add_control(
			'cta_secondary_url',
			array(
				'label'   => __( 'Link Tombol Sekunder', 'mw-master' ),
				'type'    => Controls_Manager::URL,
				'default' => array(
					'url' => '#paket',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_proof_bar',
			array(
				'label' => __( 'Proof Bar (4 Metrik)', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'proof_bar_left',
			array(
				'label'   => __( 'Label Kiri Bar', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'mataramweb.com — Standar pengiriman klien', 'mw-master' ),
			)
		);

		$this->add_control(
			'proof_bar_right',
			array(
				'label'   => __( 'Label Kanan Bar', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'HTTPS · Core Web Vitals siap promosi', 'mw-master' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'value',
			array(
				'label'   => __( 'Angka / Nilai', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '2012',
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'   => __( 'Keterangan', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Berdiri & melayani seluruh Indonesia', 'mw-master' ),
			)
		);

		$this->add_control(
			'metrics',
			array(
				'label'       => __( 'Daftar Metrik', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => array(
					array(
						'value' => '2012',
						'label' => 'Berdiri & melayani seluruh Indonesia',
					),
					array(
						'value' => '3.000+',
						'label' => 'Website bisnis & instansi tayang',
					),
					array(
						'value' => '4.5 ★',
						'label' => 'Dari 58 ulasan asli Google Maps',
					),
					array(
						'value' => '2–7 hari',
						'label' => 'Rata-rata pengerjaan sampai online',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$title_tag = strtolower( sanitize_key( (string) ( $s['title_tag'] ?? 'h1' ) ) );
		if ( ! in_array( $title_tag, array( 'h1', 'h2', 'h3', 'div' ), true ) ) {
			$title_tag = 'h1';
		}

		$img_url = '';
		if ( ! empty( $s['hero_image']['id'] ) ) {
			$img_url = (string) wp_get_attachment_image_url( (int) $s['hero_image']['id'], 'full' );
		} elseif ( ! empty( $s['hero_image']['url'] ) ) {
			$img_url = (string) $s['hero_image']['url'];
		}
		if ( '' === $img_url ) {
			$img_url = MW_MASTER_URL . 'assets/images/unslop-studio-hero.jpg?v=' . rawurlencode( MW_MASTER_VERSION );
		} elseif ( false !== strpos( $img_url, 'unslop-studio-hero.jpg' ) && false === strpos( $img_url, '?v=' ) ) {
			$img_url .= '?v=' . rawurlencode( MW_MASTER_VERSION );
		}

		$pri_url = ! empty( $s['cta_primary_url']['url'] ) ? (string) $s['cta_primary_url']['url'] : '#';
		$pri_ext = ! empty( $s['cta_primary_url']['is_external'] );
		$sec_url = ! empty( $s['cta_secondary_url']['url'] ) ? (string) $s['cta_secondary_url']['url'] : '#paket';
		$sec_ext = ! empty( $s['cta_secondary_url']['is_external'] );
		$metrics = ! empty( $s['metrics'] ) && is_array( $s['metrics'] ) ? $s['metrics'] : array();
		?>
		<section class="mw-us-w mw-us-hero">
			<div class="mw-us-hero__scene" aria-hidden="true">
				<img src="<?php echo esc_url( $img_url ); ?>" alt="" width="1600" height="900" fetchpriority="high" loading="eager" decoding="async">
			</div>
			<div class="mw-us-wrap">
				<div class="mw-us-hero__content">
					<?php if ( ! empty( $s['meta_tag'] ) ) : ?>
						<div class="mw-us-meta-tag">
							<span class="mw-us-meta-dot" aria-hidden="true"></span>
							<span><?php echo esc_html( (string) $s['meta_tag'] ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $s['title'] ) ) : ?>
						<<?php echo tag_escape( $title_tag ); ?> class="mw-us-hero__title"><?php echo esc_html( (string) $s['title'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
					<?php endif; ?>

					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="mw-us-hero__lead"><?php echo esc_html( (string) $s['description'] ); ?></p>
					<?php endif; ?>

					<div class="mw-us-hero__actions">
						<?php if ( ! empty( $s['cta_primary_text'] ) ) : ?>
							<a class="mw-us-btn mw-us-btn--primary mw-us-btn--lg" href="<?php echo esc_url( $pri_url ); ?>"<?php echo $pri_ext ? ' target="_blank" rel="noopener"' : ''; ?>>
								<?php echo esc_html( (string) $s['cta_primary_text'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $s['cta_secondary_text'] ) ) : ?>
							<a class="mw-us-btn mw-us-btn--quiet mw-us-btn--lg" href="<?php echo esc_url( $sec_url ); ?>"<?php echo $sec_ext ? ' target="_blank" rel="noopener"' : ''; ?>>
								<?php echo esc_html( (string) $s['cta_secondary_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( ! empty( $metrics ) ) : ?>
					<div class="mw-us-proof">
						<div class="mw-us-proof__bar">
							<span class="mw-us-proof__url">
								<span class="mw-us-proof__dots" aria-hidden="true"><span></span><span></span><span></span></span>
								<span><?php echo esc_html( (string) ( $s['proof_bar_left'] ?? '' ) ); ?></span>
							</span>
							<span class="mw-us-num"><?php echo esc_html( (string) ( $s['proof_bar_right'] ?? '' ) ); ?></span>
						</div>
						<div class="mw-us-proof__grid">
							<?php foreach ( $metrics as $m ) : ?>
								<div class="mw-us-proof__cell">
									<span class="mw-us-proof__val mw-us-num"><?php echo esc_html( (string) ( $m['value'] ?? '' ) ); ?></span>
									<span class="mw-us-proof__label"><?php echo esc_html( (string) ( $m['label'] ?? '' ) ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
