<?php 

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class SDN_Settings {

    const SDN_OPTION_GROUP = 'sdn_settings_group';
    const SDN_OPTION_EMAIL_TO = 'sdn_email_to';
    const SDN_OPTION_TIME_UTC = 'sdn_send_time_utc';
    const SDN_OPTION_SLACK_ON = 'sdn_slack_enabled';
    const SDN_OPTION_SLACK_WEBHOOK = 'sdn_slack_webhook_url';


    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
    }

    public static function add_menu() {
        add_options_page(
             __( 'Site Digest Notifier', 'site-digest-notifier' ),
            __( 'Site Digest Notifier', 'site-digest-notifier' ),
            'manage_options',
            'site-digest-notifier',
            array( __CLASS__, 'render_page' )
        );
    }

    public static function register_settings() {
        register_setting(
            self::SDN_OPTION_GROUP,
            self::SDN_OPTION_EMAIL_TO,
            array(
                'type' => 'string',
                'sanitize_callback' => 'sanitize_email',
                'default' => get_option( 'admin_email' ),
            )
        );
        register_setting(
            self::SDN_OPTION_GROUP,
            self::SDN_OPTION_TIME_UTC,
            array(
                'type' => 'string',
                'sanitize_callback' => array( __CLASS__, 'sanitize_time_utc' ),
                'default' => '08:00',
            )
        );
        register_setting(
            self::SDN_OPTION_GROUP,
            self::SDN_OPTION_SLACK_ON,
            array(
                'type' => 'boolean',
                'sanitize_callback' => array( __CLASS__, 'rest_sanitize_boolean' ),
                'default' => false,
            )
        );
        register_setting(
            self::SDN_OPTION_GROUP,
            self::SDN_OPTION_SLACK_WEBHOOK,
            array(
                'type' => 'string',
                'sanitize_callback' => 'esc_url_raw',
                'default' => '',
            )
        );

        add_settings_section(
            'sdn_main_section',
            __( 'Site Digest Notifier Settings', 'site-digest-notifier' ),
            '__return_false',
            'site-digest-notifier'
        );

        add_settings_field(
            self::SDN_OPTION_EMAIL_TO,
            __( 'Send daily digest email to', 'site-digest-notifier' ),
            array( __CLASS__, 'render_email_to_field' ),
            'site-digest-notifier',
            'sdn_main_section'
        );

        add_settings_field(
            self::SDN_OPTION_TIME_UTC,
            __( 'Time to send daily digest (UTC)', 'site-digest-notifier' ),
            array( __CLASS__, 'render_time_utc_field' ),
            'site-digest-notifier',
            'sdn_main_section'
        );

        add_settings_field(
            self::SDN_OPTION_SLACK_ON,
            __( 'Enable Slack notifications', 'site-digest-notifier' ),
            array( __CLASS__, 'render_slack_on_field' ),
            'site-digest-notifier',
            'sdn_main_section'
        );

        add_settings_field(
            self::SDN_OPTION_SLACK_WEBHOOK,
            __( 'Slack Webhook URL', 'site-digest-notifier' ),
            array( __CLASS__, 'render_slack_webhook_field' ),
            'site-digest-notifier',
            'sdn_main_section'
        );
    }

    public static function sanitize_email( $input ) {
        return sanitize_email( $input );
    }

    public static function sanitize_time_utc( $input ) {
        // Basic validation for HH:MM format
        if ( preg_match( '/^(2[0-3]|[01]?[0-9]):([0-5]?[0-9])$/', $input ) ) {
            return $input;
        }
        return '08:00'; // Default time if invalid
    }

    public static function rest_sanitize_boolean( $input ) {
        return (bool) $input;
    }

    public static function render_email_to_field() {
        $value = get_option( self::SDN_OPTION_EMAIL_TO, get_option( 'admin_email' ) );
        echo '<input type="email" name="' . esc_attr( self::SDN_OPTION_EMAIL_TO ) . '" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }

    public static function render_time_utc_field() {
        $value = get_option( self::SDN_OPTION_TIME_UTC, '08:00' );
        echo '<input type="time" name="' . esc_attr( self::SDN_OPTION_TIME_UTC ) . '" value="' . esc_attr( $value ) . '" />';
    }

    public static function render_slack_on_field() {
        $value = get_option( self::SDN_OPTION_SLACK_ON, false );
        echo '<input type="checkbox" name="' . esc_attr( self::SDN_OPTION_SLACK_ON ) . '" value="1"' . checked( 1, $value, false ) . ' />';
    }

    public static function render_slack_webhook_field() {
        $value = get_option( self::SDN_OPTION_SLACK_WEBHOOK, '' );
        echo '<input type="url" name="' . esc_attr( self::SDN_OPTION_SLACK_WEBHOOK ) . '" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }

    public static function render_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Site Digest Notifier Settings', 'site-digest-notifier' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( self::SDN_OPTION_GROUP );
                do_settings_sections( 'site-digest-notifier' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}