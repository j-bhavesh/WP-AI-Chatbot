=== AI Chatbot Pro ===
Contributors: Bhavesh Jethava
Tags: chatbot, openai, chatgpt, ai, customer support, live chat, gpt-4
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A professional ChatGPT-powered chatbot with conversation memory, customizable AI agents, secure API key storage, and multiple GPT model support.

== Description ==

AI Chatbot Pro brings the power of OpenAI's GPT models to your WordPress website. Engage your visitors with an intelligent, customizable chatbot that remembers the full conversation as users navigate your site.

= Features =

* **Multiple AI Models** - Choose from GPT-4, GPT-4 Turbo, or GPT-3.5 Turbo per agent
* **Conversation Memory** - Full chat history is saved and sent to the AI so it always has context
* **Multiple AI Agents** - Create specialized agents for Default, Sales, Support, and Custom purposes
* **Training / System Prompt** - Customize each agent's behavior with specific business information
* **Secure API Key Storage** - AES-256-CBC encrypted storage of your OpenAI API key
* **Shortcode Support** - Embed the chatbot anywhere with `[ai_chatbot]` or `[ai_chatbot agent="sales"]`
* **Customizable Appearance** - Brand colors, position (bottom-right / bottom-left), and chatbot name
* **Mobile Responsive** - Works on all devices; mobile display can be toggled on/off
* **Privacy Compliant** - Secure session handling with HttpOnly cookies; no third-party tracking
* **Auto Cleanup** - Old conversations are automatically removed after 30 days

= Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher (PHP 8.x recommended)
* An active OpenAI account with a funded API key (see FAQ)

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/ai-chatbot-pro/`
2. Activate the plugin through the **Plugins** menu in WordPress
3. Go to **AI Chatbot → Settings** in your WordPress admin
4. Enter your OpenAI API key and click **Save Settings**
5. Optionally customize the chatbot name, welcome message, colors, and position
6. Add training instructions for each agent under **AI Chatbot → Training & Agents**
7. The chat widget will automatically appear on your site's frontend

== Frequently Asked Questions ==

= Where do I get an OpenAI API key? =

1. Create an account at https://platform.openai.com
2. Go to **Settings → API Keys** and click **Create new secret key**
3. Copy the key (starts with `sk-`) and paste it into the plugin settings

= Do I need to pay OpenAI to use this plugin? =

Yes. OpenAI's API is a paid service. You must add a credit card and purchase credits at https://platform.openai.com/settings/organization/billing before your API key will work. New accounts without billing set up will receive a "quota exceeded" error even on first use.

Cost is very low — approximately $0.10–$0.20 per 1,000 messages using GPT-3.5 Turbo.

= Is my API key stored securely? =

Yes. Your API key is encrypted with AES-256-CBC (a strong industry-standard cipher) before being saved to the database. The unique encryption key is generated per site and stored separately from the encrypted key.

= How do I embed the chatbot on a specific page only? =

Use the shortcode `[ai_chatbot]` on any page or post. You can also specify an agent type:

`[ai_chatbot agent="sales"]`
`[ai_chatbot agent="support"]`

= Can I have different AI personalities for different pages? =

Yes! Create separate training instructions for each agent type (Default, Sales, Support, Custom) under **AI Chatbot → Training & Agents**, then use the shortcode with the matching agent.

= The chatbot says "Sorry, something went wrong" — what do I do? =

1. Check that your OpenAI API key is entered correctly in **AI Chatbot → Settings**
2. Make sure your OpenAI account has credits — visit https://platform.openai.com/settings/organization/billing
3. Click the **Test API Connection** button in the plugin settings to verify the key works
4. If using a project API key (`sk-proj-`), ensure billing is enabled on the project

= What happens to old conversations? =

Conversations older than 30 days are automatically deleted from the database. You can also manually clear a conversation using the trash icon inside the chat widget.

= Can guests (non-logged-in visitors) use the chatbot? =

Yes. The chatbot works for all visitors. Sessions are tracked via a secure HttpOnly cookie that expires after 7 days.

== Screenshots ==

1. Chat widget on the frontend
2. Admin settings page — API key and appearance
3. Training & Agents page — custom system prompts per agent
4. Analytics dashboard

== Changelog ==

= 1.1.0 =
* Fixed: Conversation history was not being saved or sent to the AI — every message was handled without context (critical bug fix)
* Fixed: API key was being double-encrypted on save, causing all chat requests to fail
* Fixed: "Show on Mobile" setting was always saved as enabled regardless of the checkbox state
* Fixed: Uninstall routine now removes the encryption key from the database
* Fixed: Admin API test button now correctly decrypts the stored key before testing
* Fixed: Agent type input is now validated against the allowed list before use
* Fixed: Theme color falls back to default if an invalid hex value is saved
* Improved: Session IDs are now generated using a cryptographically secure random source
* Improved: Sensitive API key data is no longer written to error logs
* Improved: JavaScript chat widget now handles network timeouts with a specific message
* Improved: Debug logging is now gated behind WP_DEBUG so production logs stay clean
* Removed: All dead/commented-out debug code cleaned up

= 1.0.0 =
* Initial release
* Multiple AI model support (GPT-4, GPT-4 Turbo, GPT-3.5 Turbo)
* Conversation memory with database storage
* Multiple AI agent types (Default, Sales, Support, Custom)
* Training context customization per agent
* Secure API key encryption
* Shortcode support
* Mobile responsive design

== Upgrade Notice ==

= 1.1.0 =
Critical bug fixes: conversation history and API key encryption were both broken in 1.0.0. All users should upgrade immediately. After upgrading, re-save your API key in AI Chatbot → Settings to ensure it is stored correctly.
