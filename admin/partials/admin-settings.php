<?php
/**
 * Provide a admin area view for the plugin settings.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = get_option( 'acbp_settings', array() );
$api_key_set = ! empty( $settings['api_key'] ) && strlen( $settings['api_key'] ) > 10;
?>

<div class="wrap acbp-admin-wrap">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

    <div class="acbp-admin-header">
        <div class="acbp-version">Version <?php echo esc_html( ACBP_VERSION ); ?></div>
    </div>

    <form method="post" id="acbp-settings-form">
        <?php settings_fields( 'acbp_settings_group' ); ?>

        <!-- API Configuration Section -->
        <div class="acbp-section">
            <h2><?php esc_html_e( 'API Configuration', 'ai-chatbot-pro' ); ?></h2>
            <p class="description">
                <?php esc_html_e( 'Enter your OpenAI API key. Your key is encrypted before being stored in the database.', 'ai-chatbot-pro' ); ?>
            </p>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="acbp_api_key">
                            <?php esc_html_e( 'OpenAI API Key', 'ai-chatbot-pro' ); ?>
                        </label>
                    </th>
                    <td>
                        <input type="password" id="acbp_api_key" name="acbp_settings[api_key]" class="regular-text"
                            placeholder="<?php echo $api_key_set ? '••••••••••••••••••••••••••' : ''; ?>"
                            autocomplete="off">
                        <?php if ( $api_key_set ) : ?>
                        <span class="acbp-status acbp-status-success">
                            <?php esc_html_e( 'API Key Configured', 'ai-chatbot-pro' ); ?>
                        </span>
                        <?php endif; ?>
                        <button type="button" class="button" id="acbp-test-api">
                            <?php esc_html_e( 'Test Connection', 'ai-chatbot-pro' ); ?>
                        </button>
                        <p class="description">
                            <?php esc_html_e( 'Get your API key from', 'ai-chatbot-pro' ); ?>
                            <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Dashboard</a>
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Appearance Section -->
        <div class="acbp-section">
            <h2><?php esc_html_e( 'Appearance', 'ai-chatbot-pro' ); ?></h2>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="acbp_chatbot_name">
                            <?php esc_html_e( 'Chatbot Name', 'ai-chatbot-pro' ); ?>
                        </label>
                    </th>
                    <td>
                        <input type="text" id="acbp_chatbot_name" name="acbp_settings[chatbot_name]"
                            class="regular-text"
                            value="<?php echo esc_attr( $settings['chatbot_name'] ?? 'AI Assistant' ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="acbp_welcome_message">
                            <?php esc_html_e( 'Welcome Message', 'ai-chatbot-pro' ); ?>
                        </label>
                    </th>
                    <td>
                        <textarea id="acbp_welcome_message" name="acbp_settings[welcome_message]" class="large-text"
                            rows="3"><?php echo esc_textarea( $settings['welcome_message'] ?? __( 'Hello! How can I help you today?', 'ai-chatbot-pro' ) ); ?></textarea>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Theme Color', 'ai-chatbot-pro' ); ?></th>
                    <td>
                        <input type="color" id="acbp_theme_color" name="acbp_settings[theme_color]"
                            value="<?php echo esc_attr( $settings['theme_color'] ?? '#0073aa' ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Position', 'ai-chatbot-pro' ); ?></th>
                    <td>
                        <select name="acbp_settings[position]" id="acbp_position">
                            <option value="bottom-right"
                                <?php selected( $settings['position'] ?? 'bottom-right', 'bottom-right' ); ?>>
                                <?php esc_html_e( 'Bottom Right', 'ai-chatbot-pro' ); ?>
                            </option>
                            <option value="bottom-left"
                                <?php selected( $settings['position'] ?? '', 'bottom-left' ); ?>>
                                <?php esc_html_e( 'Bottom Left', 'ai-chatbot-pro' ); ?>
                            </option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Start Open', 'ai-chatbot-pro' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="acbp_settings[start_open]" value="1"
                                <?php checked( $settings['start_open'] ?? 0, 1 ); ?>>
                            <?php esc_html_e( 'Open chatbot automatically when page loads', 'ai-chatbot-pro' ); ?>
                        </label>
                    </td>
                </tr>

                <tr>
                    <th scope="row"><?php esc_html_e( 'Mobile Display', 'ai-chatbot-pro' ); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="acbp_settings[show_on_mobile]" value="1"
                                <?php checked( $settings['show_on_mobile'] ?? 1, 1 ); ?>>
                            <?php esc_html_e( 'Show chatbot on mobile devices', 'ai-chatbot-pro' ); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Default Model Section -->
        <div class="acbp-section">
            <h2><?php esc_html_e( 'Default AI Model', 'ai-chatbot-pro' ); ?></h2>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="acbp_model_default">
                            <?php esc_html_e( 'Model', 'ai-chatbot-pro' ); ?>
                        </label>
                    </th>
                    <td>
                        <select name="acbp_settings[model_default]" id="acbp_model_default">
                            <?php
							$models = ( new AI_Chatbot_Pro_Admin( 'ai-chatbot-pro', ACBP_VERSION ) )->get_available_models();
							foreach ( $models as $key => $model ) :
								?>
                            <option value="<?php echo esc_attr( $key ); ?>"
                                <?php selected( $settings['model_default'] ?? 'gpt-3.5-turbo', $key ); ?>>
                                <?php echo esc_html( $model['name'] ); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">
                            <?php esc_html_e( 'Select the default AI model for general conversations.', 'ai-chatbot-pro' ); ?>
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Shortcode Information -->
        <div class="acbp-section">
            <h2><?php esc_html_e( 'Shortcode', 'ai-chatbot-pro' ); ?></h2>
            <p>
                <?php esc_html_e( 'Use this shortcode to embed the chatbot on specific pages:', 'ai-chatbot-pro' ); ?>
            </p>
            <code class="acbp-shortcode">[ai_chatbot]</code>
            <p class="description">
                <?php esc_html_e( 'You can also specify an agent type:', 'ai-chatbot-pro' ); ?>
                <code>[ai_chatbot agent="sales"]</code>
            </p>
        </div>

        <?php submit_button( __( 'Save Settings', 'ai-chatbot-pro' ) ); ?>
    </form>
</div>