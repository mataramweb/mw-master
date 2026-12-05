<?php
/**
 * Elementor Free Widget: MW Domain Checker (Unslop Native RDAP).
 *
 * @package MW_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * Class MW_Master_Domain_Checker_Widget
 */
class MW_Master_Domain_Checker_Widget extends Widget_Base {

	public function get_name() {
		return 'mwm_domain_checker';
	}

	public function get_title() {
		return __( 'MW Domain Checker (Unslop)', 'mw-master' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_categories() {
		return array( 'mw-master-addons' );
	}

	public function get_keywords() {
		return array( 'domain', 'cek domain', 'whois', 'rdap', 'unslop', 'mataram', 'mw master' );
	}

	public function get_style_depends() {
		return array( 'mw-master-unslop-widgets' );
	}

	public function get_script_depends() {
		return array( 'mw-master-domain-checker' );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Pengaturan Cek Domain', 'mw-master' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Label Atas (Opsional)', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Cek ketersediaan nama domain bisnis Anda', 'mw-master' ),
			)
		);

		$this->add_control(
			'placeholder',
			array(
				'label'   => __( 'Placeholder Input', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'namabisnis.com',
			)
		);

		$this->add_control(
			'button',
			array(
				'label'   => __( 'Teks Tombol', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Cek Domain',
			)
		);

		$this->add_control(
			'tlds',
			array(
				'label'       => __( 'Ekstensi Cepat (pisahkan koma)', 'mw-master' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '.com,.id,.co.id,.my.id,.sch.id',
				'description' => __( 'Ditampilkan sebagai tombol ekstensi cepat di bawah kolom input.', 'mw-master' ),
			)
		);

		$this->add_control(
			'wa_number',
			array(
				'label'   => __( 'Nomor WhatsApp Order (628xx)', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '6285739473500',
			)
		);

		$this->add_control(
			'order_url',
			array(
				'label'   => __( 'Link Portal Order (Opsional)', 'mw-master' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'https://my.mataramweb.com',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		echo MW_Master_Domain_Checker::instance()->render( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'title'       => isset( $s['title'] ) ? $s['title'] : '',
				'placeholder' => isset( $s['placeholder'] ) ? $s['placeholder'] : 'namabisnis.com',
				'button'      => isset( $s['button'] ) ? $s['button'] : 'Cek Domain',
				'tlds'        => isset( $s['tlds'] ) ? $s['tlds'] : '.com,.id,.co.id,.my.id,.sch.id',
				'wa_number'   => isset( $s['wa_number'] ) ? $s['wa_number'] : '6285739473500',
				'order_url'   => isset( $s['order_url'] ) ? $s['order_url'] : 'https://my.mataramweb.com',
			)
		);
	}
}
