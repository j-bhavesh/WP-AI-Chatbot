<?php
/**
 * Plugin Name:       AI Chatbot Pro
 * Plugin URI:        https://jb-portfolio-ofc-o9oh.vercel.app/
 * Description:       A professional ChatGPT-powered chatbot with conversation memory, customizable settings, and multiple AI agent support.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Bhavesh Jethava
 * Author URI:        https://jb-portfolio-ofc-o9oh.vercel.app/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ai-chatbot-pro
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'ACBP_VERSION', '1.0.0' );
define( 'ACBP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ACBP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ACBP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require ACBP_PLUGIN_DIR . 'includes/class-ai-chatbot-pro.php';

// Activation hook
register_activation_hook( __FILE__, 'activate_ai_chatbot_pro' );

function activate_ai_chatbot_pro() {
    require_once ACBP_PLUGIN_DIR . 'includes/class-activator.php';
    AI_Chatbot_Pro_Activator::activate();
}

// Deactivation hook  
register_deactivation_hook( __FILE__, 'deactivate_ai_chatbot_pro' );

function deactivate_ai_chatbot_pro() {
    // Optional: cleanup tasks
}

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_ai_chatbot_pro() {
	$plugin = new AI_Chatbot_Pro();
	$plugin->run();
}

run_ai_chatbot_pro();