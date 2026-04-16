# AI Chatbot Pro — WordPress Plugin

> A professional **ChatGPT-powered chat widget** for WordPress with conversation memory, multiple AI agents, encrypted API key storage, and full shortcode support.

![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue?logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php)
![License](https://img.shields.io/badge/License-GPLv2-green)
![Version](https://img.shields.io/badge/Version-1.1.0-orange)
![OpenAI](https://img.shields.io/badge/Powered%20by-OpenAI-412991?logo=openai)

---

## 📖 Documentation

Full installation guide, configuration reference, shortcode usage, troubleshooting, and FAQ:

**👉 [View Full Documentation](documentation.html)**

---

## ✨ Features

| Feature | Description |
|---|---|
| 🧠 **Conversation Memory** | Full chat history saved to DB and sent as context on every message |
| 🤖 **Multiple AI Agents** | Default, Sales, Support, and Custom — each with its own model & system prompt |
| 🔒 **Encrypted API Key** | AES-256-CBC encryption — your key is never stored in plain text |
| 🎨 **Fully Customizable** | Brand color, position, chatbot name, and welcome message |
| 📱 **Mobile Responsive** | Works on all screen sizes; mobile display toggleable |
| 🔧 **Shortcode Support** | Embed anywhere with `[ai_chatbot]` or `[ai_chatbot agent="sales"]` |
| 🧹 **Auto Cleanup** | Conversations older than 30 days are automatically deleted |
| 🛡️ **Secure Sessions** | HttpOnly cookies with cryptographically secure session IDs |

---

## 📋 Requirements

- **WordPress** 5.8 or higher
- **PHP** 7.4 or higher (8.1+ recommended)
- **PHP OpenSSL extension** (enabled by default on most hosts)
- **OpenAI account** with a funded API key

> ⚠️ **Important:** OpenAI's API requires a paid account with credits. New keys without billing return a "quota exceeded" error immediately. Add credits at [platform.openai.com/settings/organization/billing](https://platform.openai.com/settings/organization/billing).

---

## 🚀 Installation

### Option 1 — Manual Upload
1. Download or clone this repository
2. Upload the `ai-chatbot-pro` folder to `/wp-content/plugins/`
3. Activate the plugin via **Plugins → Installed Plugins** in WordPress admin

### Option 2 — WordPress Admin Upload
1. Zip this folder
2. Go to **Plugins → Add New → Upload Plugin**
3. Upload the zip and click **Activate**

---

## ⚙️ Quick Setup

1. Go to **AI Chatbot → Settings** in your WordPress admin
2. Paste your OpenAI API key (starts with `sk-`) and click **Save Settings**
3. Click **Test API Connection** to verify the key works
4. The chat bubble appears automatically on all pages

---

## 🔑 Getting an OpenAI API Key

1. Sign up at [platform.openai.com](https://platform.openai.com)
2. Add billing at **Settings → Billing → Add payment method**
3. Purchase credits (minimum $5 USD)
4. Create a key at **Settings → API Keys → Create new secret key**
5. Copy the key and paste it into the plugin settings

---

## 🤖 AI Agents & Shortcodes

```
[ai_chatbot]                    → Default agent (also shown as footer widget)
[ai_chatbot agent="sales"]      → Sales agent
[ai_chatbot agent="support"]    → Support agent
[ai_chatbot agent="custom"]     → Custom agent
```

Configure each agent's **AI model** and **system prompt** under **AI Chatbot → Training & Agents**.

---

## 🗂️ Plugin Structure

```
ai-chatbot-pro/
├── ai-chatbot-pro.php              # Main plugin file
├── uninstall.php                   # Cleanup on uninstall
├── readme.txt                      # WordPress.org readme
├── README.md                       # This file
├── documentation.html              # Full HTML documentation
├── admin/
│   ├── css/admin.css
│   ├── js/admin.js
│   └── partials/
│       ├── admin-settings.php      # Settings page
│       ├── admin-training.php      # Training & Agents page
│       └── admin-analytics.php     # Analytics page
├── includes/
│   ├── class-ai-chatbot-pro.php    # Main loader
│   ├── class-admin.php             # Admin functionality
│   ├── class-public.php            # Frontend & AJAX handlers
│   ├── class-api-handler.php       # OpenAI API + AES-256 encryption
│   ├── class-database.php          # Conversation storage
│   ├── class-session-handler.php   # Secure session management
│   ├── class-activator.php         # Plugin activation
│   ├── class-loader.php            # Hook registration
│   └── class-i18n.php              # Localization
└── public/
    ├── css/public.css
    ├── js/public.js                 # Chat widget JavaScript
    └── partials/chat-widget.php    # Chat widget HTML template
```

---

## 🔒 Security

- **API Key Encryption** — AES-256-CBC with a unique per-site key stored separately from the encrypted value
- **Nonce Verification** — All AJAX endpoints are protected with WordPress nonces
- **Input Sanitization** — All user input sanitized with WordPress core functions (`sanitize_text_field`, `sanitize_textarea_field`, `sanitize_hex_color`, etc.)
- **Session Security** — Session IDs generated with `random_bytes(32)` (CSPRNG), stored in HttpOnly cookies
- **No Key Logging** — The API key is never written to error logs or exposed in the browser

---

## 💾 Database

The plugin creates one table on activation:

**`wp_acbp_conversations`**

| Column | Type | Description |
|---|---|---|
| `id` | bigint | Auto-increment primary key |
| `session_id` | varchar(64) | Secure session identifier |
| `user_id` | bigint | WordPress user ID (0 = guest) |
| `role` | varchar(20) | `user` or `assistant` |
| `content` | text | Message content |
| `agent_type` | varchar(50) | Which agent handled the message |
| `created_at` | datetime | Timestamp (auto-set) |

All data is removed when the plugin is uninstalled.

---

## 🤝 Models Supported

| Model | Speed | Quality | Cost |
|---|---|---|---|
| `gpt-3.5-turbo` | ⚡ Fast | Good | $ Low |
| `gpt-4` | 🐢 Slower | Excellent | $$$ High |
| `gpt-4-turbo-preview` | ⚡ Fast | Excellent | $$ Medium |

---

## 📝 Changelog

### v1.1.0
- **Fixed:** Conversation history was not saved or sent to the AI — every message had no context (critical)
- **Fixed:** API key was being double-encrypted on save, causing all chat to fail
- **Fixed:** Auto-heal for existing double-encrypted keys — no re-entry needed after update
- **Fixed:** "Show on Mobile" always saved as enabled regardless of checkbox state
- **Fixed:** Uninstall now removes the encryption key from the database
- **Fixed:** Admin API test now correctly decrypts the stored key before testing
- **Fixed:** Agent type validated against allowed list before use
- **Fixed:** Theme color falls back to default if an invalid hex value is saved
- **Improved:** Session IDs use `random_bytes()` — cryptographically secure
- **Improved:** All debug log calls removed from production code
- **Removed:** All dead/commented-out debug code

### v1.0.0
- Initial release
- GPT-4, GPT-4 Turbo, GPT-3.5 Turbo support
- Conversation memory with database storage
- Multiple AI agent types
- Training context per agent
- AES-256-CBC encrypted API key storage
- Shortcode support
- Mobile responsive design

---

## 👤 Author

**Bhavesh Jethava (https://jb-portfolio-ofc-o9oh.vercel.app/)**

---

## 📄 License

This plugin is licensed under the [GNU General Public License v2.0](https://www.gnu.org/licenses/gpl-2.0.html).
