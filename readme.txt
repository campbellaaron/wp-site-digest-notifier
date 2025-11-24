=== Site Digest Notifier ===
Contributors: campbellaaron
Tags: digest,email,cron,slack,notifications
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Sends a daily email (and optional Slack message) summarizing your site's activity.

== Description ==
Site Digest Notifier emails you a daily snapshot of activity on your WordPress site, including new posts, new comments, user totals, and optional Slack webhook notifications.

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

== Changelog ==
= 1.0.0 =
* Initial release.