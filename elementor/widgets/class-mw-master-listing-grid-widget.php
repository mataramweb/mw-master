<?php
/**
 * Elementor widget: MW Listing Grid for Portofolio and Service.
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * Class MW_Master_Listing_Grid_Widget
 */
class MW_Master_Listing_Grid_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'mwm_listing_grid';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'MW Listing Grid', 'mw-master' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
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
		return array( 'portfolio', 'portofolio', 'service', 'grid', 'listing', 'mataram', 'mw master' );
	}

	/**
	 * Get widget description.
	 *
	 * @return string
	 */
	public function get_description() {
		return __( 'Menampilkan Portofolio atau Service dalam gaya Card, Overlay, Minimal, atau Featured.', 'mw-master' );
	}

	/**
	 * Stylesheet handles required by this widget.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'mw-master-listing' );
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
			'post_type',
			array(
				'label'   => __( 'Sumber Konten', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'kerja',
				'options' => array(
					'kerja'   => __( 'Portofolio', 'mw-master' ),
					'service' => __( 'Service', 'mw-master' ),
				),
			)
		);

		$this->add_control(
			'style',
			array(
				'label'   => __( 'Gaya Tampilan', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'card',
				'options' => array(
					'card'     => __( 'Card', 'mw-master' ),
					'overlay'  => __( 'Overlay (gambar penuh)', 'mw-master' ),
					'minimal'  => __( 'Minimal', 'mw-master' ),
					'featured' => __( 'Featured (item pertama lebar)', 'mw-master' ),
				),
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
				'label'   => __( 'Jumlah Item', 'mw-master' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'step'    => 1,
				'default' => 6,
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => __( 'Kategori', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'contoh: web-design',
				'description' => __( 'Slug atau ID kategori. Pisahkan koma untuk beberapa kategori. Kosongkan untuk semua.', 'mw-master' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_display',
			array(
				'label' => __( 'Elemen Item', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_category',
			array(
				'label'        => __( 'Tampilkan Kategori', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_excerpt',
			array(
				'label'        => __( 'Tampilkan Ringkasan', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_meta',
			array(
				'label'        => __( 'Tampilkan Meta Field', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Engine, Template, dan Range Harga untuk Portofolio; Harga untuk Service.', 'mw-master' ),
			)
		);

		$this->add_control(
			'show_cta',
			array(
				'label'        => __( 'Tampilkan Tombol Link', 'mw-master' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Tag Heading Item', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'p'   => 'p',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => __( 'Ukuran Gambar', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'full',
				'options' => $this->get_image_size_options(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_query',
			array(
				'label' => __( 'Query', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Urutkan Berdasarkan', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => __( 'Tanggal Publikasi', 'mw-master' ),
					'modified'   => __( 'Terakhir Diubah', 'mw-master' ),
					'title'      => __( 'Judul', 'mw-master' ),
					'menu_order' => __( 'Menu Order', 'mw-master' ),
					'rand'       => __( 'Acak', 'mw-master' ),
					'ID'         => __( 'ID', 'mw-master' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Arah Urutan', 'mw-master' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => __( 'Menurun', 'mw-master' ),
					'ASC'  => __( 'Menaik', 'mw-master' ),
				),
			)
		);

		$this->add_control(
			'offset',
			array(
				'label'   => __( 'Offset', 'mw-master' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'step'    => 1,
				'default' => 0,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Image sizes available in Elementor controls.
	 *
	 * @return array
	 */
	private function get_image_size_options() {
		$options = array( 'full' => __( 'Full', 'mw-master' ) );

		foreach ( get_intermediate_image_sizes() as $size ) {
			$options[ $size ] = ucwords( str_replace( array( '-', '_' ), ' ', $size ) );
		}

		return $options;
	}

	/**
	 * Render the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		MW_Master_Listing::instance()->render_listing(
			array(
				'post_type'     => isset( $settings['post_type'] ) ? $settings['post_type'] : 'kerja',
				'style'         => isset( $settings['style'] ) ? $settings['style'] : 'card',
				'columns'       => isset( $settings['columns'] ) ? $settings['columns'] : '3',
				'limit'         => isset( $settings['limit'] ) ? $settings['limit'] : '6',
				'category'      => isset( $settings['category'] ) ? $settings['category'] : '',
				'orderby'       => isset( $settings['orderby'] ) ? $settings['orderby'] : 'date',
				'order'         => isset( $settings['order'] ) ? $settings['order'] : 'DESC',
				'offset'        => isset( $settings['offset'] ) ? $settings['offset'] : '0',
				'show_category' => isset( $settings['show_category'] ) && 'yes' === $settings['show_category'],
				'show_excerpt'  => isset( $settings['show_excerpt'] ) && 'yes' === $settings['show_excerpt'],
				'show_meta'     => isset( $settings['show_meta'] ) && 'yes' === $settings['show_meta'],
				'show_cta'      => isset( $settings['show_cta'] ) && 'yes' === $settings['show_cta'],
				'title_tag'     => isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h3',
				'image_size'    => isset( $settings['image_size'] ) ? $settings['image_size'] : 'full',
			)
		);
	}
}
