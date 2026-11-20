<?php
/**
 * Post types and taxonomies.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Content_Types {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ), 5 );
		add_action( 'init', array( __CLASS__, 'register_taxonomies' ), 5 );
	}

	/**
	 * URL slugs, filterable so a site can use other words or languages.
	 *
	 * @return array<string,string>
	 */
	public static function slugs() {
		return apply_filters(
			'zd_hub_rewrite_slugs',
			array(
				'project'          => 'projets',
				'report'           => 'rapports',
				'project_category' => 'categorie-projet',
				'project_region'   => 'region',
				'project_locality' => 'localite',
				'report_category'  => 'categorie-rapport',
				'domain'           => 'domaines',
				'team_unit'        => 'pole',
			)
		);
	}

	public static function register_post_types() {
		$s = self::slugs();

		register_post_type(
			ZD_Hub_Fields::PROJECT,
			array(
				'labels'        => array(
					'name'               => __( 'Projects', 'zd-humanitarian-hub' ),
					'singular_name'      => __( 'Project', 'zd-humanitarian-hub' ),
					'add_new'            => __( 'Add project', 'zd-humanitarian-hub' ),
					'add_new_item'       => __( 'Add a new project', 'zd-humanitarian-hub' ),
					'edit_item'          => __( 'Edit project', 'zd-humanitarian-hub' ),
					'new_item'           => __( 'New project', 'zd-humanitarian-hub' ),
					'view_item'          => __( 'View project', 'zd-humanitarian-hub' ),
					'view_items'         => __( 'View projects', 'zd-humanitarian-hub' ),
					'search_items'       => __( 'Search projects', 'zd-humanitarian-hub' ),
					'not_found'          => __( 'No projects found', 'zd-humanitarian-hub' ),
					'not_found_in_trash' => __( 'No projects in the trash', 'zd-humanitarian-hub' ),
					'all_items'          => __( 'All projects', 'zd-humanitarian-hub' ),
					'menu_name'          => __( 'Projects', 'zd-humanitarian-hub' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => $s['project'],
				'rewrite'       => array( 'slug' => $s['project'], 'with_front' => false ),
				'menu_position' => 20,
				'menu_icon'     => 'dashicons-location-alt',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions', 'custom-fields' ),
			)
		);

		register_post_type(
			ZD_Hub_Fields::REPORT,
			array(
				'labels'        => array(
					'name'               => __( 'Reports', 'zd-humanitarian-hub' ),
					'singular_name'      => __( 'Report', 'zd-humanitarian-hub' ),
					'add_new'            => __( 'Add report', 'zd-humanitarian-hub' ),
					'add_new_item'       => __( 'Add a new report', 'zd-humanitarian-hub' ),
					'edit_item'          => __( 'Edit report', 'zd-humanitarian-hub' ),
					'new_item'           => __( 'New report', 'zd-humanitarian-hub' ),
					'view_item'          => __( 'View report', 'zd-humanitarian-hub' ),
					'view_items'         => __( 'View reports', 'zd-humanitarian-hub' ),
					'search_items'       => __( 'Search reports', 'zd-humanitarian-hub' ),
					'not_found'          => __( 'No reports found', 'zd-humanitarian-hub' ),
					'not_found_in_trash' => __( 'No reports in the trash', 'zd-humanitarian-hub' ),
					'all_items'          => __( 'All reports', 'zd-humanitarian-hub' ),
					'menu_name'          => __( 'Reports', 'zd-humanitarian-hub' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => $s['report'],
				'rewrite'       => array( 'slug' => $s['report'], 'with_front' => false ),
				'menu_position' => 21,
				'menu_icon'     => 'dashicons-media-document',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions', 'custom-fields' ),
			)
		);

		// Partners and team members are shown through blocks on regular pages:
		// no single pages, no archives (team profiles must not be crawlable one by one).
		$listed_only = array(
			'public'             => false,
			'publicly_queryable' => false,
			'exclude_from_search' => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'has_archive'        => false,
			'rewrite'            => false,
		);

		register_post_type(
			ZD_Hub_Fields::PARTNER,
			array_merge(
				$listed_only,
				array(
					'labels'        => array(
						'name'               => __( 'Partners', 'zd-humanitarian-hub' ),
						'singular_name'      => __( 'Partner', 'zd-humanitarian-hub' ),
						'add_new'            => __( 'Add partner', 'zd-humanitarian-hub' ),
						'add_new_item'       => __( 'Add a new partner', 'zd-humanitarian-hub' ),
						'edit_item'          => __( 'Edit partner', 'zd-humanitarian-hub' ),
						'new_item'           => __( 'New partner', 'zd-humanitarian-hub' ),
						'search_items'       => __( 'Search partners', 'zd-humanitarian-hub' ),
						'not_found'          => __( 'No partners found', 'zd-humanitarian-hub' ),
						'not_found_in_trash' => __( 'No partners in the trash', 'zd-humanitarian-hub' ),
						'all_items'          => __( 'All partners', 'zd-humanitarian-hub' ),
						'featured_image'     => __( 'Logo', 'zd-humanitarian-hub' ),
						'set_featured_image' => __( 'Set logo', 'zd-humanitarian-hub' ),
						'remove_featured_image' => __( 'Remove logo', 'zd-humanitarian-hub' ),
						'use_featured_image' => __( 'Use as logo', 'zd-humanitarian-hub' ),
					),
					'menu_position' => 22,
					'menu_icon'     => 'dashicons-networking',
					'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'custom-fields' ),
				)
			)
		);

		register_post_type(
			ZD_Hub_Fields::MEMBER,
			array_merge(
				$listed_only,
				array(
					'labels'        => array(
						'name'               => __( 'Team', 'zd-humanitarian-hub' ),
						'singular_name'      => __( 'Team member', 'zd-humanitarian-hub' ),
						'add_new'            => __( 'Add member', 'zd-humanitarian-hub' ),
						'add_new_item'       => __( 'Add a new team member', 'zd-humanitarian-hub' ),
						'edit_item'          => __( 'Edit team member', 'zd-humanitarian-hub' ),
						'new_item'           => __( 'New team member', 'zd-humanitarian-hub' ),
						'search_items'       => __( 'Search team members', 'zd-humanitarian-hub' ),
						'not_found'          => __( 'No team members found', 'zd-humanitarian-hub' ),
						'not_found_in_trash' => __( 'No team members in the trash', 'zd-humanitarian-hub' ),
						'all_items'          => __( 'All members', 'zd-humanitarian-hub' ),
						'featured_image'     => __( 'Portrait', 'zd-humanitarian-hub' ),
						'set_featured_image' => __( 'Set portrait', 'zd-humanitarian-hub' ),
						'remove_featured_image' => __( 'Remove portrait', 'zd-humanitarian-hub' ),
						'use_featured_image' => __( 'Use as portrait', 'zd-humanitarian-hub' ),
					),
					'menu_position' => 23,
					'menu_icon'     => 'dashicons-groups',
					'supports'      => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
				)
			)
		);
	}

	public static function register_taxonomies() {
		$s = self::slugs();

		$tax = array(
			'project_category' => array(
				'objects' => array( ZD_Hub_Fields::PROJECT ),
				'name'    => __( 'Project categories', 'zd-humanitarian-hub' ),
				'single'  => __( 'Project category', 'zd-humanitarian-hub' ),
				'slug'    => $s['project_category'],
			),
			'project_region'   => array(
				'objects' => array( ZD_Hub_Fields::PROJECT ),
				'name'    => __( 'Regions', 'zd-humanitarian-hub' ),
				'single'  => __( 'Region', 'zd-humanitarian-hub' ),
				'slug'    => $s['project_region'],
			),
			'project_locality' => array(
				'objects' => array( ZD_Hub_Fields::PROJECT ),
				'name'    => __( 'Localities', 'zd-humanitarian-hub' ),
				'single'  => __( 'Locality', 'zd-humanitarian-hub' ),
				'slug'    => $s['project_locality'],
			),
			'report_category'  => array(
				'objects' => array( ZD_Hub_Fields::REPORT ),
				'name'    => __( 'Report types', 'zd-humanitarian-hub' ),
				'single'  => __( 'Report type', 'zd-humanitarian-hub' ),
				'slug'    => $s['report_category'],
			),
			'zd_domain'        => array(
				'objects' => apply_filters( 'zd_hub_domain_object_types', array( ZD_Hub_Fields::PROJECT, ZD_Hub_Fields::REPORT, 'post' ) ),
				'name'    => __( 'Intervention domains', 'zd-humanitarian-hub' ),
				'single'  => __( 'Intervention domain', 'zd-humanitarian-hub' ),
				'slug'    => $s['domain'],
			),
			'zd_team_unit'     => array(
				'objects' => array( ZD_Hub_Fields::MEMBER ),
				'name'    => __( 'Team units', 'zd-humanitarian-hub' ),
				'single'  => __( 'Team unit', 'zd-humanitarian-hub' ),
				'slug'    => $s['team_unit'],
				'private' => true,
			),
		);

		foreach ( $tax as $taxonomy => $t ) {
			$private = ! empty( $t['private'] );
			register_taxonomy(
				$taxonomy,
				$t['objects'],
				array(
					'labels'            => array(
						'name'          => $t['name'],
						'singular_name' => $t['single'],
						'menu_name'     => $t['name'],
						/* translators: %s: taxonomy singular name */
						'add_new_item'  => sprintf( __( 'Add %s', 'zd-humanitarian-hub' ), $t['single'] ),
						/* translators: %s: taxonomy singular name */
						'edit_item'     => sprintf( __( 'Edit %s', 'zd-humanitarian-hub' ), $t['single'] ),
					),
					'public'            => ! $private,
					'publicly_queryable' => ! $private,
					'show_ui'           => true,
					'show_admin_column' => true,
					'show_in_rest'      => true,
					'hierarchical'      => true,
					'rewrite'           => $private ? false : array( 'slug' => $t['slug'], 'with_front' => false ),
				)
			);
		}
	}
}
