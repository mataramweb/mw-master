<?php
/**
 * Elementor Free Widget: MW Editorial Ledger (Asymmetric 40/60 Split).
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
 * Class MW_Master_Editorial_Ledger_Widget
 */
class MW_Master_Editorial_Ledger_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_editorial_ledger';
	}

	public function get_title() {
		return __( 'MW Editorial Ledger (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-editor-list-ol';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'ledger', 'standar', 'keunggulan', 'unslop', 'split', 'mw master' );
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
			'section_content',
			array(
				'label' => __( 'Konten Editorial', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Label Kecil', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( '01 · Standar pengerjaan', 'mw-master' ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Judul Section', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Dirancang seperti studio, bukan sekadar pasang template', 'mw-master' ),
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
				'rows'    => 3,
				'default' => __( 'Banyak website bisnis sepi pembeli bukan karena produknya kurang bagus, melainkan karena lambat dibuka di ponsel, membingungkan saat dibaca, dan tidak muncul di Google.', 'mw-master' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'index_label',
			array(
				'label'   => __( 'Nomor Indeks', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '01',
			)
		);
		$repeater->add_control(
			'item_title',
			array(
				'label'   => __( 'Judul Poin', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Ringan dibuka di jaringan seluler', 'mw-master' ),
			)
		);
		$repeater->add_control(
			'item_desc',
			array(
				'label'   => __( 'Penjelasan', 'mw-master' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Aset gambar dioptimasi ke WebP, tanpa skrip berat berlebihan.', 'mw-master' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'Daftar Poin', 'mw-master' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ index_label }}} — {{{ item_title }}}',
				'default'     => array(
					array(
						'index_label' => '01',
						'item_title'  => 'Ringan dibuka di jaringan seluler',
						'item_desc'   => 'Aset gambar dioptimasi ke WebP, tanpa skrip berat berlebihan, sehingga calon klien tidak keburu menutup halaman sebelum penawaran Anda terbaca.',
					),
					array(
						'index_label' => '02',
						'item_title'  => 'Struktur SEO & lokal siap diindeks Google',
						'item_desc'   => 'Hierarki heading bersih, meta deskripsi terukur, schema bisnis, serta integrasi WhatsApp yang langsung mencatat sumber pertanyaan klien.',
					),
					array(
						'index_label' => '03',
						'item_title'  => 'Mudah dikelola tim internal Anda',
						'item_desc'   => 'Berbasis WordPress dengan antarmuka rapi. Ganti teks, foto, atau tambah artikel baru bisa dilakukan sendiri tanpa harus paham kode.',
					),
					array(
						'index_label' => '04',
						'item_title'  => 'Support teknis berkelanjutan tanpa lepas tangan',
						'item_desc'   => 'Butuh bantuan saat ada kendala server, pembaruan rutin, atau konsultasi pengembangan? Tim kami di Mataram siap dihubungi langsung.',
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
		$items = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : array();
		?>
		<div class="mw-us-w mw-us-split">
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

			<div class="mw-us-ledger">
				<?php foreach ( $items as $idx => $item ) : ?>
					<div class="mw-us-ledger__row">
						<span class="mw-us-idx mw-us-num"><?php echo esc_html( (string) ( ! empty( $item['index_label'] ) ? $item['index_label'] : sprintf( '%02d', $idx + 1 ) ) ); ?></span>
						<div>
							<h3><?php echo esc_html( (string) ( $item['item_title'] ?? '' ) ); ?></h3>
							<p><?php echo esc_html( (string) ( $item['item_desc'] ?? '' ) ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
