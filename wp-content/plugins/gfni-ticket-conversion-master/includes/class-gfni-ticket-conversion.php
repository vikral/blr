<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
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
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion
{
    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Gfni_Ticket_Conversion_Loader    $loader    Maintains and registers all hooks for the plugin.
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
        if (defined('GFNI_TICKET_CONVERSION_VERSION')) {
            $this->version = GFNI_TICKET_CONVERSION_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'gfni-ticket-conversion';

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
     * - Gfni_Ticket_Conversion_Loader. Orchestrates the hooks of the plugin.
     * - Gfni_Ticket_Conversion_i18n. Defines internationalization functionality.
     * - Gfni_Ticket_Conversion_Admin. Defines all hooks for the admin area.
     * - Gfni_Ticket_Conversion_Public. Defines all hooks for the public side of the site.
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
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-gfni-ticket-conversion-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-gfni-ticket-conversion-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-gfni-ticket-conversion-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-gfni-ticket-conversion-public.php';

        $this->loader = new Gfni_Ticket_Conversion_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Gfni_Ticket_Conversion_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale()
    {
        $plugin_i18n = new Gfni_Ticket_Conversion_i18n();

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
        $plugin_admin = new Gfni_Ticket_Conversion_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('acf/include_fields', $plugin_admin, 'acf_conversion');

        $this->loader->add_action('woocommerce_order_status_changed', $plugin_admin, 'order_status_changed_check', 99, 4);


        //CSV upload
        $this->loader->add_action('add_meta_boxes', $plugin_admin, 'add_csv_upload_instants');
        $this->loader->add_action('post_edit_form_tag', $plugin_admin, 'update_edit_form_csv_upload_instants');
        $this->loader->add_action('save_post', $plugin_admin, 'import_instants_csv');
        $this->loader->add_action('new_to_publish', $plugin_admin, 'import_instants_csv');

        $this->loader->add_action('save_post', $plugin_admin, 'generate_grouped_instants_tickets');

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
        $plugin_public = new Gfni_Ticket_Conversion_Public($this->get_plugin_name(), $this->get_version());


        //Security
        $this->loader->add_filter('woocommerce_my_account_my_orders_query', $plugin_public, 'instant_my_orders_gfni', 10, 1);
        $this->loader->add_filter('woocommerce_display_item_meta', $plugin_public, 'gfni_remove_ticket_numbers_from_display_item_meta', 10, 3);
        $this->loader->add_action('woocommerce_display_item_meta', $plugin_public, 'hide_ticket_number_until_order_is_payed_instants', 190, 3);
        //End


        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        $this->loader->add_filter('woocommerce_locate_template', $plugin_public, 'woo_adon_plugin_template', 31, 3);
        $this->loader->add_action('after_setup_theme', $plugin_public, 'relocate_addtocart');
        $this->loader->add_action('woocommerce_after_single_product_summary', $plugin_public, 'form_start', 11);
        $this->loader->add_action('woocommerce_after_single_product_summary', $plugin_public, 'form_end', 13);

        $this->loader->add_action('woocommerce_after_single_product_summary', $plugin_public, 'tabbed_prize_detail', 20);

        $this->loader->add_action('woocommerce_review_order_before_payment', $plugin_public, 'checkout_add_on', 9999);
        $this->loader->add_filter('woocommerce_add_cart_item_data', $plugin_public, 'add_ticket_answer_to_cart_item', 10, 3);
        $this->loader->add_filter('woocommerce_display_item_meta', $plugin_public, 'add_instant_winners_to_meta', 1, 3);

        // Grouped Instant Wins
        $this->loader->add_filter('woocommerce_display_item_meta', $plugin_public, 'add_grouped_instant_winners_to_meta', 1, 3);
        $this->loader->add_filter('woocommerce_thankyou', $plugin_public, 'check_instant_wins');

        $this->loader->add_action('init', $plugin_public, 'register_shortcodes');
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
     * @return    Gfni_Ticket_Conversion_Loader    Orchestrates the hooks of the plugin.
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
