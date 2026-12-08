<?php
/**
 * Plugin Name:       Woocommerce Lottery Customisations
 * Version:           1.0.0
 * Author:            WpGenie
 * Author URI:        https://www.wpgenie.org
 * Requires at least: 3.0.0
 * Tested up to:      4.4.2
 *
 * @package Woocommerce_Lottery_Customisations
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Main Woocommerce_Lottery_Customisations Class
 *
 * @class Woocommerce_Lottery_Customisations
 * @version	1.0.0
 * @since 1.0.0
 * @package	Woocommerce_Lottery_Customisations
 */
final class Woocommerce_Lottery_Customisations
{

    /**
     * Set up the plugin
     */
    public function __construct()
    {

        add_action('init', array( $this, 'export_csv_new' ), 99);
        //add_action('init', array( $this, 'export_csv' ), 99);

        //add_action('woocommerce_product_options_lottery', array( $this, 'add_export_button' ), 99);
        add_action('woocommerce_product_options_lottery', array( $this, 'new_add_export_button' ), 99);

    }

    public function export_csv_new()
    {

        if (isset($_GET['wsa_action']) && $_GET['wsa_action'] == 'new_download_csv_file') {

            $post_id = isset($_GET['post']) ? intval($_GET['post']) : false ;
            $product_data = wc_get_product($post_id);
            if ($product_data) {

                global $wpdb;



                $lottery_history = $wpdb->get_results("SELECT
                    first_name.meta_value as f_name,
                    last_name.meta_value as l_name,
                    pn.ticket_number as ticket,
                    pn.order_id as order_id
                    FROM ". $wpdb->prefix . "wc_lottery_log
                    LEFT JOIN ". $wpdb->prefix . "wc_lottery_pn_log AS pn ON pn.log_id=". $wpdb->prefix . "wc_lottery_log.id
                    LEFT JOIN ". $wpdb->prefix . "postmeta AS first_name ON first_name.post_id=". $wpdb->prefix . "wc_lottery_log.orderid
                        AND first_name.meta_key='_billing_first_name'
                    LEFT JOIN ". $wpdb->prefix . "postmeta AS last_name ON last_name.post_id=". $wpdb->prefix . "wc_lottery_log.orderid
                        AND last_name.meta_key='_billing_last_name'
                    WHERE
                        ". $wpdb->prefix . "wc_lottery_log.lottery_id = " . $product_data->get_id());

                $wp_filename = $product_data->get_slug().'-'.current_time('timestamp').'.csv';
                $wp_file = fopen($wp_filename, "w");


                ob_end_clean();


                $fields = array(
                   'Order ID',
                   'Name',
                   'Ticket number'
                );

                fputcsv($wp_file, $fields);

                $i = 0;
                foreach ($lottery_history as $history_value):
                    if(!empty($history_value->ticket)) {
                        fputcsv($wp_file, [
                            'order_id' => $history_value->order_id,
                            'name' => $history_value->f_name . ' ' . $history_value->l_name,
                            'ticket' => $history_value->ticket,
                        ]);
                    }
                    $i++;
                    if ($i % 100 === 0) {
                        flush();
                    }
                endforeach;

                // Close file
                fclose($wp_file);
                // download csv file
                header("Content-Description: File Transfer");
                header("Content-Disposition: attachment; filename=".$wp_filename);
                header("Content-Type: application/csv;");
                readfile($wp_filename);
                exit;

            }

        }

    }

    public function export_csv()
    {

        if (isset($_GET['wsa_action']) && $_GET['wsa_action'] == 'download_csv_file') {

            $post_id = isset($_GET['post']) ? intval($_GET['post']) : false ;
            $product_data = wc_get_product($post_id);
            $relisteddate = get_post_meta($post_id, '_lottery_relisted', true);
            if ($product_data) {

                $lottery_history = apply_filters('woocommerce__lottery_history_data', $product_data->lottery_history($relisteddate));

                $timestamp = current_time('timestamp');
                $wp_filename = $product_data->get_slug().'-'.$timestamp.'.csv';
                // Clean object
                ob_end_clean();

                // Open file
                $wp_file = fopen($wp_filename, "w");

                $use_answers 	 = wc_lottery_use_answers($post_id);
                $use_ticket_numbers = get_post_meta($post_id, '_lottery_use_pick_numbers', true);
                $answers = maybe_unserialize(get_post_meta($post_id, '_lottery_pn_answers', true));
                $fields = array(
                __('Date', 'wc_lottery'),
                __('User', 'wc_lottery'),
                __('Email', 'wc_lottery'),
                __('First name', 'wc_lottery'),
                __('Last name', 'wc_lottery'),
                __('Address', 'wc_lottery'),
                __('Phone', 'wc_lottery')
                );
                if ($use_ticket_numbers === 'yes') {
                    $fields[] = __('Ticket number', 'wc-lottery-pn');
                }
                if ($use_answers === true) {
                    $fields[] = __('Answer number', 'wc-lottery-pn');
                }
                $fields[] = __('Order', 'wc_lottery');
                $fields = apply_filters('woocommerce_lottery_export_fields', $fields, $product_data);
                fputcsv($wp_file, $fields);  //creates the first line in the csv file
                $values=array();    // initialize the array


                foreach ($lottery_history as $history_value) {
                    $user_data = get_userdata($history_value->userid);
                    $order = wc_get_order($history_value->orderid);
                    $values = array(
                                date_i18n(get_option('date_format'), strtotime($history_value->date)).' '.date_i18n(get_option('time_format'), strtotime($history_value->date)),
                                $user_data ? $user_data->display_name : $history_value->userid,
                                $order ? $order->get_billing_email() : '',
                                $order ? $order->get_billing_first_name(): '',
                                $order ? $order->get_billing_last_name() : '',
                                $order ? $order->get_formatted_billing_address() : '',
                                $order ? $order->get_billing_phone() : '',
                            );
                    if($use_ticket_numbers === 'yes') {
                        $values[] = apply_filters('ticket_number_display_html', $history_value->ticket_number, $product_data);
                    }
                    if ($use_answers === true) {
                        $answer = isset($answers[$history_value->answer_id]) ? $answers[$history_value->answer_id] : false;
                        $values[] = esc_html($answer['text']);
                    }
                    $values[] = $history_value->orderid;
                    fputcsv($wp_file, $values);  //output the user info line to the csv file
                }

                // Close file
                fclose($wp_file);
                // download csv file
                header("Content-Description: File Transfer");
                header("Content-Disposition: attachment; filename=".$wp_filename);
                header("Content-Type: application/csv;");
                readfile($wp_filename);
                exit;

            }

        }

    }
    public function add_export_button()
    {

        echo "<p><a class='button button-primary' href='" . esc_url(add_query_arg('wsa_action', 'download_csv_file')) . "' id='download_csv_file'>Download csv file</a></p>";

    }

    public function new_add_export_button()
    {

        echo "<p><a class='button button-primary' href='" . esc_url(add_query_arg('wsa_action', 'new_download_csv_file')) . "' id='download_csv_file'>NEW Download csv file</a></p>";

    }


} // End Class

/**
 * The 'main' function
 *
 * @return void
 */
function woocommerce_lottery_customisations_main()
{
    new Woocommerce_Lottery_Customisations();
}

/**
 * Initialise the plugin
 */
add_action('plugins_loaded', 'woocommerce_lottery_customisations_main');
