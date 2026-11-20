/**
 * ZD Humanitarian Hub: editor side of the dynamic blocks.
 * No build step: plain ES5 using the wp.* globals. The front end is rendered in PHP;
 * the editor shows a server-side preview and a few settings.
 */
( function ( wp, cfg ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;
	var useSelect = wp.data.useSelect;

	cfg = cfg || { statuses: {}, types: {} };

	function options( map, emptyLabel ) {
		var out = [ { value: '', label: emptyLabel } ];
		Object.keys( map || {} ).forEach( function ( k ) {
			out.push( { value: k, label: map[ k ] } );
		} );
		return out;
	}

	function termOptions( taxonomy, emptyLabel ) {
		return useSelect( function ( select ) {
			var terms = select( 'core' ).getEntityRecords( 'taxonomy', taxonomy, { per_page: 100, hide_empty: false } ) || [];
			return [ { value: '', label: emptyLabel } ].concat( terms.map( function ( t ) {
				return { value: t.slug, label: t.name };
			} ) );
		}, [ taxonomy ] );
	}

	function filtersToggle( props ) {
		return el( c.ToggleControl, {
			label: __( 'Show filters', 'zd-humanitarian-hub' ),
			checked: !! props.attributes.showFilters,
			onChange: function ( v ) { props.setAttributes( { showFilters: v } ); }
		} );
	}

	function numberControl( props, key, label, min, max ) {
		return el( c.RangeControl, {
			label: label,
			value: props.attributes[ key ],
			min: min,
			max: max,
			onChange: function ( v ) { var o = {}; o[ key ] = v || min; props.setAttributes( o ); }
		} );
	}

	function selectControl( props, key, label, opts ) {
		return el( c.SelectControl, {
			label: label,
			value: props.attributes[ key ],
			options: opts,
			onChange: function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); }
		} );
	}

	var panels = {
		'zd/projects': function ( props ) {
			return [
				numberControl( props, 'number', __( 'Number of projects', 'zd-humanitarian-hub' ), 1, 100 ),
				selectControl( props, 'status', __( 'Status', 'zd-humanitarian-hub' ), options( cfg.statuses, __( 'All', 'zd-humanitarian-hub' ) ) ),
				selectControl( props, 'domain', __( 'Domain', 'zd-humanitarian-hub' ), termOptions( 'zd_domain', __( 'All', 'zd-humanitarian-hub' ) ) ),
				selectControl( props, 'region', __( 'Region', 'zd-humanitarian-hub' ), termOptions( 'project_region', __( 'All', 'zd-humanitarian-hub' ) ) ),
				filtersToggle( props )
			];
		},
		'zd/project-facts': function ( props ) {
			return [
				el( c.TextControl, {
					label: __( 'Project ID (empty = current project)', 'zd-humanitarian-hub' ),
					type: 'number',
					value: props.attributes.postId || '',
					onChange: function ( v ) { props.setAttributes( { postId: parseInt( v, 10 ) || 0 } ); }
				} )
			];
		},
		'zd/reports': function ( props ) {
			return [
				numberControl( props, 'number', __( 'Number of documents', 'zd-humanitarian-hub' ), 1, 200 ),
				selectControl( props, 'category', __( 'Type', 'zd-humanitarian-hub' ), termOptions( 'report_category', __( 'All', 'zd-humanitarian-hub' ) ) ),
				filtersToggle( props )
			];
		},
		'zd/partners': function ( props ) {
			return [
				selectControl( props, 'type', __( 'Partner type', 'zd-humanitarian-hub' ), options( cfg.types, __( 'All', 'zd-humanitarian-hub' ) ) ),
				filtersToggle( props )
			];
		},
		'zd/team': function ( props ) {
			return [
				selectControl( props, 'unit', __( 'Unit', 'zd-humanitarian-hub' ), termOptions( 'zd_team_unit', __( 'All', 'zd-humanitarian-hub' ) ) ),
				filtersToggle( props )
			];
		},
		'zd/map': function ( props ) {
			return [
				numberControl( props, 'height', __( 'Height (px)', 'zd-humanitarian-hub' ), 240, 900 ),
				selectControl( props, 'status', __( 'Status', 'zd-humanitarian-hub' ), options( cfg.statuses, __( 'All', 'zd-humanitarian-hub' ) ) ),
				selectControl( props, 'domain', __( 'Domain', 'zd-humanitarian-hub' ), termOptions( 'zd_domain', __( 'All', 'zd-humanitarian-hub' ) ) )
			];
		}
	};

	Object.keys( panels ).forEach( function ( name ) {
		registerBlockType( name, {
			edit: function ( props ) {
				var blockProps = useBlockProps();
				var attrs = props.attributes;
				if ( name === 'zd/project-facts' && ! attrs.postId && props.context && props.context.postId ) {
					attrs = Object.assign( {}, attrs, { postId: props.context.postId } );
				}
				return el( 'div', blockProps,
					el( InspectorControls, null,
						el( c.PanelBody, { title: __( 'Settings', 'zd-humanitarian-hub' ), initialOpen: true }, panels[ name ]( props ) )
					),
					el( ServerSideRender, {
						block: name,
						attributes: attrs,
						EmptyResponsePlaceholder: function () {
							return el( c.Placeholder, { label: __( 'Nothing to display yet', 'zd-humanitarian-hub' ) },
								__( 'This block shows content once it has been published (and, for the team, once consent is given).', 'zd-humanitarian-hub' ) );
						}
					} )
				);
			},
			save: function () {
				return null;
			}
		} );
	} );
}( window.wp, window.zdHubEditor ) );
