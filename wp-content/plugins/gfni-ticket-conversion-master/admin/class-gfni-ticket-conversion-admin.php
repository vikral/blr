<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/admin
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion_Admin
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
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-ticket-conversion-admin.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-ticket-conversion-admin.js', array('jquery'), $this->version, false);
    }


    public function acf_conversion()
    {
        if(get_option('enable_group_tickets', 'no') == 'yes'):
            require_once plugin_dir_path(__FILE__) . 'acf/acf_grouped_instant_wins.php';
        endif;
        require_once plugin_dir_path(__FILE__) . 'acf/acf_ticket_conversion_plugin.php';
        require_once plugin_dir_path(__FILE__) . 'acf/acf_instant_wins.php';
        require_once plugin_dir_path(__FILE__) . 'acf/acf_ticket_cards.php';
        require_once plugin_dir_path(__FILE__) . 'acf/acf_slider_settings.php';

    }


    /**
     * Send Instant Win Notification
     **/
    public function send_win_notification($order_id)
    {
        if (!$order_id) {
            return;
        }

        if (!get_post_meta($order_id, '_thankyou_action_done', true)) {
            $order = wc_get_order($order_id);
            // Flag the action as done (to avoid repetitions on reload for example)
            $order->update_meta_data('_thankyou_action_done', true);
            $order->save();

            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $product =  wc_get_product($product_id);

                //Check if this is an instant win product
                if (!$product || !have_rows('instant_tickets_prizes', $product_id)) {
                    continue;
                }

                //Get prizes
                $instantWins = get_field('instant_tickets_prizes', $product_id);

                $wrongAnswer = false;
                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    // Check if wrong answer is enabled if so and they get it wrong
                    // dont send the notification or credit
                    if ($meta->key == __('Answer', 'wc-lottery-pn')) {
                        if (get_option('lottery_remove_ticket_wrong_answer', 'no') == 'yes') {
                            $answers_ids = array_keys(wc_lottery_pn_get_true_answers($product->get_id()));
                            if (!in_array($meta->value, $answers_ids)) {
                                $wrongAnswer = true;
                            }
                        }
                    }
                }

                if ($wrongAnswer) {
                    $order->add_order_note('Instant Win found but customer got the answer wrong. The customer was not notified, nor was the admin as "Remove ticket numbers from orders with wrong answer." is enabled. If automatic site credit - this was not applied.');
                    continue;
                }


                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    foreach ($instantWins as $win) {
                        if ($meta->key === 'Ticket number') {
                            if ($win['winning_ticket'] == $meta->value) {
                                $message = '<p><strong>An "Instant Win" has been won: ' . $win['instant_prize'] . '</strong></p>';
                                $userMessage = '<p><strong>Congratulations! You have WON!! - ' . $win['instant_prize'] . '</strong></p>';

                                if (function_exists('woo_wallet')) {
                                    if ($win['credit_wallet_automatically']) {
                                        $ticketCode = 'Instant Win! ' . $win['instant_prize'] . ', Order ID: ' . $order_id . ', Ticket: ' . $meta->value . ', Code:' .  $item->get_product_id() . '-' . $meta->value;
                                        $duplicateCheck = false;
                                        foreach (get_wallet_transactions(array('user_id' => $order->get_user_id())) as $transaction) {
                                            if ($transaction->details == $ticketCode) {
                                                $duplicateCheck = true;
                                            }
                                        }
                                        if (!$duplicateCheck) {
                                            woo_wallet()->wallet->credit($order->get_user_id(), (float)$win['win_credit_amount'], $ticketCode);
                                        }

                                        $message .= '<br/><p><strong>This ' . get_woocommerce_currency_symbol() . $win['win_credit_amount'] . ' instant win has been paid directly into the customers site wallet.</strong></p><br/>';
                                        $userMessage .= '<br/><p><strong>This instant win has been paid directly into your website wallet to spend as you wish!</strong></p><br/>';
                                        $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                    } else {
                                        if(empty(get_field('instant_win_email_message', 'option'))) {
                                            $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                        } else {
                                            $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                        }
                                    }
                                } else {
                                    if(empty(get_field('instant_win_email_message', 'option'))) {
                                        $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                    } else {
                                        $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                    }
                                }


                                $message .= '<ul>';
                                $message .= '<li>Competition: ' . $product->get_title() . '</li>';
                                $message .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                $message .= '<li>Prize: ' . $win['instant_prize']  . '</li>';
                                $message .= '<li>---------------------</li>';
                                $message .= '<li>Name: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '</li>';
                                $message .= '<li>Order: <a href="' . get_site_url()  . '/wp-admin/post.php?post=' . $order_id . '&action=edit">' . $order_id . '</a></li>';
                                $message .= '<li>Phone: ' . $order->get_billing_phone() . '</li>';
                                $message .= '<li>Email: ' . $order->get_billing_email() . '</li>';
                                $message .= '</ul>';

                                $userMessage .= '<ul>';
                                $userMessage .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                $userMessage .= '<li>Your Prize: ' . $win['instant_prize']  . '</li>';
                                $userMessage .= '</ul>';


                                $order->add_order_note($message);

                                // Get woocommerce mailer from instance
                                $mailer = WC()->mailer();

                                // Wrap message using woocommerce html email template
                                $wrapped_message = $mailer->wrap_message('NEW INSTANT WINNER', $message);

                                // Create new WC_Email instance
                                $wc_email = new WC_Email;

                                // Style the wrapped message with woocommerce inline styles
                                $html_message = $wc_email->style_inline($wrapped_message);

                                $to = get_field('instant_wins_admin_email_notification', 'options');
                                if (!$to) {
                                    $to = get_bloginfo('admin_email');
                                }

                                wp_insert_comment(array(
                                    'comment_post_ID'      => $order_id,
                                    'comment_author'       => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
                                    'comment_author_email' => $order->get_billing_email(),
                                    'comment_author_url'   => '',
                                    'comment_content'      => $win['instant_prize'] . ' - ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '  - Ticket #' . $meta->value,
                                    'comment_agent'        => 'WooCommerce',
                                    'comment_type'         => 'instatnt_win',
                                    'comment_parent'       => 0,
                                    'comment_approved'     => 1,
                                ));


                                // Send the email using wordpress mail function
                                $mailer->send(
                                    $to,
                                    'New Instant Winner: ' .  $order->get_billing_first_name() . ' ' . $order->get_billing_last_name()  . ' (' . $win['instant_prize'] . ') ID:' . $order_id,
                                    $html_message,
                                    array('Content-Type: text/html; charset=UTF-8')
                                );

                                // Send the user an instant win email
                                $userEmail = WC()->mailer();
                                $userWrapped_message = $userEmail->wrap_message(esc_html('YOU\'RE AN INSTANT WINNER!'), $userMessage);
                                $wcEmail = new WC_Email;
                                $userEmail->send(
                                    $order->get_billing_email(),
                                    "INSTANT WINNER!! - " . $win['instant_prize'],
                                    $wcEmail->style_inline($userWrapped_message),
                                    array('Content-Type: text/html; charset=UTF-8')
                                );

                            }
                        }
                    }
                }
            }
        }
    }

    public function send_grouped_instant_win_notification($order_id)
    {
        if (!$order_id) {
            return;
        }

        if (!get_post_meta($order_id, '_grouped_instant_win_action_done', true)) {
            $order = wc_get_order($order_id);
            // Flag the action as done (to avoid repetitions on reload for example)
            $order->update_meta_data('_grouped_instant_win_action_done', true);
            $order->save();

            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $product =  wc_get_product($product_id);

                //Check if this is an instant win product
                if (!$product || !have_rows('grouped_instant_wins', $product_id)) {
                    continue;
                }

                $wrongAnswer = false;
                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    // Check if wrong answer is enabled if so and they get it wrong
                    // dont send the notification or credit
                    if ($meta->key == __('Answer', 'wc-lottery-pn')) {
                        if (get_option('lottery_remove_ticket_wrong_answer', 'no') == 'yes') {
                            $answers_ids = array_keys(wc_lottery_pn_get_true_answers($product->get_id()));
                            if (!in_array($meta->value, $answers_ids)) {
                                $wrongAnswer = true;
                            }
                        }
                    }
                }

                if ($wrongAnswer) {
                    $order->add_order_note('Instant Win found but customer got the answer wrong. The customer was not notified, nor was the admin as "Remove ticket numbers from orders with wrong answer." is enabled. If automatic site credit - this was not applied.');
                    continue;
                }


                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    while (have_rows('grouped_instant_wins', $product_id)):
                        the_row();
                        $tickets = json_decode(get_sub_field('tickets'), true);

                        foreach($tickets as $ticket) {
                            if ($meta->key === 'Ticket number') {
                                if ($ticket == $meta->value) {
                                    $message = '<p><strong>An "Instant Win" has been won: ' . get_sub_field('prize') . '</strong></p>';
                                    $userMessage = '<p><strong>Congratulations! You have WON!! - ' . get_sub_field('prize') . '</strong></p>';

                                    if (function_exists('woo_wallet')) {
                                        if (get_sub_field('auto_payout')) {
                                            $ticketCode = 'Instant Win! ' . get_sub_field('prize') . ', Order ID: ' . $order_id . ', Ticket: ' . $meta->value . ', Code:' .  $item->get_product_id() . '-' . $meta->value;
                                            $duplicateCheck = false;
                                            foreach (get_wallet_transactions(array('user_id' => $order->get_user_id())) as $transaction) {
                                                if ($transaction->details == $ticketCode) {
                                                    $duplicateCheck = true;
                                                }
                                            }
                                            if (!$duplicateCheck) {
                                                woo_wallet()->wallet->credit($order->get_user_id(), (float)get_sub_field('payout_amount'), $ticketCode);
                                            }

                                            $message .= '<br/><p><strong>This ' . get_woocommerce_currency_symbol() . get_sub_field('payout_amount') . ' instant win has been paid directly into the customers site wallet.</strong></p><br/>';
                                            $userMessage .= '<br/><p><strong>This instant win has been paid directly into your website wallet to spend as you wish!</strong></p><br/>';
                                            $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                        } else {
                                            if(empty(get_field('instant_win_email_message', 'option'))) {
                                                $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                            } else {
                                                $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                            }
                                        }
                                    } else {
                                        if(empty(get_field('instant_win_email_message', 'option'))) {
                                            $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                        } else {
                                            $userMessage .= '<br/>'.get_field('instant_win_email_message', 'option');
                                        }
                                    }


                                    $message .= '<ul>';
                                    $message .= '<li>Competition: ' . $product->get_title() . '</li>';
                                    $message .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                    $message .= '<li>Prize: ' . get_sub_field('prize')  . '</li>';
                                    $message .= '<li>---------------------</li>';
                                    $message .= '<li>Name: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '</li>';
                                    $message .= '<li>Order: <a href="' . get_site_url()  . '/wp-admin/post.php?post=' . $order_id . '&action=edit">' . $order_id . '</a></li>';
                                    $message .= '<li>Phone: ' . $order->get_billing_phone() . '</li>';
                                    $message .= '<li>Email: ' . $order->get_billing_email() . '</li>';
                                    $message .= '</ul>';

                                    $userMessage .= '<ul>';
                                    $userMessage .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                    $userMessage .= '<li>Your Prize: ' . get_sub_field('prize')  . '</li>';
                                    $userMessage .= '</ul>';


                                    $order->add_order_note($message);

                                    // Get woocommerce mailer from instance
                                    $mailer = WC()->mailer();

                                    // Wrap message using woocommerce html email template
                                    $wrapped_message = $mailer->wrap_message('NEW INSTANT WINNER', $message);

                                    // Create new WC_Email instance
                                    $wc_email = new WC_Email;

                                    // Style the wrapped message with woocommerce inline styles
                                    $html_message = $wc_email->style_inline($wrapped_message);

                                    $to = get_field('instant_wins_admin_email_notification', 'options');
                                    if (!$to) {
                                        $to = get_bloginfo('admin_email');
                                    }

                                    wp_insert_comment(array(
                                        'comment_post_ID'      => $order_id,
                                        'comment_author'       => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
                                        'comment_author_email' => $order->get_billing_email(),
                                        'comment_author_url'   => '',
                                        'comment_content'      => get_sub_field('prize') . ' - ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '  - Ticket #' . $meta->value,
                                        'comment_agent'        => 'WooCommerce',
                                        'comment_type'         => 'instatnt_win',
                                        'comment_parent'       => 0,
                                        'comment_approved'     => 1,
                                    ));


                                    // Send the email using wordpress mail function
                                    $mailer->send(
                                        $to,
                                        'New Instant Winner: ' .  $order->get_billing_first_name() . ' ' . $order->get_billing_last_name()  . ' (' . get_sub_field('prize') . ') ID:' . $order_id,
                                        $html_message,
                                        array('Content-Type: text/html; charset=UTF-8')
                                    );

                                    // Send the user an instant win email
                                    $userEmail = WC()->mailer();
                                    $userWrapped_message = $userEmail->wrap_message(esc_html('YOU\'RE AN INSTANT WINNER!'), $userMessage);
                                    $wcEmail = new WC_Email;
                                    $userEmail->send(
                                        $order->get_billing_email(),
                                        "INSTANT WINNER!! - " . get_sub_field('prize'),
                                        $wcEmail->style_inline($userWrapped_message),
                                        array('Content-Type: text/html; charset=UTF-8')
                                    );

                                }
                            }
                        }
                    endwhile;
                }
            }
        }
    }

    /** ACF CSV */
    public function add_csv_upload_instants($post_type)
    {
        if ($post_type == 'product') {
            add_meta_box(
                'instant_wins_data_meta',
                'Import Instant Wins Via CSV',
                [$this,'show_custom_meta_box_2'],
                null,
                'side',
                'default'
            );
        }
    }

    public function show_custom_meta_box_2()
    {
        wp_nonce_field(basename(__FILE__), 'wpse_our_nonce');
        ?>
            <label for="instant_wins">Upload CSV File to create competitors</label>
            <input id="instant_wins_data" type="file" name="instant_wins_data" value="">
            <p>By uploading a CSV it will remove all existing instant wins and upload all the lines in your CSV.</p>
            <p>Your CSV shold be as follows:</p>
            <p>Ticket Number, Prize Title, Auto Payout 1 for yes, 0 for no, Credit Amount</p>
            <p>e.g</p>
            <table style="width:100%;">
                <tr>
                    <td style="border:1px solid gray;">100</td>
                    <td style="border:1px solid gray;">£10 Site Credit</td>
                    <td style="border:1px solid gray;">1</td>
                    <td style="border:1px solid gray;">10</td>
                </tr>
                <tr>
                    <td style="border:1px solid gray;">123</td>
                    <td style="border:1px solid gray;">iPhone</td>
                    <td style="border:1px solid gray;">0</td>
                    <td style="border:1px solid gray;"></td>
                </tr>
            </table>
        <?php
    }

    public function update_edit_form_csv_upload_instants()
    {
        echo 'enctype="multipart/form-data"';
    }


    public function generate_grouped_instants_tickets($post_id)
    {
        global $wpdb;
        // verify nonce
        if (!isset($_POST['wpse_our_nonce']) || !wp_verify_nonce($_POST['wpse_our_nonce'], basename(__FILE__))) {
            return 'nonce not verified';
        }

        // check autosave
        if (wp_is_post_autosave($post_id)) {
            return 'autosave';
        }

        //check post revision
        if (wp_is_post_revision($post_id)) {
            return 'revision';
        }

        // check permissions
        if ('events' == $_POST['post_type']) {
            if (!current_user_can('edit_page', $post_id)) {
                return 'cannot edit page';
            }
        } elseif (!current_user_can('edit_post', $post_id)) {
            return 'cannot edit post';
        }

        $ticketBucket = range(1, get_post_meta($post_id, '_max_tickets', true));
        shuffle($ticketBucket);


        // Remove existing tickets from array.
        $removeTicketsIndex = 0;
        if(have_rows('grouped_instant_wins', $post_id)):
            while(have_rows('grouped_instant_wins', $post_id)) : the_row();
                if(!empty(get_post_meta($post_id, 'grouped_instant_wins_' . $removeTicketsIndex . '_tickets', true))) {
                    foreach(json_decode(get_post_meta($post_id, 'grouped_instant_wins_' . $removeTicketsIndex . '_tickets', true), true) as $ticketNumber) {
                        $key = array_search($ticketNumber, $ticketBucket);
                        if ($key !== false) {
                            unset($ticketBucket[$key]);
                            $ticketBucket = array_values($ticketBucket);
                        }
                    }
                }
                $removeTicketsIndex++;
            endwhile;

            $index = 0;
            $ticketIndex = 0;
            while(have_rows('grouped_instant_wins', $post_id)) : the_row();

                if(empty(get_post_meta($post_id, 'grouped_instant_wins_' . $index . '_tickets', true))) {
                    $winningTickets = [];
                    for ($i = 0; $i < get_sub_field('winning_tickets_to_generate'); $i++) {
                        $winningTickets[] = $ticketBucket[$ticketIndex];
                        $ticketIndex++;
                    }
                    update_post_meta($post_id, 'grouped_instant_wins_' . $index . '_tickets', json_encode($winningTickets));
                }

                $index++;

            endwhile;
        endif;


    }

    public function import_instants_csv($post_id)
    {
        global $wpdb;
        // verify nonce
        if (!isset($_POST['wpse_our_nonce']) || !wp_verify_nonce($_POST['wpse_our_nonce'], basename(__FILE__))) {
            return 'nonce not verified';
        }

        // check autosave
        if (wp_is_post_autosave($post_id)) {
            return 'autosave';
        }

        //check post revision
        if (wp_is_post_revision($post_id)) {
            return 'revision';
        }

        // check permissions
        if ('events' == $_POST['post_type']) {
            if (!current_user_can('edit_page', $post_id)) {
                return 'cannot edit page';
            }
        } elseif (!current_user_can('edit_post', $post_id)) {
            return 'cannot edit post';
        }
        if (!empty($_FILES['instant_wins_data']['name'])) {
            $upload = wp_upload_bits($_FILES['instant_wins_data']['name'], null, file_get_contents($_FILES['instant_wins_data']['tmp_name']));
            acf_remove_local_field_group('field_62a30dbdfd607');
            acf_remove_local_field_group('field_62a30e5efd608');
            acf_remove_local_field_group('field_640b01f0e32ee');
            acf_remove_local_field_group('field_640b0261e32ef');
            $file = fopen($upload['url'], 'r');
            $i = 0;

            ini_set("memory_limit", -1);
            set_time_limit(0);

            $wpdb->query("DELETE FROM $wpdb->postmeta WHERE meta_key LIKE '%instant_tickets_prizes%' AND post_id = $post_id");

            $values = [];
            while (($line = fgetcsv($file)) !== false) {

                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_winning_ticket', 'meta_value' => $line[0]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_winning_ticket', 'meta_value' => 'field_62a30dbdfd607');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_instant_prize', 'meta_value' => $line[1]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_instant_prize', 'meta_value' => 'field_62a30e5efd608');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_credit_wallet_automatically', 'meta_value' => empty($line[2]) ? 0 : $line[2]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_credit_wallet_automatically', 'meta_value' => 'field_640b01f0e32ee');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_win_credit_amount', 'meta_value' => number_format((float)$line[3], 2, '.', ''));
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_win_credit_amount', 'meta_value' => 'field_640b0261e32ef');

                $i++;
            }
            fclose($file);



            foreach(array_chunk($values, 500) as $chunk) {
                $this->wpdb_bulk_insert($wpdb->postmeta, $chunk);
            }

            update_post_meta($post_id, 'instant_tickets_prizes', $i);
            update_post_meta($post_id, '_instant_tickets_prizes', 'field_62a30ce2fd606');

        }
    }

    public function wpdb_bulk_insert($table, $rows)
    {
        global $wpdb;

        // Extract column list from first row of data
        $columns = array_keys($rows[0]);
        asort($columns);
        $columnList = '`' . implode('`, `', $columns) . '`';

        // Start building SQL, initialise data and placeholder arrays
        $sql = "INSERT INTO `$table` ($columnList) VALUES\n";
        $placeholders = array();
        $data = array();

        // Build placeholders for each row, and add values to data array
        foreach ($rows as $row) {
            ksort($row);
            $rowPlaceholders = array();

            foreach ($row as $key => $value) {
                $data[] = $value;
                $rowPlaceholders[] = is_numeric($value) ? '%d' : '%s';
            }

            $placeholders[] = '(' . implode(', ', $rowPlaceholders) . ')';
        }

        // Stitch all rows together
        $sql .= implode(",\n", $placeholders);

        // Run the query.  Returns number of affected rows.
        return $wpdb->query($wpdb->prepare($sql, $data));
    }

    public function order_status_changed_check($order_id, $old_status, $new_status, $order)
    {
        if ($new_status == "completed" || $new_status == "processing") {
            $this->send_win_notification($order_id);
            $this->send_grouped_instant_win_notification($order_id);
        }
    }
}
