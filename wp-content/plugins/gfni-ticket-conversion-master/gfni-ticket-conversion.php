<?php

/**
 *
 * @link              https://getfoundni.co.uk
 * @since             5.0.0
 * @package           Gfni_Ticket_Conversion
 *
 * @wordpress-plugin
 * Plugin Name:       GFNI Ticket Conversion
 * Plugin URI:        https://competition.demo.getfoundni.co.uk/
 * Description:       Instant Wins & Increase conversions and ticket sales on your competition website
 * Version:           5.0.0
 * Author:            Ryan Hull
 * Author URI:        https://getfoundni.co.uk
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       gfni-ticket-conversion
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (! defined('WPINC')) {
    die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('GFNI_TICKET_CONVERSION_VERSION', '5.0.0');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-gfni-ticket-conversion-activator.php
 */
function activate_gfni_ticket_conversion()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-gfni-ticket-conversion-activator.php';
    Gfni_Ticket_Conversion_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-gfni-ticket-conversion-deactivator.php
 */
function deactivate_gfni_ticket_conversion()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-gfni-ticket-conversion-deactivator.php';
    Gfni_Ticket_Conversion_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_gfni_ticket_conversion');
register_deactivation_hook(__FILE__, 'deactivate_gfni_ticket_conversion');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-gfni-ticket-conversion.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    2.0.2
 */
function run_gfni_ticket_conversion()
{
    // Verify if Advanced Custom Fields PRO is activated
    add_action('admin_init', function () {
        if (is_admin() && current_user_can('activate_plugins') && (!class_exists('ACF') || !class_exists('Wc_Lottery_Pn') || !class_exists('Gfni_Raffle_Core'))) {
            add_action('admin_notices', function () {
                $notice = 'You must have the GFNI Raffle Options Plugin & ACF Pro Installed. See <a target="_BLANK" href="https://youtu.be/FYWrtLf0qOI">https://youtu.be/FYWrtLf0qOI</a>';
                echo "<div class='error'><p>$notice</p></div>";
            });
            deactivate_plugins(plugin_basename(__FILE__));
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }
        }
    });

    $plugin = new Gfni_Ticket_Conversion();
    $plugin->run();
}

run_gfni_ticket_conversion();
