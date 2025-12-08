<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Site_Digest_Notifier_Slack {

    public function send_slack_message( $data ) {
        $webhook_url = get_option( Site_Digest_Notifier_Settings::SITE_DIGEST_NOTIFIER_OPTION_SLACK_WEBHOOK, '' );
        if ( empty( $webhook_url ) ) {
            return;
        }

        $message = self::build_slack_content( $data );

        $payload = json_encode( array( 'text' => $message ) );

        wp_remote_post( $webhook_url, array(
            'headers' => array( 'Content-Type' => 'application/json' ),
            'body'    => $payload,
        ) );
    }

    private static function build_slack_content( $data ) {
        $msg_body = "*Here is your site digest:*\n\n";

        $msg_body .= "*New Posts:*\n";
        if ( ! empty( $data['new_posts'] ) ) {
            foreach ( $data['new_posts'] as $post ) {
                $msg_body .= "- " . get_the_title( $post ) . " (<" . get_permalink( $post ) . ">)\n";
            }
        } else {
            $msg_body .= "No new posts.\n";
        }

        $msg_body .= "\n*New Comments:*\n";
        if ( ! empty( $data['new_comments'] ) ) {
            foreach ( $data['new_comments'] as $comment ) {
                $msg_body .= "- " . get_comment_author( $comment ) . ": " . wp_trim_words( $comment->comment_content, 10 ) . " (<" . get_comment_link( $comment ) . ">)\n";
            }
        } else {
            $msg_body .= "No new comments.\n";
        }

        $msg_body .= "\n*Failed Login Attempts (last 24 hours):*\n";

        if ( ! empty( $data['failed_logins'] ) ) {
            foreach ( $data['failed_logins'] as $entry ) {
                $msg_body .= sprintf(
                    "• `%s` – *%s* from `%s`\n",
                    esc_html( $entry['time'] ),
                    esc_html( $entry['username'] ),
                    esc_html( Site_Digest_Notifier_Security::format_ip_for_display( $entry['ip'] ) )
                );
            }
        } else {
            $msg_body .= "No failed login attempts recorded.\n";
        }

                if ( ! empty( $data['security_summary'] ) ) {
            $sec    = $data['security_summary'];
            $emoji  = ':white_check_mark:';

            if ( 'medium' === $sec['severity'] ) {
                $emoji = ':warning:';
            } elseif ( 'high' === $sec['severity'] ) {
                $emoji = ':rotating_light:';
            }

            $msg_body .= "\n*Security Summary (last 24 hours)* {$emoji}\n";
            $msg_body .= sprintf(
                "Failed logins: *%d* from *%d* IPs\n",
                (int) $sec['total_failed'],
                (int) $sec['unique_ips']
            );

            if ( ! empty( $sec['top_ip'] ) ) {
                $msg_body .= sprintf(
                    "Most active IP: `%s` (%d attempts)\n",
                    esc_html( Site_Digest_Notifier_Security::format_ip_for_display( $sec['top_ip'] ) ),
                    (int) $sec['top_ip_count']
                );
            }

            if ( ! empty( $sec['message'] ) ) {
                $msg_body .= $sec['message'] . "\n";
            }
        }

        return $msg_body;
    }
}