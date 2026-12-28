<?php
/**
 * URL Coupons for WooCommerce - Links: make a link, copy it, check it
 *
 * @version 1.9.0
 * @since   1.9.0
 *
 * @author  WPFactory
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_URL_Coupons_Links' ) ) :

	/**
	 * Alg_WC_URL_Coupons_Links class.
	 *
	 * @version 1.9.0
	 * @since   1.9.0
	 */
	class Alg_WC_URL_Coupons_Links {

		/**
		 * Constructor.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function __construct() {
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

			// "Links" section.
			add_action( 'woocommerce_admin_field_alg_wc_url_coupons_link_maker', array( $this, 'output_link_maker' ) );
			add_action( 'woocommerce_admin_field_alg_wc_url_coupons_link_check', array( $this, 'output_link_check' ) );
			add_action( 'wp_ajax_alg_wc_url_coupons_check_link', array( $this, 'ajax_check_link' ) );

			// Coupon.
			add_filter( 'woocommerce_coupon_data_tabs', array( $this, 'add_coupon_tab' ) );
			add_action( 'woocommerce_coupon_data_panels', array( $this, 'output_coupon_panel' ) );

			// Coupon list.
			add_filter( 'manage_edit-shop_coupon_columns', array( $this, 'add_column' ), PHP_INT_MAX );
			add_action( 'manage_shop_coupon_posts_custom_column', array( $this, 'output_column' ), 10, 2 );
		}

		/**
		 * Get the link of a coupon.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Coupon code.
		 * @param string $url         Optional page, the home page by default.
		 *
		 * @return string
		 */
		public static function get_link( $coupon_code, $url = '' ) {
			return add_query_arg( self::get_key(), rawurlencode( $coupon_code ), ( '' !== $url ? $url : home_url( '/' ) ) );
		}

		/**
		 * Get the key of the coupon in the URL.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		public static function get_key() {
			return get_option( 'alg_wc_url_coupons_key', 'alg_apply_coupon' );
		}

		/**
		 * Get URL of the "Links" section.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Optional coupon code.
		 *
		 * @return string
		 */
		public static function get_section_url( $coupon_code = '' ) {
			$url = admin_url( 'admin.php?page=wc-settings&tab=alg_wc_url_coupons&section=links' );
			return ( '' !== $coupon_code ? add_query_arg( 'alg_coupon', rawurlencode( $coupon_code ), $url ) : $url );
		}

		/**
		 * Get codes of the newest coupons, for the suggestions.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return array
		 */
		public static function get_coupon_codes() {
			return wp_list_pluck(
				get_posts(
					array(
						'post_type'        => 'shop_coupon',
						'post_status'      => 'publish',
						'posts_per_page'   => 100,
						'orderby'          => 'date',
						'suppress_filters' => false,
					)
				),
				'post_title'
			);
		}

		/**
		 * Is it a screen that shows links?
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return bool
		 */
		public function is_links_screen() {
			$screen = get_current_screen();
			if ( ! $screen ) {
				return false;
			}
			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			return (
				'shop_coupon' === $screen->post_type ||
				(
					isset( $_GET['page'], $_GET['tab'], $_GET['section'] ) &&
					'wc-settings' === $_GET['page'] && 'alg_wc_url_coupons' === $_GET['tab'] && 'links' === $_GET['section']
				)
			);
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Enqueue scripts.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function enqueue_scripts() {
			if ( ! $this->is_links_screen() ) {
				return;
			}
			$plugin = alg_wc_url_coupons();
			$file   = '/assets/js/links.js';
			wp_enqueue_script( 'alg-wc-url-coupons-links', $plugin->plugin_url() . $file, array( 'jquery' ), $plugin->version . '.' . filemtime( $plugin->plugin_path() . $file ), true );
			wp_localize_script(
				'alg-wc-url-coupons-links',
				'alg_wc_url_coupons_links',
				array(
					'ajax_url'  => admin_url( 'admin-ajax.php' ),
					'nonce'     => wp_create_nonce( 'alg_wc_url_coupons_links' ),
					'key'       => self::get_key(),
					'home_url'  => home_url( '/' ),
					'copied'    => __( 'Copied', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'no_code'   => __( 'Enter a coupon code first.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'bad_page'  => __( 'Enter the full address of the page, starting with https://', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'checking'  => __( 'Checking...', 'url-coupons-for-woocommerce-by-algoritmika' ),
					'error'     => __( 'Something went wrong. Please try again.', 'url-coupons-for-woocommerce-by-algoritmika' ),
				)
			);
			$file = '/assets/css/links.css';
			wp_enqueue_style( 'alg-wc-url-coupons-links', $plugin->plugin_url() . $file, array(), $plugin->version . '.' . filemtime( $plugin->plugin_path() . $file ) );
			do_action( 'alg_wc_url_coupons_enqueue_links_scripts' );
		}

		/**
		 * Output link maker.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_link_maker() {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$coupon_code = ( isset( $_GET['alg_coupon'] ) ? sanitize_text_field( wp_unslash( $_GET['alg_coupon'] ) ) : '' );
			$pages       = array(
				home_url( '/' )                => __( 'Home page', 'url-coupons-for-woocommerce-by-algoritmika' ),
				wc_get_page_permalink( 'shop' ) => __( 'Shop', 'url-coupons-for-woocommerce-by-algoritmika' ),
				wc_get_cart_url()              => __( 'Cart', 'url-coupons-for-woocommerce-by-algoritmika' ),
				wc_get_checkout_url()          => __( 'Checkout', 'url-coupons-for-woocommerce-by-algoritmika' ),
			);
			?>
			<div class="alg-wc-uc-card alg-wc-uc-maker">
				<h2><?php esc_html_e( 'Make a link', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></h2>
				<div class="alg-wc-uc-intro"><p><?php esc_html_e( 'Everyone who opens the link gets the coupon. Put it in a newsletter, a message, an ad or on a button.', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></p></div>
				<table class="form-table">
					<tr>
						<th scope="row" class="titledesc"><label for="alg-wc-uc-coupon"><?php esc_html_e( 'Coupon code', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></label></th>
						<td class="forminp">
							<input type="text" id="alg-wc-uc-coupon" list="alg-wc-uc-coupons" autocomplete="off" value="<?php echo esc_attr( $coupon_code ); ?>">
							<datalist id="alg-wc-uc-coupons">
								<?php foreach ( self::get_coupon_codes() as $code ) : ?>
									<option value="<?php echo esc_attr( $code ); ?>"></option>
								<?php endforeach; ?>
							</datalist>
							<p class="description">
								<?php
								echo esc_html(
									apply_filters(
										'alg_wc_url_coupons_link_maker_coupon_desc',
										__( 'One of your WooCommerce coupons.', 'url-coupons-for-woocommerce-by-algoritmika' )
									)
								);
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row" class="titledesc"><label for="alg-wc-uc-page"><?php esc_html_e( 'Page to open', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></label></th>
						<td class="forminp">
							<select id="alg-wc-uc-page">
								<?php foreach ( $pages as $url => $title ) : ?>
									<option value="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></option>
								<?php endforeach; ?>
								<option value=""><?php esc_html_e( 'Another page', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></option>
							</select>
							<input type="url" id="alg-wc-uc-page-url" placeholder="<?php echo esc_attr( home_url( '/summer-sale/' ) ); ?>" aria-label="<?php esc_attr_e( 'Address of the page', 'url-coupons-for-woocommerce-by-algoritmika' ); ?>" hidden>
						</td>
					</tr>
				</table>
				<?php
				if ( has_action( 'alg_wc_url_coupons_link_maker_fields' ) ) {
					do_action( 'alg_wc_url_coupons_link_maker_fields' );
				} else {
					$this->output_locked_fields();
				}
				?>
				<div class="alg-wc-uc-result">
					<label for="alg-wc-uc-link"><?php esc_html_e( 'Your link', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></label>
					<div class="alg-wc-uc-copy-row">
						<input type="text" id="alg-wc-uc-link" class="alg-wc-uc-link" readonly>
						<button type="button" class="button button-primary alg-wc-uc-copy" data-target="alg-wc-uc-link"><?php esc_html_e( 'Copy', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></button>
					</div>
					<p class="description alg-wc-uc-link-status" role="status"></p>
					<?php do_action( 'alg_wc_url_coupons_link_maker_after_link' ); ?>
				</div>
			</div>
			<?php
		}

		/**
		 * Output what the Pro version adds to the links. The fields are disabled and have no names: nothing is sent.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_locked_fields() {
			$rows = array(
				__( 'Products', 'url-coupons-for-woocommerce-by-algoritmika' )            => __( 'Put products in the cart, with quantities and variations, with or without a coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Several coupons', 'url-coupons-for-woocommerce-by-algoritmika' )     => __( 'Use more than one coupon in the same link', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Campaign tags', 'url-coupons-for-woocommerce-by-algoritmika' )       => __( 'Add utm_source, utm_medium and utm_campaign for your statistics', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'QR code', 'url-coupons-for-woocommerce-by-algoritmika' )             => __( 'Download the link as a QR code for flyers and packaging', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Clicks, orders, sales', 'url-coupons-for-woocommerce-by-algoritmika' ) => __( 'See what each coupon link brought in', 'url-coupons-for-woocommerce-by-algoritmika' ),
			);
			?>
			<table class="form-table alg-wc-uc-locked">
				<?php foreach ( $rows as $title => $desc ) : ?>
					<tr>
						<th scope="row" class="titledesc"><?php echo esc_html( $title ); ?> <a class="alg-wc-uc-pro-badge" target="_blank" href="https://wpfactory.com/item/url-coupons-woocommerce/"><?php esc_html_e( 'Pro', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></a></th>
						<td class="forminp forminp-checkbox"><label><input type="checkbox" disabled> <?php echo esc_html( $desc ); ?></label></td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php
		}

		/**
		 * Output link check.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function output_link_check() {
			?>
			<div class="alg-wc-uc-card alg-wc-uc-check">
				<h2><?php esc_html_e( 'Check a link', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></h2>
				<div class="alg-wc-uc-intro"><p><?php esc_html_e( 'Paste a link that does not work as you expect. You will see what is wrong. Your cart and the coupon are not touched.', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></p></div>
				<div class="alg-wc-uc-result">
					<label for="alg-wc-uc-check-link"><?php esc_html_e( 'Link', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></label>
					<div class="alg-wc-uc-copy-row">
						<input type="text" id="alg-wc-uc-check-link" placeholder="<?php echo esc_attr( self::get_link( 'couponcode' ) ); ?>">
						<button type="button" class="button" id="alg-wc-uc-check-button"><?php esc_html_e( 'Check', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></button>
					</div>
					<ul class="alg-wc-uc-check-list" role="status"></ul>
				</div>
			</div>
			<?php
		}

		/**
		 * AJAX: check link.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		public function ajax_check_link() {
			check_ajax_referer( 'alg_wc_url_coupons_links', 'nonce' );
			if ( ! current_user_can( 'manage_woocommerce' ) ) {
				wp_send_json_error( null, 403 );
			}
			// The link is only read, never opened. `sanitize_text_field()` would remove its encoded letters.
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$link = ( isset( $_POST['link'] ) && is_string( $_POST['link'] ) ? trim( wp_strip_all_tags( wp_unslash( $_POST['link'] ) ) ) : '' );
			wp_send_json_success( $this->check_link( $link ) );
		}

		/**
		 * Check link.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $link Link.
		 *
		 * @return array List of `type`: `ok`, `info` or `error`, and `text`.
		 */
		public function check_link( $link ) {
			$list = array();
			$add  = function ( $type, $text ) use ( &$list ) {
				$list[] = array(
					'type' => $type,
					'text' => $text,
				);
			};
			$parts = wp_parse_url( $link );
			if ( '' === $link || ! is_array( $parts ) || empty( $parts['host'] ) ) {
				$add( 'error', __( 'This is not a full link. It has to start with https://', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				return $list;
			}

			// Settings.
			if ( 'yes' !== get_option( 'alg_wc_url_coupons_enabled', 'yes' ) ) {
				$add( 'error', __( 'Coupon links are turned off in the "General" settings.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}
			if ( 'yes' !== get_option( 'woocommerce_enable_coupons' ) ) {
				$add( 'error', __( 'Coupons are turned off in WooCommerce > Settings > General.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}

			// Address.
			$home = wp_parse_url( home_url( '/' ) );
			if ( strtolower( $parts['host'] ) !== strtolower( $home['host'] ) ) {
				if ( preg_replace( '/^www\./i', '', $parts['host'] ) === preg_replace( '/^www\./i', '', $home['host'] ) ) {
					/* translators: %s: Domain. */
					$add( 'info', sprintf( __( 'The address of your store is %s. Use exactly this address: the redirect to it can lose the coupon.', 'url-coupons-for-woocommerce-by-algoritmika' ), $home['host'] ) );
				} else {
					/* translators: %s: Domain. */
					$add( 'error', sprintf( __( 'The link goes to another website. The address of your store is %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), $home['host'] ) );
				}
			}
			$path = ( isset( $parts['path'] ) ? $parts['path'] : '/' );
			if ( preg_match( '#/(wp-admin|wp-json|wp-login\.php|wp-cron\.php)(/|$)#', $path ) ) {
				$add( 'error', __( 'This page has no cart. Use a page of your store.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}
			if ( ! empty( $parts['fragment'] ) && preg_match( '/[?&=]/', $parts['fragment'] ) ) {
				$add( 'error', __( 'A part of the link is after the # sign, where the store can not read it. Move the # part to the end.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}

			// Coupon.
			$query = array();
			wp_parse_str( ( isset( $parts['query'] ) ? $parts['query'] : '' ), $query );
			$key          = self::get_key();
			$coupon_codes = ( isset( $query[ $key ] ) && is_string( $query[ $key ] ) && '' !== $query[ $key ] ? apply_filters( 'alg_wc_url_coupons_coupon_codes', array( $query[ $key ] ), $query[ $key ] ) : array() );
			if ( empty( $coupon_codes ) && ! apply_filters( 'alg_wc_url_coupons_check_link_without_coupon', false, $query ) ) {
				/* translators: %s: Example, e.g. ?alg_apply_coupon=couponcode. */
				$add( 'error', sprintf( __( 'There is no coupon in the link. It has to contain %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), '?' . $key . '=couponcode' ) );
			}
			foreach ( $coupon_codes as $coupon_code ) {
				$list = array_merge( $list, $this->check_coupon( sanitize_text_field( $coupon_code ) ) );
			}
			$list = apply_filters( 'alg_wc_url_coupons_check_link', $list, $query );

			if ( ! in_array( 'error', wp_list_pluck( $list, 'type' ), true ) ) {
				array_unshift(
					$list,
					array(
						'type' => 'ok',
						'text' => __( 'The link is fine.', 'url-coupons-for-woocommerce-by-algoritmika' ),
					)
				);
				/* translators: %s: Word in the link, e.g. alg_apply_coupon. */
				$add( 'info', sprintf( __( 'If it still does not work for visitors, set your cache plugin or CDN to skip addresses with %s, or turn on "Remember visitors on every page" in the "General" settings.', 'url-coupons-for-woocommerce-by-algoritmika' ), $key ) );
			}
			return $list;
		}

		/**
		 * Check coupon.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $coupon_code Coupon code.
		 *
		 * @return array
		 */
		public function check_coupon( $coupon_code ) {
			$list = array();
			$add  = function ( $type, $text ) use ( &$list, $coupon_code ) {
				$list[] = array(
					'type' => $type,
					'text' => $coupon_code . ': ' . $text,
				);
			};
			$coupon_id = wc_get_coupon_id_by_code( $coupon_code );
			if ( ! $coupon_id ) {
				$add( 'error', __( 'there is no published coupon with this code.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				return $list;
			}
			$coupon = new WC_Coupon( $coupon_id );
			if ( $coupon->get_date_expires() && time() > $coupon->get_date_expires()->getTimestamp() ) {
				/* translators: %s: Date. */
				$add( 'error', sprintf( __( 'the coupon expired on %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), $coupon->get_date_expires()->date_i18n( wc_date_format() ) ) );
			} elseif ( $coupon->get_date_expires() ) {
				/* translators: %s: Date. */
				$add( 'info', sprintf( __( 'the coupon expires on %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), $coupon->get_date_expires()->date_i18n( wc_date_format() ) ) );
			}
			if ( $coupon->get_usage_limit() > 0 && $coupon->get_usage_count() >= $coupon->get_usage_limit() ) {
				$add( 'error', __( 'the coupon is used up, its usage limit is reached.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}
			$rules = array();
			if ( (float) $coupon->get_minimum_amount() > 0 ) {
				/* translators: %s: Amount. */
				$rules[] = sprintf( __( 'spend at least %s', 'url-coupons-for-woocommerce-by-algoritmika' ), html_entity_decode( wp_strip_all_tags( wc_price( $coupon->get_minimum_amount() ) ), ENT_QUOTES, 'UTF-8' ) );
			}
			if ( (float) $coupon->get_maximum_amount() > 0 ) {
				/* translators: %s: Amount. */
				$rules[] = sprintf( __( 'spend no more than %s', 'url-coupons-for-woocommerce-by-algoritmika' ), html_entity_decode( wp_strip_all_tags( wc_price( $coupon->get_maximum_amount() ) ), ENT_QUOTES, 'UTF-8' ) );
			}
			if ( $coupon->get_product_ids() || $coupon->get_excluded_product_ids() || $coupon->get_product_categories() || $coupon->get_excluded_product_categories() || $coupon->get_exclude_sale_items() ) {
				$rules[] = __( 'have a product in the cart that the coupon is for', 'url-coupons-for-woocommerce-by-algoritmika' );
			}
			if ( $rules ) {
				/* translators: %s: List of conditions. */
				$add( 'info', sprintf( __( 'customers must %s.', 'url-coupons-for-woocommerce-by-algoritmika' ), implode( ', ', $rules ) ) );
				if ( 'yes' !== get_option( 'alg_wc_url_coupons_delay_coupon', 'no' ) ) {
					$add( 'info', __( 'a customer with an empty cart sees an error, and the coupon is not saved. Turn on "Coupon waits for the cart" in the "General" settings.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				}
			}
			if ( $coupon->get_email_restrictions() ) {
				$add( 'info', __( 'the coupon is only for some email addresses. It is checked at the checkout.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
			}
			return $list;
		}

		/**
		 * Add tab to the coupon data.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $tabs Tabs.
		 *
		 * @return array
		 */
		public function add_coupon_tab( $tabs ) {
			$tabs['alg_wc_url_coupons'] = array(
				'label'  => __( 'Link', 'url-coupons-for-woocommerce-by-algoritmika' ),
				'target' => 'alg_wc_url_coupons_coupon_data',
				'class'  => 'alg_wc_url_coupons_coupon_data',
			);
			return $tabs;
		}

		/**
		 * Output panel of the coupon data. The fields have no names: nothing is saved.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param int $coupon_id Coupon ID.
		 */
		public function output_coupon_panel( $coupon_id ) {
			$coupon_code = get_post_field( 'post_title', $coupon_id, 'raw' );
			?>
			<div id="alg_wc_url_coupons_coupon_data" class="panel woocommerce_options_panel">
				<div class="options_group alg-wc-uc-coupon">
					<label for="alg-wc-uc-coupon-link"><?php esc_html_e( 'Link that applies this coupon', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></label>
					<div class="alg-wc-uc-copy-row">
						<input type="text" id="alg-wc-uc-coupon-link" class="alg-wc-uc-link" readonly value="<?php echo ( '' !== $coupon_code ? esc_attr( self::get_link( $coupon_code ) ) : '' ); ?>">
						<button type="button" class="button alg-wc-uc-copy" data-target="alg-wc-uc-coupon-link"><?php esc_html_e( 'Copy', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></button>
					</div>
					<p class="alg-wc-uc-link-status" role="status"></p>
					<?php if ( current_user_can( 'manage_woocommerce' ) && '' !== $coupon_code ) : ?>
						<p><a href="<?php echo esc_url( self::get_section_url( $coupon_code ) ); ?>"><?php esc_html_e( 'Open another page with the link, write a message for it, or check it', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></a></p>
					<?php endif; ?>
					<?php do_action( 'alg_wc_url_coupons_coupon_panel', $coupon_id ); ?>
				</div>
			</div>
			<?php
		}

		/**
		 * Add column to the coupon list.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $columns Columns.
		 *
		 * @return array
		 */
		public function add_column( $columns ) {
			$columns['alg_wc_url_coupons_link'] = __( 'Link', 'url-coupons-for-woocommerce-by-algoritmika' );
			return $columns;
		}

		/**
		 * Output column of the coupon list.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $column  Column.
		 * @param int    $post_id Coupon ID.
		 */
		public function output_column( $column, $post_id ) {
			if ( 'alg_wc_url_coupons_link' !== $column ) {
				return;
			}
			$coupon_code = get_post_field( 'post_title', $post_id, 'raw' );
			if ( '' === $coupon_code || 'publish' !== get_post_status( $post_id ) ) {
				echo '&ndash;';
				return;
			}
			?>
			<button type="button" class="button button-small alg-wc-uc-copy" data-link="<?php echo esc_attr( self::get_link( $coupon_code ) ); ?>">
				<?php esc_html_e( 'Copy link', 'url-coupons-for-woocommerce-by-algoritmika' ); ?>
				<span class="screen-reader-text"><?php echo esc_html( $coupon_code ); ?></span>
			</button>
			<?php
			do_action( 'alg_wc_url_coupons_coupon_column', $post_id );
		}
	}

endif;

return new Alg_WC_URL_Coupons_Links();
