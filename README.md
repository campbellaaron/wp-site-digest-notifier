# 📬 Site Digest Notifier  
*A lightweight WordPress plugin that sends daily email and Slack digests summarizing your site's activity.*

![Latest Version](https://img.shields.io/github/v/release/campbellaaron/site-digest-notifier?style=for-the-badge)
![License](https://img.shields.io/badge/License-GPLv3-blue.svg)
![WordPress Tested Up To](https://img.shields.io/badge/WordPress-6.9%2B-green.svg)
![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)

---

## 📖 Overview

**Site Digest Notifier** automatically sends administrators a daily summary of recent WordPress activity — delivered by **email** and optionally by **Slack** via Incoming Webhooks.

This plugin helps site owners stay aware of new posts, new comments, failed login attempts, and overall activity without manually checking the dashboard.

Perfect for small teams, content sites, or any WordPress install where admins want a quick “daily pulse check.”

---

## ✨ Features

- 📬 **Daily email digest** of key WordPress updates  
- 💬 **Slack notifications** using Incoming Webhooks  
- 🕒 Configurable **send time (UTC)**  
- 📊 Includes:
  - New posts  
  - New comments  
  - Failed login attempts  
  - Basic totals (users, published posts)  
- ⚙️ Built with WordPress standards:
  - Cron scheduling  
  - Settings API  
  - Sanitization & Validation  
  - Internationalization-ready  
- 🧹 Includes uninstall cleanup

---

## 🛠 Installation

1. Download or clone this repository into:  
    */wp-content/plugins/site-digest-notifier/*
2. Activate **Site Digest Notifier** from *Plugins → Installed Plugins*.
3. Visit **Settings → Site Digest Notifier** to configure:
- Email recipient  
- Daily send time (UTC)  
- Slack webhook URL (optional)

---

## ⚙️ Configuration

### Email
The digest is sent using `wp_mail()`, which respects your WordPress mail configuration.  
If you’re using SMTP plugins like **WP Mail SMTP**, this will integrate automatically.

### Slack (optional)
1. Create an **Incoming Webhook** in your Slack workspace  
2. Paste the webhook URL into the plugin settings  
3. Enable Slack notifications

---

## 🧪 Testing

### Force a digest manually
If you have **WP Crontrol** installed:

- Go to **Tools → Cron Events**
- Locate the hook:  
    *site_digest_notifier_send_site_digest*
- Click **Run Now**

Or use WP-CLI:

wp cron event run site_digest_notifier_send_site_digest

## 🚀 Roadmap
### Planned enhancements:
- Activity filtering (per-category or per-author)
- Weekly summary option
- Multi-recipient support
- HTML email template
- Integration with Discord and Teams

## 🧑‍💻 Contributing
Pull requests and suggestions are welcome!
Feel free to open an issue for feature requests or bug reports.

## 📄 License
Licensed under the GPLv3 or later.
See LICENSE file for full details.

### Credits
Developed by Aaron Campbell
https://campbellaaron.github.io