(function($) {
    'use strict';

    $(document).ready(function() {
        // Tab switching
        $('.acbp-tab-button').on('click', function() {
            var tabId = $(this).data('tab');
            
            $('.acbp-tab-button').removeClass('active');
            $('.acbp-tab-content').removeClass('active');
            
            $(this).addClass('active');
            $('#' + tabId).addClass('active');
        });

        // Test API connection
        // $('#acbp-test-api').on('click', function(e) {
        //     e.preventDefault();
        //     var $button = $(this);
        //     var originalText = $button.text();
            
        //     $button.prop('disabled', true).text('Testing...');
            
        //     $.ajax({
        //         url: acbp_admin.ajax_url,
        //         type: 'POST',
        //         data: {
        //             action: 'acbp_test_api',
        //             nonce: acbp_admin.ajax_nonce
        //         },
        //         success: function(response) {
        //             if (response.success) {
        //                 alert(acbp_admin.strings.test_success);
        //             } else {
        //                 alert(acbp_admin.strings.test_error + ': ' + response.data);
        //             }
        //         },
        //         error: function() {
        //             alert(acbp_admin.strings.test_error);
        //         },
        //         complete: function() {
        //             $button.prop('disabled', false).text(originalText);
        //         }
        //     });
        // });
        $('#acbp-test-api').on('click', function(e) {
            e.preventDefault();
            var $button = $(this);
            var originalText = $button.text();
            var apiKey = $('#acbp_api_key').val(); // Get current value from field
            
            $button.prop('disabled', true).text('Testing...');
            
            $.ajax({
                url: acbp_admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'acbp_test_api',
                    nonce: acbp_admin.ajax_nonce,
                    api_key: apiKey // Send the key from the form
                },
                success: function(response) {
                    if (response.success) {
                        alert(acbp_admin.strings.test_success);
                    } else {
                        alert(acbp_admin.strings.test_error + ': ' + response.data);
                    }
                },
                error: function() {
                    alert(acbp_admin.strings.test_error);
                },
                complete: function() {
                    $button.prop('disabled', false).text(originalText);
                }
            });
        });

        // AJAX form submission
        $('#acbp-settings-form, #acbp-training-form').on('submit', function(e) {
            e.preventDefault();
	
            var $form = $(this);
            var $submitButton = $form.find('input[type="submit"]');
            var originalText = $submitButton.val();
            
            $submitButton.prop('disabled', true).val('Saving...');
            
            // Collect values individually (avoids security fields)
            var formData = {
                action: 'acbp_save_settings',
                nonce: acbp_admin.ajax_nonce,
                acbp_api_key: $('#acbp_api_key').val(),
                acbp_chatbot_name: $('#acbp_chatbot_name').val(),
                acbp_welcome_message: $('#acbp_welcome_message').val(),
                acbp_theme_color: $('#acbp_theme_color').val(),
                acbp_position: $('#acbp_position').val(),
                acbp_model_default: $('#acbp_model_default').val(),
                acbp_start_open: $('#acbp_start_open').is(':checked') ? 1 : 0,
                acbp_show_on_mobile: $('#acbp_show_on_mobile').is(':checked') ? 1 : 0
            };
            
            // Add training fields if on training page
            $('.acbp-tab-content.active textarea').each(function() {
                var name = $(this).attr('name').replace('acbp_settings[', '').replace(']', '');
                formData['acbp_' + name] = $(this).val();
            });
            
            $.ajax({
                url: acbp_admin.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        showNotice('success', response.data);
                    } else {
                        showNotice('error', response.data);
                    }
                },
                error: function() {
                    showNotice('error', acbp_admin.strings.save_error);
                },
                complete: function() {
                    $submitButton.prop('disabled', false).val(originalText);
                }
            });
        });

        function showNotice(type, message) {
            var $notice = $('<div class="acbp-notice acbp-notice-' + type + '">' + message + '</div>');
            $('.acbp-admin-wrap h1').after($notice);
            $notice.fadeIn().delay(3000).fadeOut(function() {
                $(this).remove();
            });
        }
    });

})(jQuery);
