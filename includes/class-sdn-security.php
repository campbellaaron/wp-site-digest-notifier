<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class SDN_Security {

    const SDN_OPTION_FAILED_LOGINS = 'sdn_failed_logins_count';

    public static function init() {
        add_action( 'wp_login_failed', array( __CLASS__, 'track_failed_login' ) );
    }

    public static function track_failed_login( $username ) {
        $failed_logins = get_option( self::SDN_OPTION_FAILED_LOGINS, 0 );
        $failed_logins++;
        update_option( self::SDN_OPTION_FAILED_LOGINS, $failed_logins );
    }

    public static function reset_failed_logins() {
        update_option( self::SDN_OPTION_FAILED_LOGINS, 0 );
    }
}