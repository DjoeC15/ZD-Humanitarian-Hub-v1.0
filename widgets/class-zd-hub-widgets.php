<?php
/**
 * Elementor widgets. Names of the three v1 widgets are kept so existing pages keep working.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class ZD_Projects_List_Widget extends ZD_Hub_Widget_Base {

	public function get_name() {
		return 'zd_projects_list';
	}

	public function get_title() {
		return __( 'Projects', 'zd-humanitarian-hub' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Projects', 'zd-humanitarian-hub' ) ) );
		$this->add_control( 'posts_per_page', array( 'label' => __( 'Number of projects', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::NUMBER, 'default' => 12, 'min' => 1, 'max' => 100 ) );
		$this->add_control( 'filter_status', array( 'label' => __( 'Status', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array_merge( array( '' => __( 'All', 'zd-humanitarian-hub' ) ), ZD_Hub_Fields::project_statuses() ) ) );
		$this->add_control( 'filter_domain', array( 'label' => __( 'Domain', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'zd_domain' ) ) );
		$this->add_control( 'filter_region', array( 'label' => __( 'Region', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'project_region' ) ) );
		$this->add_control( 'filter_category', array( 'label' => __( 'Project category', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'project_category' ) ) );
		$this->filters_control();
		$this->end_controls_section();
		$this->style_controls();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ZD_Hub_Render::projects( // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in templates.
			array(
				'number'      => (int) $s['posts_per_page'],
				'status'      => isset( $s['filter_status'] ) ? (string) $s['filter_status'] : '',
				'domain'      => isset( $s['filter_domain'] ) ? $this->term_slug( $s['filter_domain'], 'zd_domain' ) : '',
				'region'      => isset( $s['filter_region'] ) ? $this->term_slug( $s['filter_region'], 'project_region' ) : '',
				'category'    => isset( $s['filter_category'] ) ? $this->term_slug( $s['filter_category'], 'project_category' ) : '',
				'showFilters' => isset( $s['show_filters'] ) && 'yes' === $s['show_filters'],
			)
		);
	}
}

class ZD_Reports_Grid_Widget extends ZD_Hub_Widget_Base {

	public function get_name() {
		return 'zd_reports_grid';
	}

	public function get_title() {
		return __( 'Reports', 'zd-humanitarian-hub' );
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Reports', 'zd-humanitarian-hub' ) ) );
		$this->add_control( 'posts_per_page', array( 'label' => __( 'Number of documents', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::NUMBER, 'default' => 50, 'min' => 1, 'max' => 200 ) );
		$this->add_control( 'filter_category', array( 'label' => __( 'Type', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'report_category' ) ) );
		$this->filters_control();
		$this->end_controls_section();
		$this->style_controls();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ZD_Hub_Render::reports( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'number'      => (int) $s['posts_per_page'],
				'category'    => isset( $s['filter_category'] ) ? $this->term_slug( $s['filter_category'], 'report_category' ) : '',
				'showFilters' => isset( $s['show_filters'] ) && 'yes' === $s['show_filters'],
			)
		);
	}
}

class ZD_Projects_Map_Widget extends ZD_Hub_Widget_Base {

	public function get_name() {
		return 'zd_projects_map';
	}

	public function get_title() {
		return __( 'Projects map', 'zd-humanitarian-hub' );
	}

	public function get_icon() {
		return 'eicon-google-maps';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Map', 'zd-humanitarian-hub' ) ) );
		$this->add_control( 'map_height', array( 'label' => __( 'Height (px)', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::NUMBER, 'default' => 420, 'min' => 240, 'max' => 900 ) );
		$this->add_control( 'default_zoom', array( 'label' => __( 'Zoom (0 = automatic)', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::NUMBER, 'default' => 0, 'min' => 0, 'max' => 18 ) );
		$this->add_control( 'filter_status', array( 'label' => __( 'Status', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array_merge( array( '' => __( 'All', 'zd-humanitarian-hub' ) ), ZD_Hub_Fields::project_statuses() ) ) );
		$this->add_control( 'filter_domain', array( 'label' => __( 'Domain', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'zd_domain' ) ) );
		$this->end_controls_section();
		$this->start_controls_section( 'zd_style_map', array( 'label' => __( 'Colours', 'zd-humanitarian-hub' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'marker_color', array( 'label' => __( 'Markers', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => '--zd-map-marker: {{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ZD_Hub_Render::map( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'height' => isset( $s['map_height'] ) ? (int) $s['map_height'] : 420,
				'zoom'   => isset( $s['default_zoom'] ) ? (int) $s['default_zoom'] : 0,
				'status' => isset( $s['filter_status'] ) ? (string) $s['filter_status'] : '',
				'domain' => isset( $s['filter_domain'] ) ? $this->term_slug( $s['filter_domain'], 'zd_domain' ) : '',
			)
		);
	}
}

class ZD_Partners_Widget extends ZD_Hub_Widget_Base {

	public function get_name() {
		return 'zd_partners';
	}

	public function get_title() {
		return __( 'Partners', 'zd-humanitarian-hub' );
	}

	public function get_icon() {
		return 'eicon-logo';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Partners', 'zd-humanitarian-hub' ) ) );
		$this->add_control( 'partner_type', array( 'label' => __( 'Partner type', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array_merge( array( '' => __( 'All', 'zd-humanitarian-hub' ) ), ZD_Hub_Fields::partner_types() ) ) );
		$this->filters_control();
		$this->end_controls_section();
		$this->style_controls();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ZD_Hub_Render::partners( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'type'        => isset( $s['partner_type'] ) ? (string) $s['partner_type'] : '',
				'showFilters' => isset( $s['show_filters'] ) && 'yes' === $s['show_filters'],
			)
		);
	}
}

class ZD_Team_Widget extends ZD_Hub_Widget_Base {

	public function get_name() {
		return 'zd_team';
	}

	public function get_title() {
		return __( 'Team', 'zd-humanitarian-hub' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Team', 'zd-humanitarian-hub' ) ) );
		$this->add_control( 'team_unit', array( 'label' => __( 'Unit', 'zd-humanitarian-hub' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $this->term_options( 'zd_team_unit' ) ) );
		$this->filters_control();
		$this->end_controls_section();
		$this->style_controls();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ZD_Hub_Render::team( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'unit'        => isset( $s['team_unit'] ) ? (string) $s['team_unit'] : '',
				'showFilters' => isset( $s['show_filters'] ) && 'yes' === $s['show_filters'],
			)
		);
	}
}
