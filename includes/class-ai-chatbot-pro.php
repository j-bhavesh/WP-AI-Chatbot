<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The core plugin class.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */
class AI_Chatbot_Pro {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      AI_Chatbot_Pro_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'ACBP_VERSION' ) ) {
			$this->version = ACBP_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'ai-chatbot-pro';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - AI_Chatbot_Pro_Loader. Orchestrates the hooks of the plugin.
	 * - AI_Chatbot_Pro_i18n. Defines internationalization functionality.
	 * - AI_Chatbot_Pro_Admin. Defines all hooks for the admin area.
	 * - AI_Chatbot_Pro_Public. Defines all hooks for the public side of the site.
	 * - AI_Chatbot_Pro_API_Handler. Handles OpenAI API communication.
	 * - AI_Chatbot_Pro_Database. Handles database operations.
	 * - AI_Chatbot_Pro_Session. Handles session management.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		// The class responsible for orchestrating the actions and filters of the core plugin.
		require_once ACBP_PLUGIN_DIR . 'includes/class-loader.php';

		// The class responsible for defining internationalization functionality.
		require_once ACBP_PLUGIN_DIR . 'includes/class-i18n.php';

		// The class responsible for defining all actions that occur in the admin area.
		require_once ACBP_PLUGIN_DIR . 'includes/class-admin.php';

		// The class responsible for defining all actions that occur in the public-facing side.
		require_once ACBP_PLUGIN_DIR . 'includes/class-public.php';

		// The class responsible for handling API calls.
		require_once ACBP_PLUGIN_DIR . 'includes/class-api-handler.php';

		// The class responsible for database operations.
		require_once ACBP_PLUGIN_DIR . 'includes/class-database.php';

		// The class responsible for session handling.
		require_once ACBP_PLUGIN_DIR . 'includes/class-session-handler.php';

		$this->loader = new AI_Chatbot_Pro_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the AI_Chatbot_Pro_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {
		$plugin_i18n = new AI_Chatbot_Pro_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new AI_Chatbot_Pro_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );
		$this->loader->add_action( 'wp_ajax_acbp_save_settings', $plugin_admin, 'ajax_save_settings' );
		$this->loader->add_action( 'wp_ajax_acbp_test_api', $plugin_admin, 'ajax_test_api' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
		$plugin_public = new AI_Chatbot_Pro_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'render_chat_widget' );
		
		// AJAX handlers for chat.
		$this->loader->add_action( 'wp_ajax_acbp_send_message', $plugin_public, 'ajax_send_message' );
		$this->loader->add_action( 'wp_ajax_nopriv_acbp_send_message', $plugin_public, 'ajax_send_message' );
		$this->loader->add_action( 'wp_ajax_acbp_get_conversation', $plugin_public, 'ajax_get_conversation' );
		$this->loader->add_action( 'wp_ajax_nopriv_acbp_get_conversation', $plugin_public, 'ajax_get_conversation' );
		$this->loader->add_action( 'wp_ajax_acbp_clear_conversation', $plugin_public, 'ajax_clear_conversation' );
		$this->loader->add_action( 'wp_ajax_nopriv_acbp_clear_conversation', $plugin_public, 'ajax_clear_conversation' );

		// Register shortcode.
		add_shortcode( 'ai_chatbot', array( $plugin_public, 'render_shortcode' ) );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    AI_Chatbot_Pro_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}