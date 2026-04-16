<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Load database class.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-database.php';

// Drop tables.
AI_Chatbot_Pro_Database::uninstall();

// Delete options.
delete_option( 'acbp_settings' );
delete_option( 'acbp_version' );
delete_option( 'acbp_encryption_key' );

// Clear any transients.
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_acbp_%'" );
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_acbp_%'" );