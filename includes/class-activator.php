<?php
/**
 * Fired during plugin activation.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro_Activator {

	/**
	 * Activate the plugin.
	 *
	 * Create database tables and set default options.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		// Create database tables.
		AI_Chatbot_Pro_Database::activate();

		// Set default options.
		$defaults = array(
			'chatbot_name'          => 'AI Assistant',
			'welcome_message'       => __( 'Hello! How can I help you today?', 'ai-chatbot-pro' ),
			'start_open'            => 0,
			'position'              => 'bottom-right',
			'theme_color'           => '#0073aa',
			'show_on_mobile'        => 1,
			'model_default'         => 'gpt-3.5-turbo',
			'model_sales'           => 'gpt-3.5-turbo',
			'model_support'         => 'gpt-3.5-turbo',
			'model_custom'          => 'gpt-3.5-turbo',
			'training_context_default' => __( 'You are a helpful assistant.', 'ai-chatbot-pro' ),
		);

		add_option( 'acbp_settings', $defaults );

		// Clear permalinks.
		flush_rewrite_rules();
	}
}