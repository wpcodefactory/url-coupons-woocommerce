<?php
/**
 * URL Coupons for WooCommerce - Links Section
 *
 * Tools only: there are no options here, and nothing is saved.
 *
 * @version 1.9.0
 * @since   1.9.0
 *
 * @author  WPFactory
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Settings_Links' ) ) :

	/**
	 * Alg_WC_URL_Coupons_Settings_Links class.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 */
	class Alg_WC_URL_Coupons_Settings_Links extends Alg_WC_URL_Coupons_Settings_Section {

		/**
		 * Constructor.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function __construct() {
			$this->id   = 'links';
			$this->desc = __( 'Links', 'url-coupons-for-woocommerce-by-algoritmika' );
			parent::__construct();
		}

		/**
		 * get_settings.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return array
		 */
		function get_settings() {
			return apply_filters(
				'alg_wc_url_coupons_links_section',
				array(
					array( 'type' => 'alg_wc_url_coupons_link_maker' ),
					array( 'type' => 'alg_wc_url_coupons_message' ),
					array( 'type' => 'alg_wc_url_coupons_link_check' ),
				)
			);
		}

	}

endif;

return new Alg_WC_URL_Coupons_Settings_Links();
