<?php
/**
 * Uninstall handler for Site Digest Notifier.
 *
 * Removes all plugin options and stored data.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/*
 * Delete stored options.
 */

// Core settings.
delete_option( 'site_digest_notifier_email_to' );
delete_option( 'site_digest_notifier_send_time_utc' );
delete_option( 'site_digest_notifier_slack_enabled' );
delete_option( 'site_digest_notifier_slack_webhook_url' );

// Security / failed login tracking.
delete_option( 'site_digest_notifier_failed_logins' );

// Optional: if you ever stored a last-run timestamp.
delete_option( 'site_digest_notifier_last_run' );

/*
 * If at any point you move settings into a single array option
 * (e.g. site_digest_notifier_settings), delete it here as well.
 */
// delete_option( 'site_digest_notifier_settings' );

/*
 * Note:
 * This plugin does not create custom database tables or user meta.
 * No additional cleanup is required.
 */
