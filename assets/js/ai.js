/**
 * URL Coupons for WooCommerce - AI: writes the message for the link, nothing is saved or sent to customers
 *
 * @version 1.9.0
 * @since   1.9.0
 *
 * @author  WPFactory
 */
jQuery( function ( $ ) {
	'use strict';

	var data    = window.alg_wc_url_coupons_ai;
	var $card   = $( '.alg-wc-uc-ai' );
	var $button = $( '#alg-wc-uc-ai-write' );
	var $status = $( '.alg-wc-uc-ai-status' );

	$button.on( 'click', function () {
		$button.prop( 'disabled', true );
		$status.text( data.working );
		$.post( data.ajax_url, {
			action: 'alg_wc_url_coupons_ai_message',
			nonce: data.nonce,
			link: $( '#alg-wc-uc-link' ).val(),
			channel: $( '#alg-wc-uc-ai-channel' ).val(),
			note: $( '#alg-wc-uc-ai-note' ).val()
		} )
			.done( function ( response ) {
				var result = ( response && response.data ) || {};
				$status.text( result.message || data.error );
				if ( result.pill ) {
					$card.find( '.wpfactory-ai-pill' ).text( result.pill );
				}
				if ( response && response.success ) {
					$( '#alg-wc-uc-ai-text' ).val( result.text );
					$( '.alg-wc-uc-ai-answer' ).prop( 'hidden', false );
				} else if ( result.link ) {
					$status.append( ' ', $( '<a>' ).attr( 'href', result.link ).text( result.link_text ) );
				}
			} )
			.fail( function () {
				$status.text( data.error );
			} )
			.always( function () {
				$button.prop( 'disabled', false );
			} );
	} );

	// Enter asks the AI, it does not send the settings form.
	$( '#alg-wc-uc-ai-note' ).on( 'keydown', function ( e ) {
		if ( 'Enter' === e.key ) {
			e.preventDefault();
			if ( ! $button.prop( 'disabled' ) ) {
				$button.trigger( 'click' );
			}
		}
	} );
} );
