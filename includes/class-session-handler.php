<?php
/**
 * Session handler class.
 *
 * This class manages user sessions for the chatbot to maintain
 * conversation state across page loads.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Session handler class.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro_Session_Handler {

	/**
	 * Cookie name for session.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $cookie_name    The name of the session cookie.
	 */
	private $cookie_name;

	/**
	 * Session duration in seconds (7 days).
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      int    $session_duration    Session duration in seconds.
	 */
	private $session_duration;

	/**
	 * Initialize the class.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		$this->cookie_name = 'acbp_session';
		$this->session_duration = 7 * DAY_IN_SECONDS;
	}

	/**
	 * Get or create a session ID.
	 *
	 * @since    1.0.0
	 * @return   string    The session ID.
	 */
	public function get_session_id() {
		// Check for existing session in cookie.
		if ( isset( $_COOKIE[ $this->cookie_name ] ) ) {
			$session_id = sanitize_text_field( wp_unslash( $_COOKIE[ $this->cookie_name ] ) );
			if ( $this->validate_session_id( $session_id ) ) {
				return $session_id;
			}
		}

		// Create new session.
		$session_id = $this->generate_session_id();
		$this->set_session_cookie( $session_id );

		return $session_id;
	}

	/**
	 * Generate a new session ID.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   string    A unique session ID.
	 */
	private function generate_session_id() {
		if ( function_exists( 'random_bytes' ) ) {
			return bin2hex( random_bytes( 32 ) );
		}
		// Fallback for older PHP (< 7.0) — still more random than uniqid alone.
		return bin2hex( openssl_random_pseudo_bytes( 32 ) );
	}

	/**
	 * Validate a session ID.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $session_id    The session ID to validate.
	 * @return   bool                  True if valid, false otherwise.
	 */
	private function validate_session_id( $session_id ) {
		if ( empty( $session_id ) || ! is_string( $session_id ) ) {
			return false;
		}

		if ( strlen( $session_id ) !== 64 ) {
			return false;
		}

		if ( ! ctype_xdigit( $session_id ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Set the session cookie.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    string $session_id    The session ID to set.
	 */
	private function set_session_cookie( $session_id ) {
		setcookie(
			$this->cookie_name,
			$session_id,
			time() + $this->session_duration,
			COOKIEPATH,
			COOKIE_DOMAIN,
			is_ssl(),
			true // HttpOnly flag.
		);
	}

	/**
	 * Clear the session.
	 *
	 * @since    1.0.0
	 */
	public function clear_session() {
		setcookie(
			$this->cookie_name,
			'',
			time() - 3600,
			COOKIEPATH,
			COOKIE_DOMAIN,
			is_ssl(),
			true
		);
	}
}