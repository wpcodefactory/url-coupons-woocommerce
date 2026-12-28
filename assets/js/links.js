/**
 * URL Coupons for WooCommerce - Make, copy and check links
 *
 * @version 1.9.0
 * @since   1.9.0
 *
 * @author  WPFactory
 */
jQuery( function ( $ ) {
	'use strict';

	var data  = window.alg_wc_url_coupons_links;
	var $body = $( document.body );

	// The value of a parameter. ":" and "," stay readable.
	function encode( value ) {
		return encodeURIComponent( value ).replace( /%3A/g, ':' ).replace( /%2C/g, ',' );
	}

	function build( page, params ) {
		var parts = page.split( '#' );
		var url   = parts.shift();
		$.each( params, function ( index, param ) {
			if ( '' !== param[ 1 ] ) {
				url += ( url.indexOf( '?' ) === -1 ? '?' : '&' ) + encode( param[ 0 ] ) + '=' + encode( param[ 1 ] );
			}
		} );
		return url + ( parts.length ? '#' + parts.join( '#' ) : '' );
	}

	// Copy.
	function copy( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text ).catch( function () {
				return copy_with_command( text );
			} );
		}
		return copy_with_command( text );
	}

	function copy_with_command( text ) {
		var $area = $( '<textarea readonly>' ).css( { position: 'fixed', top: 0, opacity: 0 } ).val( text ).appendTo( 'body' );
		$area[ 0 ].select();
		var is_copied = document.execCommand( 'copy' );
		$area.remove();
		return is_copied ? Promise.resolve() : Promise.reject();
	}

	$body.on( 'click', '.alg-wc-uc-copy', function ( e ) {
		var $button = $( this );
		var $target = $( '#' + $button.data( 'target' ) );
		var text    = $button.attr( 'data-link' ) || $target.val();
		e.preventDefault();
		e.stopPropagation();
		if ( ! text ) {
			return;
		}
		copy( text ).then( function () {
			var html = $button.data( 'html' ) || $button.html();
			$button.data( 'html', html ).css( 'min-width', $button.outerWidth() ).text( data.copied );
			clearTimeout( $button.data( 'timer' ) );
			$button.data( 'timer', setTimeout( function () {
				$button.html( html );
			}, 1500 ) );
		}, function () {
			$target.trigger( 'focus' ).trigger( 'select' );
		} );
	} );

	$body.on( 'focus', '.alg-wc-uc-link', function () {
		this.select();
	} );

	// Coupon screen: the link follows the code.
	var $title = $( '#title' );
	var $panel = $( '#alg-wc-uc-coupon-link' );
	if ( $panel.length && $title.length ) {
		var update_coupon = function () {
			var code = $.trim( $title.val() );
			$panel.val( code ? build( data.home_url, [ [ data.key, code ] ] ) : '' );
			$panel.closest( '.alg-wc-uc-coupon' ).find( '.alg-wc-uc-link-status' ).text( code ? '' : data.no_code );
		};
		$title.on( 'input change', update_coupon );
		// "Generate coupon code" button of WooCommerce.
		$body.on( 'click', '.generate-coupon-code', function () {
			setTimeout( update_coupon, 0 );
		} );
		update_coupon();
	}

	// Link maker.
	var $link = $( '#alg-wc-uc-link' );
	if ( $link.length ) {
		var update_link = function () {
			var page     = $( '#alg-wc-uc-page' ).val();
			var is_other = '' === page;
			var state    = { params: [ [ data.key, $.trim( $( '#alg-wc-uc-coupon' ).val() ) ] ], link: '' };
			var message  = '';
			$( '#alg-wc-uc-page-url' ).prop( 'hidden', ! is_other );
			if ( is_other ) {
				page = $.trim( $( '#alg-wc-uc-page-url' ).val() );
			}
			$body.trigger( 'alg_wc_uc_link_params', [ state ] );
			if ( '' === state.params[ 0 ][ 1 ] && ! state.has_products ) {
				message = data.no_code;
			} else if ( ! /^https?:\/\/[^\s\/]+/i.test( page ) ) {
				message = data.bad_page;
			} else {
				state.link = build( page, state.params );
			}
			$link.val( state.link );
			$link.closest( '.alg-wc-uc-result' ).find( '.alg-wc-uc-copy' ).prop( 'disabled', ! state.link );
			$( '.alg-wc-uc-maker .alg-wc-uc-link-status' ).text( message );
			$body.trigger( 'alg_wc_uc_link_changed', [ state.link ] );
		};
		$( '.alg-wc-uc-maker' ).on( 'input change', 'input, select', function () {
			if ( this !== $link[ 0 ] ) {
				update_link();
			}
		} );
		$body.on( 'alg_wc_uc_update_link', update_link );
		setTimeout( update_link, 0 );
	}

	// Check a link.
	var $button = $( '#alg-wc-uc-check-button' );
	var $field  = $( '#alg-wc-uc-check-link' );
	var $list   = $( '.alg-wc-uc-check-list' );
	function show( items ) {
		$list.empty();
		$.each( items, function ( index, item ) {
			$( '<li>' ).addClass( 'is-' + item.type ).text( item.text ).appendTo( $list );
		} );
	}
	$button.on( 'click', function () {
		$button.prop( 'disabled', true );
		show( [ { type: 'info', text: data.checking } ] );
		$.post( data.ajax_url, { action: 'alg_wc_url_coupons_check_link', nonce: data.nonce, link: $field.val() } )
			.done( function ( response ) {
				show( response && response.success ? response.data : [ { type: 'error', text: data.error } ] );
			} )
			.fail( function () {
				show( [ { type: 'error', text: data.error } ] );
			} )
			.always( function () {
				$button.prop( 'disabled', false );
			} );
	} );

	// Enter does the job of the field, it does not send the settings form.
	$( '.alg-wc-uc-maker, .alg-wc-uc-check' ).on( 'keydown', 'input', function ( e ) {
		if ( 'Enter' === e.key ) {
			e.preventDefault();
			if ( this === $field[ 0 ] ) {
				$button.trigger( 'click' );
			}
		}
	} );
} );
