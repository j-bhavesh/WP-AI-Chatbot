<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro_Public {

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
	 * Database handler instance.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      AI_Chatbot_Pro_Database    $database    Database handler.
	 */
	private $database;

	/**
	 * Session handler instance.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      AI_Chatbot_Pro_Session_Handler    $session    Session handler.
	 */
	private $session;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string $plugin_name    The name of the plugin.
	 * @param    string $version        The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->database = new AI_Chatbot_Pro_Database();
		$this->session = new AI_Chatbot_Pro_Session_Handler();
	}

	/**
	 * Register the stylesheets for the public-facing side.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		$settings = get_option( 'acbp_settings', array() );
		
		// Only enqueue if chatbot is enabled.
		if ( ! $this->should_display_chatbot() ) {
			return;
		}

		wp_enqueue_style(
			$this->plugin_name,
			ACBP_PLUGIN_URL . 'public/css/public.css',
			array(),
			$this->version,
			'all'
		);

		// Add custom CSS variables for theming.
		$theme_color = isset( $settings['theme_color'] ) ? sanitize_hex_color( $settings['theme_color'] ) : '#0073aa';
		if ( empty( $theme_color ) ) {
			$theme_color = '#0073aa';
		}
		$custom_css = "
			:root {
				--acbp-primary-color: {$theme_color};
				--acbp-primary-hover: " . $this->adjust_brightness( $theme_color, -20 ) . ";
			}
		";
		wp_add_inline_style( $this->plugin_name, $custom_css );
	}

	/**
	 * Register the JavaScript for the public-facing side.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		// Only enqueue if chatbot is enabled.
		if ( ! $this->should_display_chatbot() ) {
			return;
		}

		wp_enqueue_script(
			$this->plugin_name,
			ACBP_PLUGIN_URL . 'public/js/public.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		$session_id = $this->session->get_session_id();
		
		wp_localize_script(
			$this->plugin_name,
			'acbp_public',
			array(
				'ajax_url'        => admin_url( 'admin-ajax.php' ),
				'ajax_nonce'      => wp_create_nonce( 'acbp_public_nonce' ),
				'session_id'      => $session_id,
				'settings'        => $this->get_public_settings(),
				'strings'         => array(
					'placeholder'     => __( 'Type your message...', 'ai-chatbot-pro' ),
					'send'             => __( 'Send', 'ai-chatbot-pro' ),
					'typing'           => __( 'Typing...', 'ai-chatbot-pro' ),
					'error_message'    => __( 'Sorry, something went wrong. Please try again.', 'ai-chatbot-pro' ),
					'clear_confirm'    => __( 'Are you sure you want to clear the conversation?', 'ai-chatbot-pro' ),
				),
			)
		);
	}

	/**
	 * Determine if chatbot should be displayed.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   bool    Whether to display the chatbot.
	 */
	private function should_display_chatbot() {
		$settings = get_option( 'acbp_settings', array() );

		// Don't show if no API key.
		if ( empty( $settings['api_key'] ) ) {
			return false;
		}

		// Mobile check.
		if ( wp_is_mobile() && empty( $settings['show_on_mobile'] ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Get settings for public use.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   array    Public settings.
	 */
	private function get_public_settings() {
		$settings = get_option( 'acbp_settings', array() );
		
		return array(
			'chatbot_name'    => $settings['chatbot_name'] ?? 'AI Assistant',
			'welcome_message' => $settings['welcome_message'] ?? __( 'Hello! How can I help you today?', 'ai-chatbot-pro' ),
			'start_open'      => ! empty( $settings['start_open'] ),
			'position'        => $settings['position'] ?? 'bottom-right',
			'agent_type'      => 'default',
		);
	}

	/**
	 * Render the chat widget in footer.
	 *
	 * @since    1.0.0
	 */
	public function render_chat_widget() {
		if ( ! $this->should_display_chatbot() ) {
			return;
		}

		// Don't render if already rendered via shortcode.
		if ( did_action( 'acbp_chat_rendered' ) ) {
			return;
		}

		$this->render_chatbot_html();
	}

	/**
	 * Render chatbot HTML.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    array $atts    Optional attributes.
	 */
	private function render_chatbot_html( $atts = array() ) {
		$settings = get_option( 'acbp_settings', array() );
		$agent_type = isset( $atts['agent'] ) ? sanitize_text_field( $atts['agent'] ) : 'default';
		
		$chatbot_name = $settings['chatbot_name'] ?? 'AI Assistant';
		$welcome_message = $settings['welcome_message'] ?? __( 'Hello! How can I help you today?', 'ai-chatbot-pro' );
		$start_open = ! empty( $settings['start_open'] );
		$position = $settings['position'] ?? 'bottom-right';
		
		include ACBP_PLUGIN_DIR . 'public/partials/chat-widget.php';
		
		do_action( 'acbp_chat_rendered' );
	}

	/**
	 * Shortcode handler for embedding chatbot.
	 *
	 * @since    1.0.0
	 * @param    array $atts    Shortcode attributes.
	 * @return   string         HTML output.
	 */
	public function render_shortcode( $atts ) {
		if ( ! $this->should_display_chatbot() ) {
			return '';
		}

		$atts = shortcode_atts(
			array(
				'agent' => 'default',
			),
			$atts,
			'ai_chatbot'
		);

		ob_start();
		$this->render_chatbot_html( $atts );
		return ob_get_clean();
	}

	/**
	 * AJAX handler for sending messages.
	 *
	 * Saves the user message, fetches conversation history, calls the OpenAI
	 * API with full context, then saves and returns the assistant reply.
	 *
	 * @since    1.0.0
	 */
	public function ajax_send_message() {
		check_ajax_referer( 'acbp_public_nonce', 'nonce' );

		if ( ! isset( $_POST['message'] ) || ! isset( $_POST['session_id'] ) ) {
			wp_send_json_error( __( 'Invalid request.', 'ai-chatbot-pro' ) );
		}

		$message    = sanitize_textarea_field( wp_unslash( $_POST['message'] ) );
		$session_id = sanitize_text_field( wp_unslash( $_POST['session_id'] ) );
		$agent_type = isset( $_POST['agent_type'] ) ? sanitize_text_field( wp_unslash( $_POST['agent_type'] ) ) : 'default';

		if ( empty( $message ) ) {
			wp_send_json_error( __( 'Message cannot be empty.', 'ai-chatbot-pro' ) );
		}

		$user_id     = get_current_user_id();
		$api_handler = new AI_Chatbot_Pro_API_Handler();

		// Save the user's message to the database.
		$this->database->save_message( $session_id, 'user', $message, $agent_type, $user_id );

		// Retrieve the last 20 messages so the AI has conversation context.
		$history  = $this->database->get_conversation( $session_id, 20 );
		$messages = array();
		foreach ( $history as $msg ) {
			$messages[] = array(
				'role'    => $msg['role'],
				'content' => $msg['content'],
			);
		}

		// Call the OpenAI API with full conversation history.
		$response = $api_handler->send_message( $messages, $agent_type );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( $response->get_error_message() );
		}

		// Save the assistant's reply.
		$this->database->save_message( $session_id, 'assistant', $response['content'], $agent_type, $user_id );

		wp_send_json_success( array(
			'message' => $response['content'],
			'tokens'  => $response['tokens_used'],
		) );
	}

	/**
	 * AJAX handler for getting conversation.
	 *
	 * @since    1.0.0
	 */
	public function ajax_get_conversation() {
		check_ajax_referer( 'acbp_public_nonce', 'nonce' );

		if ( ! isset( $_POST['session_id'] ) ) {
			wp_send_json_error( __( 'Invalid session.', 'ai-chatbot-pro' ) );
		}

		$session_id = sanitize_text_field( wp_unslash( $_POST['session_id'] ) );
		$messages = $this->database->get_conversation( $session_id );

		wp_send_json_success( $messages );
	}

	/**
	 * AJAX handler for clearing conversation.
	 *
	 * @since    1.0.0
	 */
	public function ajax_clear_conversation() {
		check_ajax_referer( 'acbp_public_nonce', 'nonce' );

		if ( ! isset( $_POST['session_id'] ) ) {
			wp_send_json_error( __( 'Invalid session.', 'ai-chatbot-pro' ) );
		}

		$session_id = sanitize_text_field( wp_unslash( $_POST['session_id'] ) );
		$result = $this->database->clear_conversation( $session_id );

		if ( $result ) {
			wp_send_json_success( __( 'Conversation cleared.', 'ai-chatbot-pro' ) );
		} else {
			wp_send_json_error( __( 'Could not clear conversation.', 'ai-chatbot-pro' ) );
		}
	}

	/**
	 * Adjust color brightness.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $hex    The hex color.
	 * @param    int    $steps  Steps to adjust (-255 to 255).
	 * @return   string         The adjusted hex color.
	 */
	private function adjust_brightness( $hex, $steps ) {
		$hex = ltrim( $hex, '#' );
		
		$r = max( 0, min( 255, hexdec( substr( $hex, 0, 2 ) ) + $steps ) );
		$g = max( 0, min( 255, hexdec( substr( $hex, 2, 2 ) ) + $steps ) );
		$b = max( 0, min( 255, hexdec( substr( $hex, 4, 2 ) ) + $steps ) );
		
		return '#' . dechex( $r ) . dechex( $g ) . dechex( $b );
	}
}