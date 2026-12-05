<?php
/**
 * Elementor widget: MW Template Grid for the MW Themes catalogue.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * Class MW_Master_Template_Grid_Widget
 */
class MW_Master_Template_Grid_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'mwm_template_grid';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'MW Template Grid', 'mw-master' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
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
		return array( 'template', 'tema', 'mw themes', 'grid', 'katalog', 'showcase', 'mataram', 'mw master' );
	}

	/**
	 * Get widget description.
	 *
	 * @return string
	 */
	public function get_description() {
		return __( 'Menampilkan galeri demo dan contoh desain website lengkap dengan live demo dan filter kategori.', 'mw-master' );
	}

	/**
	 * Stylesheet handles required by this widget.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'mw-master-templates' );
	}

	/**
	 * Opt into Elementor optimized markup.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Dynamic CPT query widget.
	 *
	 * @return bool
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Konten & Layout', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Judul Section', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => __( 'Template pilihan untuk bisnis Anda', 'mw-master' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag Heading Judul', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'p'   => 'p',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'       => __( 'Deskripsi Singkat', 'mw-master' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'placeholder' => __( 'Jelaskan singkat keunggulan template yang ditampilkan.', 'mw-master' ),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Jumlah Kolom', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'       => __( 'Jumlah Item', 'mw-master' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 24,
				'step'        => 1,
				'default'     => 6,
				'description' => __( 'Diabaikan jika "Tampilkan Semua Template" aktif.', 'mw-master' ),
			)
		);

		$this->add_control(
			'show_all',
			array(
				'label'        => __( 'Tampilkan Semua Template', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => __( 'Muat seluruh katalog. Diperlukan agar filter kategori aktif.', 'mw-master' ),
			)
		);

		$this->add_control(
			'show_filter',
			array(
				'label'        => __( 'Tampilkan Filter Kategori', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'show_all' => 'yes' ),
			)
		);

		$this->add_control(
			'show_more',
			array(
				'label'        => __( 'Tombol Lihat Lebih Banyak', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Tampilkan tombol menuju arsip template di akhir grid saat daftar dibatasi jumlah item.', 'mw-master' ),
			)
		);

		$this->add_control(
			'more_text',
			array(
				'label'     => __( 'Teks Tombol', 'mw-master' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Lihat Lebih Banyak',
				'condition' => array( 'show_more' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'Sumber Template', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => __( 'Kategori', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'contoh: bisnis, company-profile',
				'description' => __( 'Slug atau ID kategori. Pisahkan koma untuk beberapa kategori. Kosongkan untuk semua.', 'mw-master' ),
			)
		);

		$this->add_control(
			'featured',
			array(
				'label'        => __( 'Hanya Template Unggulan', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$show_all = isset( $settings['show_all'] ) && 'yes' === $settings['show_all'];
		$limit    = $show_all ? 'all' : (string) max( 1, min( 24, (int) ( isset( $settings['limit'] ) ? $settings['limit'] : 6 ) ) );

		$atts = array(
			'category'    => isset( $settings['category'] ) ? $settings['category'] : '',
			'limit'       => $limit,
			'columns'     => isset( $settings['columns'] ) ? $settings['columns'] : '3',
			'featured'    => isset( $settings['featured'] ) && 'yes' === $settings['featured'] ? '1' : '0',
			'show_filter' => $show_all && isset( $settings['show_filter'] ) && 'yes' === $settings['show_filter'] ? '1' : '0',
			'heading'     => isset( $settings['heading'] ) ? $settings['heading'] : '',
			'title_tag'   => isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h2',
			'intro'       => isset( $settings['intro'] ) ? $settings['intro'] : '',
			'show_more'   => isset( $settings['show_more'] ) && 'yes' === $settings['show_more'] ? '1' : '0',
			'more_text'   => isset( $settings['more_text'] ) ? $settings['more_text'] : '',
		);

		echo MW_Master_Template_Showcase::instance()->shortcode( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is escaped inside the showcase renderer.
	}
}
