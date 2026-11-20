/**
 * ZD Humanitarian Hub: media pickers in meta boxes and term screens.
 * No jQuery dependency for our own code; wp.media is the core media modal.
 */
( function () {
	'use strict';

	var __ = window.wp && wp.i18n ? wp.i18n.__ : function ( s ) { return s; };

	function setup( wrap ) {
		var input = wrap.querySelector( 'input[type="hidden"]' );
		var pick = wrap.querySelector( '.zd-hub-media__pick' );
		var clear = wrap.querySelector( '.zd-hub-media__clear' );
		var multiple = wrap.getAttribute( 'data-multiple' ) === '1';
		var images = wrap.getAttribute( 'data-images' ) === '1' || multiple;
		var frame;

		function render( items ) {
			var gallery = wrap.querySelector( '.zd-hub-gallery' );
			var name = wrap.querySelector( '.zd-hub-media__name' );
			if ( gallery ) {
				gallery.textContent = '';
				items.forEach( function ( a ) {
					var img = document.createElement( 'img' );
					var size = a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail : a;
					img.src = size.url;
					img.alt = a.alt || '';
					img.width = 60;
					img.height = 60;
					gallery.appendChild( img );
				} );
			}
			if ( name ) {
				name.textContent = items.length ? ( items[ 0 ].filename || items[ 0 ].title || '' ) : '';
			}
		}

		pick.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( ! frame ) {
				var opts = {
					title: multiple ? __( 'Select photos', 'zd-humanitarian-hub' ) : __( 'Select a file', 'zd-humanitarian-hub' ),
					button: { text: __( 'Use', 'zd-humanitarian-hub' ) },
					multiple: multiple ? 'add' : false
				};
				if ( images ) {
					opts.library = { type: 'image' };
				}
				frame = wp.media( opts );
				frame.on( 'open', function () {
					var sel = frame.state().get( 'selection' );
					input.value.split( ',' ).filter( Boolean ).forEach( function ( id ) {
						var att = wp.media.attachment( id );
						att.fetch();
						sel.add( att );
					} );
				} );
				frame.on( 'select', function () {
					var items = frame.state().get( 'selection' ).toJSON();
					input.value = items.map( function ( a ) { return a.id; } ).join( ',' );
					render( items );
				} );
			}
			frame.open();
		} );

		if ( clear ) {
			clear.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				input.value = '';
				render( [] );
			} );
		}
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '.zd-hub-media' ), setup );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
