<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes the
 * caches it leaves behind. On multisite every site is cleaned up.
 *
 * @package WC_Product_Health_Check
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function wphc_uninstall_site() {
	global $wpdb;

	delete_transient( 'wphc_scan_results_v2' );
	delete_transient( 'wphc_scan_results' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $wphc_site_id ) {
		switch_to_blog( $wphc_site_id );
		wphc_uninstall_site();
		restore_current_blog();
	}
} else {
	wphc_uninstall_site();
}
