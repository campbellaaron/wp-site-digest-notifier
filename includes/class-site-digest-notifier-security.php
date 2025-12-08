<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Site_Digest_Notifier_Security {

    const OPTION_FAILED_LOGINS = 'site_digest_notifier_failed_logins_count';

    public static function init() {
        add_action( 'wp_login_failed', array( __CLASS__, 'track_failed_login' ) );
    }

    public static function track_failed_login( $username ) {
        $failed_logins = get_option( self::OPTION_FAILED_LOGINS, array() );
        if ( ! is_array( $failed_logins ) ) {
            $failed_logins = array();
        }

        $ip_address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
        $user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

        $failed_logins[] = array(
            'time'        => current_time( 'mysql' ),
            'username'    => sanitize_text_field( $username ),
            'ip'          => $ip_address,
            'user_agent'  => $user_agent,
            'request_uri' => $request_uri,
        );
        
        // Keep it from growing forever.
        if ( count( $failed_logins ) > 500 ) {
            $failed_logins = array_slice( $failed_logins, -500 );
        }

        update_option( self::OPTION_FAILED_LOGINS, $failed_logins, false );
    }

    public static function get_recent_failed_logins( $hours = 24 ) {
        $failed_logins = get_option( self::OPTION_FAILED_LOGINS, array() );
        if ( ! is_array( $failed_logins ) ) {
            return array();
        }

        $cutoff = strtotime( '-' . absint( $hours ) . ' hours', current_time( 'timestamp' ) );
        return array_values( array_filter( $failed_logins, function( $entry ) use ( $cutoff ) {
            return ! empty($entry['time'] ) && strtotime( $entry['time'] ) >= $cutoff;
        } ) );
    }

        /**
     * Build a security summary / spike report for the last N hours.
     *
     * @param int $hours Number of hours to look back.
     * @return array
     */
    public static function get_security_summary( $hours = 24 ) {
        $recent = self::get_recent_failed_logins( $hours );
        $total  = is_array( $recent ) ? count( $recent ) : 0;

        if ( 0 === $total ) {
            return array(
                'total_failed'  => 0,
                'unique_ips'    => 0,
                'top_ip'        => '',
                'top_ip_count'  => 0,
                'severity'      => 'none',
                'message'       => __( 'No suspicious activity detected.', 'site-digest-notifier' ),
            );
        }

        $counts_by_ip = array();

        foreach ( $recent as $entry ) {
            $ip = isset( $entry['ip'] ) ? $entry['ip'] : '';

            if ( '' === $ip ) {
                continue;
            }

            if ( ! isset( $counts_by_ip[ $ip ] ) ) {
                $counts_by_ip[ $ip ] = 0;
            }

            $counts_by_ip[ $ip ]++;
        }

        if ( empty( $counts_by_ip ) ) {
            $counts_by_ip = array();
        }

        arsort( $counts_by_ip );

        $top_ip       = key( $counts_by_ip );
        $top_ip_count = ! empty( $counts_by_ip ) ? reset( $counts_by_ip ) : 0;
        $unique_ips   = count( $counts_by_ip );

        // Simple thresholds – you can tweak these numbers.
        $severity = 'low';
        $message  = __( 'Failed logins are within expected range.', 'site-digest-notifier' );

        if ( $total >= 50 || $top_ip_count >= 20 ) {
            $severity = 'high';
            $message  = __(
                'High number of failed logins detected. Consider rate limiting or blocking the most active IPs.',
                'site-digest-notifier'
            );
        } elseif ( $total >= 20 || $top_ip_count >= 10 ) {
            $severity = 'medium';
            $message  = __(
                'Unusual volume of failed logins detected.',
                'site-digest-notifier'
            );
        }

        return array(
            'total_failed'  => $total,
            'unique_ips'    => $unique_ips,
            'top_ip'        => $top_ip,
            'top_ip_count'  => $top_ip_count,
            'severity'      => $severity,
            'message'       => $message,
        );
    }

    /**
     * Mask IP addresses for display (privacy-friendlier).
     *
     * 203.0.113.42  -> 203.0.113.x
     * 2001:db8::1   -> 2001:db8::…
     *
     * @param string $ip
     * @return string
     */
    public static function format_ip_for_display( $ip ) {
        $ip = trim( (string) $ip );

        if ( '' === $ip ) {
            return '';
        }

        if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
            $parts = explode( '.', $ip );
            if ( 4 === count( $parts ) ) {
                $parts[3] = 'x';
                return implode( '.', $parts );
            }
        }

        if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
            // Just truncate a bit so it’s not fully exposed.
            return substr( $ip, 0, 16 ) . '…';
        }

        // Fallback – if it’s not a valid IP we just return it as-is.
        return $ip;
    }


    public static function prune_failed_logins( $hours = 24 ) {
        $recent = self::get_recent_failed_logins( $hours );
        update_option( self::OPTION_FAILED_LOGINS, $recent, false);
    }
}