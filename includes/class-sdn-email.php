<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class SDN_Email {

    
    public function send_email( $data ) {
        $site_name = wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES );

        if ( empty( $site_name ) ) {
            $site_name = wp_parse_url( home_url(), PHP_URL_HOST );
        }

        $to = get_option( SDN_Settings::SDN_OPTION_EMAIL_TO, get_option( 'admin_email' ) );
        // translators: %s is the site name.
        $subject = sprintf(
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

        $msg_body .= "\nFailed Login Attempts:\n";
        if ( ! empty( $data['failed_logins'] ) ) {
            foreach ( $data['failed_logins'] as $attempt ) {
                $msg_body .= "- " . $attempt . "\n";
            }
        } else {
            $msg_body .= "No failed login attempts.\n";
        }

        $msg_body .= "\n\n" . __( 'Regards,', 'site-digest-notifier' ) . "\n" . __( 'Site Digest Notifier', 'site-digest-notifier' );

        return $msg_body;
    }
}