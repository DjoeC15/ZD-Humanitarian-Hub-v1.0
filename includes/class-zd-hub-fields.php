<?php
/**
 * Field schema shared by meta registration, admin boxes and saving.
 *
 * One definition per field drives register_post_meta(), the meta box UI
 * and sanitisation, so the three can never drift apart.
 *
 * Field keys:
 * - type:    string | text | integer | number | boolean | date | url | email | select | ids | lines | id | attachment
 * - label:   admin label
 * - box:     meta box id the field is shown in
 * - options: for select, value => label
 * - post_type: for ids/id relations, the related post type
 * - sync:    true when Polylang should copy the value to translations
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Fields {

	const PROJECT = 'humanitarian_project';
	const REPORT  = 'humanitarian_report';
	const PARTNER = 'zd_partner';
	const MEMBER  = 'zd_team_member';

	/**
	 * Project statuses (value => label).
	 *
	 * @return array<string,string>
	 */
	public static function project_statuses() {
		return apply_filters(
			'zd_hub_project_statuses',
			array(
				'planned'   => __( 'Planned', 'zd-humanitarian-hub' ),
				'ongoing'   => __( 'Ongoing', 'zd-humanitarian-hub' ),
				'completed' => __( 'Completed', 'zd-humanitarian-hub' ),
			)
		);
	}

	/**
	 * Partner types (value => label).
	 *
	 * @return array<string,string>
	 */
	public static function partner_types() {
		return apply_filters(
			'zd_hub_partner_types',
			array(
				'bailleur'      => __( 'Donor', 'zd-humanitarian-hub' ),
				'international' => __( 'International partner', 'zd-humanitarian-hub' ),
				'local'         => __( 'Local partner', 'zd-humanitarian-hub' ),
				'recherche'     => __( 'Research and training', 'zd-humanitarian-hub' ),
			)
		);
	}

	/**
	 * Currencies offered for budgets.
	 *
	 * @return array<string,string>
	 */
	public static function currencies() {
		return apply_filters(
			'zd_hub_currencies',
			array(
				'USD' => 'USD',
				'EUR' => 'EUR',
				'CDF' => 'CDF',
				'XOF' => 'XOF',
			)
		);
	}

	/**
	 * All field definitions, keyed by post type then meta key.
	 *
	 * @return array<string,array<string,array>>
	 */
	public static function all() {
		$p = '_humanitarian_project_';
		$r = '_humanitarian_report_';

		$fields = array(
			self::PROJECT => array(
				$p . 'code'                 => array( 'type' => 'string', 'box' => 'details', 'label' => __( 'Project code', 'zd-humanitarian-hub' ), 'placeholder' => 'COD 1202', 'sync' => true ),
				$p . 'status'               => array( 'type' => 'select', 'box' => 'details', 'label' => __( 'Status', 'zd-humanitarian-hub' ), 'options' => self::project_statuses(), 'sync' => true ),
				$p . 'scope'                => array( 'type' => 'text', 'box' => 'details', 'label' => __( 'Component carried by the organisation', 'zd-humanitarian-hub' ) ),
				$p . 'start_date'           => array( 'type' => 'date', 'box' => 'details', 'label' => __( 'Start date', 'zd-humanitarian-hub' ), 'sync' => true ),
				$p . 'end_date'             => array( 'type' => 'date', 'box' => 'details', 'label' => __( 'End date (planned)', 'zd-humanitarian-hub' ), 'sync' => true ),
				$p . 'team'                 => array( 'type' => 'text', 'box' => 'details', 'label' => __( 'Project team (free text, kept from v1)', 'zd-humanitarian-hub' ) ),

				$p . 'beneficiaries'        => array( 'type' => 'integer', 'box' => 'figures', 'label' => __( 'Number of beneficiaries', 'zd-humanitarian-hub' ), 'sync' => true ),
				$p . 'budget'               => array( 'type' => 'number', 'box' => 'figures', 'label' => __( 'Budget', 'zd-humanitarian-hub' ), 'sync' => true ),
				$p . 'currency'             => array( 'type' => 'select', 'box' => 'figures', 'label' => __( 'Currency', 'zd-humanitarian-hub' ), 'options' => self::currencies(), 'default' => 'USD', 'sync' => true ),
				$p . 'impact_percentage'    => array( 'type' => 'integer', 'box' => 'figures', 'label' => __( 'Progress (%)', 'zd-humanitarian-hub' ), 'min' => 0, 'max' => 100, 'sync' => true ),
				$p . 'progress_date'        => array( 'type' => 'date', 'box' => 'figures', 'label' => __( 'Progress measured on', 'zd-humanitarian-hub' ), 'help' => __( 'Progress is only displayed when it is dated.', 'zd-humanitarian-hub' ), 'sync' => true ),
				$p . 'figures_source'       => array( 'type' => 'string', 'box' => 'figures', 'label' => __( 'Source of the figures', 'zd-humanitarian-hub' ), 'placeholder' => __( 'e.g. Baseline survey, March 2026', 'zd-humanitarian-hub' ), 'help' => __( 'Required when beneficiaries or budget are filled in. Figures without a source are not displayed.', 'zd-humanitarian-hub' ) ),

				$p . 'donors'               => array( 'type' => 'ids', 'box' => 'partners', 'label' => __( 'Donors', 'zd-humanitarian-hub' ), 'post_type' => self::PARTNER, 'sync' => true ),
				$p . 'lead_partner'         => array( 'type' => 'id', 'box' => 'partners', 'label' => __( 'Lead partner', 'zd-humanitarian-hub' ), 'post_type' => self::PARTNER, 'sync' => true ),
				$p . 'local_partners'       => array( 'type' => 'ids', 'box' => 'partners', 'label' => __( 'Local partners', 'zd-humanitarian-hub' ), 'post_type' => self::PARTNER, 'sync' => true ),

				$p . 'location_description' => array( 'type' => 'string', 'box' => 'location', 'label' => __( 'Location', 'zd-humanitarian-hub' ), 'placeholder' => __( 'e.g. Mahagi, Ituri', 'zd-humanitarian-hub' ) ),
				$p . 'health_zones'         => array( 'type' => 'lines', 'box' => 'location', 'label' => __( 'Health zones (one per line)', 'zd-humanitarian-hub' ) ),
				$p . 'latitude'             => array( 'type' => 'number', 'box' => 'location', 'label' => __( 'Latitude', 'zd-humanitarian-hub' ), 'min' => -90, 'max' => 90, 'sync' => true ),
				$p . 'longitude'            => array( 'type' => 'number', 'box' => 'location', 'label' => __( 'Longitude', 'zd-humanitarian-hub' ), 'min' => -180, 'max' => 180, 'sync' => true ),

				$p . 'gallery'              => array( 'type' => 'gallery', 'box' => 'gallery', 'label' => __( 'Photos', 'zd-humanitarian-hub' ), 'sync' => true ),
			),
			self::REPORT  => array(
				$r . 'date'       => array( 'type' => 'date', 'box' => 'report', 'label' => __( 'Report date', 'zd-humanitarian-hub' ), 'sync' => true ),
				$r . 'year'       => array( 'type' => 'integer', 'box' => 'report', 'label' => __( 'Year', 'zd-humanitarian-hub' ), 'min' => 1990, 'max' => 2100, 'sync' => true ),
				$r . 'summary'    => array( 'type' => 'text', 'box' => 'report', 'label' => __( 'Short summary', 'zd-humanitarian-hub' ) ),
				$r . 'file_id'    => array( 'type' => 'attachment', 'box' => 'report', 'label' => __( 'File from the media library', 'zd-humanitarian-hub' ), 'sync' => true ),
				$r . 'pdf_url'    => array( 'type' => 'url', 'box' => 'report', 'label' => __( 'Or external file URL', 'zd-humanitarian-hub' ), 'sync' => true ),
				$r . 'languages'  => array( 'type' => 'string', 'box' => 'report', 'label' => __( 'Languages available', 'zd-humanitarian-hub' ), 'placeholder' => 'FR, EN', 'sync' => true ),
				$r . 'project_id' => array( 'type' => 'id', 'box' => 'report', 'label' => __( 'Related project', 'zd-humanitarian-hub' ), 'post_type' => self::PROJECT, 'sync' => true ),
			),
			self::PARTNER => array(
				'_zd_partner_type'         => array( 'type' => 'select', 'box' => 'partner', 'label' => __( 'Partner type', 'zd-humanitarian-hub' ), 'options' => self::partner_types(), 'sync' => true ),
				'_zd_partner_url'          => array( 'type' => 'url', 'box' => 'partner', 'label' => __( 'Website', 'zd-humanitarian-hub' ), 'sync' => true ),
				'_zd_partner_projects'     => array( 'type' => 'ids', 'box' => 'partner', 'label' => __( 'Related projects', 'zd-humanitarian-hub' ), 'post_type' => self::PROJECT, 'sync' => true ),
				'_zd_partner_logo_consent' => array( 'type' => 'boolean', 'box' => 'partner', 'label' => __( 'The partner agreed to the publication of its logo', 'zd-humanitarian-hub' ), 'help' => __( 'The logo (featured image) is only displayed when this box is ticked.', 'zd-humanitarian-hub' ), 'sync' => true ),
			),
			self::MEMBER  => array(
				'_zd_team_role'    => array( 'type' => 'string', 'box' => 'member', 'label' => __( 'Position', 'zd-humanitarian-hub' ) ),
				'_zd_team_email'   => array( 'type' => 'email', 'box' => 'member', 'label' => __( 'Email', 'zd-humanitarian-hub' ), 'sync' => true ),
				'_zd_team_phone'   => array( 'type' => 'string', 'box' => 'member', 'label' => __( 'Phone', 'zd-humanitarian-hub' ), 'placeholder' => '+243 …', 'sync' => true ),
				'_zd_team_order'   => array( 'type' => 'integer', 'box' => 'member', 'label' => __( 'Display order', 'zd-humanitarian-hub' ), 'sync' => true ),
				'_zd_team_consent' => array( 'type' => 'boolean', 'box' => 'member', 'label' => __( 'This person agreed to the publication of their photo and contact details', 'zd-humanitarian-hub' ), 'help' => __( 'Without consent the profile is not displayed on the public site.', 'zd-humanitarian-hub' ), 'sync' => true ),
			),
		);

		return apply_filters( 'zd_hub_fields', $fields );
	}

	/**
	 * Fields of one post type.
	 *
	 * @param string $post_type Post type.
	 * @return array<string,array>
	 */
	public static function for_post_type( $post_type ) {
		$all = self::all();
		return isset( $all[ $post_type ] ) ? $all[ $post_type ] : array();
	}

	/**
	 * Meta box titles, keyed by post type then box id.
	 *
	 * @return array<string,array<string,string>>
	 */
	public static function boxes() {
		return array(
			self::PROJECT => array(
				'details'  => __( 'Project details', 'zd-humanitarian-hub' ),
				'figures'  => __( 'Figures and source', 'zd-humanitarian-hub' ),
				'partners' => __( 'Donors and partners', 'zd-humanitarian-hub' ),
				'location' => __( 'Location', 'zd-humanitarian-hub' ),
				'gallery'  => __( 'Photo gallery', 'zd-humanitarian-hub' ),
			),
			self::REPORT  => array( 'report' => __( 'Report details', 'zd-humanitarian-hub' ) ),
			self::PARTNER => array( 'partner' => __( 'Partner details', 'zd-humanitarian-hub' ) ),
			self::MEMBER  => array( 'member' => __( 'Team member details', 'zd-humanitarian-hub' ) ),
		);
	}

	/**
	 * Sanitise one value according to its field definition.
	 * Returns null when the value is empty and the meta should be deleted.
	 *
	 * @param mixed $value Raw value.
	 * @param array $field Field definition.
	 * @return mixed|null
	 */
	public static function sanitize( $value, array $field ) {
		switch ( $field['type'] ) {
			case 'integer':
				if ( '' === $value || null === $value ) {
					return null;
				}
				$value = (int) preg_replace( '/[^\d\-]/', '', (string) $value );
				return self::clamp( $value, $field );
			case 'number':
				if ( '' === $value || null === $value ) {
					return null;
				}
				$value = (float) str_replace( array( ' ', ',' ), array( '', '.' ), (string) $value );
				return self::clamp( $value, $field );
			case 'boolean':
				return ! empty( $value ) ? true : null;
			case 'date':
				$value = sanitize_text_field( (string) $value );
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : null;
			case 'url':
				$value = esc_url_raw( trim( (string) $value ) );
				return '' !== $value ? $value : null;
			case 'email':
				$value = sanitize_email( (string) $value );
				return is_email( $value ) ? $value : null;
			case 'select':
				$value = sanitize_text_field( (string) $value );
				if ( isset( $field['options'] ) ) {
					return array_key_exists( $value, $field['options'] ) ? $value : null;
				}
				return '' !== $value ? $value : null;
			case 'id':
			case 'attachment':
				$value = absint( $value );
				return $value > 0 ? $value : null;
			case 'ids':
			case 'gallery':
				if ( is_string( $value ) ) {
					$value = explode( ',', $value );
				}
				$value = array_values( array_unique( array_filter( array_map( 'absint', (array) $value ) ) ) );
				return $value ? $value : null;
			case 'lines':
				if ( is_string( $value ) ) {
					$value = preg_split( '/\r\n|\r|\n/', $value );
				}
				$value = array_values( array_filter( array_map( 'sanitize_text_field', (array) $value ), 'strlen' ) );
				return $value ? $value : null;
			case 'text':
				$value = sanitize_textarea_field( (string) $value );
				return '' !== trim( $value ) ? $value : null;
			default:
				$value = sanitize_text_field( (string) $value );
				return '' !== $value ? $value : null;
		}
	}

	/**
	 * Clamp a number to the field min/max.
	 *
	 * @param int|float $value Value.
	 * @param array     $field Field.
	 * @return int|float
	 */
	private static function clamp( $value, array $field ) {
		if ( isset( $field['min'] ) && $value < $field['min'] ) {
			$value = $field['min'];
		}
		if ( isset( $field['max'] ) && $value > $field['max'] ) {
			$value = $field['max'];
		}
		return $value;
	}

	/**
	 * REST/meta schema type for a field.
	 *
	 * @param array $field Field.
	 * @return array{type:string,single:bool,show_in_rest:mixed}
	 */
	public static function meta_args( array $field ) {
		switch ( $field['type'] ) {
			case 'integer':
			case 'id':
			case 'attachment':
				return array( 'type' => 'integer', 'show_in_rest' => true );
			case 'number':
				return array( 'type' => 'number', 'show_in_rest' => true );
			case 'boolean':
				return array( 'type' => 'boolean', 'show_in_rest' => true );
			case 'ids':
			case 'gallery':
				return array(
					'type'         => 'array',
					'show_in_rest' => array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ) ) ),
				);
			case 'lines':
				return array(
					'type'         => 'array',
					'show_in_rest' => array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'string' ) ) ),
				);
			default:
				return array( 'type' => 'string', 'show_in_rest' => true );
		}
	}
}
