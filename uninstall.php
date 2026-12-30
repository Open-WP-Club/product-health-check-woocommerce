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
function wcphc_uninstall_site() {
	global $wpdb;

	delete_transient( 'wcphc_scan_results_v2' );
	delete_transient( 'wcphc_scan_results' );
	// Keys written before the prefix changed from wphc to wcphc in 1.2.2.
	delete_transient( 'wphc_scan_results_v2' );
	delete_transient( 'wphc_scan_results' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $wcphc_site_id ) {
		switch_to_blog( $wcphc_site_id );
		wcphc_uninstall_site();
		restore_current_blog();
	}
} else {
	wcphc_uninstall_site();
}
