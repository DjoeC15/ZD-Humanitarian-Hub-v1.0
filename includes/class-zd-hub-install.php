<?php
/**
 * Activation, default terms and the v1 → v2 data migration.
 *
 * The migration is idempotent: it can run any number of times. v1 meta keys
 * are kept as they are; only the gallery (comma-separated text in v1) is
 * converted to an array of attachment ids.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Install {

	const OPTION = 'zd_hub_db_version';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_upgrade' ), 40 );
	}

	public static function activate() {
		ZD_Hub_Content_Types::register_post_types();
		ZD_Hub_Content_Types::register_taxonomies();
		update_option( 'zd_hub_flush_rewrite', 1 );
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}

	public static function maybe_upgrade() {
		$installed = (int) get_option( self::OPTION, 0 );
		if ( $installed < ZD_HUB_DB_VERSION ) {
			if ( 0 === $installed ) {
				self::create_default_terms();
			}
			self::migrate();
			update_option( self::OPTION, ZD_HUB_DB_VERSION );
			update_option( 'zd_hub_flush_rewrite', 1 );
		}
		if ( get_option( 'zd_hub_flush_rewrite' ) ) {
			delete_option( 'zd_hub_flush_rewrite' );
			flush_rewrite_rules();
		}
	}

	/**
	 * v1 → v2 data migration (safe to repeat).
	 *
	 * @return array{gallery:int} Number of converted values.
	 */
	public static function migrate() {
		global $wpdb;
		$done = array( 'gallery' => 0 );

		// Gallery: "12,15,18" (v1 text) → array( 12, 15, 18 ).
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s", '_humanitarian_project_gallery' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $rows as $row ) {
			if ( is_serialized( $row->meta_value ) ) {
				continue; // Already an array.
			}
			$ids = array_values( array_filter( array_map( 'absint', explode( ',', (string) $row->meta_value ) ) ) );
			if ( $ids ) {
				update_post_meta( (int) $row->post_id, '_humanitarian_project_gallery', $ids );
			} else {
				delete_post_meta( (int) $row->post_id, '_humanitarian_project_gallery' );
			}
			$done['gallery']++;
		}

		self::create_team_units();

		return apply_filters( 'zd_hub_migrated', $done );
	}

	private static function insert_terms( $taxonomy, array $terms ) {
		foreach ( $terms as $name => $description ) {
			if ( is_int( $name ) ) {
				$name        = $description;
				$description = '';
			}
			if ( ! term_exists( $name, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'description' => $description ) );
			}
		}
	}

	private static function create_team_units() {
		self::insert_terms(
			'zd_team_unit',
			apply_filters(
				'zd_hub_default_team_units',
				array(
					__( 'Management', 'zd-humanitarian-hub' ),
					__( 'Programmes', 'zd-humanitarian-hub' ),
					__( 'Administration and logistics', 'zd-humanitarian-hub' ),
				)
			)
		);
	}

	private static function create_default_terms() {
		// The 26 provinces of the DR Congo (2015 constitution).
		self::insert_terms(
			'project_region',
			apply_filters(
				'zd_hub_default_regions',
				array(
					'Bas-Uele', 'Équateur', 'Haut-Katanga', 'Haut-Lomami', 'Haut-Uele', 'Ituri', 'Kasaï', 'Kasaï-Central', 'Kasaï-Oriental',
					'Kinshasa', 'Kongo-Central', 'Kwango', 'Kwilu', 'Lomami', 'Lualaba', 'Mai-Ndombe', 'Maniema', 'Mongala', 'Nord-Kivu',
					'Nord-Ubangi', 'Sankuru', 'Sud-Kivu', 'Sud-Ubangi', 'Tanganyika', 'Tshopo', 'Tshuapa',
				)
			)
		);

		self::insert_terms(
			'report_category',
			apply_filters(
				'zd_hub_default_report_categories',
				array(
					__( 'Annual report', 'zd-humanitarian-hub' )      => __( 'Yearly activity report', 'zd-humanitarian-hub' ),
					__( 'Project evaluation', 'zd-humanitarian-hub' ) => __( 'Detailed evaluation of one project', 'zd-humanitarian-hub' ),
					__( 'Financial report', 'zd-humanitarian-hub' )   => __( 'Use of funds', 'zd-humanitarian-hub' ),
					__( 'Impact study', 'zd-humanitarian-hub' )       => __( 'Assessment of the impact of projects in the field', 'zd-humanitarian-hub' ),
				)
			)
		);

		// v2: no generic project categories by default (intervention domains replace them).
		self::insert_terms( 'project_category', apply_filters( 'zd_hub_default_project_categories', array() ) );
	}
}
