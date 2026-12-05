<?php
/**
 * Elementor Free Widget: MW Studio FAQ & Closing CTA Panel (Unslop).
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
 * Class MW_Master_Studio_Faq_Cta_Widget
 */
class MW_Master_Studio_Faq_Cta_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_studio_faq_cta';
	}

	public function get_title() {
		return __( 'MW Studio FAQ & CTA (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'faq', 'accordion', 'cta', 'unslop', 'studio', 'mw master' );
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
			'section_faq',
			array(
				'label' => __( 'FAQ Accordion', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Label Kecil', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Pertanyaan umum', 'mw-master' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul FAQ', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Hal yang biasa ditanyakan sebelum memulai', 'mw-master' ),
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
				'label'   => __( 'Deskripsi Kiri', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Masih ada pertanyaan spesifik soal fitur atau migrasi website lama? Langsung tanyakan lewat WhatsApp.', 'mw-master' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'question',
			array(
				'label'   => __( 'Pertanyaan', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Apakah saya bisa mengedit teks dan foto sendiri setelah selesai?', 'mw-master' ),
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label'   => __( 'Jawaban', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Ya, Anda mendapatkan akses penuh ke dashboard WordPress lengkap dengan panduan singkat.', 'mw-master' ),
			)
		);

		$this->add_control(
			'faqs',
			array(
				'label'       => __( 'Daftar FAQ', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ question }}}',
				'default'     => array(
					array(
						'question' => 'Apakah saya bisa mengedit teks dan foto sendiri setelah website selesai?',
						'answer'   => 'Ya. Anda mendapatkan akses penuh ke dashboard WordPress lengkap dengan panduan singkat agar tim Anda bisa memperbarui teks, harga, foto, atau artikel kapan saja.',
					),
					array(
						'question' => 'Apakah ada biaya tersembunyi di luar harga paket?',
						'answer'   => 'Tidak ada. Harga paket sudah mencakup pembuatan, domain tahun pertama, cloud hosting SSD, dan SSL. Tahun berikutnya Anda hanya membayar perpanjangan domain & hosting tahunan secara transparan.',
					),
					array(
						'question' => 'Bagaimana jika bisnis saya berada di luar Mataram atau Lombok?',
						'answer'   => 'Lebih dari separuh klien kami berada di Jakarta, Surabaya, Bali, Bandung, hingga Kalimantan dan Sulawesi. Seluruh proses konsultasi, pratinjau, hingga serah terima berjalan rapi secara daring.',
					),
					array(
						'question' => 'Apakah materi tulisan dan foto harus sudah 100% siap?',
						'answer'   => 'Tidak harus. Cukup kirim profil singkat, daftar layanan, dan foto yang Anda miliki — tim kami membantu merapikan struktur copywriting agar enak dibaca calon klien.',
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_cta',
			array(
				'label' => __( 'Panel CTA Penutup', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_cta',
			array(
				'label'        => __( 'Tampilkan Panel CTA', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'cta_title',
			array(
				'label'     => __( 'Judul CTA', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Siap merapikan wajah digital bisnis Anda minggu ini?', 'mw-master' ),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'cta_desc',
			array(
				'label'     => __( 'Deskripsi CTA', 'mw-master' ),
				'type'      => Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => __( 'Diskusikan kebutuhan website Anda tanpa komitmen — kami bantu petakan struktur dan estimasi biayanya dengan jujur.', 'mw-master' ),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'cta_btn_text',
			array(
				'label'     => __( 'Teks Tombol Utama', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Mulai konsultasi via WA', 'mw-master' ),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'cta_btn_url',
			array(
				'label'     => __( 'Link Tombol Utama', 'mw-master' ),
				'type'      => Controls_Manager::URL,
				'default'   => array(
					'url'         => 'https://wa.me/6285739473500?text=Halo%20Mataram%20Web%2C%20saya%20ingin%20mulai%20konsultasi%20pembuatan%20website.',
					'is_external' => true,
				),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'cta_link_text',
			array(
				'label'     => __( 'Teks Link Sekunder', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Lihat portofolio →', 'mw-master' ),
				'condition' => array( 'show_cta' => 'yes' ),
			)
		);

		$this->add_control(
			'cta_link_url',
			array(
				'label'     => __( 'Link Sekunder', 'mw-master' ),
				'type'      => Controls_Manager::URL,
				'default'   => array(
					'url' => '/portofolio/',
				),
				'condition' => array( 'show_cta' => 'yes' ),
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
		$faqs     = ! empty( $s['faqs'] ) && is_array( $s['faqs'] ) ? $s['faqs'] : array();
		$show_cta = isset( $s['show_cta'] ) && 'yes' === $s['show_cta'];
		?>
		<div class="mw-us-w">
			<div class="mw-us-split">
				<div>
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

				<div class="mw-us-faq">
					<?php foreach ( $faqs as $idx => $faq ) : ?>
						<details<?php echo 0 === $idx ? ' open' : ''; ?>>
							<summary><?php echo esc_html( (string) ( $faq['question'] ?? '' ) ); ?></summary>
							<p><?php echo esc_html( (string) ( $faq['answer'] ?? '' ) ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $show_cta ) :
				$btn_url  = ! empty( $s['cta_btn_url']['url'] ) ? (string) $s['cta_btn_url']['url'] : '#';
				$btn_ext  = ! empty( $s['cta_btn_url']['is_external'] );
				$link_url = ! empty( $s['cta_link_url']['url'] ) ? (string) $s['cta_link_url']['url'] : '/portofolio/';
				?>
				<div class="mw-us-cta">
					<div>
						<h2><?php echo esc_html( (string) ( $s['cta_title'] ?? '' ) ); ?></h2>
						<p><?php echo esc_html( (string) ( $s['cta_desc'] ?? '' ) ); ?></p>
					</div>
					<div class="mw-us-cta__actions">
						<?php if ( ! empty( $s['cta_btn_text'] ) ) : ?>
							<a class="mw-us-btn mw-us-btn--white mw-us-btn--lg" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_ext ? ' target="_blank" rel="noopener"' : ''; ?>>
								<?php echo esc_html( (string) $s['cta_btn_text'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $s['cta_link_text'] ) ) : ?>
							<a class="mw-us-cta__link" href="<?php echo esc_url( $link_url ); ?>">
								<?php echo esc_html( (string) $s['cta_link_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
