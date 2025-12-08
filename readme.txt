=== Site Digest Notifier ===
Contributors: aarcampb
Tags: digest,email,cron,slack,notifications
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Sends a daily email (and optional Slack message) summarizing your site's activity.

== Description ==
Site Digest Notifier sends scheduled summaries of site activity via email and (optional) Slack, including optional security insights such as recent failed login attempts.

== Installation ==
1. Upload the plugin to your `/wp-content/plugins/` directory or install via Plugins > Add New.
2. Activate the plugin.
3. Go to Settings > Site Digest Notifier.
4. Configure your email and Slack webhook.
5. Save changes.

== Frequently Asked Questions ==
= Does this require SMTP? =
No, but using an SMTP plugin is recommended for reliable delivery.

= How do I enable Slack notifications? =
Create an Incoming Webhook in Slack, paste the URL in settings, and enable Slack sending.

== Privacy & Data Handling ==

Site Digest Notifier collects limited site-activity data in order to generate scheduled email and Slack digests for site administrators.
This data is collected only for users with administrative access and is not visible to site visitors.

The plugin may temporarily store the following information *locally* in the WordPress database:

= Failed Login Attempts =
When a login attempt fails, the plugin records:
* The attempted username
* The IP address from which the request originated
* The date and time of the attempt
* The request URI
* The browser user agent (if available)

This data is used solely to provide a security-related summary in scheduled digests (for example, highlighting unusually high numbers of failed login attempts).

Failed login records are:
* Stored only on the local site where the plugin is installed
* Not transmitted to any third-party service by default
* Automatically cleared after the digest is sent (typically within 24 hours)

For privacy protection, IP addresses are masked when displayed in email and Slack notifications.

= Email & Slack Notifications =
If enabled by the site administrator, digest contents may be sent to:
* Email recipients specified in the plugin settings
* A Slack workspace via a webhook URL provided by the administrator

No data is sent to Slack unless Slack notifications are explicitly enabled.

= No External Tracking =
Site Digest Notifier does not:
* Track users across websites
* Collect analytics or behavioral data
* Store personal data beyond what is required to generate the digest
* Send data to the plugin author or any external service other than administrator-configured email or Slack destinations

Administrators remain fully responsible for configuring notification recipients and ensuring compliance with local privacy regulations.


== Changelog ==
= 1.0.0 =
* Initial release.