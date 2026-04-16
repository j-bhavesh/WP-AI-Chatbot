<?php
/**
 * Database handler class.
 *
 * This class handles all database operations for the chatbot.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database handler class.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro_Database {

	/**
	 * Table name for conversations.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $table_name    The name of the database table.
	 */
	private $table_name;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		global $wpdb;
		$this->table_name = $wpdb->prefix . 'acbp_conversations';
	}

	/**
	 * Create database tables on plugin activation.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'acbp_conversations';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			session_id varchar(64) NOT NULL,
			user_id bigint(20) unsigned DEFAULT 0,
			role varchar(20) NOT NULL,
			content text NOT NULL,
			agent_type varchar(50) DEFAULT 'default',
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY session_id (session_id),
			KEY user_id (user_id),
			KEY created_at (created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Drop database tables on plugin uninstall.
	 *
	 * @since    1.0.0
	 */
	public static function uninstall() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'acbp_conversations';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
		$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" );
	}

	/**
	 * Save a message to the database.
	 *
	 * @since    1.0.0
	 * @param    string $session_id    The session identifier.
	 * @param    string $role          The role (user/assistant/system).
	 * @param    string $content       The message content.
	 * @param    string $agent_type    The AI agent type.
	 * @param    int    $user_id       The user ID (0 for guests).
	 * @return   int|false             The ID of the inserted row, or false on error.
	 */
	public function save_message( $session_id, $role, $content, $agent_type = 'default', $user_id = 0 ) {
		global $wpdb;

		// Sanitize inputs.
		$session_id = sanitize_text_field( $session_id );
		$role = sanitize_text_field( $role );
		$agent_type = sanitize_text_field( $agent_type );
		$user_id = absint( $user_id );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->insert(
			$this->table_name,
			array(
				'session_id' => $session_id,
				'user_id'    => $user_id,
				'role'       => $role,
				'content'    => wp_kses_post( $content ),
				'agent_type' => $agent_type,
			),
			array(
				'%s',
				'%d',
				'%s',
				'%s',
				'%s',
			)
		);

		if ( false === $result ) {
			return false;
		}

		return $wpdb->insert_id;
	}

	/**
	 * Get conversation history for a session.
	 *
	 * @since    1.0.0
	 * @param    string $session_id    The session identifier.
	 * @param    int    $limit         Maximum number of messages to retrieve.
	 * @return   array                 Array of conversation messages.
	 */
	public function get_conversation( $session_id, $limit = 50 ) {
		global $wpdb;

		$session_id = sanitize_text_field( $session_id );
		$limit = absint( $limit );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT role, content, agent_type, created_at 
				FROM {$this->table_name} 
				WHERE session_id = %s 
				ORDER BY created_at ASC 
				LIMIT %d",
				$session_id,
				$limit
			),
			ARRAY_A
		);

		return $results ? $results : array();
	}

	/**
	 * Clear conversation history for a session.
	 *
	 * @since    1.0.0
	 * @param    string $session_id    The session identifier.
	 * @return   bool                  True on success, false on failure.
	 */
	public function clear_conversation( $session_id ) {
		global $wpdb;

		$session_id = sanitize_text_field( $session_id );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->delete(
			$this->table_name,
			array( 'session_id' => $session_id ),
			array( '%s' )
		);

		return false !== $result;
	}

	/**
	 * Clean up old conversations (older than specified days).
	 *
	 * @since    1.0.0
	 * @param    int $days    Number of days to keep.
	 * @return   int          Number of rows deleted.
	 */
	public function cleanup_old_conversations( $days = 30 ) {
		global $wpdb;

		$days = absint( $days );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$result = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$this->table_name} 
				WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
				$days
			)
		);

		return $result ? $result : 0;
	}
}