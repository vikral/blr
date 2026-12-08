<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/public
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion_Public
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
     * @param      string    $plugin_name       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-ticket-conversion-public.css', array(), $this->version, 'all');
        wp_enqueue_style('rangeslider', plugin_dir_url(__FILE__) . 'css/rangeslider.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script('rangeslider', plugin_dir_url(__FILE__) . 'js/rangeslider.min.js', array( 'jquery' ), $this->version, false);
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-ticket-conversion-public.js', array( 'jquery' ), $this->version, false);

        wp_enqueue_script('alpinejs-collapse', 'https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js', array(), $this->version, true);
        wp_enqueue_script('alpinejs-focus', 'https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js', array(), $this->version, true);
        wp_enqueue_script('alpinejs', 'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js', array(), $this->version, true);
        wp_enqueue_script('confetti', 'https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js', array(), $this->version, true);

    }

    /**
     * Security
     */

    public function instant_my_orders_gfni($args)
    {
        $args['status'] = array(
            //'wc-pending',
            'wc-processing',
            'wc-on-hold',
            'wc-completed',
            //'wc-cancelled',
            'wc-refunded',
            //'wc-failed',
        );

        return $args;
    }

    public function gfni_remove_ticket_numbers_from_display_item_meta($html, $item, $args)
    {
        $order = wc_get_order($item['order_id']);
        if (!$order->has_status('processing') && !$order->has_status('completed')) {
            return '';
        }
        return $html;
    }

    /**
     * Overwrite Lottery.php
     */

    public function woo_adon_plugin_template($template, $template_name, $template_path)
    {
        global $woocommerce;
        $_template = $template;
        if (! $template_path) {
            $template_path = $woocommerce->template_url;
        }

        $plugin_path  = plugin_dir_path(__FILE__)  . 'template/woocommerce/';

        //var_dump($plugin_path . $template_name);

        // Look within passed path within the theme - this is priority
        $template = locate_template(
            array(
         $template_path . $template_name,
         $template_name
       )
        );

        if (! $template && file_exists($plugin_path . $template_name)) {
            $template = $plugin_path . $template_name;
        }

        if (! $template) {
            $template = $_template;
        }

        return $template;
    }

    public function form_start()
    {
        echo '<div id="form-container" class="clearform">';
    }

    public function form_end()
    {
        echo '</div>';
    }

    public function relocate_addtocart()
    {
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
        add_action('woocommerce_after_single_product_summary', 'woocommerce_template_single_add_to_cart', 12);
    }

    public function check_instant_wins($order_id) {
        if(get_option('enable_group_tickets','no') == 'yes'):
            include_once plugin_dir_path(__FILE__)  . 'template/check-instant-wins.php';
        endif;
    }

    public function tabbed_prize_detail()
    {
        if(get_option('enable_group_tickets','no') == 'yes'):
            include_once plugin_dir_path(__FILE__)  . 'template/grouped-instant-wins.php';
        endif;
        include_once plugin_dir_path(__FILE__)  . 'template/tabbed-prize-detail.php';
    }

    public function checkout_add_on()
    {
        $products = wc_get_products(array(
            'status' => 'publish',
            'category' => array( 'checkout-upsell' ),
        ));

        if (empty($products)) {
            return;
        }

        $product_ids = array();

        foreach ($products as $product) {
            array_push($product_ids, $product->get_id());
        }

        $in_cart = false;

        foreach (WC()->cart->get_cart() as $cart_item) {
            if (in_array($cart_item['product_id'], $product_ids)) {
                $in_cart = true;
                break;
            }
        }

        if (! $in_cart) {
            echo '<div class="bonus"> <div class="bonus-draw-title"><h4>' . get_field('checkout_bonus_title', 'option') . '</h4> <p class="bonus-hide">Hide</p></div>';

            foreach ($products as $upsell) {
                if (!$upsell->is_type('lottery')) {
                    continue;
                }

                if ($upsell->is_closed() || $upsell->is_started() === false) {
                    continue;
                }

                $use_answers = wc_lottery_use_answers($upsell->id);
                $answers = maybe_unserialize(get_post_meta($upsell->id, '_lottery_pn_answers', true));
                $lottery_question = get_post_meta($upsell->id, '_lottery_question', true);


                echo '<div class="bonus-draw"><div class="bonus-border">';
                echo '<h4>' . $upsell->get_title() . '</h4>';
                echo get_field('prize_details', $upsell->id);


                if (true === $use_answers) {
                    if (! (empty($lottery_question) || empty($answers))) {
                        echo '<p class="lottery-question">' . wp_kses_post($lottery_question) . '</p>';
                        echo '<ul class="checkout lottery-pn-answers">';
                        foreach ($answers as $key => $answer) {
                            echo '<li data-answer-id='. intval($key) .' >' . wp_kses_post($answer['text']) . '</li>';
                        }
                        echo '</ul>';
                        echo '<span style="display:none" class="qError">Please Answer The Question First.</span>';
                    }
                }


                echo '<div class="checkout-quantity"><input type="number" class="quantity-input" value="1" />';
                echo '<a
                class="button alt"
                data-productid="' . $upsell->id . '"
                href="?add-to-cart=' . $upsell->id . '&quantity=1&lottery_answer=1">Enter For ' . $upsell->get_price_html() . ' </a>';
                echo '</div></div></div>';
            }

            echo '</div>';
        }
    }

    public function add_ticket_answer_to_cart_item($cart_item_data, $product_id, $variation_id)
    {
        $lottery_tickets_answer = filter_input(INPUT_GET, 'lottery_answer');

        if (strlen($lottery_tickets_answer) == 0) {
            return $cart_item_data;
        }

        $cart_item_data['lottery_answer'] = $lottery_tickets_answer;

        return $cart_item_data;
    }

    public function add_grouped_instant_winners_to_meta($html, $item, $args)
    {
        $strings = false;
        $product_id = $item->get_product_id();
        $product =  wc_get_product($product_id);

        //Check if this is an instant win product
        if (! $product || !have_rows('grouped_instant_wins', $product_id)) {
            return $html;
        }

        //loop through products
        foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
            // if ticket search though instant win tickets and compare
            // if so display winner text
            // else carry on as nothing happened.
            if ($meta->key === 'Ticket number') {
                $message = null;

                while (have_rows('grouped_instant_wins', $product_id)):
                    the_row();
                    $tickets = json_decode(get_sub_field('tickets'),true);


                    foreach($tickets as $ticket){
                        if ($ticket == $meta->value) {
                            $message = '<p><strong>' . $meta->value . '</strong></p>
                            <div class="gfni-user-win"><p>INSTANT WINNER! ' . get_sub_field('prize') . '.</p><br/>';
                            if (function_exists('woo_wallet')) {
                                if (get_sub_field('auto_payout')) {
                                    $message .= '<p>' . get_woocommerce_currency_symbol() . get_sub_field('payout_amount') . ' has been paid directly into your site wallet!</p>';
                                }
                            }
                            $message .= '</div>';
                        }
                    }
                endwhile;

                if (!is_null($message)) {
                    $value     = $args['autop'] ? wp_kses_post($meta->display_value) :  wp_kses_post($message);
                    $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
                } else {
                    $value     = $args['autop'] ? wp_kses_post($meta->display_value) : wp_kses_post(make_clickable(trim($meta->display_value)));
                    $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
                }
            } else {
                $value     = $args['autop'] ? wp_kses_post($meta->display_value) : wp_kses_post(make_clickable(trim($meta->display_value)));
                $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
            }
        }

        if ($strings) {
            $html = $args['before'] . implode($args['separator'], $strings) . $args['after'];
        }

        return $html;
    }

    public function add_instant_winners_to_meta($html, $item, $args)
    {
        $strings = false;
        $product_id = $item->get_product_id();
        $product =  wc_get_product($product_id);

        //Check if this is an instant win product
        if (! $product || !have_rows('instant_tickets_prizes', $product_id)) {
            return $html;
        }

        //Get prizes
        $instantWins = get_field('instant_tickets_prizes', $product_id);

        //loop through products
        foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
            //if ticket search though instant win tickets and compare
            // if so display winner text
            // else carry on as nothing happened.
            if ($meta->key === 'Ticket number') {
                $message = null;
                foreach ($instantWins as $win) {
                    if ($win['winning_ticket'] == $meta->value) {
                        $message = '<p><strong>' . $meta->value . '</strong></p><div class="gfni-user-win"><p>INSTANT WINNER! ' . $win['instant_prize'] . '.</p><br/>';
                        if (function_exists('woo_wallet')) {
                            if ($win['credit_wallet_automatically']) {
                                $message .= '<p>' . get_woocommerce_currency_symbol() . $win['win_credit_amount'] . ' has been paid directly into your site wallet!</p>';
                            }
                        }
                        $message .= '</div>';
                    }
                }
                if (!is_null($message)) {
                    $value     = $args['autop'] ? wp_kses_post($meta->display_value) :  wp_kses_post($message);
                    $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
                } else {
                    $value     = $args['autop'] ? wp_kses_post($meta->display_value) : wp_kses_post(make_clickable(trim($meta->display_value)));
                    $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
                }
            } else {
                $value     = $args['autop'] ? wp_kses_post($meta->display_value) : wp_kses_post(make_clickable(trim($meta->display_value)));
                $strings[] = $args['label_before'] . wp_kses_post($meta->display_key) . $args['label_after'] . $value;
            }
        }

        if ($strings) {
            $html = $args['before'] . implode($args['separator'], $strings) . $args['after'];
        }

        return $html;
    }

    public function hide_ticket_number_until_order_is_payed_instants($html, $item, $args)
    {
        $order = wc_get_order($item->get_order_id());
        $order_data = $order->get_data();
        $order_status = $order_data['status'];

        if ($order_status === 'pending' || $order_status === 'on-hold' || $order_status === 'failed') {
            return  $args['before'] . 'Check Your <a id="pendingwebook" href="/my-account/comp-tickets/">Tickets Here!</a> & Order Email.' . $args['after'];
        }

        return $html;
    }


    public function register_shortcodes()
    {
        add_shortcode('instant-history', array($this, 'instant_history_shortcode'));
    }

    public function instant_history_shortcode()
    {
        global $wpdb;

        $dates = array();
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('Y-m-d', strtotime("-$i days"));
        }

        ob_start(); ?>


        <div>
            <?php foreach($dates as $date):


                $wins = $wpdb->get_results(
                    "SELECT comment_content FROM {$wpdb->prefix}comments
                        WHERE comment_date BETWEEN '" . $date . " 00:00:00' AND '" . $date . " 23:59:59'
                        AND comment_type = 'instatnt_win'"
                );


                $parsedDate = date_create($date);
                ?>
                <div class="instant-history">
                    <div class="instant-history-date">
                        <p class="instant-history-day"><?php echo date_format($parsedDate, 'D'); ?></p>
                        <p class="instant-history-daynumber"><?php echo date_format($parsedDate, 'j'); ?></p>
                        <p class="instant-history-month"><?php echo date_format($parsedDate, 'F'); ?></p>
                    </div>
                    <div>
                            <?php foreach($wins as $win):
                                ?>
                                <div class="instant-history-win">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="instant-history-icon">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <?php echo $win->comment_content; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if($wins == null):?>
                                <div class="instant-history-win">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="instant-history-icon">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p>No instant winners found!</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

        <?php
        return ob_get_clean();
    }
}
