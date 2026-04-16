<?php
/**
 * API Handler class.
 *
 * Handles OpenAI API communication with proper encryption.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AI_Chatbot_Pro_API_Handler {

	/**
	 * Get or generate encryption key for this site.
	 * 
	 * This generates a unique key per site and stores it.
	 * It won't change unless the plugin is completely reinstalled.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   string    32-byte encryption key.
	 */
	private function get_encryption_key() {
		// Check if we already have a stored key
		$key = get_option( 'acbp_encryption_key' );
		
		if ( empty( $key ) ) {
			// Generate a new random key (32 bytes = 256 bits)
			if ( function_exists( 'random_bytes' ) ) {
				$key = bin2hex( random_bytes( 32 ) );
			} else {
				// Fallback for older PHP
				$key = bin2hex( openssl_random_pseudo_bytes( 32 ) );
			}
			
			// Store it for future use
			update_option( 'acbp_encryption_key', $key );
		}
		
		return $key;
	}

	/**
	 * Encrypt API key.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @param    string $api_key    The plain API key.
	 * @return   string             Encrypted and base64-encoded key.
	 */
	public function encrypt_api_key( $api_key ) {
		$key = $this->get_encryption_key();
		$iv = random_bytes( 16 ); // Initialization vector
		
		$encrypted = openssl_encrypt(
			$api_key,
			'AES-256-CBC',
			$key,
			OPENSSL_RAW_DATA,
			$iv
		);
		
		if ( false === $encrypted ) {
			return false;
		}
		
		// Combine IV + encrypted data and encode
		return base64_encode( $iv . $encrypted );
	}

	/**
	 * Decrypt API key.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $encrypted_data    The encrypted data from DB.
	 * @return   string|false              The decrypted API key or false.
	 */
	private function decrypt_api_key( $encrypted_data ) {
		if ( empty( $encrypted_data ) ) {
			return false;
		}
		
		$key = $this->get_encryption_key();
		$data = base64_decode( $encrypted_data );
		
		if ( false === $data || strlen( $data ) < 17 ) {
			return false;
		}
		
		// Extract IV (first 16 bytes) and ciphertext
		$iv = substr( $data, 0, 16 );
		$ciphertext = substr( $data, 16 );
		
		$decrypted = openssl_decrypt(
			$ciphertext,
			'AES-256-CBC',
			$key,
			OPENSSL_RAW_DATA,
			$iv
		);
		
		return $decrypted;
	}

	/**
	 * Get the stored API key (decrypted).
	 *
	 * Public alias used by the admin test handler.
	 *
	 * @since    1.0.0
	 * @return   string    The decrypted API key.
	 */
	public function get_decrypted_api_key() {
		return $this->get_api_key();
	}

	/**
	 * Get the stored API key (decrypted) — internal use.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   string    The decrypted API key.
	 */
	private function get_api_key() {
		$options = get_option( 'acbp_settings', array() );

		if ( empty( $options['api_key'] ) ) {
			return '';
		}

		// --- First decryption pass ---
		$decrypted = $this->decrypt_api_key( $options['api_key'] );

		if ( false === $decrypted ) {
			// Stored without encryption (legacy fallback).
			return $options['api_key'];
		}

		// If the decrypted value looks like a valid OpenAI key we are done.
		if ( substr( $decrypted, 0, 3 ) === 'sk-' ) {
			return $decrypted;
		}

		// --- Second decryption pass (fixes double-encrypted keys) ---
		// A previous bug caused ajax_save_settings + sanitize_settings to both
		// encrypt the key, resulting in a doubly-encrypted value in the DB.
		// Attempt a second decrypt to recover the original key.
		$double_decrypted = $this->decrypt_api_key( $decrypted );

		if ( false !== $double_decrypted && substr( $double_decrypted, 0, 3 ) === 'sk-' ) {
			// Auto-heal: re-save with single-layer encryption so future reads are fast.
			$healed = $this->encrypt_api_key( $double_decrypted );
			if ( false !== $healed ) {
				$opts            = get_option( 'acbp_settings', array() );
				$opts['api_key'] = $healed;
				// Use $wpdb directly to bypass the sanitize_option filter and avoid
				// triggering another encrypt cycle.
				global $wpdb;
				$wpdb->update(
					$wpdb->options,
					array( 'option_value' => maybe_serialize( $opts ) ),
					array( 'option_name'  => 'acbp_settings' )
				);
				wp_cache_delete( 'acbp_settings', 'options' );
			}

			return $double_decrypted;
		}

		// Fallback: return whatever the first decryption gave us.
		return $decrypted;
	}


	/**
	 * Store API key (called from admin).
	 *
	 * @since    1.0.0
	 * @param    string $api_key    The API key to encrypt and store.
	 * @return   bool                True on success, false on failure.
	 */
	public function store_api_key( $api_key ) {
		if ( empty( $api_key ) ) {
			return false;
		}
		
		$encrypted = $this->encrypt_api_key( sanitize_text_field( $api_key ) );
		
		if ( false === $encrypted ) {
			return false;
		}
		
		$options = get_option( 'acbp_settings', array() );
		$options['api_key'] = $encrypted;
		
		return update_option( 'acbp_settings', $options );
	}

	/**
	 * Send message to OpenAI API.
	 *
	 * @since    1.0.0
	 * @param    array  $messages      The messages.
	 * @param    string $agent_type    The agent type.
	 * @param    array  $options       Additional options.
	 * @return   array|WP_Error        Response or error.
	 */
	public function send_message( $messages, $agent_type = 'default', $options = array() ) {
		$api_key = $this->get_api_key();

		if ( empty( $api_key ) ) {
			return new WP_Error( 'no_api_key', __( 'OpenAI API key is not configured.', 'ai-chatbot-pro' ) );
		}

		$model = $this->get_model_for_agent( $agent_type );
		$system_context = $this->get_system_context( $agent_type );

		// Build message payload
		$payload = array(
			'model'       => $model,
			'messages'    => array(),
			'max_tokens'  => 1000,
			'temperature' => 0.7,
		);

		// Add system context if exists
		if ( ! empty( $system_context ) ) {
			$payload['messages'][] = array(
				'role'    => 'system',
				'content' => $system_context,
			);
		}

		// Add conversation history
		foreach ( $messages as $msg ) {
			$payload['messages'][] = array(
				'role'    => sanitize_text_field( $msg['role'] ),
				'content' => sanitize_textarea_field( $msg['content'] ),
			);
		}

		$response = wp_remote_post(
			'https://api.openai.com/v1/chat/completions',
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $api_key,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
				'timeout' => 30,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) {
			$error_msg = isset( $data['error']['message'] ) ? $data['error']['message'] : 'API request failed';
			return new WP_Error( 'api_error', $error_msg );
		}

		if ( ! isset( $data['choices'][0]['message']['content'] ) ) {
			return new WP_Error( 'invalid_response', __( 'Invalid API response structure.', 'ai-chatbot-pro' ) );
		}

		return array(
			'content'     => $data['choices'][0]['message']['content'],
			'tokens_used' => $data['usage']['total_tokens'] ?? 0,
		);
	}

	/**
	 * Test API connection.
	 *
	 * @since    1.0.0
	 * @return   bool|WP_Error    True on success, WP_Error on failure.
	 */
	public function test_connection() {
		$api_key = $this->get_api_key();

		if ( empty( $api_key ) ) {
			return new WP_Error( 'no_api_key', __( 'API key is not configured.', 'ai-chatbot-pro' ) );
		}

		$response = wp_remote_get(
			'https://api.openai.com/v1/models',
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $api_key,
				),
				'timeout' => 10,
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) {
			return new WP_Error( 'connection_failed', __( 'Could not connect to OpenAI API. Check your API key.', 'ai-chatbot-pro' ) );
		}

		return true;
	}

	/**
	 * Get model for agent type.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $agent_type    The agent type.
	 * @return   string                The model name.
	 */
	private function get_model_for_agent( $agent_type ) {
		$valid_agents = array( 'default', 'sales', 'support', 'custom' );
		if ( ! in_array( $agent_type, $valid_agents, true ) ) {
			$agent_type = 'default';
		}

		$settings  = get_option( 'acbp_settings', array() );
		$model_key = 'model_' . $agent_type;

		$model = isset( $settings[ $model_key ] ) ? $settings[ $model_key ] : 'gpt-3.5-turbo';
		
		// Map to actual OpenAI model names
		$models = array(
			'gpt-4'               => 'gpt-4',
			'gpt-4-turbo-preview' => 'gpt-4-turbo-preview',
			'gpt-3.5-turbo'       => 'gpt-3.5-turbo',
		);
		
		return isset( $models[ $model ] ) ? $models[ $model ] : 'gpt-3.5-turbo';
	}

	/**
	 * Get system context for agent.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $agent_type    The agent type.
	 * @return   string                The system context.
	 */
	private function get_system_context( $agent_type ) {
		$valid_agents = array( 'default', 'sales', 'support', 'custom' );
		if ( ! in_array( $agent_type, $valid_agents, true ) ) {
			$agent_type = 'default';
		}

		$settings    = get_option( 'acbp_settings', array() );
		$context_key = 'training_context_' . $agent_type;
		
		if ( ! empty( $settings[ $context_key ] ) ) {
			return sanitize_textarea_field( $settings[ $context_key ] );
		}
		
		// Default contexts
		$defaults = array(
			'default' => __( 'You are a helpful assistant.', 'ai-chatbot-pro' ),
			'sales'   => __( 'You are a sales assistant. Help customers with products and pricing.', 'ai-chatbot-pro' ),
			'support' => __( 'You are a customer support specialist. Help troubleshoot issues.', 'ai-chatbot-pro' ),
		);
		
		return isset( $defaults[ $agent_type ] ) ? $defaults[ $agent_type ] : $defaults['default'];
	}

	/**
	 * Get available models for dropdown.
	 *
	 * @since    1.0.0
	 * @return   array    Available models.
	 */
	public function get_available_models() {
		return array(
			'gpt-4'               => array( 'name' => 'GPT-4', 'model' => 'gpt-4' ),
			'gpt-4-turbo-preview' => array( 'name' => 'GPT-4 Turbo', 'model' => 'gpt-4-turbo-preview' ),
			'gpt-3.5-turbo'       => array( 'name' => 'GPT-3.5 Turbo', 'model' => 'gpt-3.5-turbo' ),
		);
	}
}