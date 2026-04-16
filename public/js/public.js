(function($) {
    'use strict';

    var ACBPChat = {
        sessionId: '',
        isOpen: false,
        isTyping: false,
        messagesContainer: null,
        input: null,
        
        init: function() {
            if ( ! acbp_public || ! acbp_public.session_id ) {
                return; // Chat session not initialised — do not bind any events.
            }

            this.sessionId = acbp_public.session_id;
            this.messagesContainer = $('.acbp-messages');
            this.input = $('.acbp-input');

            this.bindEvents();
            this.loadConversation();

            // Auto-open if setting is enabled
            if (acbp_public.settings.start_open) {
                this.toggleChat(true);
            }
        },
        
        bindEvents: function() {
            var self = this;
            
            // Toggle chat
            $('.acbp-bubble').on('click', function(e) {
                e.preventDefault();
                self.toggleChat();
            });
            
            // Send message
            $('.acbp-form').on('submit', function(e) {
                e.preventDefault();
                self.sendMessage();
            });
            
            // Clear conversation
            $('.acbp-header-actions').on('click', function(e) {
                e.preventDefault();
                self.clearConversation();
            });
            
            // Close on escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && self.isOpen) {
                    self.toggleChat(false);
                }
            });
        },
        
        toggleChat: function(forceState) {
            var $widget = $('#acbp-chat-widget');
            this.isOpen = (typeof forceState !== 'undefined') ? forceState : !this.isOpen;
            
            if (this.isOpen) {
                $widget.addClass('acbp-open');
                setTimeout(() => this.input.focus(), 300);
            } else {
                $widget.removeClass('acbp-open');
            }
        },
        
        loadConversation: function() {
            var self = this;
            
            $.ajax({
                url: acbp_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'acbp_get_conversation',
                    nonce: acbp_public.ajax_nonce,
                    session_id: this.sessionId
                },
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        self.messagesContainer.empty();
                        response.data.forEach(function(msg) {
                            self.appendMessage(msg.role, msg.content, false);
                        });
                        self.scrollToBottom();
                    }
                }
            });
        },
        
        sendMessage: function() {
            var message = this.input.val().trim();
            if (!message || this.isTyping) return;
            
            // Add user message to UI
            this.appendMessage('user', message);
            this.input.val('');
            
            // Show typing indicator
            this.showTyping(true);
            
            // Send to server
            var self = this;
            var agentType = $('#acbp-chat-widget').data('agent') || 'default';
            
            $.ajax({
                url: acbp_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'acbp_send_message',
                    nonce: acbp_public.ajax_nonce,
                    session_id: this.sessionId,
                    message: message,
                    agent_type: agentType
                },
                success: function(response) {
                    self.showTyping(false);
                    if (response.success) {
                        self.appendMessage('assistant', response.data.message);
                    } else {
                        self.appendMessage('assistant', acbp_public.strings.error_message);
                    }
                },
                error: function(xhr, status) {
                    self.showTyping(false);
                    var msg = acbp_public.strings.error_message;
                    if (status === 'timeout') {
                        msg = 'The request timed out. Please try again.';
                    }
                    self.appendMessage('assistant', msg);
                }
            });
        },
        
        appendMessage: function(role, content, animate = true) {
            var isBot = role === 'assistant' || role === 'bot';
            var messageClass = isBot ? 'acbp-message-bot' : 'acbp-message-user';
            var time = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
            
            var html = '<div class="acbp-message ' + messageClass + '">' +
                      '<div class="acbp-message-content">' + this.escapeHtml(content) + '</div>' +
                      '<div class="acbp-message-time">' + time + '</div>' +
                      '</div>';
            
            this.messagesContainer.append(html);
            this.scrollToBottom();
        },
        
        showTyping: function(show) {
            this.isTyping = show;
            $('.acbp-typing').toggle(show);
            $('.acbp-submit').prop('disabled', show);
            this.scrollToBottom();
        },
        
        scrollToBottom: function() {
            this.messagesContainer.scrollTop(this.messagesContainer[0].scrollHeight);
        },
        
        clearConversation: function() {
            if (!confirm(acbp_public.strings.clear_confirm)) return;
            
            var self = this;
            $.ajax({
                url: acbp_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'acbp_clear_conversation',
                    nonce: acbp_public.ajax_nonce,
                    session_id: this.sessionId
                },
                success: function(response) {
                    if (response.success) {
                        self.messagesContainer.html('');
                        // Add welcome message back
                        self.appendMessage('assistant', acbp_public.settings.welcome_message);
                    }
                }
            });
        },
        
        escapeHtml: function(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        ACBPChat.init();
    });

})(jQuery);
