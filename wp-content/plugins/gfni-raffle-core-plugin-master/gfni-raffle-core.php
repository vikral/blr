<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://competition.demo.getfoundni.co.uk/
 * @since             4.1.2
 * @package           Gfni_Raffle_Core
 *
 * @wordpress-plugin
 * Plugin Name:       GFNI Raffle Core
 * Plugin URI:        https://competition.demo.getfoundni.co.uk/
 * Description:       Adds plenty of features to the GFNI Raffle Website.
 * Version:           4.1.2
 * Author:            Get Found NI
 * Author URI:        https://competition.demo.getfoundni.co.uk/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       gfni-raffle-core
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
define('GFNI_RAFFLE_CORE_VERSION', '4.1.2');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-gfni-raffle-core-activator.php
 */
function activate_gfni_raffle_core()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-gfni-raffle-core-activator.php';
    Gfni_Raffle_Core_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-gfni-raffle-core-deactivator.php
 */
function deactivate_gfni_raffle_core()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-gfni-raffle-core-deactivator.php';
    Gfni_Raffle_Core_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_gfni_raffle_core');
register_deactivation_hook(__FILE__, 'deactivate_gfni_raffle_core');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-gfni-raffle-core.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_gfni_raffle_core()
{
    // Verify if Advanced Custom Fields PRO is activated
    add_action('admin_init', function () {
        require_once plugin_dir_path(__FILE__) . 'admin/partials/insert-gridlayouts.php';
        if (is_admin() && current_user_can('activate_plugins') && (!class_exists('ACF') || !class_exists('Wc_Lottery_Pn'))) {
            add_action('admin_notices', function () {
                $notice = 'You must have the ACF Pro Installed. See <a target="_BLANK" href="https://youtu.be/FYWrtLf0qOI">https://youtu.be/FYWrtLf0qOI</a>';
                echo "<div class='error'><p>$notice</p></div>";
            });
            deactivate_plugins(plugin_basename(__FILE__));
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }
        }
    });
    $plugin = new Gfni_Raffle_Core();
    $plugin->run();
}
run_gfni_raffle_core();
