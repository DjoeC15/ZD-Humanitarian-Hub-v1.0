/**
 * ZD Humanitarian Hub: projects map.
 * Leaflet (bundled in the plugin, no CDN) is only downloaded when a map
 * comes near the viewport. Popups are built with DOM text nodes (no HTML injection).
 */
( function () {
	'use strict';

	var cfg = window.zdHubMap || {};
	var loading = null;

	function loadLeaflet() {
		if ( window.L ) {
			return Promise.resolve( window.L );
		}
		if ( loading ) {
			return loading;
		}
		loading = new Promise( function ( resolve, reject ) {
			var css = document.createElement( 'link' );
			css.rel = 'stylesheet';
			css.href = cfg.leafletCss;
			document.head.appendChild( css );
			var js = document.createElement( 'script' );
			js.src = cfg.leafletJs;
			js.async = true;
			js.onload = function () { resolve( window.L ); };
			js.onerror = reject;
			document.head.appendChild( js );
		} );
		return loading;
	}

	function accent( node ) {
		var v = getComputedStyle( node ).getPropertyValue( '--zd-map-marker' ).trim();
		return v || '#1f5fb4';
	}

	function popup( m ) {
		var box = document.createElement( 'div' );
		var title = document.createElement( 'strong' );
		title.textContent = m.title;
		box.appendChild( title );
		var meta = [ m.status, m.place ].filter( Boolean ).join( ' · ' );
		if ( meta ) {
			var p = document.createElement( 'p' );
			p.className = 'zd-source';
			p.textContent = meta;
			box.appendChild( p );
		}
		var a = document.createElement( 'a' );
		a.href = m.url;
		a.textContent = cfg.viewLabel || 'View';
		box.appendChild( a );
		return box;
	}

	function draw( node ) {
		var markers;
		try {
			markers = JSON.parse( node.getAttribute( 'data-zd-map' ) || '[]' );
		} catch ( e ) {
			return;
		}
		if ( ! markers.length ) {
			return;
		}
		loadLeaflet().then( function ( L ) {
			var color = accent( node );
			var map = L.map( node, { scrollWheelZoom: false } );
			L.tileLayer( cfg.tiles, { maxZoom: 18, attribution: cfg.attribution } ).addTo( map );
			var bounds = [];
			markers.forEach( function ( m ) {
				L.circleMarker( [ m.lat, m.lng ], { radius: 8, color: color, weight: 2, fillColor: color, fillOpacity: 0.85 } )
					.bindPopup( popup( m ) )
					.addTo( map );
				bounds.push( [ m.lat, m.lng ] );
			} );
			var zoom = parseInt( node.getAttribute( 'data-zoom' ), 10 );
			if ( bounds.length === 1 || zoom ) {
				map.setView( bounds[ 0 ], zoom || 9 );
			} else {
				map.fitBounds( bounds, { padding: [ 32, 32 ] } );
			}
		} ).catch( function () {} );
	}

	function boot() {
		var nodes = document.querySelectorAll( '[data-zd-map]' );
		if ( ! nodes.length ) {
			return;
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			Array.prototype.forEach.call( nodes, draw );
			return;
		}
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( e.isIntersecting ) {
					io.unobserve( e.target );
					draw( e.target );
				}
			} );
		}, { rootMargin: '200px' } );
		Array.prototype.forEach.call( nodes, function ( n ) { io.observe( n ); } );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
