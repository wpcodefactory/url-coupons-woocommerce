<?php
/**
 * URL Coupons for WooCommerce - Functions.
 *
 * @version 1.9.0
 * @since   1.6.4
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'alg_wc_url_coupons_get_cookie_lifetime' ) ) {
	/**
	 * Get cookie lifetime, in seconds. An empty or wrong option gives the default, i.e. 14 days.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @return int
	 */
	function alg_wc_url_coupons_get_cookie_lifetime() {
		$lifetime = (int) get_option( 'alg_wc_url_coupons_cookie_sec', 1209600 );
		return ( $lifetime > 0 ? $lifetime : 1209600 );
	}
}

if ( ! function_exists( 'alg_wc_url_coupons_sanitize_url' ) ) {
	/**
	 * Clean an address that a merchant typed. Unlike `wc_clean()`, it keeps the encoded letters of other alphabets.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 *
	 * @param mixed $url Full or local address.
	 *
	 * @return string
	 */
	function alg_wc_url_coupons_sanitize_url( $url ) {
		return ( is_string( $url ) ? wp_sanitize_redirect( trim( wp_strip_all_tags( $url ) ) ) : '' );
	}
}

if ( ! function_exists( 'alg_wc_url_coupons_data_storage_get' ) ) {
	/**
	 * alg_wc_url_coupons_data_storage_get.
	 *
	 * @version 1.9.0
	 * @since   1.6.4
	 *
	 * @param string $key           Key.
	 * @param mixed  $default_value If it is a list, the result is always a list.
	 *
	 * @return mixed
	 */
	function alg_wc_url_coupons_data_storage_get( $key, $default_value = '' ) {
		$storage_type = apply_filters( 'alg_wc_url_coupons_data_storage_type', 'session' );
		$data         = $default_value;
		if ( 'session' === $storage_type && isset( WC()->session ) ) {
			$data = WC()->session->get( $key, $default_value );
		} elseif ( 'cookie' === $storage_type && isset( $_COOKIE[ $key ] ) && is_string( $_COOKIE[ $key ] ) ) {
			// Anything can be in a cookie.
			$data = json_decode( sanitize_text_field( wp_unslash( $_COOKIE[ $key ] ) ), true );
		}
		if ( is_array( $default_value ) ) {
			$data = ( is_array( $data ) ? array_values( array_filter( $data, 'is_string' ) ) : $default_value );
		}
		return $data;
	}
}

if ( ! function_exists( 'alg_wc_url_coupons_data_storage_set' ) ) {
	/**
	 * alg_wc_url_coupons_data_storage_set.
	 *
	 * @version 1.9.0
	 * @since   1.6.4
	 *
	 * @param string $key   Key.
	 * @param mixed  $value Value, null to remove.
	 */
	function alg_wc_url_coupons_data_storage_set( $key, $value ) {
		$storage_type = apply_filters( 'alg_wc_url_coupons_data_storage_type', 'session' );
		if ( 'session' === $storage_type && isset( WC()->session ) ) {
			WC()->session->set( $key, $value );
		} elseif ( 'cookie' === $storage_type ) {
			if ( is_null( $value ) ) {
				wc_setcookie( $key, wp_json_encode( $value ), 1 );
				unset( $_COOKIE[ $key ] );
			} else {
				wc_setcookie( $key, wp_json_encode( $value ), ( time() + alg_wc_url_coupons_get_cookie_lifetime() ) );
				$_COOKIE[ $key ] = wp_slash( wp_json_encode( $value ) ); // For the rest of this page load.
			}
		}
	}
}
