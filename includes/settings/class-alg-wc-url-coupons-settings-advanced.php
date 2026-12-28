<?php
/**
 * URL Coupons for WooCommerce - Advanced Section Settings
 *
 * @version 1.9.0
 * @since   1.6.0
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Settings_Advanced' ) ) :

	/**
	 * Alg_WC_URL_Coupons_Settings_Advanced class.
	 *
	 * @version 1.9.0
	 * @since   1.6.0
	 */
	class Alg_WC_URL_Coupons_Settings_Advanced extends Alg_WC_URL_Coupons_Settings_Section {

		/**
		 * Constructor.
		 *
		 * @version 1.6.0
		 * @since   1.6.0
		 */
		function __construct() {
			$this->id   = 'advanced';
			$this->desc = __( 'Advanced', 'url-coupons-for-woocommerce-by-algoritmika' );
			parent::__construct();
		}

		/**
		 * get_settings.
		 *
		 * The options that `alg_wc_url_coupons_settings` locks are only in the Pro version.
		 *
		 * @version 1.9.0
		 * @since   1.6.0
		 *
		 * @return array
		 */
		function get_settings() {
			return array(
				array(
					'title' => __( 'Advanced', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_advanced_options',
				),
				array(
					'title'         => __( 'Emptied carts', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'          => __( 'Keep the coupons when the cart is emptied', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'      => __( 'They are applied again when the customer adds a product.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_save_empty_cart',
					'default'       => 'no',
					'type'          => 'checkbox',
					'checkboxgroup' => 'start',
				),
				array(
					'desc'          => __( 'But not after an order', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'      => __( 'Recommended. Otherwise the customer gets the same discount on the next order too.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_save_empty_cart_skip_orders',
					'default'       => 'no',
					'type'          => 'checkbox',
					'checkboxgroup' => 'end',
				),
				array(
					'title'             => __( 'Clean address', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Part of the link. */
					'desc'              => sprintf( __( 'Remove %s from the address after the link is opened', 'url-coupons-for-woocommerce-by-algoritmika' ), '<code>add-to-cart</code>' ),
					'desc_tip'          => __( 'If the customer reloads the page, the product is not added again.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_remove_add_to_cart_key',
					'default'           => 'yes',
					'type'              => 'checkbox',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'    => __( 'Links that also add a product', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'Stay on the page of the link, also if WooCommerce or another plugin wants to open the cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'The coupon is applied in both cases.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_add_to_cart_action_force_coupon_redirect',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'    => __( 'WP Rocket', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'Do not cache the empty cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'Turn it on if you use WP Rocket and the cart looks empty after a customer opens a link and adds a product.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_wp_rocket_disable_cache_wc_empty_cart',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'         => __( 'Apple Pay and Google Pay on product pages', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'          => __( 'Show the price with the coupon: WooCommerce Stripe Gateway', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_payment_request_product_data[wc_stripe]',
					'default'       => 'no',
					'type'          => 'checkbox',
					'checkboxgroup' => 'start',
				),
				array(
					'desc'          => __( 'Show the price with the coupon: WooPayments', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_payment_request_product_data[wcpay]',
					'default'       => 'no',
					'type'          => 'checkbox',
					'checkboxgroup' => 'end',
				),
				array(
					'title'             => __( 'Reload the page', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Reload the page once in the browser when it has a coupon in the address', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'For stores where a cache or CDN swallows the coupon. Works best with "Remember coupons in" set to "Cookie".', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_javascript_reload',
					'default'           => 'no',
					'type'              => 'checkbox',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'             => __( 'Results of links', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Count the clicks, orders and sales of coupon links', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'Only numbers are saved, nothing about the visitors.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_link_results',
					'default'           => 'yes',
					'type'              => 'checkbox',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_advanced_options',
				),
				array(
					'title' => __( 'For Developers: When the Link Is Read', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'  => __( 'Change this only if another plugin gets in the way.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_main_hook_options',
				),
				array(
					'title'   => __( 'Hook', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'      => 'alg_wc_url_coupons_main_hook',
					'default' => 'wp_loaded',
					'type'    => 'select',
					'class'   => 'chosen_select',
					'options' => alg_wc_url_coupons()->core->get_possible_main_hooks(),
				),
				array(
					'title'    => __( 'Priority', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'Leave empty for the default priority.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_priority',
					'default'  => '',
					'type'     => 'number',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_main_hook_options',
				),
				array(
					'title' => __( 'Memory', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_data_storage_options',
				),
				array(
					'title'   => __( 'Remember coupons in', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'    => __( 'The cookie helps on stores with a strong page cache.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'      => 'alg_wc_url_coupons_data_storage_type',
					'default' => 'session',
					'type'    => 'select',
					'class'   => 'chosen_select',
					'options' => array(
						'session' => __( 'WooCommerce session', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'cookie'  => __( 'Cookie', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
				),
				array(
					'title'    => __( 'Extra cookie', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Cookie name. */
					'desc'     => sprintf( __( 'Set the cookie %s when a coupon link is opened', 'url-coupons-for-woocommerce-by-algoritmika' ), '<code>alg_wc_url_coupons</code>' ),
					'desc_tip' => __( 'For cache plugins that can skip visitors with a cookie.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_cookie_enabled',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'             => __( 'Cookies last', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Seconds. 1209600 is 14 days, also used if the field is empty.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_cookie_sec',
					'default'           => 1209600,
					'type'              => 'number',
					'custom_attributes' => array( 'min' => 1 ),
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_data_storage_options',
				),
			);
		}

	}

endif;

return new Alg_WC_URL_Coupons_Settings_Advanced();
