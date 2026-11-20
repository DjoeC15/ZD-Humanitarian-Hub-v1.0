<?php
/**
 * Front-end renderers shared by blocks, shortcodes, Elementor widgets and templates.
 * Every renderer returns HTML built from overridable template parts.
 *
 * @package ZD_Humanitarian_Hub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ZD_Hub_Render {

	/**
	 * Projects grid with optional filters.
	 *
	 * @param array $a number, status, domain, region, showFilters, ids.
	 * @return string
	 */
	public static function projects( array $a = array() ) {
		$a = wp_parse_args(
			$a,
			array(
				'number'      => 12,
				'status'      => '',
				'domain'      => '',
				'region'      => '',
				'category'    => '',
				'showFilters' => true,
				'ids'         => array(),
			)
		);

		$q = array(
			'post_type'      => ZD_Hub_Fields::PROJECT,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, min( 100, (int) $a['number'] ) ),
			'no_found_rows'  => true,
		);
		if ( $a['ids'] ) {
			$q['post__in'] = array_map( 'absint', (array) $a['ids'] );
			$q['orderby']  = 'post__in';
		}
		if ( $a['status'] ) {
			$q['meta_query'] = array( array( 'key' => '_humanitarian_project_status', 'value' => sanitize_key( $a['status'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$tax = array();
		if ( $a['domain'] ) {
			$tax[] = array( 'taxonomy' => 'zd_domain', 'field' => 'slug', 'terms' => array_map( 'sanitize_title', (array) $a['domain'] ) );
		}
		if ( $a['region'] ) {
			$tax[] = array( 'taxonomy' => 'project_region', 'field' => 'slug', 'terms' => array_map( 'sanitize_title', (array) $a['region'] ) );
		}
		if ( $a['category'] ) {
			$tax[] = array( 'taxonomy' => 'project_category', 'field' => 'slug', 'terms' => array_map( 'sanitize_title', (array) $a['category'] ) );
		}
		if ( $tax ) {
			$q['tax_query'] = $tax; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$query = new WP_Query( apply_filters( 'zd_hub_projects_query', $q, $a ) );

		ZD_Hub_Assets::use_front();
		$html = zd_hub_get_template_html(
			'blocks/projects',
			array(
				'query'   => $query,
				'filters' => $a['showFilters'] ? self::project_facets( $query->posts ) : array(),
				'args'    => $a,
			)
		);
		wp_reset_postdata();
		return $html;
	}

	/**
	 * Facets present among the given projects.
	 *
	 * @param WP_Post[] $posts Posts.
	 * @return array
	 */
	private static function project_facets( array $posts ) {
		$status = array();
		$domain = array();
		$region = array();
		$labels = ZD_Hub_Fields::project_statuses();
		foreach ( $posts as $p ) {
			$s = (string) ZD_Hub_Meta::get( $p->ID, '_humanitarian_project_status' );
			if ( isset( $labels[ $s ] ) ) {
				$status[ $s ] = $labels[ $s ];
			}
			$terms = get_the_terms( $p->ID, 'zd_domain' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$domain[ $t->slug ] = $t->name;
				}
			}
			$terms = get_the_terms( $p->ID, 'project_region' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$region[ $t->slug ] = $t->name;
				}
			}
		}
		asort( $domain );
		asort( $region );
		return array_filter(
			array(
				'status' => array( 'label' => __( 'Status', 'zd-humanitarian-hub' ), 'options' => $status ),
				'domain' => array( 'label' => __( 'Domain', 'zd-humanitarian-hub' ), 'options' => $domain ),
				'region' => array( 'label' => __( 'Region', 'zd-humanitarian-hub' ), 'options' => $region ),
			),
			static function ( $f ) {
				return count( $f['options'] ) > 1;
			}
		);
	}

	/**
	 * Figures of one project.
	 *
	 * @param array $a postId.
	 * @return string
	 */
	public static function project_facts( array $a = array() ) {
		$post_id = ! empty( $a['postId'] ) ? (int) $a['postId'] : get_the_ID();
		if ( ! $post_id || ZD_Hub_Fields::PROJECT !== get_post_type( $post_id ) ) {
			return '';
		}
		$facts = zd_hub_project_facts( $post_id );
		if ( ! $facts ) {
			return '';
		}
		ZD_Hub_Assets::use_front();
		return zd_hub_get_template_html( 'parts/project-facts', array( 'facts' => $facts, 'post_id' => $post_id ) );
	}

	/**
	 * Reports list with filters on year and type.
	 *
	 * @param array $a number, category, project, showFilters.
	 * @return string
	 */
	public static function reports( array $a = array() ) {
		$a = wp_parse_args(
			$a,
			array(
				'number'      => 50,
				'category'    => '',
				'project'     => 0,
				'showFilters' => true,
			)
		);
		$q = array(
			'post_type'      => ZD_Hub_Fields::REPORT,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, min( 200, (int) $a['number'] ) ),
			'no_found_rows'  => true,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);
		if ( $a['category'] ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'report_category', 'field' => 'slug', 'terms' => array_map( 'sanitize_title', (array) $a['category'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		if ( $a['project'] ) {
			$q['meta_query'] = array( array( 'key' => '_humanitarian_report_project_id', 'value' => (int) $a['project'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$query = new WP_Query( apply_filters( 'zd_hub_reports_query', $q, $a ) );

		// Sort by report year (falls back to publication year).
		$posts = $query->posts;
		usort(
			$posts,
			static function ( $x, $y ) {
				return self::report_year( $y ) <=> self::report_year( $x );
			}
		);

		$years = array();
		$cats  = array();
		foreach ( $posts as $p ) {
			$years[ self::report_year( $p ) ] = self::report_year( $p );
			$terms                            = get_the_terms( $p->ID, 'report_category' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$cats[ $t->slug ] = $t->name;
				}
			}
		}
		krsort( $years );
		asort( $cats );
		$filters = array();
		if ( $a['showFilters'] ) {
			if ( count( $years ) > 1 ) {
				$filters['year'] = array( 'label' => __( 'Year', 'zd-humanitarian-hub' ), 'options' => $years );
			}
			if ( count( $cats ) > 1 ) {
				$filters['type'] = array( 'label' => __( 'Type', 'zd-humanitarian-hub' ), 'options' => $cats );
			}
		}

		ZD_Hub_Assets::use_front();
		return zd_hub_get_template_html( 'blocks/reports', array( 'posts' => $posts, 'filters' => $filters, 'args' => $a ) );
	}

	/**
	 * Year of a report.
	 *
	 * @param WP_Post $p Post.
	 * @return string
	 */
	public static function report_year( $p ) {
		$y = ZD_Hub_Meta::get( $p->ID, '_humanitarian_report_year' );
		if ( ! $y ) {
			$y = zd_hub_year( (string) ZD_Hub_Meta::get( $p->ID, '_humanitarian_report_date' ) );
		}
		return (string) ( $y ? $y : get_the_date( 'Y', $p ) );
	}

	/**
	 * Partners grouped by type.
	 *
	 * @param array $a type, showFilters.
	 * @return string
	 */
	public static function partners( array $a = array() ) {
		$a = wp_parse_args( $a, array( 'type' => '', 'showFilters' => true ) );
		$q = array(
			'post_type'      => ZD_Hub_Fields::PARTNER,
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'no_found_rows'  => true,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		);
		if ( $a['type'] ) {
			$q['meta_query'] = array( array( 'key' => '_zd_partner_type', 'value' => sanitize_key( $a['type'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$posts  = get_posts( apply_filters( 'zd_hub_partners_query', $q, $a ) );
		$types  = ZD_Hub_Fields::partner_types();
		$groups = array();
		foreach ( $types as $k => $label ) {
			$groups[ $k ] = array( 'label' => $label, 'posts' => array() );
		}
		$groups['other'] = array( 'label' => __( 'Other partners', 'zd-humanitarian-hub' ), 'posts' => array() );
		foreach ( $posts as $p ) {
			$t                         = (string) ZD_Hub_Meta::get( $p->ID, '_zd_partner_type' );
			$groups[ isset( $groups[ $t ] ) ? $t : 'other' ]['posts'][] = $p;
		}
		$groups = array_filter(
			$groups,
			static function ( $g ) {
				return ! empty( $g['posts'] );
			}
		);
		$filters = array();
		if ( $a['showFilters'] && count( $groups ) > 1 ) {
			$filters['ptype'] = array(
				'label'   => __( 'Partner type', 'zd-humanitarian-hub' ),
				'options' => wp_list_pluck( $groups, 'label' ),
			);
		}
		ZD_Hub_Assets::use_front();
		return zd_hub_get_template_html( 'blocks/partners', array( 'groups' => $groups, 'filters' => $filters, 'args' => $a ) );
	}

	/**
	 * Team members grouped by unit. Only members with publication consent.
	 *
	 * @param array $a unit, showFilters.
	 * @return string
	 */
	public static function team( array $a = array() ) {
		$a = wp_parse_args( $a, array( 'unit' => '', 'showFilters' => true ) );
		$q = array(
			'post_type'      => ZD_Hub_Fields::MEMBER,
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'no_found_rows'  => true,
			'meta_query'     => array( array( 'key' => '_zd_team_consent', 'value' => '1' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'title',
			'order'          => 'ASC',
		);
		if ( $a['unit'] ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'zd_team_unit', 'field' => 'slug', 'terms' => sanitize_title( $a['unit'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$posts = array_values(
			array_filter(
				get_posts( apply_filters( 'zd_hub_team_query', $q, $a ) ),
				static function ( $p ) {
					return zd_hub_member_is_public( $p->ID );
				}
			)
		);
		usort(
			$posts,
			static function ( $x, $y ) {
				$ox = (int) ZD_Hub_Meta::get( $x->ID, '_zd_team_order' );
				$oy = (int) ZD_Hub_Meta::get( $y->ID, '_zd_team_order' );
				return $ox === $oy ? strcmp( $x->post_title, $y->post_title ) : $ox - $oy;
			}
		);

		$units  = get_terms( array( 'taxonomy' => 'zd_team_unit', 'hide_empty' => false, 'orderby' => 'term_order' ) );
		$groups = array();
		if ( ! is_wp_error( $units ) ) {
			foreach ( $units as $u ) {
				$groups[ $u->slug ] = array( 'label' => $u->name, 'posts' => array() );
			}
		}
		$groups['other'] = array( 'label' => __( 'Team', 'zd-humanitarian-hub' ), 'posts' => array() );
		foreach ( $posts as $p ) {
			$terms = get_the_terms( $p->ID, 'zd_team_unit' );
			$slug  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'other';
			$groups[ isset( $groups[ $slug ] ) ? $slug : 'other' ]['posts'][] = $p;
		}
		$groups = array_filter(
			$groups,
			static function ( $g ) {
				return ! empty( $g['posts'] );
			}
		);
		$filters = array();
		if ( $a['showFilters'] && count( $groups ) > 1 ) {
			$filters['unit'] = array( 'label' => __( 'Unit', 'zd-humanitarian-hub' ), 'options' => wp_list_pluck( $groups, 'label' ) );
		}
		ZD_Hub_Assets::use_front();
		return zd_hub_get_template_html( 'blocks/team', array( 'groups' => $groups, 'filters' => $filters, 'args' => $a ) );
	}

	/**
	 * Projects map (Leaflet loaded lazily, only when the map scrolls into view).
	 *
	 * @param array $a height, status, domain.
	 * @return string
	 */
	public static function map( array $a = array() ) {
		$a = wp_parse_args( $a, array( 'height' => 420, 'status' => '', 'domain' => '', 'zoom' => 0 ) );
		$q = array(
			'post_type'      => ZD_Hub_Fields::PROJECT,
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'AND',
				array( 'key' => '_humanitarian_project_latitude', 'compare' => 'EXISTS' ),
				array( 'key' => '_humanitarian_project_longitude', 'compare' => 'EXISTS' ),
			),
		);
		if ( $a['status'] ) {
			$q['meta_query'][] = array( 'key' => '_humanitarian_project_status', 'value' => sanitize_key( $a['status'] ) );
		}
		if ( $a['domain'] ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'zd_domain', 'field' => 'slug', 'terms' => sanitize_title( $a['domain'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$markers = array();
		foreach ( get_posts( apply_filters( 'zd_hub_map_query', $q, $a ) ) as $p ) {
			$lat = ZD_Hub_Meta::get( $p->ID, '_humanitarian_project_latitude' );
			$lng = ZD_Hub_Meta::get( $p->ID, '_humanitarian_project_longitude' );
			if ( '' === $lat || '' === $lng ) {
				continue;
			}
			$status    = zd_hub_project_status( $p->ID );
			$markers[] = array(
				'lat'    => (float) $lat,
				'lng'    => (float) $lng,
				'title'  => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
				'url'    => get_permalink( $p ),
				'status' => $status ? $status['label'] : '',
				'place'  => (string) ZD_Hub_Meta::get( $p->ID, '_humanitarian_project_location_description' ),
			);
		}
		if ( ! $markers ) {
			return '';
		}
		ZD_Hub_Assets::use_front();
		ZD_Hub_Assets::use_map();
		return zd_hub_get_template_html( 'blocks/map', array( 'markers' => $markers, 'args' => $a ) );
	}

	/**
	 * Filter bar markup (hidden until the script enables it).
	 *
	 * @param array  $filters facet => [label, options].
	 * @param string $target  id of the filtered list.
	 * @return string
	 */
	public static function filters( array $filters, $target ) {
		if ( ! $filters ) {
			return '';
		}
		ZD_Hub_Assets::use_filters();
		ob_start();
		?>
		<div class="zd-filters" data-zd-filters="<?php echo esc_attr( $target ); ?>" hidden>
			<?php foreach ( $filters as $facet => $f ) : ?>
				<div class="zd-filters__group" role="group" aria-label="<?php echo esc_attr( $f['label'] ); ?>">
					<span class="zd-filters__label" aria-hidden="true"><?php echo esc_html( $f['label'] ); ?></span>
					<button type="button" class="zd-filters__btn" data-facet="<?php echo esc_attr( $facet ); ?>" data-value="" aria-pressed="true"><?php esc_html_e( 'All', 'zd-humanitarian-hub' ); ?></button>
					<?php foreach ( $f['options'] as $value => $label ) : ?>
						<button type="button" class="zd-filters__btn" data-facet="<?php echo esc_attr( $facet ); ?>" data-value="<?php echo esc_attr( $value ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<p class="zd-filters__count" aria-live="polite" data-zd-count></p>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
