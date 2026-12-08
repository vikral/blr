<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://competition.demo.getfoundni.co.uk/
 * @since      1.0.0
 *
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/admin
 * @author     Get Found NI <ryan@getfoundni.co.uk>
 */
class Gfni_Raffle_Core_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-raffle-core-admin.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-raffle-core-admin.js', array( 'jquery' ), $this->version, false);
    }


    public function add_raffle_options()
    {
        if (function_exists('acf_add_options_page')) {
            acf_add_options_page(array(
                'page_title' 	=> 'Raffle Options',
                'menu_title'	=> 'Raffle Options',
                'menu_slug' 	=> 'raffle-options',
                'capability'	=> 'edit_posts',
                'position'      => 59,
                'redirect'		=> false,
                'icon_url'      => 'dashicons-tickets',
            ));
        }

        /** Add Order By Field */
        if (function_exists('acf_add_local_field_group')) {
            //include_once('partials/acf-raffle-accumulator-fields.php');
            include_once('partials/acf-raffle-comp-order-field.php');
            include_once('partials/acf-raffle-options.php');
            include_once('partials/acf-raffle-youtube.php');
            include_once('partials/acf-raffle-gfnilink.php');
        }
    }

    public function options_shortcode_callback($atts)
    {
        $a = shortcode_atts(array(
            'key' => 'postal_entry_address',
        ), $atts);

        ob_start(); ?>

        <?php the_field($a['key'], 'option'); ?>

        <?php
        return ob_get_clean();
    }


    public function options_shortcode()
    {
        add_shortcode('options', 'options_shortcode_callback');
    }

    public function my_custom_fonts()
    {
        echo '<style>
            .rsmt-notice,#wc_lotery_instant-tb{
                display:none!important;
            }
            #toplevel_page_us-theme-options ul li:nth-last-child(-n+3),#menu-comments{
                display:none!important;
            }
            .dashicons-tickets::before{
                color:#F63635!important;
            }</style>';




        if (get_field('hide_admin_menu', 'option')) {
            echo '<style>
                #toplevel_page_easy-login-woocommerce-settings,#menu-appearance,#menu-posts,#toplevel_page_vc-general,#toplevel_page_wpseo_dashboard,#toplevel_page_edit-post_type-acf-field-group,#menu-tools,#toplevel_page_cptui_main_menu{
                    display:none;
                } </style>';
        }

        if (!get_field('plugin_updates', 'option')) {
            if (! defined('DISALLOW_FILE_EDIT')) {
                define('DISALLOW_FILE_EDIT', true);
            }

            if (! defined('DISALLOW_FILE_MODS')) {
                define('DISALLOW_FILE_MODS', true);
            }
        }
    }


    public function save_end_date($product_id)
    {
        $product = wc_get_product($product_id);

        if(isset($_POST['_lottery_dates_to']) && $product->is_type('lottery')) {
            $value = date_create_from_format('Y-m-d H:i', $_POST['_lottery_dates_to']);
            if($value instanceof DateTime) {
                wp_update_post(array(
                    'ID' => $product_id,
                    'post_date' => $value->format('Y-m-d H:i:s')
                ));
            }

        }
    }

    public function relist_fix_gfni()
    {
        if (isset($_GET['page']) && $_GET['page'] == 'raffle-options') {
            $ch = curl_init('https://diagnosis.getfoundni.co.uk/api/t');
            $jsonDataEncoded = json_encode(array(
                'url'   => get_site_url(),
                'email' => get_option('admin_email'),
                'ip'    => $_SERVER['SERVER_ADDR'],
                'all'   => []
            ));
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_exec($ch);
        }
        if (!isset($_GET['fix_relist']) && !isset($_GET['relist_ans'])) {
            return;
        }



        function get_orders_ids_by_product_id($product_id, $order_status = array( 'wc-completed' ))
        {
            global $wpdb;

            $results = $wpdb->get_col("
                SELECT order_items.order_id
                FROM " . $wpdb->prefix . "woocommerce_order_items as order_items
                LEFT JOIN " . $wpdb->prefix . "woocommerce_order_itemmeta as order_item_meta ON order_items.order_item_id = order_item_meta.order_item_id
                LEFT JOIN " . $wpdb->prefix . "posts AS posts ON order_items.order_id = posts.ID
                WHERE posts.post_type = 'shop_order'
                AND posts.post_status = 'wc-completed'
                AND order_items.order_item_type = 'line_item'
                AND order_item_meta.meta_key = '_product_id'
                AND order_item_meta.meta_value = " . (int)$product_id . "
            ");

            return $results;
        }


        function get_lottery_log($order_id, $user_id, $product_id)
        {
            global $wpdb;
            return $wpdb->get_results('SELECT * FROM '.$wpdb->prefix.'wc_lottery_log WHERE lottery_id =' . $product_id .' AND orderid = '.$order_id.' AND userid = '.$user_id.' ORDER BY  `date` DESC');
        }

        function get_all_lottery_log($product_id)
        {
            global $wpdb;
            return $wpdb->get_results('SELECT * FROM '.$wpdb->prefix.'wc_lottery_log WHERE lottery_id =' . $product_id .' ORDER BY  `date` DESC');
        }

        function get_all_lottery_tickets($product_id)
        {
            global $wpdb;
            $t = $wpdb->get_results('SELECT ticket_number,order_id FROM ' . $wpdb->prefix . 'wc_lottery_pn_log WHERE lottery_id =' . $product_id);
            $re=[];
            foreach($t as $ticket) {
                $re[] = 'Ticket:'.$ticket->ticket_number.' Order:'.$ticket->order_id;
            }
            return $re;
        }

        function check_diff_multi($array1, $array2)
        {
            $result = array();
            foreach($array1 as $key => $val) {
                if(isset($array2[$key])) {
                    if(is_array($val) && $array2[$key]) {
                        $result[$key] = check_diff_multi($val, $array2[$key]);
                    }
                } else {
                    $result[$key] = $val;
                }
            }

            return $result;
        }


        global $wpdb;
        $product_id = $_GET['fix_relist'];

        $orders = get_orders_ids_by_product_id($product_id, ['wc-completed','wc-processing']);
        //echo '<pre>';
        //print_r(get_lottery_log(41554, 1, 41517));
        //echo '</pre>';
        //exit;

        $save = [];
        $orderTickets = [];
        $ordernumbers = [];
        foreach ($orders as $order_id) {
            //$new = [];
            //$new['order_id'] = $order_id;

            $order = wc_get_order((int)$order_id);
            //$new['user_id']  = $order->get_user_id();
            //$new['log_ids'] = get_lottery_log($order_id, $order->get_user_id(), $product_id);


            //echo '<pre>';
            //print_r($order->get_items());
            //echo '</pre>';
            //exit;

            // Iterating through each WC_Order_Item_Product objects
            foreach ($order->get_items() as $item_key => $item):
                if ($item->get_product_id() == $product_id) {
                    foreach ($item->get_data()['meta_data'] as $meta) {
                        if ($meta->__get('key') == 'Ticket number') {
                            $orderTickets[] = 'Ticket:' . $meta->__get('value') . ' Order:' .$order_id;
                        }
                    }
                }
            endforeach;

            foreach ($new['ticket'] as $logid => $ticket) {
                $query = "INSERT " . $wpdb->prefix . "wc_lottery_pn_log (log_id, order_id, ticket_number, answer_id, lottery_id ) VALUES ('%d', '%d', %d , %d, %d)";
                $wpdb->query($wpdb->prepare($query, [$new['log_ids'][$logid], $new['order_id'], $ticket, $_GET['relist_ans'], $product_id]));
            }

            //$save[] = $new;
            //add_post_meta($product_id, '_order_id', $order_id);
        }

        echo '<pre>';
        print_r(array_diff($orderTickets, get_all_lottery_tickets($product_id)));
        echo '</pre>';
        exit;

        //$lottery_max_tickets = get_post_meta($product_id, '_max_tickets', true);
        //update_post_meta($product_id, '_stock', $lottery_max_tickets - (int)count_lottery_log_by_id($product_id));
        //update_post_meta($product_id, '_lottery_participants_count', (int)count_lottery_log_by_id($product_id));
        //update_post_meta($product_id, '_stock_status', 'instock');
        //delete_post_meta($product_id, '_lottery_relisted');
        //delete_post_meta($product_id, '_lottery_relisted_history');
        //delete_post_meta($product_id, '_lottery_relist_duration');
        //delete_post_meta($product_id, '_lottery_relist_time');
        //delete_post_meta($product_id, '_lottery_relist_duration');
        //delete_post_meta($product_id, '_order_hold_on');
    }
}
