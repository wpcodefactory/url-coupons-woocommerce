<?php
/**
 * URL Coupons for WooCommerce - Settings
 *
 * @version 1.9.0
 * @since   1.0.0
 *
 * @author  Algoritmika Ltd.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Settings_URL_Coupons' ) ) :

	/**
	 * Alg_WC_Settings_URL_Coupons class.
	 *
	 * @version 1.9.0
	 * @since   1.0.0
	 */
	class Alg_WC_Settings_URL_Coupons extends WC_Settings_Page {

		/**
		 * Mark in the title or description of an option that is only in the Pro version. Replaced with a badge.
		 *
		 * @since 1.9.0
		 */
		const PRO_MARK = '[[alg_wc_uc_pro]]';

		/**
		 * Constructor.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		function __construct() {
			$this->id    = 'alg_wc_url_coupons';
			$this->label = __( 'URL Coupons', 'url-coupons-for-woocommerce-by-algoritmika' );
			parent::__construct();
			add_filter( 'woocommerce_admin_settings_sanitize_option', array( $this, 'custom_sanitize' ), PHP_INT_MAX, 3 );
			// Sections
			require_once 'class-alg-wc-url-coupons-settings-section.php';
			require_once 'class-alg-wc-url-coupons-settings-general.php';
			require_once 'class-alg-wc-url-coupons-settings-links.php';
			require_once 'class-alg-wc-url-coupons-settings-notices.php';
			require_once 'class-alg-wc-url-coupons-settings-advanced.php';
			// Look
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
			add_action( 'all_admin_notices', array( $this, 'output_header' ), 0 );
		}

		/**
		 * custom_sanitize.
		 *
		 * @version 1.5.4
		 * @since   1.5.4
		 */
		function custom_sanitize( $value, $option, $raw_value ) {
			if ( ! empty( $option['alg_wc_uc_sanitize'] ) && function_exists( $option['alg_wc_uc_sanitize'] ) ) {
				$func  = $option['alg_wc_uc_sanitize'];
				$value = $func( $raw_value );
			}
			return $value;
		}

		/**
		 * Is it the plugin's settings tab?
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return bool
		 */
		function is_plugin_tab() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			return (
				isset( $_GET['page'], $_GET['tab'] ) &&
				'wc-settings' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) &&
				$this->id === sanitize_text_field( wp_unslash( $_GET['tab'] ) )
			);
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Enqueue admin styles.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param string $hook The current admin page hook.
		 */
		function enqueue_admin_styles( $hook ) {
			if ( 'woocommerce_page_wc-settings' !== $hook || ! $this->is_plugin_tab() ) {
				return;
			}
			$plugin  = alg_wc_url_coupons();
			$version = function ( $file ) use ( $plugin ) {
				return $plugin->version . '.' . filemtime( $plugin->plugin_path() . $file ); // Caches must not serve an older file.
			};
			wp_enqueue_style( 'alg-wc-url-coupons-admin', $plugin->plugin_url() . '/assets/css/admin.css', array(), $version( '/assets/css/admin.css' ) );
			wp_enqueue_script( 'alg-wc-url-coupons-admin', $plugin->plugin_url() . '/assets/js/admin.js', array( 'jquery' ), $version( '/assets/js/admin.js' ), true );
		}

		/**
		 * Output the bar at the top of the settings: logo, name, version, links and sections.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function output_header() {
			if ( ! $this->is_plugin_tab() ) {
				return;
			}
			global $current_section;

			$this->remove_library_title();
			?>
			<?php // The second class is for the scroll script of the WPFactory admin menu library. ?>
			<div class="alg-wc-uc-header has-tabs wpfam-woocommerce-layout__header">
				<div class="alg-wc-uc-header__top">
					<img src="<?php echo esc_url( alg_wc_url_coupons()->plugin_url() . '/assets/images/icon.svg' ); ?>" alt="" width="40" height="40">
					<div class="alg-wc-uc-header__name">
						<h1><?php esc_html_e( 'Coupons & Add to Cart by URL', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></h1>
						<span>
							<?php
							/* translators: %s: Version number. */
							echo esc_html( sprintf( __( 'Version %s', 'url-coupons-for-woocommerce-by-algoritmika' ), alg_wc_url_coupons()->version ) );
							?>
						</span>
					</div>
					<div class="alg-wc-uc-header__links">
						<a href="https://wpfactory.com/docs/" target="_blank"><?php esc_html_e( 'Documentation', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></a>
						<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'url-coupons-for-woocommerce-by-algoritmika' ); ?></a>
					</div>
				</div>
				<nav class="alg-wc-uc-header__tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'url-coupons-for-woocommerce-by-algoritmika' ); ?>">
					<?php foreach ( $this->get_sections() as $id => $label ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=' . $this->id . '&section=' . sanitize_title( $id ) ) ); ?>"<?php echo ( (string) $id === (string) $current_section ? ' class="current" aria-current="page"' : '' ); ?>><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
			<?php
		}

		/**
		 * Remove the logo and title that the WPFactory admin menu library prints. For the plugin's settings tab only.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function remove_library_title() {
			global $wp_filter;
			if ( empty( $wp_filter['all_admin_notices'] ) ) {
				return;
			}
			foreach ( $wp_filter['all_admin_notices']->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $callback ) {
					$function = $callback['function'];
					if (
						is_array( $function ) &&
						is_a( $function[0], 'WPFactory\\WPFactory_Admin_Menu\\WC_Settings_Menu_Item_Swapper' ) &&
						'add_page_title' === $function[1]
					) {
						remove_action( 'all_admin_notices', $function, $priority );
					}
				}
			}
		}

		/**
		 * Output sections. They are tabs in the header.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function output_sections() {}

		/**
		 * Is the option only in the Pro version? Such options are shown, and never saved or removed.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $field Field.
		 *
		 * @return bool
		 */
		function is_locked( $field ) {
			return ( ! empty( $field['custom_attributes'] ) && is_array( $field['custom_attributes'] ) && array_intersect( array( 'disabled', 'readonly' ), array_keys( $field['custom_attributes'] ) ) );
		}

		/**
		 * Output. Each group of settings is a card. The settings themselves are not changed.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 */
		function output() {
			global $current_section;

			if ( 'links' === $current_section ) {
				$GLOBALS['hide_save_button'] = true; // There is nothing to save.
			}
			$pro_box = apply_filters( 'alg_wc_url_coupons_settings', $this->get_pro_box_html() );
			echo '<div class="alg-wc-uc' . ( '' !== $pro_box ? ' has-pro-box' : '' ) . '">';
			echo wp_kses_post( $pro_box );
			echo '<div class="alg-wc-uc-main">';
			$group = array();
			foreach ( $this->get_settings() as $field ) {
				$group[] = $field;
				if ( 'sectionend' === $field['type'] ) {
					echo '<div class="alg-wc-uc-card">';
					$this->output_group( $group );
					echo '</div>';
					$group = array();
				}
			}
			WC_Admin_Settings::output_fields( $group );
			echo '</div></div>';
		}

		/**
		 * Output a group of settings. Options that are only in Pro get a badge, and lose their names: the browser does not send them.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @param array $fields Fields.
		 */
		function output_group( $fields ) {
			$locked = array();
			foreach ( $fields as &$field ) {
				if ( isset( $field['id'] ) && $this->is_locked( $field ) ) {
					$locked[]       = 'name="' . esc_attr( $field['id'] ) . '"';
					$key            = ( ! empty( $field['title'] ) ? 'title' : 'desc' );
					$field[ $key ] .= ' ' . self::PRO_MARK;
				}
			}
			unset( $field );
			if ( empty( $locked ) ) {
				WC_Admin_Settings::output_fields( $fields );
				return;
			}
			ob_start();
			WC_Admin_Settings::output_fields( $fields );
			$html  = str_replace( $locked, '', ob_get_clean() );
			$badge = '<a class="alg-wc-uc-pro-badge" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' . esc_html__( 'Pro', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</a>';
			// In hidden texts, e.g. for screen readers and in attributes, there is no place for a link.
			$html = preg_replace( '/(<legend[^>]*>(?:(?!<\/legend>).)*?)\s*' . preg_quote( self::PRO_MARK, '/' ) . '/s', '$1', $html );
			echo str_replace( self::PRO_MARK, $badge, $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML of WooCommerce.
		}

		/**
		 * Get URL of the Pro version.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		function get_pro_url() {
			return 'https://wpfactory.com/item/url-coupons-woocommerce/';
		}

		/**
		 * Get "Do more with Pro" box HTML.
		 *
		 * @version 1.9.0
		 * @since   1.9.0
		 *
		 * @return string
		 */
		function get_pro_box_html() {
			$features = array(
				__( 'Products and quantities in the link, with or without a coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Several coupons in one link', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Send customers to the cart, the checkout or any page', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Your own message, also per coupon', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'QR code and campaign tags', 'url-coupons-for-woocommerce-by-algoritmika' ),
				__( 'Clicks, orders and sales of each coupon link', 'url-coupons-for-woocommerce-by-algoritmika' ),
			);
			return '<div class="alg-wc-uc-card alg-wc-uc-pro-box">' .
				'<h2>' . esc_html__( 'Do more with Pro', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</h2>' .
				'<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $features ) ) . '</li></ul>' .
				'<a class="button button-primary" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' . esc_html__( 'Get the Pro version', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</a>' .
			'</div>';
		}

		/**
		 * get_settings.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		function get_settings() {
			global $current_section;
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core settings hook convention.
			$settings = apply_filters( 'woocommerce_get_settings_' . $this->id . '_' . $current_section, array() );
			if ( 'links' === $current_section ) {
				return $settings;
			}
			return array_merge(
				$settings,
				array(
					array(
						'title' => __( 'Reset Settings', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'type'  => 'title',
						'id'    => $this->id . '_' . $current_section . '_reset_options',
					),
					array(
						'title'    => __( 'Reset section settings', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'desc'     => '<strong>' . __( 'Reset', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</strong>',
						'desc_tip' => __( 'Check the box and save changes to reset.', 'url-coupons-for-woocommerce-by-algoritmika' ),
						'id'       => $this->id . '_' . $current_section . '_reset',
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => $this->id . '_' . $current_section . '_reset_options',
					),
				)
			);
		}

		/**
		 * maybe_reset_settings.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		function maybe_reset_settings() {
			global $current_section;
			if ( 'yes' === get_option( $this->id . '_' . $current_section . '_reset', 'no' ) ) {
				$is_new_store = ( 'yes' === get_option( 'alg_wc_url_coupons_recommended', 'no' ) );
				foreach ( $this->get_settings() as $value ) {
					if ( isset( $value['id'] ) && ! $this->is_locked( $value ) ) {
						$id = explode( '[', $value['id'] );
						delete_option( $id[0] );
					}
				}
				if ( $is_new_store ) {
					alg_wc_url_coupons()->set_recommended_options( (string) $current_section );
				}
				if ( method_exists( 'WC_Admin_Settings', 'add_message' ) ) {
					WC_Admin_Settings::add_message( __( 'Your settings have been reset.', 'url-coupons-for-woocommerce-by-algoritmika' ) );
				} else {
					add_action( 'admin_notices', array( $this, 'admin_notice_settings_reset' ) );
				}
			}
		}

		/**
		 * admin_notice_settings_reset.
		 *
		 * @version 1.8.3
		 * @since   1.1.0
		 */
		function admin_notice_settings_reset() {
			echo '<div class="notice notice-warning is-dismissible"><p><strong>' .
				esc_html__( 'Your settings have been reset.', 'url-coupons-for-woocommerce-by-algoritmika' ) . '</strong></p></div>';
		}

		/**
		 * Save settings. Options that are only in Pro keep the values they have.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 */
		function save() {
			global $current_section;
			$settings = array();
			foreach ( $this->get_settings() as $field ) {
				if ( ! $this->is_locked( $field ) ) {
					$settings[] = $field;
				}
			}
			WC_Admin_Settings::save_fields( $settings );
			if ( $current_section ) {
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core settings hook convention.
				do_action( 'woocommerce_update_options_' . $this->id . '_' . $current_section );
			}
			$this->maybe_reset_settings();
		}

	}

endif;

return new Alg_WC_Settings_URL_Coupons();
