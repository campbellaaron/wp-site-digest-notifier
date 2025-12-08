<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Site_Digest_Notifier_Email {

    
    public function send_email( $data ) {
        $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );

        if ( empty( $site_name ) ) {
            $site_name = wp_parse_url( home_url(), PHP_URL_HOST );
        }

        $to = get_option( Site_Digest_Notifier_Settings::SITE_DIGEST_NOTIFIER_OPTION_EMAIL_TO, get_option( 'admin_email' ) );
        $subject = sprintf(
            // translators: %s is the site name.
            __( '[%s] Daily Site Digest', 'site-digest-notifier' ),
            $site_name
        );

        $message = self::build_email_content( $data );

        wp_mail( $to, $subject, $message );
    }

    private static function build_email_content( $data ) {
        $msg_body = "Here is your site digest:\n\n";

        $msg_body .= "New Posts:\n";
        if ( ! empty( $data['new_posts'] ) ) {
            foreach ( $data['new_posts'] as $post ) {
                $msg_body .= "- " . get_the_title( $post ) . " (" . get_permalink( $post ) . ")\n";
            }
        } else {
            $msg_body .= "No new posts.\n";
        }

        $msg_body .= "\nNew Comments:\n";
        if ( ! empty( $data['new_comments'] ) ) {
            foreach ( $data['new_comments'] as $comment ) {
                $msg_body .= "- " . get_comment_author( $comment ) . ": " . wp_trim_words( $comment->comment_content, 10 ) . " (" . get_comment_link( $comment ) . ")\n";
            }
        } else {
            $msg_body .= "No new comments.\n";
        }

        $msg_body .= "\nFailed Login Attempts (last 24 hours):\n";

        if ( ! empty( $data['failed_logins'] ) ) {
            foreach ( $data['failed_logins'] as $entry ) {
                $msg_body .= sprintf(
                    "- %s — username: %s — IP: %s\n",
                    esc_html( $entry['time'] ),
                    esc_html( $entry['username'] ),
                    esc_html( $entry['ip'] )
                );
            }
        } else {
            $msg_body .= "No failed login attempts recorded.\n";
        }

                // Security summary / spike detection.
        if ( ! empty( $data['security_summary'] ) ) {
            $sec = $data['security_summary'];

            $msg_body .= "\n\n" . __( 'Security Summary (last 24 hours):', 'site-digest-notifier' ) . "\n";
            $msg_body .= sprintf(
                /* translators: 1: total failed login attempts, 2: number of unique IP addresses. */
                __( 'Total failed logins: %1$1d from %2$2d IPs.', 'site-digest-notifier' ) . "\n",
                (int) $sec['total_failed'],
                (int) $sec['unique_ips']
            );

            if ( ! empty( $sec['top_ip'] ) ) {
                $msg_body .= sprintf(
                    /* translators: 1: masked IP address, 2: number of failed login attempts from this IP. */
                    __( 'Most active IP: %1$s (%2$d attempts).', 'site-digest-notifier' ) . "\n",
                    Site_Digest_Notifier_Security::format_ip_for_display( $sec['top_ip'] ),
                    (int) $sec['top_ip_count']
                );
            }

            $msg_body .= sprintf(
                /* translators: %s is the human-friendly severity label, such as "Normal" or "Spike". */
                __( 'Status: %s', 'site-digest-notifier' ) . "\n",
                ucfirst( $sec['severity'] )
            );

            if ( ! empty( $sec['message'] ) ) {
                $msg_body .= $sec['message'] . "\n";
            }
        }


        $msg_body .= "\n\n" . __( 'Regards,', 'site-digest-notifier' ) . "\n" . __( 'Site Digest Notifier', 'site-digest-notifier' );

        return $msg_body;
    }
}