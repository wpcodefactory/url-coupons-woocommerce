<?php
/**
 * URL Coupons for WooCommerce - Notices Section Settings
 *
 * @version 1.9.0
 * @since   1.6.0
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Settings_Notices' ) ) :

	/**
	 * Alg_WC_URL_Coupons_Settings_Notices class.
	 *
	 * @version 1.9.0
	 * @since   1.6.0
	 */
	class Alg_WC_URL_Coupons_Settings_Notices extends Alg_WC_URL_Coupons_Settings_Section {

		/**
		 * Constructor.
		 *
		 * @version 1.6.0
		 * @since   1.6.0
		 */
		function __construct() {
			$this->id   = 'notices';
			$this->desc = __( 'Notices', 'url-coupons-for-woocommerce-by-algoritmika' );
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
					'title' => __( 'Messages', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_notice_options',
				),
				array(
					'title'    => __( 'Empty cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'Show the message later, when there is a product in the cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'It is about the WooCommerce message "Coupon code applied successfully."', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_delay_notice',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'             => __( 'Your own message', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'Shown when a link applies a coupon. Leave empty for no message.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice',
					'default'           => '',
					'type'              => 'textarea',
					'css'               => 'width:100%;',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'readonly' => 'readonly' ) ),
				),
				array(
					'title'             => __( 'Message per coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Add a message field to every coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice_per_coupon',
					'default'           => 'no',
					'type'              => 'checkbox',
					'checkboxgroup'     => 'start',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'desc'              => __( 'Show it instead of your own message above', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'If it is off, customers see both.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice_per_coupon_override',
					'default'           => 'no',
					'type'              => 'checkbox',
					'checkboxgroup'     => 'end',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'             => __( 'WooCommerce message', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Replace it with your message', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'Only for coupons that come from a link. Coupons that customers type themselves keep the WooCommerce message.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice_remove_default',
					'default'           => 'no',
					'type'              => 'checkbox',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'             => __( 'If there are several messages', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice_method',
					'default'           => 'add',
					'type'              => 'select',
					'class'             => 'chosen_select',
					'options'           => array(
						'add'    => __( 'Show each one separately', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'append' => __( 'Join them in one message', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'             => __( 'Look of the message', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'For separate messages.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_notice_type',
					'default'           => 'success',
					'type'              => 'select',
					'class'             => 'chosen_select',
					'options'           => array(
						'success' => __( 'Success', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'error'   => __( 'Error', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'notice'  => __( 'Information', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'              => __( 'Between the messages', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'           => __( 'For joined messages. HTML is allowed, for example <br> for a new line.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                 => 'alg_wc_url_coupons_notice_glue',
					'default'            => '<br>',
					'type'               => 'text',
					'custom_attributes'  => apply_filters( 'alg_wc_url_coupons_settings', array( 'readonly' => 'readonly' ) ),
					'alg_wc_uc_sanitize' => 'wp_kses_post',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_notice_options',
				),
			);
		}

	}

endif;

return new Alg_WC_URL_Coupons_Settings_Notices();
