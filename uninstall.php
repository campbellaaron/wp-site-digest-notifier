<?php 

/**
 * Uninstall routine for Site Digest Notifier.
 *
 * This file is executed when the plugin is deleted via the WordPress admin.
 * It must not be directly accessed.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit; // Exit if accessed directly.
}

$site_digest_notifier_options = array(
    'sdn_email_to',
    'sdn_send_time_utc',
    'sdn_slack_enabled',
    'sdn_slack_webhook',
    'sdn_last_run_gmt',
    'sdn_failed_logins_count',
);

foreach ( $site_digest_notifier_options as $site_digest_notifier_option ) {
    delete_option( $site_digest_notifier_option );
    delete_site_option( $site_digest_notifier_option );
}