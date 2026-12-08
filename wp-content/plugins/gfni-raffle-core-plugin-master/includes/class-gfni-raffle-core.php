<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://competition.demo.getfoundni.co.uk/
 * @since      1.0.0
 *
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/includes
 * @author     Get Found NI <ryan@getfoundni.co.uk>
 */
class Gfni_Raffle_Core
{
    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Gfni_Raffle_Core_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $version    The current version of the plugin.
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function __construct()
    {
        if (defined('GFNI_RAFFLE_CORE_VERSION')) {
            $this->version = GFNI_RAFFLE_CORE_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'gfni-raffle-core';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - Gfni_Raffle_Core_Loader. Orchestrates the hooks of the plugin.
     * - Gfni_Raffle_Core_i18n. Defines internationalization functionality.
     * - Gfni_Raffle_Core_Admin. Defines all hooks for the admin area.
     * - Gfni_Raffle_Core_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies()
    {
        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-gfni-raffle-core-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-gfni-raffle-core-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-gfni-raffle-core-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-gfni-raffle-core-public.php';

        $this->loader = new Gfni_Raffle_Core_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Gfni_Raffle_Core_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale()
    {
        $plugin_i18n = new Gfni_Raffle_Core_i18n();

        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks()
    {
        $plugin_admin = new Gfni_Raffle_Core_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

        $this->loader->add_action('init', $plugin_admin, 'add_raffle_options');
        $this->loader->add_action('admin_head', $plugin_admin, 'my_custom_fonts');

        $this->loader->add_action('woocommerce_new_product', $plugin_admin, 'save_end_date', 10, 1);
        $this->loader->add_action('woocommerce_update_product', $plugin_admin, 'save_end_date', 10, 1);
        $this->loader->add_action('admin_init', $plugin_admin, 'relist_fix_gfni', 10, 1);
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks()
    {
        $plugin_public = new Gfni_Raffle_Core_Public($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');

        $this->loader->add_action('wp_head', $plugin_public, 'gfni_footer_style', 100);

        $this->loader->add_action('init', $plugin_public, 'options_shortcode');
        $this->loader->add_action('wp_loaded', $plugin_public, 'overwrite_ticket_shortcode');
        $this->loader->add_action('woocommerce_after_add_to_cart_button', $plugin_public, 'v3_after_add_to_cart_btn');
        $this->loader->add_action('woocommerce_before_add_to_cart_button', $plugin_public, 'gfni_before_add_to_cart_btn');


        $this->loader->add_action('init', $plugin_public, 'next_draw_short');
        $this->loader->add_filter('wc_get_template', $plugin_public, 'gfni_woocommerce_lottery_participate_template', 10, 5);

        //WooCommerce Filters
        $this->loader->add_filter('woocommerce_checkout_fields', $plugin_public, 'reorder_checkout_fields');
        $this->loader->add_filter('woocommerce_gallery_image_size', $plugin_public, 'change_woo_thumbnail', 10, 1);
        $this->loader->add_filter('woocommerce_display_item_meta', $plugin_public, 'add_winners', 1, 3);
        $this->loader->add_filter('woocommerce_checkout_must_be_logged_in_message', $plugin_public, 'empty_string');
        $this->loader->add_filter('woocommerce_before_checkout_form', $plugin_public, 'xoo_checkout_login');
        $this->loader->add_filter('woocommerce_email_footer_text', $plugin_public, 'filter_woocommerce_email_footer_text', 10, 1);
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run()
    {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since     1.0.0
     * @return    string    The name of the plugin.
     */
    public function get_plugin_name()
    {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     * @return    Gfni_Raffle_Core_Loader    Orchestrates the hooks of the plugin.
     */
    public function get_loader()
    {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since     1.0.0
     * @return    string    The version number of the plugin.
     */
    public function get_version()
    {
        return $this->version;
    }
}
