<?php
/**
 * Template for the chat widget.
 *
 * @since      1.0.0
 * @package    AI_Chatbot_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$position_class = 'bottom-right' === $position ? 'acbp-position-right' : 'acbp-position-left';
$open_class = $start_open ? 'acbp-open' : '';
?>

<div id="acbp-chat-widget"
    class="acbp-widget <?php echo esc_attr( $position_class ); ?> <?php echo esc_attr( $open_class ); ?>"
    data-agent="<?php echo esc_attr( $agent_type ); ?>">

    <!-- Chat Bubble (Toggle Button) -->
    <button class="acbp-bubble" aria-label="<?php esc_attr_e( 'Open chat', 'ai-chatbot-pro' ); ?>">
        <svg class="acbp-icon-open" viewBox="0 0 24 24" width="24" height="24">
            <path fill="currentColor" d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z" />
        </svg>
        <svg class="acbp-icon-close" viewBox="0 0 24 24" width="24" height="24">
            <path fill="currentColor"
                d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
        </svg>
    </button>

    <!-- Chat Window -->
    <div class="acbp-chat-window">
        <!-- Header -->
        <div class="acbp-header">
            <div class="acbp-header-avatar">
                <svg viewBox="0 0 24 24" width="32" height="32">
                    <path fill="currentColor"
                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z" />
                </svg>
            </div>
            <div class="acbp-header-info">
                <h3 class="acbp-header-title"><?php echo esc_html( $chatbot_name ); ?></h3>
                <span class="acbp-header-status"><?php esc_html_e( 'Online', 'ai-chatbot-pro' ); ?></span>
            </div>
            <button class="acbp-header-actions"
                aria-label="<?php esc_attr_e( 'Clear conversation', 'ai-chatbot-pro' ); ?>">
                <svg viewBox="0 0 24 24" width="18" height="18">
                    <path fill="currentColor"
                        d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                </svg>
            </button>
        </div>

        <!-- Messages Container -->
        <div class="acbp-messages">
            <div class="acbp-message acbp-message-bot">
                <div class="acbp-message-content">
                    <?php echo esc_html( $welcome_message ); ?>
                </div>
                <div class="acbp-message-time"><?php echo esc_html( current_time( 'g:i A' ) ); ?></div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div class="acbp-typing" style="display: none;">
            <div class="acbp-typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <!-- Input Area -->
        <div class="acbp-input-area">
            <form class="acbp-form">
                <input type="text" class="acbp-input"
                    placeholder="<?php esc_attr_e( 'Type your message...', 'ai-chatbot-pro' ); ?>" maxlength="1000"
                    autocomplete="off">
                <button type="submit" class="acbp-submit"
                    aria-label="<?php esc_attr_e( 'Send message', 'ai-chatbot-pro' ); ?>">
                    <svg viewBox="0 0 24 24" width="20" height="20">
                        <path fill="currentColor" d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>