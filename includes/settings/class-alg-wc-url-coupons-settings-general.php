<?php
/**
 * URL Coupons for WooCommerce - General Section Settings
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Settings_General' ) ) :

	/**
	 * Alg_WC_URL_Coupons_Settings_General class.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 */
	class Alg_WC_URL_Coupons_Settings_General extends Alg_WC_URL_Coupons_Settings_Section {

		/**
		 * Constructor.
		 *
		 * @version 1.1.0
		 * @since   1.0.0
		 */
		function __construct() {
			$this->id   = '';
			$this->desc = __( 'General', 'url-coupons-for-woocommerce-by-algoritmika' );
			parent::__construct();
		}

		/**
		 * get_settings.
		 *
		 * The options that `alg_wc_url_coupons_settings` locks are only in the Pro version.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 *
		 * @return array
		 */
		function get_settings() {
			return array(
				array(
					'title' => __( 'Coupon Links', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_options',
				),
				array(
					'title'   => __( 'Coupon links', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'    => '<strong>' . __( 'Turn on', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</strong>',
					'id'      => 'alg_wc_url_coupons_enabled',
					'default' => 'yes',
					'type'    => 'checkbox',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_options',
				),
				array(
					'title' => __( 'General', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_general_options',
				),
				array(
					'title'    => __( 'Word in the link', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Example link. */
					'desc'     => '<p>' . sprintf( __( 'Links look like this: %s', 'url-coupons-for-woocommerce-by-algoritmika' ), '<code>' . esc_html( home_url( '/?' ) ) . '<strong>' . esc_html( get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' ) ) . '</strong>=couponcode</code>' ) . '</p>',
					'desc_tip' => __( 'If you change it, links that you already sent stop working. No other plugin may use the same word.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_key',
					'default'  => 'alg_apply_coupon',
					'type'     => 'text',
				),
				array(
					'title'         => __( 'Visitors', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'          => __( 'Remember visitors who are not logged in when they open a coupon link', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'      => __( 'Leave it on, or the coupon gets lost for guests.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_force_start_session',
					'default'       => 'yes',
					'type'          => 'checkbox',
					'checkboxgroup' => 'start',
				),
				array(
					'desc'          => __( 'Remember visitors on every page', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'      => __( 'Only if guests still lose the coupon, for example because of a page cache. Pages can get a bit slower.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'            => 'alg_wc_url_coupons_force_start_session_earlier',
					'default'       => 'no',
					'type'          => 'checkbox',
					'checkboxgroup' => 'end',
				),
				array(
					'title'             => __( 'Products of the coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Add the products of the coupon to the cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'For coupons of the type "Fixed product discount". If a product has options, the customer goes to its page to choose them.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_fixed_product_discount_add_products',
					'default'           => 'no',
					'type'              => 'checkbox',
					'checkboxgroup'     => 'start',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'desc'              => __( 'Empty the cart first', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'Only if the coupon is valid and has products.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_fixed_product_discount_add_products_emptycart',
					'default'           => 'no',
					'type'              => 'checkbox',
					'checkboxgroup'     => 'end',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_general_options',
				),
				array(
					'title' => __( 'Coupon Waits for the Cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_delay_coupon_options',
				),
				array(
					'title'    => __( 'Coupon waits for the cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'Keep the coupon until it can be used', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'For customers who open the link with an empty cart and shop later.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'    => __( 'When to apply it', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'As soon as the cart meets the conditions of the coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'Recommended. The coupon is applied at once if it fits the cart. If not, it waits for the right products or the minimum spend. The next two options are then not used.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_until_valid',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'    => __( 'If the cart has products already', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'What to do if there are products in the cart when the link is opened.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_non_empty_cart',
					'default'  => 'yes',
					'type'     => 'select',
					'class'    => 'chosen_select',
					'options'  => array(
						'yes'           => __( 'Wait for the next product', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'no'            => __( 'Apply the coupon at once', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'check_product' => __( 'Apply at once if the right product is in the cart ("Fixed product discount" coupons)', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
				),
				array(
					'title'    => __( 'Right product only', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'     => __( 'Wait until a product is added that the coupon is for', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip' => __( 'For coupons of the type "Fixed product discount".', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_check_product',
					'default'  => 'no',
					'type'     => 'checkbox',
				),
				array(
					'title'    => __( 'Message: coupon is saved', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Placeholder. */
					'desc_tip' => sprintf( __( 'Leave empty for no message. You can use %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), '%coupon_code%' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_notice[success]',
					'default'  => __( 'Coupon code applied successfully.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'     => 'textarea',
					'css'      => 'width:100%;',
				),
				array(
					'title'    => __( 'Message: coupon waits for the conditions', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Placeholder. */
					'desc_tip' => sprintf( __( 'Leave empty for no message. You can use %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), '%coupon_code%' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_notice[waiting]',
					/* translators: %coupon_code%: Placeholder, do not translate. */
					'default'  => __( 'Your coupon "%coupon_code%" is saved. It will be applied as soon as your cart meets its conditions.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'     => 'textarea',
					'css'      => 'width:100%;',
				),
				array(
					'title'    => __( 'Message: coupon is in the cart already', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Placeholder. */
					'desc_tip' => sprintf( __( 'Leave empty for no message. You can use %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), '%coupon_code%' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_notice[error_applied]',
					'default'  => __( 'Coupon code already applied!', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'     => 'textarea',
					'css'      => 'width:100%;',
				),
				array(
					'title'    => __( 'Message: no such coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Placeholder. */
					'desc_tip' => sprintf( __( 'Leave empty for no message. You can use %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), '%coupon_code%' ),
					'id'       => 'alg_wc_url_coupons_delay_coupon_notice[error_not_found]',
					/* translators: %coupon_code%: Placeholder, do not translate. */
					'default'  => __( 'Coupon "%coupon_code%" does not exist!', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'     => 'textarea',
					'css'      => 'width:100%;',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_delay_coupon_options',
				),
				array(
					'title' => __( 'Coupon Field', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'  => __( 'Hide the field where customers type a coupon code, so they do not leave to look for one.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_hide_coupon_options',
				),
				array(
					'title'   => __( 'Cart page', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'    => __( 'Hide the coupon field', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'      => 'alg_wc_url_coupons_cart_hide_coupon',
					'default' => 'no',
					'type'    => 'checkbox',
				),
				array(
					'title'   => __( 'Checkout page', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'    => __( 'Hide the coupon field', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'      => 'alg_wc_url_coupons_checkout_hide_coupon',
					'default' => 'no',
					'type'    => 'checkbox',
				),
				array(
					'title'   => __( 'When to hide it', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'      => 'alg_wc_url_coupons_hide_coupon_condition',
					'default' => 'always',
					'type'    => 'select',
					'options' => array(
						'url'    => __( 'Only if a coupon came from a link', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'always' => __( 'Always', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_hide_coupon_options',
				),
				array(
					'title' => __( 'Page After the Link', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_redirect_options',
				),
				array(
					'title'             => __( 'Send customers to', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'After the coupon is applied.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_redirect',
					'default'           => 'no',
					'type'              => 'select',
					'class'             => 'chosen_select',
					'options'           => array(
						'no'       => __( 'Stay on the page of the link', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'cart'     => __( 'Cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'checkout' => __( 'Checkout', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'custom'   => __( 'Another address', 'url-coupons-for-woocommerce-by-algoritmika' ),
					),
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'title'              => __( 'Another address', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'               => __( 'For example, /summer-sale/ or a full address. If it is empty, customers stay on the page of the link.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                 => 'alg_wc_url_coupons_redirect_custom_url',
					'default'            => '',
					'type'               => 'text',
					'css'                => 'width:100%;',
					'custom_attributes'  => apply_filters( 'alg_wc_url_coupons_settings', array( 'readonly' => 'readonly' ) ),
					'alg_wc_uc_sanitize' => 'alg_wc_url_coupons_sanitize_url',
				),
				array(
					'title'             => __( 'Address per coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc'              => __( 'Add an address field to every coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'desc_tip'          => __( 'The address of the coupon is used first.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'id'                => 'alg_wc_url_coupons_redirect_per_coupon',
					'default'           => 'no',
					'type'              => 'checkbox',
					'custom_attributes' => apply_filters( 'alg_wc_url_coupons_settings', array( 'disabled' => 'disabled' ) ),
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_redirect_options',
				),
				array(
					'title' => __( 'Messages Do Not Show?', 'url-coupons-for-woocommerce-by-algoritmika' ),
					/* translators: %s: Shortcode. */
					'desc'  => sprintf( __( 'Some pages, for example landing pages of page builders, do not show WooCommerce messages. Put %s on the page. It prints all WooCommerce messages, not only ours.', 'url-coupons-for-woocommerce-by-algoritmika' ), '<code>[alg_wc_url_coupons_print_notices]</code>' ),
					'type'  => 'title',
					'id'    => 'alg_wc_url_coupons_notes',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_url_coupons_notes',
				),
			);
		}

	}

endif;

return new Alg_WC_URL_Coupons_Settings_General();
