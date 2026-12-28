<?php
/**
 * URL Coupons for WooCommerce - Core Class.
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Core' ) ) :

	class Alg_WC_URL_Coupons_Core {

		/**
		 * $priority.
		 *
		 * @version 1.7.7
		 * @since   1.7.7
		 */
		public $priority;

		/**
		 * Is a coupon of a link being applied right now?
		 *
		 * @since 1.9.0
		 *
		 * @var bool
		 */
		public $is_applying = false;

		/**
		 * Was the link of this page load handled already?
		 *
		 * @since 1.9.0
		 *
		 * @var bool
		 */
		public $is_processed = false;

		/**
		 * How many coupons of the same link are still to be finished.
		 *
		 * @since 1.9.0
		 *
		 * @var int
		 */
		public $pending_coupons = 0;

		/**
		 * Constructor.
		 *
		 * @version 1.8.4
		 * @since   1.0.0
		 *
		 * @todo    [next] (feature) multiple keys, e.g. `apply_coupon,coupon`
		 * @todo    [maybe] (dev) hide coupons: maybe it's safer to hide coupons with CSS instead of using filter
		 */
		function __construct() {

			if ( 'yes' === get_option( 'alg_wc_url_coupons_enabled', 'yes' ) ) {

				// Apply URL coupon.
				$priority_option = get_option( 'alg_wc_url_coupons_priority', '' );
				$this->priority  = ( $priority_option !== '' ) ? (int) $priority_option : PHP_INT_MAX;
				add_action( 'init', array( $this, 'setup_url_coupon_hooks' ), $this->priority );

				// Force session.
				add_action( 'alg_wc_url_coupons_before_coupon_applied', array( $this, 'maybe_force_start_session' ), 10 );
				add_action( 'init', array( $this, 'maybe_force_start_session_everywhere' ), 10 );
				// Set additional cookie.
				add_action( 'alg_wc_url_coupons_before_coupon_applied', array( $this, 'maybe_set_additional_cookie' ), 11 );
				// Delay coupon.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_delay_coupon', 'no' ) ) {
					add_action( 'woocommerce_add_to_cart', array( $this, 'apply_delayed_coupon' ), PHP_INT_MAX, 6 );
				}
				// Delay notice.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_delay_notice', 'no' ) ) {
					add_action( 'alg_wc_url_coupons_coupon_applied', array( $this, 'delay_notice' ), 10, 3 );
					add_action( 'wp_head', array( $this, 'display_delayed_notice' ) );
				}
				// Hide coupons.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_cart_hide_coupon', 'no' ) ) {
					add_filter( 'woocommerce_coupons_enabled', array( $this, 'hide_coupon_field_on_cart' ), PHP_INT_MAX );
				}
				if ( 'yes' === get_option( 'alg_wc_url_coupons_checkout_hide_coupon', 'no' ) ) {
					add_filter( 'woocommerce_coupons_enabled', array( $this, 'hide_coupon_field_on_checkout' ), PHP_INT_MAX );
				}
				add_action( 'alg_wc_url_coupons_coupon_applied', array( $this, 'save_applied_coupon' ), 10, 3 );
				add_action( 'woocommerce_removed_coupon', array( $this, 'remove_coupon' ), 10, 3 );

				// Force coupon redirect.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_add_to_cart_action_force_coupon_redirect', 'no' ) ) {
					add_filter( 'woocommerce_add_to_cart_redirect', array( $this, 'add_to_cart_action_force_coupon_redirect' ), PHP_INT_MAX, 2 );
				} else {
					// The coupon must not get lost when WooCommerce redirects after adding the product.
					add_filter( 'woocommerce_add_to_cart_redirect', array( $this, 'keep_coupon_on_add_to_cart_redirect' ), PHP_INT_MAX );
				}
				// Coupons that wait until the cart meets their conditions.
				add_action( 'woocommerce_add_to_cart', array( $this, 'apply_held_coupons' ), PHP_INT_MAX );
				add_action( 'woocommerce_after_cart_item_quantity_update', array( $this, 'apply_held_coupons' ), PHP_INT_MAX );
				// WP Rocket: Disable empty cart caching.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_wp_rocket_disable_cache_wc_empty_cart', 'no' ) ) {
					add_filter( 'rocket_cache_wc_empty_cart', '__return_false', PHP_INT_MAX );
				}
				// Save coupons on empty cart.
				if ( 'yes' === get_option( 'alg_wc_url_coupons_save_empty_cart', 'no' ) ) {
					add_action( 'woocommerce_before_cart_emptied', array( $this, 'save_empty_cart_coupons' ) );
					add_action( 'woocommerce_add_to_cart', array( $this, 'apply_empty_cart_coupons' ), PHP_INT_MAX, 6 );
				}
				// Payment request product data: WooCommerce Stripe Gateway, WooCommerce Payments.
				$payment_request_product_data_options = get_option( 'alg_wc_url_coupons_payment_request_product_data', array() );
				foreach ( array( 'wc_stripe', 'wcpay' ) as $gateway ) {
					if ( isset( $payment_request_product_data_options[ $gateway ] ) && 'yes' === $payment_request_product_data_options[ $gateway ] ) {
						add_filter( $gateway . '_payment_request_product_data', array( $this, 'payment_request_product_data' ), PHP_INT_MAX, 2 );
					}
				}
				// Shortcodes.
				add_shortcode( 'alg_wc_url_coupons_translate', array( $this, 'translate_shortcode' ) );
				add_shortcode( 'alg_wc_url_coupons_print_notices', array( $this, 'print_notices' ) );
				// Data storage.
				add_filter( 'alg_wc_url_coupons_data_storage_type', array( $this, 'set_data_storage_type' ) );
			}
		}

		/**
		 * setup_url_coupon_hooks.
		 *
		 * @version 1.7.7
		 * @since   1.7.7
		 */
		function setup_url_coupon_hooks() {
			foreach ( array_keys( $this->get_possible_main_hooks() ) as $main_hook ) {
				if ( 'init' !== $main_hook ) {
					add_action( $main_hook, array( $this, 'apply_url_coupon_on_main_hook_triggered' ), $this->priority );
				} else {
					$this->apply_url_coupon_on_main_hook_triggered();
				}
			}
		}

		/**
		 * set_data_storage_type.
		 *
		 * @version 1.6.4
		 * @since   1.6.4
		 *
		 * @param $type
		 *
		 * @return string
		 */
		function set_data_storage_type( $type ) {
			$type = get_option( 'alg_wc_url_coupons_data_storage_type', 'session' );
			return $type;
		}

		/**
		 * payment_request_product_data.
		 *
		 * @version 1.9.0
		 * @since   1.6.2
		 *
		 * @see     https://github.com/woocommerce/woocommerce-gateway-stripe/blob/5.8.1/includes/payment-methods/class-wc-stripe-payment-request.php#L451
		 * @see     https://github.com/Automattic/woocommerce-payments/blob/3.4.0/includes/class-wc-payments-payment-request-button-handler.php#L289
		 */
		function payment_request_product_data( $data, $product ) {
			if ( ! empty( $data['total']['amount'] ) && $data['total']['amount'] > 0 && $this->is_cart_ready() ) {
				$applied_coupons = WC()->cart->get_applied_coupons();
				if ( ! empty( $applied_coupons ) ) {
					// The amount is in the smallest unit of the currency, i.e. in cents, except for currencies that have none.
					$currencies_without_cents = array( 'BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF' );
					$multiplier               = ( in_array( get_woocommerce_currency(), $currencies_without_cents, true ) ? 1 : 100 );
					$total_discounts          = 0;
					foreach ( $applied_coupons as $coupon_code ) {
						$coupon = new WC_Coupon( $coupon_code );
						if ( $coupon && $coupon->is_valid_for_product( $product ) ) {
							$total_discounts += $coupon->get_discount_amount( (float) $product->get_price() ) * $multiplier;
						}
					}
					$total_discounts = min( (int) round( $total_discounts ), $data['total']['amount'] );
					if ( 0 !== $total_discounts ) {
						$data['total']['amount'] -= $total_discounts;
						$data['displayItems'][]   = array(
							'label'  => esc_html(
								( 'wc_stripe_payment_request_product_data' === current_filter() ?
									__( 'Discount', 'woocommerce-gateway-stripe' ) :
									__( 'Discount', 'woocommerce-payments' ) )
							),
							'amount' => $total_discounts,
						);
					}
				}
			}
			return $data;
		}

		/**
		 * save_empty_cart_coupons.
		 *
		 * @version 1.9.0
		 * @since   1.6.1
		 *
		 * @todo    [next] (dev) merge this with `WC()->session->set( 'alg_wc_url_coupons', ... )`?
		 */
		function save_empty_cart_coupons( $clear_persistent_cart ) {
			if ( 'yes' === get_option( 'alg_wc_url_coupons_save_empty_cart_skip_orders', 'no' ) && $this->is_cart_emptied_by_order() ) {
				return;
			}
			$coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_empty_cart', array() );
			alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_empty_cart', array_unique( array_merge( $coupons, WC()->cart->applied_coupons ) ) );
		}

		/**
		 * Is the cart being emptied because the order was placed?
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return bool
		 */
		function is_cart_emptied_by_order() {
			if (
				did_action( 'woocommerce_checkout_order_processed' ) ||
				did_action( 'woocommerce_store_api_checkout_order_processed' ) ||
				did_action( 'woocommerce_payment_complete' )
			) {
				return true;
			}
			// "Order received" page.
			global $wp;
			if ( ! empty( $wp->query_vars['order-received'] ) ) {
				return true;
			}
			// The customer came back from the page of a payment provider.
			$order_id = ( isset( WC()->session ) ? absint( WC()->session->get( 'order_awaiting_payment' ) ) : 0 );
			$order    = ( $order_id ? wc_get_order( $order_id ) : false );
			return ( $order && $order->has_status( array( 'processing', 'completed', 'on-hold' ) ) );
		}

		/**
		 * apply_empty_cart_coupons.
		 *
		 * @version 1.6.4
		 * @since   1.6.1
		 *
		 * @todo    [next] (dev) use `$this->apply_coupon()`?
		 * @todo    [next] (feature) apply only applicable coupons, e.g. `fixed_product`, etc.
		 */
		function apply_empty_cart_coupons( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
			$coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_empty_cart', array() );
			if ( ! empty( $coupons ) ) {
				alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_empty_cart', null );
				foreach ( $coupons as $coupon ) {
					WC()->cart->apply_coupon( $coupon );
				}
			}
		}

		/**
		 * translate_shortcode.
		 *
		 * @version 1.7.8
		 * @since   1.5.4
		 */
		function translate_shortcode( $atts, $content = '' ) {
			// E.g.: `[alg_wc_url_coupons_translate lang="EN,DE" lang_text="Text for EN & DE" not_lang_text="Text for other languages"]`
			if ( isset( $atts['lang_text'] ) && isset( $atts['not_lang_text'] ) && ! empty( $atts['lang'] ) ) {
				return ( ! defined( 'ICL_LANGUAGE_CODE' ) || ! in_array( strtolower( ICL_LANGUAGE_CODE ), array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ) ) ) ?
					wp_kses_post( $atts['not_lang_text'] ) : wp_kses_post( $atts['lang_text'] );
			}
			// E.g.: `[alg_wc_url_coupons_translate lang="EN,DE"]Text for EN & DE[/alg_wc_url_coupons_translate][alg_wc_url_coupons_translate not_lang="EN,DE"]Text for other languages[/alg_wc_url_coupons_translate]`
			return (
				( ! empty( $atts['lang'] ) && ( ! defined( 'ICL_LANGUAGE_CODE' ) || ! in_array( strtolower( ICL_LANGUAGE_CODE ), array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ) ) ) ) ||
				( ! empty( $atts['not_lang'] ) && defined( 'ICL_LANGUAGE_CODE' ) && in_array( strtolower( ICL_LANGUAGE_CODE ), array_map( 'trim', explode( ',', strtolower( $atts['not_lang'] ) ) ) ) )
			) ? '' : wp_kses_post( $content );
		}

		/**
		 * print_notices.
		 *
		 * @version 1.8.4
		 * @since   1.4.0
		 */
		function print_notices( $atts, $content = '' ) {
			return ( function_exists( 'wc_print_notices' ) ? wc_print_notices( true ) : '' );
		}

		/**
		 * apply_delayed_coupon.
		 *
		 * @version 1.9.0
		 * @since   1.5.0
		 *
		 * @todo    [now] (dev) `$left_coupons`: `fixed_cart` type?
		 * @todo    [next] (dev) `$left_coupons`: `percent` type?
		 * @todo    [maybe] (dev) `$left_coupons`: `$coupon->is_valid_for_product()`: 2nd param?
		 * @todo    [now] (dev) `$left_coupons`: `$coupon->is_valid_for_cart()`?
		 */
		function apply_delayed_coupon( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
			$coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons', array() );
			if ( ! empty( $coupons ) ) {
				$left_coupons = array();
				$key          = get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' );
				foreach ( $coupons as $coupon_code ) {
					if (
						'yes' === get_option( 'alg_wc_url_coupons_delay_coupon_check_product', 'no' ) &&
						( $product = wc_get_product( $variation_id ? $variation_id : $product_id ) ) &&
						( $coupon_id = wc_get_coupon_id_by_code( $coupon_code ) ) && ( $coupon = new WC_Coupon( $coupon_id ) ) &&
						$coupon->is_type( 'fixed_product' ) && ! $coupon->is_valid_for_product( $product )
					) {
						$left_coupons[] = $coupon_code;
					} elseif ( true !== $this->apply_coupon( $coupon_code, $key ) && $this->is_coupon_usable( $coupon_code ) && ! WC()->cart->has_discount( $coupon_code ) ) {
						$this->hold_coupon( $coupon_code ); // It does not fit the cart yet. The customer saw the reason once.
					}
				}
				alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons', ( ! empty( $left_coupons ) ? $left_coupons : null ) );
			}
		}

		/**
		 * Is there a cart to work with? There is none in the admin, in the REST API and in cron jobs.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return bool
		 */
		function is_cart_ready() {
			return ( function_exists( 'WC' ) && isset( WC()->cart ) && is_a( WC()->cart, 'WC_Cart' ) );
		}

		/**
		 * Can the coupon be used at all? I.e. it exists, is not expired, and is not used up.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Coupon code.
		 *
		 * @return bool
		 */
		function is_coupon_usable( $coupon_code ) {
			$coupon_id = wc_get_coupon_id_by_code( $coupon_code );
			$coupon    = ( $coupon_id ? new WC_Coupon( $coupon_id ) : false );
			if ( ! $coupon || ! wc_coupons_enabled() ) {
				return false;
			}
			if ( $coupon->get_date_expires() && time() > $coupon->get_date_expires()->getTimestamp() ) {
				return false;
			}
			if ( $coupon->get_usage_limit() > 0 && $coupon->get_usage_count() >= $coupon->get_usage_limit() ) {
				return false;
			}
			return true;
		}

		/**
		 * Would WooCommerce accept the coupon for the cart as it is now?
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Coupon code.
		 *
		 * @return bool
		 */
		function is_coupon_valid_for_cart( $coupon_code ) {
			WC()->cart->calculate_totals(); // The minimum spend is checked against the totals.
			$discounts = new WC_Discounts( WC()->cart );
			return ( true === $discounts->is_coupon_valid( new WC_Coupon( $coupon_code ) ) );
		}

		/**
		 * Keep the coupon until the cart meets its conditions.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Coupon code.
		 */
		function hold_coupon( $coupon_code ) {
			$coupons   = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_held', array() );
			$coupons[] = wc_format_coupon_code( $coupon_code );
			alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_held', array_values( array_unique( $coupons ) ) );
		}

		/**
		 * Apply the coupons that wait, if the cart now meets their conditions. The others keep waiting, without a message.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function apply_held_coupons() {
			static $is_running = false;
			if ( $is_running || ! $this->is_cart_ready() ) {
				return;
			}
			$coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_held', array() );
			if ( empty( $coupons ) ) {
				return;
			}
			$is_running   = true;
			$left_coupons = array();
			foreach ( $coupons as $coupon_code ) {
				if ( ! $this->is_coupon_usable( $coupon_code ) || WC()->cart->has_discount( $coupon_code ) ) {
					continue;
				}
				if ( ! $this->is_coupon_valid_for_cart( $coupon_code ) ) {
					$left_coupons[] = $coupon_code;
					continue;
				}
				$this->apply_coupon( $coupon_code, get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' ) );
			}
			alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_held', ( ! empty( $left_coupons ) ? $left_coupons : null ) );
			$is_running = false;
		}

		/**
		 * Check if the condition to hide coupons is met.
		 *
		 * @return bool Whether the condition to hide coupons is met.
		 *
		 * @since 1.6.7
		 * @version 1.9.0
		 */
		function is_hide_condition_met() {
			// Get the hide condition from the plugin settings.
			$hide_condition = get_option( 'alg_wc_url_coupons_hide_coupon_condition', 'always' );

			// Check if the hide condition is 'always'.
			if ( 'always' === $hide_condition ) {
				return true;
			} elseif ( 'url' === $hide_condition && $this->is_cart_ready() ) {
				// Only hide the coupon field if a coupon applied via URL is still in the cart.
				$applied_coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_applied_coupons', array() );
				$applied_coupons = array_map( 'wc_format_coupon_code', $applied_coupons );
				if ( array_intersect( $applied_coupons, WC()->cart->get_applied_coupons() ) ) {
					return true;
				}
			}

			// Return false if none of the conditions are met.
			return false;
		}

		/**
		 * Save the applied coupon to the data storage.
		 *
		 * @param string $coupon_code The code of the applied coupon.
		 *
		 * @since 1.6.7
		 * @version 1.9.0
		 */
		function save_applied_coupon( $coupon_code ) {
			$coupon_code     = wc_format_coupon_code( $coupon_code ); // The same way as in the cart, e.g. in lower case.
			$applied_coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_applied_coupons', array() );
			if ( ! in_array( $coupon_code, $applied_coupons, true ) ) {
				$applied_coupons[] = $coupon_code;
				// Set the applied coupons data to the data storage.
				alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_applied_coupons', $applied_coupons );
			}
		}

		/**
		 * Remove the coupon from the data storage.
		 *
		 * @param string $removed_coupon_code The code of the removed coupon.
		 *
		 * @since   1.6.7
		 * @version 1.9.0
		 */
		function remove_coupon( $removed_coupon_code ) {
			$applied_coupons = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons_applied_coupons', array() );
			$left_coupons    = array_values( array_diff( array_map( 'wc_format_coupon_code', $applied_coupons ), array( wc_format_coupon_code( $removed_coupon_code ) ) ) );
			if ( count( $left_coupons ) !== count( $applied_coupons ) ) {
				// Set the updated applied coupons data to the data storage.
				alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons_applied_coupons', $left_coupons );
			}
		}

		/**
		 * add_to_cart_action_force_coupon_redirect.
		 *
		 * @version 1.8.3
		 * @since   1.3.2
		 */
		function add_to_cart_action_force_coupon_redirect( $url, $adding_to_cart ) {
			$key = get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return ( isset( $_GET[ $key ] ) ? remove_query_arg( 'add-to-cart' ) : $url );
		}

		/**
		 * Carry the coupon to the page where WooCommerce sends the shopper after adding the product.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $url URL, empty if there is no redirect.
		 *
		 * @return string
		 */
		function keep_coupon_on_add_to_cart_redirect( $url ) {
			$coupon_code = $this->get_url_coupon_code();
			if ( '' === $coupon_code || $this->is_processed ) {
				return $url;
			}
			if ( ! $url && 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ) {
				$url = wc_get_cart_url();
			}
			return ( $url ? add_query_arg( get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' ), rawurlencode( $coupon_code ), $url ) : $url );
		}

		/**
		 * Get the coupon code from the URL.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		function get_url_coupon_code() {
			$key = get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return ( isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '' );
		}

		/**
		 * hide the coupon field on the checkout page if the condition to hide the coupon field is met.
		 *
		 * @version 1.0.1
		 * @since   1.0.1
		 */
		function hide_coupon_field_on_checkout( $enabled ) {
			// Check if the condition to hide the coupon field is met.
			$hide = $this->is_hide_condition_met();
			// If the condition is met and the user is on the checkout page, return false to hide the coupon field.
			if ( $hide && is_checkout() ) {
				return false;
			} else {
				// Otherwise, return the value of $enabled to show the coupon field.
				return $enabled;
			}
		}

		/**
		 * hide the coupon field on the cart page if the condition to hide the coupon field is met.
		 *
		 * @version 1.0.1
		 * @since   1.0.1
		 */
		function hide_coupon_field_on_cart( $enabled ) {
			// Check if the condition to hide the coupon field is met.
			$hide = $this->is_hide_condition_met();
			// If the condition is met and the user is on the cart page, return false to hide the coupon field.
			if ( $hide && is_cart() ) {
				return false;
			} else {
				// Otherwise, return the value of $enabled to show the coupon field.
				return $enabled;
			}
		}

		/**
		 * maybe_force_start_session.
		 *
		 * @version 1.6.4
		 * @since   1.3.0
		 */
		function maybe_force_start_session( $coupon_code = null ) {
			if (
				'yes' === get_option( 'alg_wc_url_coupons_force_start_session', 'yes' ) &&
				WC()->session && ! WC()->session->has_session()
			) {
				WC()->session->set_customer_session_cookie( true );
			}
		}

		/**
		 * maybe_force_start_session_everywhere.
		 *
		 * @version 1.6.4
		 * @since   1.6.4
		 */
		function maybe_force_start_session_everywhere() {
			if (
				'yes' === get_option( 'alg_wc_url_coupons_force_start_session', 'yes' ) &&
				'yes' === get_option( 'alg_wc_url_coupons_force_start_session_earlier', 'no' ) &&
				WC()->session && ! WC()->session->has_session()
			) {
				WC()->session->set_customer_session_cookie( true );
			}
		}

		/**
		 * maybe_set_additional_cookie.
		 *
		 * @version 1.8.3
		 * @since   1.3.0
		 */
		function maybe_set_additional_cookie( $coupon_code ) {
			if ( 'yes' === get_option( 'alg_wc_url_coupons_cookie_enabled', 'no' ) ) {
				$server_name = isset( $_SERVER['SERVER_NAME'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_NAME'] ) ) : '';
				setcookie( 'alg_wc_url_coupons', $coupon_code, ( time() + alg_wc_url_coupons_get_cookie_lifetime() ), '/', $server_name, false );
			}
		}

		/**
		 * delay_notice.
		 *
		 * @version 1.9.0
		 * @since   1.3.0
		 *
		 * @todo    [maybe] (dev) still delay notice on `! $result`?
		 */
		function delay_notice( $coupon_code, $key, $result ) {
			if ( ! $result || ! isset( WC()->session ) ) {
				return;
			}
			if ( WC()->cart->is_empty() ) {
				// Notices are always in the session, also when the data storage type is "Cookie".
				$delayed_notices = (array) WC()->session->get( 'alg_wc_url_coupons_notices', array() );
				$all_notices     = array_merge_recursive( $delayed_notices, (array) WC()->session->get( 'wc_notices', array() ) );
				wc_clear_notices();
				WC()->session->set( 'alg_wc_url_coupons_notices', $all_notices );
			}
		}

		/**
		 * display_delayed_notice.
		 *
		 * @version 1.9.0
		 * @since   1.2.5
		 */
		function display_delayed_notice() {
			if ( ! $this->is_cart_ready() || ! isset( WC()->session ) || WC()->cart->is_empty() ) {
				return;
			}
			$notices = WC()->session->get( 'alg_wc_url_coupons_notices', array() );
			if ( ! empty( $notices ) ) {
				WC()->session->set( 'alg_wc_url_coupons_notices', null );
				WC()->session->set( 'wc_notices', $notices );
			}
		}

		/**
		 * do_delay_coupon.
		 *
		 * @version 1.6.0
		 * @since   1.6.0
		 *
		 * @todo    [now] (dev) `fixed_cart`
		 * @todo    [maybe] (dev) `$coupon->is_valid_for_product()`: 2nd param?
		 */
		function do_delay_coupon( $coupon_code ) {
			if ( 'yes' === get_option( 'alg_wc_url_coupons_delay_coupon', 'no' ) ) {
				if ( 'yes' === get_option( 'alg_wc_url_coupons_delay_coupon_until_valid', 'no' ) ) {
					// Apply at once if the cart meets the conditions. A coupon that can not be used goes to WooCommerce, for its error message.
					return ( $this->is_coupon_usable( $coupon_code ) && ! WC()->cart->has_discount( $coupon_code ) && ! $this->is_coupon_valid_for_cart( $coupon_code ) );
				}
				if ( 'yes' !== ( $delay_on_non_empty_cart = get_option( 'alg_wc_url_coupons_delay_coupon_non_empty_cart', 'yes' ) ) && ! WC()->cart->is_empty() ) {
					if ( 'no' === $delay_on_non_empty_cart ) {
						return false;
					} elseif ( 'check_product' === $delay_on_non_empty_cart ) {
						if ( ( $coupon_id = wc_get_coupon_id_by_code( $coupon_code ) ) && ( $coupon = new WC_Coupon( $coupon_id ) ) && $coupon->is_type( 'fixed_product' ) ) {
							foreach ( WC()->cart->get_cart() as $item ) {
								if ( ( $product = wc_get_product( $item['variation_id'] ? $item['variation_id'] : $item['product_id'] ) ) && $coupon->is_valid_for_product( $product ) ) {
									return false;
								}
							}
						}
					}
				}
				return true;
			}
			return false;
		}

		/**
		 * delay_coupon.
		 *
		 * @version 1.8.3
		 * @since   1.6.0
		 *
		 * @todo    [next] (dev) `alg_wc_url_coupons_delay_coupon`: require force session start?
		 * @todo    [maybe] (feature) `alg_wc_url_coupons_delay_coupon`: notices: customizable notice types?
		 */
		function delay_coupon( $coupon_code, $key ) {
			$result  = false;
			$notices = get_option( 'alg_wc_url_coupons_delay_coupon_notice', array() );
			$notices = array_map( 'do_shortcode', $notices );
			if ( 'yes' === get_option( 'alg_wc_url_coupons_delay_coupon_until_valid', 'no' ) ) {
				$this->hold_coupon( $coupon_code );
				/* translators: %coupon_code% is a placeholder replaced with the actual coupon code. */
				$notice = ( isset( $notices['waiting'] ) ? $notices['waiting'] : __( 'Your coupon "%coupon_code%" is saved. It will be applied as soon as your cart meets its conditions.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				if ( '' !== $notice ) {
					wc_add_notice( str_replace( '%coupon_code%', $coupon_code, $notice ), 'notice' );
				}
				do_action( 'alg_wc_url_coupons_coupon_delayed', $coupon_code, $key, true );
				do_action( 'alg_wc_url_coupons_after_coupon_delayed', $coupon_code, $key, true );
				return true;
			}
			if ( ! WC()->cart->has_discount( $coupon_code ) ) {
				if ( wc_get_coupon_id_by_code( $coupon_code ) ) {
					$coupons   = alg_wc_url_coupons_data_storage_get( 'alg_wc_url_coupons', array() );
					$coupons[] = $coupon_code;
					alg_wc_url_coupons_data_storage_set( 'alg_wc_url_coupons', array_unique( $coupons ) );
					$notice = ( isset( $notices['success'] ) ? $notices['success'] : __( 'Coupon code applied successfully.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
					if ( '' != $notice ) {
						wc_add_notice( str_replace( '%coupon_code%', $coupon_code, $notice ) );
					}
					$result = true;
					do_action( 'alg_wc_url_coupons_coupon_delayed', $coupon_code, $key, $result );
				} else {
					/* translators: %coupon_code% is a placeholder replaced with the actual coupon code. */
					$notice = ( isset( $notices['error_not_found'] ) ? $notices['error_not_found'] : __( 'Coupon "%coupon_code%" does not exist!', 'url-coupons-for-woocommerce-by-algoritmika' ) );
					if ( '' != $notice ) {
						wc_add_notice( str_replace( '%coupon_code%', $coupon_code, $notice ), 'error' );
					}
				}
			} else {
				$notice = ( isset( $notices['error_applied'] ) ? $notices['error_applied'] : __( 'Coupon code already applied!', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				if ( '' != $notice ) {
					wc_add_notice( str_replace( '%coupon_code%', $coupon_code, $notice ), 'error' );
				}
			}
			do_action( 'alg_wc_url_coupons_after_coupon_delayed', $coupon_code, $key, $result );
			return $result;
		}

		/**
		 * apply_url_coupon.
		 *
		 * e.g. http://example.com/?alg_apply_coupon=test
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 *
		 * @todo    [maybe] (dev) `if ( ! WC()->cart->has_discount( $coupon_code ) ) {}`?
		 *
		 * @param null $args
		 */
		function apply_url_coupon( $args = null ) {
			$args        = wp_parse_args(
				$args,
				array(
					'key'         => get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' ),
					'coupon_code' => '',
				)
			);
			$key         = $args['key'];
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$coupon_code = ! empty( $args['coupon_code'] ) ? sanitize_text_field( $args['coupon_code'] ) : ( isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '' );

			// Is there anything else to do in this URL, e.g. products to add to the cart?
			$is_link = ( ! empty( $coupon_code ) || apply_filters( 'alg_wc_url_coupons_is_link', false ) );
			if ( ! $is_link || ! $this->is_cart_ready() ) {
				return;
			}
			$this->prevent_caching();
			if ( ! apply_filters( 'alg_wc_url_coupons_apply_url_coupon_validation', true, $args ) ) {
				return;
			}
			$this->is_processed = true;

			$coupon_codes = ( ! empty( $coupon_code ) ? apply_filters( 'alg_wc_url_coupons_coupon_codes', array( $coupon_code ), $coupon_code ) : array() );
			do_action( 'alg_wc_url_coupons_before_link_processed', $coupon_codes, $key );

			$this->pending_coupons = count( $coupon_codes );
			$results               = array();
			foreach ( $coupon_codes as $coupon_code ) {
				--$this->pending_coupons;
				do_action( 'alg_wc_url_coupons_before_coupon_applied', $coupon_code, $key );
				if ( apply_filters( 'alg_wc_url_coupons_hold_coupon', false, $coupon_code ) && $this->is_coupon_usable( $coupon_code ) ) {
					// The customer has to choose the product options first.
					$this->hold_coupon( $coupon_code );
					$result = true;
				} elseif ( apply_filters( 'alg_wc_url_coupons_do_delay_coupon', $this->do_delay_coupon( $coupon_code ), $coupon_code ) ) {
					// Delay coupon
					$result = $this->delay_coupon( $coupon_code, $key );
				} else {
					// Apply coupon
					$result = $this->apply_coupon( $coupon_code, $key );
				}
				$results[ $coupon_code ] = $result;
				if ( 0 === $this->pending_coupons ) {
					do_action( 'alg_wc_url_coupons_link_processed', $results, $key );
				}
				do_action( 'alg_wc_url_coupons_after_coupon_applied', $coupon_code, $key, $result );
			}
			if ( empty( $coupon_codes ) ) {
				do_action( 'alg_wc_url_coupons_link_processed', $results, $key );
			}
			do_action( 'alg_wc_url_coupons_after_link_processed', $results, $key );
		}

		/**
		 * The page of a link must not be stored by a cache: the next visitor would get it without the coupon.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function prevent_caching() {
			if ( function_exists( 'wc_maybe_define_constant' ) ) {
				wc_maybe_define_constant( 'DONOTCACHEPAGE', true );
			}
			if ( ! headers_sent() ) {
				nocache_headers();
			}
		}

		/**
		 * apply_url_coupon_on_main_hook_triggered.
		 *
		 * @version 1.6.4
		 * @since   1.6.4
		 */
		function apply_url_coupon_on_main_hook_triggered() {
			if ( get_option( 'alg_wc_url_coupons_main_hook', 'wp_loaded' ) === current_filter() ) {
				$this->apply_url_coupon();
			}
		}

		/**
		 * get_possible_main_hooks.
		 *
		 * @version 1.6.4
		 * @since   1.6.4
		 */
		function get_possible_main_hooks() {
			return array(
				'wp_loaded' => __( 'WP Loaded', 'url-coupons-for-woocommerce-by-algoritmika' ),
				'init'      => __( 'Init', 'url-coupons-for-woocommerce-by-algoritmika' ),
			);
		}

		/**
		 * apply_coupon.
		 *
		 * @version 1.9.0
		 * @since   1.5.2
		 */
		function apply_coupon( $coupon_code, $key ) {
			$this->is_applying = true;
			$result            = WC()->cart->apply_coupon( $coupon_code );
			do_action( 'alg_wc_url_coupons_coupon_applied', $coupon_code, $key, $result );
			$this->is_applying = false;
			return $result;
		}

	}

endif;

return new Alg_WC_URL_Coupons_Core();
