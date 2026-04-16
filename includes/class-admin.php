<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for the admin area.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Available AI agent types.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      array    $agent_types    Available agent types.
	 */
	private $agent_types = array( 'default', 'sales', 'support', 'custom' );

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string $plugin_name    The name of this plugin.
	 * @param    string $version        The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 * @param    string $hook    The current admin page.
	 */
	public function enqueue_styles( $hook ) {
		if ( false === strpos( $hook, 'ai-chatbot-pro' ) ) {
			return;
		}

		wp_enqueue_style(
			$this->plugin_name,
			ACBP_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 * @param    string $hook    The current admin page.
	 */
	public function enqueue_scripts( $hook ) {
		if ( false === strpos( $hook, 'ai-chatbot-pro' ) ) {
			return;
		}

		wp_enqueue_script(
			$this->plugin_name,
			ACBP_PLUGIN_URL . 'admin/js/admin.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		wp_localize_script(
			$this->plugin_name,
			'acbp_admin',
			array(
				'ajax_url'   => admin_url( 'admin-ajax.php' ),
				'ajax_nonce' => wp_create_nonce( 'acbp_admin_nonce' ),
				'strings'    => array(
					'save_success'    => __( 'Settings saved successfully!', 'ai-chatbot-pro' ),
					'save_error'        => __( 'Error saving settings.', 'ai-chatbot-pro' ),
					'test_success'      => __( 'API connection successful!', 'ai-chatbot-pro' ),
					'test_error'        => __( 'API connection failed.', 'ai-chatbot-pro' ),
					'confirm_clear'     => __( 'Are you sure you want to clear all training data?', 'ai-chatbot-pro' ),
				),
			)
		);
	}

	/**
	 * Add admin menu pages.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {
		// Main menu page.
		add_menu_page(
			__( 'AI Chatbot Pro', 'ai-chatbot-pro' ),
			__( 'AI Chatbot', 'ai-chatbot-pro' ),
			'manage_options',
			'ai-chatbot-pro',
			array( $this, 'display_settings_page' ),
			'dashicons-format-chat',
			30
		);

		// Settings submenu.
		add_submenu_page(
			'ai-chatbot-pro',
			__( 'Settings', 'ai-chatbot-pro' ),
			__( 'Settings', 'ai-chatbot-pro' ),
			'manage_options',
			'ai-chatbot-pro',
			array( $this, 'display_settings_page' )
		);

		// Training submenu.
		add_submenu_page(
			'ai-chatbot-pro',
			__( 'Training & Agents', 'ai-chatbot-pro' ),
			__( 'Training & Agents', 'ai-chatbot-pro' ),
			'manage_options',
			'ai-chatbot-pro-training',
			array( $this, 'display_training_page' )
		);

		// Analytics submenu.
		add_submenu_page(
			'ai-chatbot-pro',
			__( 'Analytics', 'ai-chatbot-pro' ),
			__( 'Analytics', 'ai-chatbot-pro' ),
			'manage_options',
			'ai-chatbot-pro-analytics',
			array( $this, 'display_analytics_page' )
		);
	}

	/**
	 * Register plugin settings.
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {
		register_setting(
			'acbp_settings_group',
			'acbp_settings',
			array( $this, 'sanitize_settings' )
		);
	}

	/**
	 * Sanitize settings before saving.
	 *
	 * @since    1.0.0
	 * @param    array $input    The input array.
	 * @return   array            Sanitized array.
	 */
	/**
 * Sanitize settings before saving.
 *
 * @since    1.0.0
 * @param    array $input    The input array.
 * @return   array            Sanitized array.
 */
	public function sanitize_settings( $input ) {
		$sanitized = array();
		$existing  = get_option( 'acbp_settings', array() );

		// Handle API Key.
		// Only encrypt raw OpenAI keys (they start with 'sk-').
		// Already-encrypted keys (base64 blobs) do NOT start with 'sk-', so
		// we keep them as-is to prevent double-encryption when ajax_save_settings
		// has already encrypted the key before calling update_option().
		if ( ! empty( $input['api_key'] ) ) {
			$api_key = sanitize_text_field( $input['api_key'] );

			if ( substr( $api_key, 0, 3 ) === 'sk-' && strlen( $api_key ) > 20 ) {
				$api_handler = new AI_Chatbot_Pro_API_Handler();
				$encrypted   = $api_handler->encrypt_api_key( $api_key );

				$sanitized['api_key'] = ( false !== $encrypted ) ? $encrypted : ( $existing['api_key'] ?? '' );
			} elseif ( strlen( $api_key ) > 20 && strpos( $api_key, '•' ) === false && strpos( $api_key, '*' ) === false ) {
				// Already-encrypted blob — keep as-is.
				$sanitized['api_key'] = $api_key;
			} else {
				$sanitized['api_key'] = $existing['api_key'] ?? '';
			}
		} else {
			$sanitized['api_key'] = $existing['api_key'] ?? '';
		}

		// General settings.
		$sanitized['chatbot_name']    = isset( $input['chatbot_name'] ) ? sanitize_text_field( $input['chatbot_name'] ) : 'AI Assistant';
		$sanitized['welcome_message'] = isset( $input['welcome_message'] ) ? sanitize_textarea_field( $input['welcome_message'] ) : __( 'Hello! How can I help you today?', 'ai-chatbot-pro' );
		$sanitized['start_open']      = isset( $input['start_open'] ) ? 1 : 0;
		$sanitized['position']        = isset( $input['position'] ) ? sanitize_text_field( $input['position'] ) : 'bottom-right';
		$sanitized['theme_color']     = isset( $input['theme_color'] ) ? sanitize_hex_color( $input['theme_color'] ) : '#0073aa';
		$sanitized['show_on_mobile']  = isset( $input['show_on_mobile'] ) ? 1 : 0;

		// Model settings for each agent.
		$agent_types = array( 'default', 'sales', 'support', 'custom' );
		foreach ( $agent_types as $agent ) {
			$sanitized[ 'model_' . $agent ]            = isset( $input[ 'model_' . $agent ] ) ? sanitize_text_field( $input[ 'model_' . $agent ] ) : 'gpt-3.5-turbo';
			$sanitized[ 'training_context_' . $agent ] = isset( $input[ 'training_context_' . $agent ] ) ? sanitize_textarea_field( $input[ 'training_context_' . $agent ] ) : '';
		}

		return $sanitized;
	}


	/**
	 * Display the settings page.
	 *
	 * @since    1.0.0
	 */
	public function display_settings_page() {
		require_once ACBP_PLUGIN_DIR . 'admin/partials/admin-settings.php';
	}

	/**
	 * Display the training page.
	 *
	 * @since    1.0.0
	 */
	public function display_training_page() {
		require_once ACBP_PLUGIN_DIR . 'admin/partials/admin-training.php';
	}

	/**
	 * Display the analytics page.
	 *
	 * @since    1.0.0
	 */
	public function display_analytics_page() {
		require_once ACBP_PLUGIN_DIR . 'admin/partials/admin-analytics.php';
	}

	/**
	 * AJAX handler for saving settings.
	 *
	 * @since    1.0.0
	 */
	public function ajax_save_settings() {
		check_ajax_referer( 'acbp_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'ai-chatbot-pro' ) );
		}

		// Get existing settings to preserve API key if not changed
		$existing = get_option( 'acbp_settings', array() );
		
		// Build clean settings array manually from POST data
		// This avoids the security fields completely!
		$settings = array();
		
		// Only collect your specific fields (no option_page, action, _wpnonce, etc.)
		if ( isset( $_POST['acbp_api_key'] ) ) {
			$api_key = sanitize_text_field( wp_unslash( $_POST['acbp_api_key'] ) );
			// Only update if it's a real key (not dots/masked and long enough)
			if ( strlen( $api_key ) > 20 && strpos( $api_key, '•' ) === false ) {
				$api_handler = new AI_Chatbot_Pro_API_Handler();
				$settings['api_key'] = $api_handler->encrypt_api_key( $api_key );
			} else {
				// Keep existing key
				$settings['api_key'] = $existing['api_key'] ?? '';
			}
		} else {
			$settings['api_key'] = $existing['api_key'] ?? '';
		}
		
		// Collect other fields
		$settings['chatbot_name'] = isset( $_POST['acbp_chatbot_name'] ) 
			? sanitize_text_field( wp_unslash( $_POST['acbp_chatbot_name'] ) ) 
			: ($existing['chatbot_name'] ?? 'AI Assistant');
			
		$settings['welcome_message'] = isset( $_POST['acbp_welcome_message'] ) 
			? sanitize_textarea_field( wp_unslash( $_POST['acbp_welcome_message'] ) ) 
			: ($existing['welcome_message'] ?? __( 'Hello! How can I help you today?', 'ai-chatbot-pro' ));
			
		$settings['start_open'] = isset( $_POST['acbp_start_open'] ) ? 1 : 0;
		$settings['position'] = isset( $_POST['acbp_position'] ) 
			? sanitize_text_field( wp_unslash( $_POST['acbp_position'] ) ) 
			: ($existing['position'] ?? 'bottom-right');
			
		$settings['theme_color'] = isset( $_POST['acbp_theme_color'] ) 
			? sanitize_hex_color( wp_unslash( $_POST['acbp_theme_color'] ) ) 
			: ($existing['theme_color'] ?? '#0073aa');
			
		$settings['show_on_mobile'] = isset( $_POST['acbp_show_on_mobile'] ) ? 1 : 0;
		
		// Models
		$agent_types = array( 'default', 'sales', 'support', 'custom' );
		foreach ( $agent_types as $agent ) {
			$field_name = 'acbp_model_' . $agent;
			$settings[ 'model_' . $agent ] = isset( $_POST[ $field_name ] ) 
				? sanitize_text_field( wp_unslash( $_POST[ $field_name ] ) ) 
				: ($existing[ 'model_' . $agent ] ?? 'gpt-3.5-turbo');
				
			$context_name = 'acbp_training_context_' . $agent;
			$settings[ 'training_context_' . $agent ] = isset( $_POST[ $context_name ] ) 
				? sanitize_textarea_field( wp_unslash( $_POST[ $context_name ] ) ) 
				: ($existing[ 'training_context_' . $agent ] ?? '');
		}

		// NOW SAVE AS ARRAY - WordPress automatically serializes it!
		$result = update_option( 'acbp_settings', $settings );

		if ( $result ) {
			wp_send_json_success( __( 'Settings saved successfully!', 'ai-chatbot-pro' ) );
		} else {
			wp_send_json_error( __( 'No changes detected or save failed.', 'ai-chatbot-pro' ) );
		}
	}

	/**
	 * AJAX handler for testing API connection.
	 *
	 * @since    1.0.0
	 */
	public function ajax_test_api() {
		check_ajax_referer( 'acbp_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Permission denied.', 'ai-chatbot-pro' ) );
		}

		$api_key     = '';
		$api_handler = new AI_Chatbot_Pro_API_Handler();

		if ( isset( $_POST['api_key'] ) && ! empty( $_POST['api_key'] ) ) {
			// A plaintext key was submitted directly from the form for testing.
			$api_key = sanitize_text_field( wp_unslash( $_POST['api_key'] ) );
		} else {
			// Use the stored (decrypted) key.
			$api_key = $api_handler->get_decrypted_api_key();
		}

		if ( empty( $api_key ) ) {
			wp_send_json_error( __( 'API key is not configured.', 'ai-chatbot-pro' ) );
		}

		$response = wp_remote_get(
			'https://api.openai.com/v1/models',
			array(
				'headers' => array( 'Authorization' => 'Bearer ' . $api_key ),
				'timeout' => 30,
			)
		);

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( $response->get_error_message() );
		}

		if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
			$data      = json_decode( wp_remote_retrieve_body( $response ), true );
			$error_msg = isset( $data['error']['message'] ) ? $data['error']['message'] : __( 'Invalid API key or connection failed.', 'ai-chatbot-pro' );
			wp_send_json_error( $error_msg );
		}

		wp_send_json_success( __( 'API connection successful!', 'ai-chatbot-pro' ) );
	}

	/**
	 * Get available AI models for dropdown.
	 *
	 * @since    1.0.0
	 * @return   array    Array of models.
	 */
	public function get_available_models() {
		$api_handler = new AI_Chatbot_Pro_API_Handler();
		return $api_handler->get_available_models();
	}
}