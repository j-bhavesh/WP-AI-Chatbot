<?php
/**
 * Provide a admin area view for the training and agents.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = get_option( 'acbp_settings', array() );
$agent_types = array(
	'default' => __( 'General Assistant', 'ai-chatbot-pro' ),
	'sales'   => __( 'Sales Specialist', 'ai-chatbot-pro' ),
	'support' => __( 'Support Specialist', 'ai-chatbot-pro' ),
	'custom'  => __( 'Custom Agent', 'ai-chatbot-pro' ),
);
?>

<div class="wrap acbp-admin-wrap">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

    <div class="acbp-tabs">
        <?php foreach ( $agent_types as $key => $label ) : ?>
        <button class="acbp-tab-button <?php echo ( 'default' === $key ) ? 'active' : ''; ?>"
            data-tab="tab-<?php echo esc_attr( $key ); ?>">
            <?php echo esc_html( $label ); ?>
        </button>
        <?php endforeach; ?>
    </div>

    <form method="post" id="acbp-training-form">
        <?php settings_fields( 'acbp_settings_group' ); ?>

        <?php foreach ( $agent_types as $key => $label ) : ?>
        <div id="tab-<?php echo esc_attr( $key ); ?>"
            class="acbp-tab-content <?php echo ( 'default' === $key ) ? 'active' : ''; ?>">

            <div class="acbp-section">
                <h2><?php echo esc_html( $label ); ?></h2>

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="acbp_model_<?php echo esc_attr( $key ); ?>">
                                <?php esc_html_e( 'AI Model', 'ai-chatbot-pro' ); ?>
                            </label>
                        </th>
                        <td>
                            <select name="acbp_settings[model_<?php echo esc_attr( $key ); ?>]"
                                id="acbp_model_<?php echo esc_attr( $key ); ?>">
                                <?php
									$models = ( new AI_Chatbot_Pro_Admin( 'ai-chatbot-pro', ACBP_VERSION ) )->get_available_models();
									foreach ( $models as $model_key => $model ) :
										$current_model = $settings[ 'model_' . $key ] ?? 'gpt-3.5-turbo';
										?>
                                <option value="<?php echo esc_attr( $model_key ); ?>"
                                    <?php selected( $current_model, $model_key ); ?>>
                                    <?php echo esc_html( $model['name'] ); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="acbp_training_context_<?php echo esc_attr( $key ); ?>">
                                <?php esc_html_e( 'Training Context / Instructions', 'ai-chatbot-pro' ); ?>
                            </label>
                        </th>
                        <td>
                            <textarea name="acbp_settings[training_context_<?php echo esc_attr( $key ); ?>]"
                                id="acbp_training_context_<?php echo esc_attr( $key ); ?>" class="large-text" rows="15"
                                placeholder="<?php esc_attr_e( 'Enter specific instructions for this AI agent...&#10;&#10;For example:&#10;- Your company information&#10;- Products and services&#10;- FAQ responses&#10;- Tone and personality guidelines&#10;- Specific knowledge base', 'ai-chatbot-pro' ); ?>"><?php 
									echo esc_textarea( $settings[ 'training_context_' . $key ] ?? '' ); 
								?></textarea>
                            <p class="description">
                                <?php esc_html_e( 'This context helps the AI provide accurate and relevant responses. The more specific your training data, the better the responses.', 'ai-chatbot-pro' ); ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php endforeach; ?>

        <?php submit_button( __( 'Save Training Data', 'ai-chatbot-pro' ) ); ?>
    </form>
</div>