/**
 * ZD Humanitarian Hub: client-side filters for project, report, partner and team lists.
 * Progressive enhancement: without JavaScript every item stays visible and the
 * filter bar stays hidden. Buttons use aria-pressed; the result count is announced.
 */
( function () {
	'use strict';

	var _n = window.wp && wp.i18n ? wp.i18n._n : function ( s, p, n ) { return n === 1 ? s : p; };
	var sprintf = window.wp && wp.i18n ? wp.i18n.sprintf : function ( s, n ) { return s.replace( '%d', n ); };

	function init( bar ) {
		var list = document.getElementById( bar.getAttribute( 'data-zd-filters' ) );
		if ( ! list ) {
			return;
		}
		var items = list.querySelectorAll( '[data-zd-item]' );
		var count = bar.querySelector( '[data-zd-count]' );
		var active = {};

		function apply() {
			var shown = 0;
			Array.prototype.forEach.call( items, function ( item ) {
				var ok = Object.keys( active ).every( function ( facet ) {
					if ( ! active[ facet ] ) {
						return true;
					}
					var values = ( item.getAttribute( 'data-f-' + facet ) || '' ).split( ' ' );
					return values.indexOf( active[ facet ] ) !== -1;
				} );
				item.hidden = ! ok;
				if ( ok ) {
					shown++;
				}
			} );
			if ( count ) {
				/* translators: %d: number of results */
				count.textContent = sprintf( _n( '%d result', '%d results', shown, 'zd-humanitarian-hub' ), shown );
			}
		}

		bar.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( 'button[data-facet]' );
			if ( ! btn ) {
				return;
			}
			var facet = btn.getAttribute( 'data-facet' );
			active[ facet ] = btn.getAttribute( 'data-value' );
			Array.prototype.forEach.call( bar.querySelectorAll( 'button[data-facet="' + facet + '"]' ), function ( b ) {
				b.setAttribute( 'aria-pressed', b === btn ? 'true' : 'false' );
			} );
			apply();
		} );

		bar.hidden = false;
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-zd-filters]' ), init );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
