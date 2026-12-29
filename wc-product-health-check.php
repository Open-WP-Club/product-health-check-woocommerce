<?php

/**
 * Plugin Name:       Product Health Check for WooCommerce
 * WC tested up to: 11.2.2
 * Tested up to: 7.1.4
 * Plugin URI:        https://github.com/Open-WP-Club/product-health-check-woocommerce
 * Description:       Scans WooCommerce products for common issues such as missing images, empty SKUs, missing prices, and more.
 * Version:           1.2.2
 * Requires at least: 6.8
 * Requires PHP:      8.2
 * Author:            OpenWPClub.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wc-product-health-check
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 * Author URI: https://openwpclub.com/
 */

defined( 'ABSPATH' ) || exit;

define( 'WCPHC_VERSION', '1.2.2' );
define( 'WCPHC_PLUGIN_FILE', __FILE__ );
define( 'WCPHC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WCPHC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Activation hook — verify WooCommerce is active.
 */
function wcphc_activate() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	if ( ! is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
		deactivate_plugins( plugin_basename( WCPHC_PLUGIN_FILE ) );
		wp_die(
			esc_html__( 'WooCommerce Product Health Check requires WooCommerce to be installed and active.', 'wc-product-health-check' ),
			esc_html__( 'Plugin Activation Error', 'wc-product-health-check' ),
			array( 'back_link' => true )
		);
	}
}
register_activation_hook( WCPHC_PLUGIN_FILE, 'wcphc_activate' );

/**
 * Boot the plugin after all plugins have loaded.
 */
function wcphc_init() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	require_once WCPHC_PLUGIN_DIR . 'includes/class-health-checker.php';
	require_once WCPHC_PLUGIN_DIR . 'includes/class-admin-page.php';

	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		require_once WCPHC_PLUGIN_DIR . 'includes/class-cli-command.php';
	}

	$admin_page = new WCPHC_Admin_Page();
	$admin_page->init();
}
add_action( 'plugins_loaded', 'wcphc_init' );

// The plugin never reads or writes orders, so it works with High-Performance Order Storage.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);
