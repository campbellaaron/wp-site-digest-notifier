<?php 

/**
 * Plugin Name:       Site Digest Notifier
 * Description:       A plugin to notify administrators about site performance, new posts, new comments, number of failed login attempts, and basic stats.
 * Version:           1.0.0
 * Author:            Aaron Campbell
 * Author URI:        https://campbellaaron.github.io
 * Text Domain:       site-digest-notifier
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'SITE_DIGEST_NOTIFIER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SITE_DIGEST_NOTIFIER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-settings.php';
require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-collector.php';
require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-email.php';
require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-slack.php';
require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-security.php';
require_once SITE_DIGEST_NOTIFIER_PLUGIN_DIR . 'includes/class-sdn-cron.php';

class Site_Digest_Notifier {

    public function __construct() {
        SDN_Settings::init();
        SDN_Cron::init();
        SDN_Security::init();
    }
}

new Site_Digest_Notifier(); 