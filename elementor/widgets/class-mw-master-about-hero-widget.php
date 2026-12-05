<?php
/**
 * Elementor widget: MW About Hero (.mw-ab-hero) with GSAP + ScrollTrigger word reveal.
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
 * Class MW_Master_About_Hero_Widget
 */
class MW_Master_About_Hero_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'mwm_about_hero';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'MW About Hero', 'mw-master' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-banner';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'hero', 'about', 'tentang kami', 'mw-ab-hero', 'gsap', 'scrolltrigger', 'mataram', 'mw master' );
	}

	/**
	 * Get widget description.
	 *
	 * @return string
	 */
	public function get_description() {
		return __( 'Hero section Tentang Kami (mw-ab-hero) dengan statistik agensi dan animasi judul per kata menggunakan GSAP + ScrollTrigger.', 'mw-master' );
	}

	/**
	 * Stylesheet handles required by this widget.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'mw-master-about-hero' );
	}

	/**
	 * Script handles required by this widget.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'mw-master-about-hero' );
	}

	/**
	 * Opt into Elementor optimized markup (no redundant inner wrapper).
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Static content widget — safe for Elementor output caching.
	 *
	 * @return bool
	 */
	protected function is_dynamic_content(): bool {
		return false;
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_breadcrumb',
			array(
				'label' => __( 'Breadcrumb', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_breadcrumbs',
			array(
				'label'        => __( 'Tampilkan Breadcrumb', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'breadcrumb_home_label',
			array(
				'label'     => __( 'Label Beranda', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Beranda', 'mw-master' ),
				'condition' => array( 'show_breadcrumbs' => 'yes' ),
			)
		);

		$this->add_control(
			'breadcrumb_home_url',
			array(
				'label'     => __( 'Link Beranda', 'mw-master' ),
				'type'      => Controls_Manager::URL,
				'default'   => array(
					'url' => home_url( '/' ),
				),
				'condition' => array( 'show_breadcrumbs' => 'yes' ),
			)
		);

		$this->add_control(
			'breadcrumb_current_label',
			array(
				'label'     => __( 'Label Halaman Aktif', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Tentang Kami', 'mw-master' ),
				'condition' => array( 'show_breadcrumbs' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hero_content',
			array(
				'label' => __( 'Konten Hero', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Kicker / Eyebrow', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Tentang Mataram Web', 'mw-master' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Utama', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Partner digital & pembuatan website terpercaya', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_accent',
			array(
				'label'       => __( 'Teks Aksen Judul', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'sejak 2012.', 'mw-master' ),
				'description' => __( 'Ditampilkan dengan warna aksen biru muda di akhir judul.', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag HTML Judul', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Deskripsi', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => __( 'Berawal dari Mataram, Lombok (NTB) hingga melayani ribuan klien di seluruh Indonesia — kami membangun website bisnis yang cepat, aman, SEO friendly, dan fokus mendatangkan pelanggan nyata.', 'mw-master' ),
			)
		);

		$points_repeater = new Repeater();
		$points_repeater->add_control(
			'text',
			array(
				'label'   => __( 'Teks Poin', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Pengalaman 13+ tahun', 'mw-master' ),
			)
		);

		$this->add_control(
			'highlights',
			array(
				'label'       => __( 'Poin Keunggulan', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $points_repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(
					array( 'text' => __( 'Pengalaman 13+ tahun', 'mw-master' ) ),
					array( 'text' => __( '3.000+ klien se-Indonesia', 'mw-master' ) ),
					array( 'text' => __( 'Transparan & full support', 'mw-master' ) ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_buttons',
			array(
				'label' => __( 'Tombol CTA', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'primary_btn_text',
			array(
				'label'   => __( 'Teks Tombol Utama', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Konsultasi via WhatsApp', 'mw-master' ),
			)
		);

		$this->add_control(
			'primary_btn_url',
			array(
				'label'   => __( 'Link Tombol Utama', 'mw-master' ),
				'type'    => Controls_Manager::URL,
				'default' => array(
					'url'         => 'https://wa.me/6281936790008?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20konsultasi%20pembuatan%20website%20untuk%20bisnis%20saya.',
					'is_external' => true,
					'nofollow'    => true,
				),
			)
		);

		$this->add_control(
			'secondary_btn_text',
			array(
				'label'   => __( 'Teks Tombol Sekunder', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Lihat Portofolio', 'mw-master' ),
			)
		);

		$this->add_control(
			'secondary_btn_url',
			array(
				'label'   => __( 'Link Tombol Sekunder', 'mw-master' ),
				'type'    => Controls_Manager::URL,
				'default' => array(
					'url' => home_url( '/portofolio/' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_stats_card',
			array(
				'label' => __( 'Kartu Statistik Agensi', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_card',
			array(
				'label'        => __( 'Tampilkan Kartu Statistik', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'card_label',
			array(
				'label'     => __( 'Label Kartu', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Jejak & Skala Agensi', 'mw-master' ),
				'condition' => array( 'show_card' => 'yes' ),
			)
		);

		$stats_repeater = new Repeater();
		$stats_repeater->add_control(
			'value',
			array(
				'label'   => __( 'Angka / Nilai', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '2012',
			)
		);
		$stats_repeater->add_control(
			'label',
			array(
				'label'   => __( 'Keterangan', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Berdiri sejak tahun', 'mw-master' ),
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'       => __( 'Daftar Statistik', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $stats_repeater->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'condition'   => array( 'show_card' => 'yes' ),
				'default'     => array(
					array(
						'value' => '2012',
						'label' => __( 'Berdiri sejak tahun', 'mw-master' ),
					),
					array(
						'value' => '3.000+',
						'label' => __( 'Klien UMKM & instansi', 'mw-master' ),
					),
					array(
						'value' => '4.000+',
						'label' => __( 'Website bisnis aktif', 'mw-master' ),
					),
					array(
						'value' => '99%',
						'label' => __( 'Kepuasan & support', 'mw-master' ),
					),
				),
			)
		);

		$this->add_control(
			'location_text',
			array(
				'label'     => __( 'Teks Lokasi', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Mataram, Lombok (NTB) · Melayani Seluruh Indonesia', 'mw-master' ),
				'condition' => array( 'show_card' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_animation',
			array(
				'label' => __( 'Animasi GSAP + ScrollTrigger', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_animation',
			array(
				'label'        => __( 'Aktifkan Animasi Judul per Kata', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'word_stagger',
			array(
				'label'     => __( 'Jeda per Kata (detik)', 'mw-master' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0.01,
				'max'       => 0.3,
				'step'      => 0.01,
				'default'   => 0.06,
				'condition' => array( 'enable_animation' => 'yes' ),
			)
		);

		$this->add_control(
			'word_duration',
			array(
				'label'     => __( 'Durasi Animasi Kata (detik)', 'mw-master' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0.2,
				'max'       => 2.0,
				'step'      => 0.05,
				'default'   => 0.7,
				'condition' => array( 'enable_animation' => 'yes' ),
			)
		);

		$this->add_control(
			'trigger_start',
			array(
				'label'       => __( 'ScrollTrigger Start', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'top 85%',
				'description' => __( 'Contoh: top 85%, top 80%, top center.', 'mw-master' ),
				'condition'   => array( 'enable_animation' => 'yes' ),
			)
		);

		$this->add_control(
			'replay_on_scroll',
			array(
				'label'        => __( 'Ulangi Saat Scroll Kembali', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'enable_animation' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build HTML link attributes from an Elementor URL control value.
	 *
	 * @param array $link Elementor URL array.
	 * @return string
	 */
	private function build_link_attrs( $link ) {
		$url = isset( $link['url'] ) ? trim( (string) $link['url'] ) : '';
		if ( '' === $url ) {
			return '';
		}

		$attrs = ' href="' . esc_url( $url ) . '"';
		$rels  = array();

		if ( ! empty( $link['is_external'] ) ) {
			$attrs .= ' target="_blank"';
			$rels[] = 'noopener';
			$rels[] = 'noreferrer';
		}

		if ( ! empty( $link['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}

		if ( ! empty( $rels ) ) {
			$attrs .= ' rel="' . esc_attr( implode( ' ', array_unique( $rels ) ) ) . '"';
		}

		return $attrs;
	}

	/**
	 * Render the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$show_breadcrumbs = isset( $settings['show_breadcrumbs'] ) && 'yes' === $settings['show_breadcrumbs'];
		$show_card        = isset( $settings['show_card'] ) && 'yes' === $settings['show_card'];
		$enable_animation = isset( $settings['enable_animation'] ) && 'yes' === $settings['enable_animation'];
		$replay_on_scroll = isset( $settings['replay_on_scroll'] ) && 'yes' === $settings['replay_on_scroll'];

		$title_tag = isset( $settings['title_tag'] ) && in_array( $settings['title_tag'], array( 'h1', 'h2', 'h3' ), true )
			? $settings['title_tag']
			: 'h1';

		$kicker       = isset( $settings['kicker'] ) ? trim( (string) $settings['kicker'] ) : '';
		$title        = isset( $settings['title'] ) ? trim( (string) $settings['title'] ) : '';
		$title_accent = isset( $settings['title_accent'] ) ? trim( (string) $settings['title_accent'] ) : '';
		$description  = isset( $settings['description'] ) ? trim( (string) $settings['description'] ) : '';
		$highlights   = ! empty( $settings['highlights'] ) && is_array( $settings['highlights'] ) ? $settings['highlights'] : array();

		$primary_text   = isset( $settings['primary_btn_text'] ) ? trim( (string) $settings['primary_btn_text'] ) : '';
		$primary_attrs  = $this->build_link_attrs( isset( $settings['primary_btn_url'] ) && is_array( $settings['primary_btn_url'] ) ? $settings['primary_btn_url'] : array() );
		$secondary_text = isset( $settings['secondary_btn_text'] ) ? trim( (string) $settings['secondary_btn_text'] ) : '';
		$secondary_attrs = $this->build_link_attrs( isset( $settings['secondary_btn_url'] ) && is_array( $settings['secondary_btn_url'] ) ? $settings['secondary_btn_url'] : array() );

		$card_label    = isset( $settings['card_label'] ) ? trim( (string) $settings['card_label'] ) : '';
		$stats         = ! empty( $settings['stats'] ) && is_array( $settings['stats'] ) ? $settings['stats'] : array();
		$location_text = isset( $settings['location_text'] ) ? trim( (string) $settings['location_text'] ) : '';

		$stagger       = isset( $settings['word_stagger'] ) && '' !== $settings['word_stagger'] ? (float) $settings['word_stagger'] : 0.06;
		$duration      = isset( $settings['word_duration'] ) && '' !== $settings['word_duration'] ? (float) $settings['word_duration'] : 0.7;
		$trigger_start = isset( $settings['trigger_start'] ) && '' !== trim( (string) $settings['trigger_start'] ) ? trim( (string) $settings['trigger_start'] ) : 'top 85%';
		?>
		<section
			class="mw-ab-hero"
			data-mw-ab-hero
			data-animate="<?php echo $enable_animation ? '1' : '0'; ?>"
			data-stagger="<?php echo esc_attr( (string) $stagger ); ?>"
			data-duration="<?php echo esc_attr( (string) $duration ); ?>"
			data-start="<?php echo esc_attr( $trigger_start ); ?>"
			data-replay="<?php echo $replay_on_scroll ? '1' : '0'; ?>"
		>
			<div class="mw-ab-in">
				<?php if ( $show_breadcrumbs ) : ?>
					<?php
					$home_label    = isset( $settings['breadcrumb_home_label'] ) ? trim( (string) $settings['breadcrumb_home_label'] ) : '';
					$home_attrs    = $this->build_link_attrs( isset( $settings['breadcrumb_home_url'] ) && is_array( $settings['breadcrumb_home_url'] ) ? $settings['breadcrumb_home_url'] : array( 'url' => home_url( '/' ) ) );
					$current_label = isset( $settings['breadcrumb_current_label'] ) ? trim( (string) $settings['breadcrumb_current_label'] ) : '';
					?>
					<nav class="mw-ab-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'mw-master' ); ?>">
						<?php if ( '' !== $home_label && '' !== $home_attrs ) : ?>
							<a<?php echo $home_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped in build_link_attrs(). ?>><?php echo esc_html( $home_label ); ?></a>
						<?php endif; ?>
						<?php if ( '' !== $home_label && '' !== $current_label ) : ?>
							<span aria-hidden="true">/</span>
						<?php endif; ?>
						<?php if ( '' !== $current_label ) : ?>
							<span class="cur" aria-current="page"><?php echo esc_html( $current_label ); ?></span>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

				<div class="mw-ab-grid<?php echo $show_card ? '' : ' mw-ab-grid--single'; ?>">
					<div>
						<?php if ( '' !== $kicker ) : ?>
							<span class="mw-ab-kicker"><?php echo esc_html( $kicker ); ?></span>
						<?php endif; ?>

						<?php if ( '' !== $title || '' !== $title_accent ) : ?>
							<<?php echo esc_attr( $title_tag ); ?> class="mw-ab-title"><?php
								echo esc_html( $title );
								if ( '' !== $title && '' !== $title_accent ) {
									echo ' ';
								}
								if ( '' !== $title_accent ) {
									echo '<span class="mw-ab-accent">' . esc_html( $title_accent ) . '</span>';
								}
							?></<?php echo esc_attr( $title_tag ); ?>>
						<?php endif; ?>

						<?php if ( '' !== $description ) : ?>
							<p class="mw-ab-desc"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $highlights ) ) : ?>
							<ul class="mw-ab-pts">
								<?php foreach ( $highlights as $item ) : ?>
									<?php $item_text = isset( $item['text'] ) ? trim( (string) $item['text'] ) : ''; ?>
									<?php if ( '' === $item_text ) : ?>
										<?php continue; ?>
									<?php endif; ?>
									<li>
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m5 12 5 5L20 7"/></svg>
										<span><?php echo esc_html( $item_text ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ( '' !== $primary_text && '' !== $primary_attrs ) || ( '' !== $secondary_text && '' !== $secondary_attrs ) ) : ?>
							<div class="mw-ab-acts">
								<?php if ( '' !== $primary_text && '' !== $primary_attrs ) : ?>
									<a class="mw-ab-btn mw-ab-btn--pri"<?php echo $primary_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped in build_link_attrs(). ?>>
										<span><?php echo esc_html( $primary_text ); ?></span>
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
									</a>
								<?php endif; ?>

								<?php if ( '' !== $secondary_text && '' !== $secondary_attrs ) : ?>
									<a class="mw-ab-btn mw-ab-btn--gh"<?php echo $secondary_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped in build_link_attrs(). ?>><?php echo esc_html( $secondary_text ); ?></a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $show_card ) : ?>
						<aside class="mw-ab-card" aria-label="<?php echo esc_attr( '' !== $card_label ? $card_label : __( 'Jejak dan skala Mataram Web', 'mw-master' ) ); ?>">
							<?php if ( '' !== $card_label ) : ?>
								<span class="mw-ab-card-lbl"><?php echo esc_html( $card_label ); ?></span>
							<?php endif; ?>

							<?php if ( ! empty( $stats ) ) : ?>
								<div class="mw-ab-stats">
									<?php foreach ( $stats as $stat ) : ?>
										<?php
										$stat_val = isset( $stat['value'] ) ? trim( (string) $stat['value'] ) : '';
										$stat_lbl = isset( $stat['label'] ) ? trim( (string) $stat['label'] ) : '';
										if ( '' === $stat_val && '' === $stat_lbl ) {
											continue;
										}
										?>
										<div class="mw-ab-stat">
											<?php if ( '' !== $stat_val ) : ?>
												<strong><?php echo esc_html( $stat_val ); ?></strong>
											<?php endif; ?>
											<?php if ( '' !== $stat_lbl ) : ?>
												<span><?php echo esc_html( $stat_lbl ); ?></span>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( '' !== $location_text ) : ?>
								<div class="mw-ab-loc">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
									<span><?php echo esc_html( $location_text ); ?></span>
								</div>
							<?php endif; ?>
						</aside>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
