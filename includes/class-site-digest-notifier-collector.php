<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Site_Digest_Notifier_Collector {

    public static function collect_data() {
        $data = array();

        // Collect new posts
        $data['new_posts'] = get_posts( array(
            'numberposts' => 5,
            'post_status' => 'publish',
            'date_query'  => array(
                array(
                    'after' => '1 week ago',
                ),
            ),
        ) );

        // Collect new comments
        $data['new_comments'] = get_comments( array(
            'number'      => 5,
            'status'      => 'approve',
            'date_query'  => array(
                array(
                    'after' => '1 week ago',
                ),
            ),
        ) );

        // Collect failed login attempts (this is a placeholder, actual implementation may vary)
        $data['failed_logins'] = Site_Digest_Notifier_Security::get_recent_failed_logins( 24 );
        $data['security_summary'] = Site_Digest_Notifier_Security::get_security_summary( 24 );


        return $data;
    }
}