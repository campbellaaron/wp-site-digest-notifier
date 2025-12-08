<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Site_Digest_Notifier_Cron 
{

    const HOOK = 'site_digest_notifier_send_site_digest';

    public static function init() {
        add_action('init', array( __CLASS__, 'setup_cron_schedule' ) );
        add_action( self::HOOK, array( __CLASS__, 'send_site_digest' ) );
        register_deactivation_hook( 
            SITE_DIGEST_NOTIFIER_PLUGIN_FILE, 
            array( __CLASS__, 'clear_scheduled_cron' )
         );
    }

    public static function setup_cron_schedule() {
        if ( ! wp_next_scheduled( self::HOOK ) ) {
            self::schedule_next_cron();
        }
    }

    public static function schedule_next_cron() {
        $time_utc = get_option( Site_Digest_Notifier_Settings::SITE_DIGEST_NOTIFIER_OPTION_TIME_UTC, '08:00' );

        list( $hour, $minute ) = array_map( 'intval', explode( ':', $time_utc ) );
        $next = gmdate( 'Y-m-d') . sprintf( ' %02d:%02d:00', $hour, $minute );
        $next_timestamp = strtotime( $next  . ' UTC' );

        if ( $next_timestamp <= time() ) {
            $next_timestamp = strtotime( '+1 day', $next_timestamp );
        }

        wp_schedule_event( $next_timestamp, 'daily', self::HOOK );
    }

    public static function clear_scheduled_cron() {
        $timestamp = wp_next_scheduled( self::HOOK );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, self::HOOK );
        }
    }

    public static function send_site_digest() {
        $data      = Site_Digest_Notifier_Collector::collect_data();
        $emailer   = new Site_Digest_Notifier_Email();
        $slack     = new Site_Digest_Notifier_Slack();

        $emailer->send_email( $data );

        if ( get_option( Site_Digest_Notifier_Settings::SITE_DIGEST_NOTIFIER_OPTION_SLACK_ON, false ) ) {
            $slack->send_slack_message( $data );
        }

        // housekeeping
        self::clear_scheduled_cron();
        self::schedule_next_cron();
        Site_Digest_Notifier_Security::prune_failed_logins( 24 );
    }
}