<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class SDN_Slack {

    public function send_slack_message( $data ) {
        $webhook_url = get_option( SDN_Settings::SDN_OPTION_SLACK_WEBHOOK, '' );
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

        $msg_body .= "\n*Failed Login Attempts:*\n";
        if ( ! empty( $data['failed_logins'] ) ) {
            foreach ( $data['failed_logins'] as $attempt ) {
                $msg_body .= "- " . $attempt . "\n";
            }
        } else {
            $msg_body .= "No failed login attempts.\n";
        }

        return $msg_body;
    }
}