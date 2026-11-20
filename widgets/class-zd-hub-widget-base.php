<?php
/**
 * Base class of the Elementor widgets: thin wrappers around ZD_Hub_Render.
 * Style controls only set --zd-* variables; no colour is hard-coded.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class ZD_Hub_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'zd-hub' );
	}

	/**
	 * Term options keyed by slug, for SELECT controls.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @return array<string,string>
	 */
	protected function term_options( $taxonomy ) {
		$out   = array( '' => __( 'All', 'zd-humanitarian-hub' ) );
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$out[ $t->slug ] = $t->name;
			}
		}
		return $out;
	}

	/**
	 * v1 stored term ids in some controls; v2 uses slugs. Accept both.
	 *
	 * @param mixed  $value    Control value.
	 * @param string $taxonomy Taxonomy.
	 * @return string
	 */
	protected function term_slug( $value, $taxonomy ) {
		if ( '' === $value || '0' === (string) $value || null === $value ) {
			return '';
		}
		if ( is_numeric( $value ) ) {
			$t = get_term( (int) $value, $taxonomy );
			return ( $t && ! is_wp_error( $t ) ) ? $t->slug : '';
		}
		return (string) $value;
	}

	protected function filters_control() {
		$this->add_control(
			'show_filters',
			array(
				'label'        => __( 'Show filters', 'zd-humanitarian-hub' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
	}

	/**
	 * Colour controls mapped to the plugin's CSS variables.
	 */
	protected function style_controls() {
		$this->start_controls_section(
			'zd_style',
			array(
				'label' => __( 'Colours', 'zd-humanitarian-hub' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$vars = array(
			'zd_accent'  => array( __( 'Accent (links, buttons)', 'zd-humanitarian-hub' ), '--zd-accent' ),
			'zd_text'    => array( __( 'Text', 'zd-humanitarian-hub' ), '--zd-text' ),
			'zd_muted'   => array( __( 'Secondary text', 'zd-humanitarian-hub' ), '--zd-muted' ),
			'zd_border'  => array( __( 'Borders', 'zd-humanitarian-hub' ), '--zd-border' ),
			'zd_surface' => array( __( 'Background of figures', 'zd-humanitarian-hub' ), '--zd-surface' ),
		);
		foreach ( $vars as $id => $v ) {
			$this->add_control(
				$id,
				array(
					'label'     => $v[0],
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}}' => $v[1] . ': {{VALUE}};' ),
				)
			);
		}
		$this->end_controls_section();
	}
}
