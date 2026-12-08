<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://competition.demo.getfoundni.co.uk/
 * @since      1.0.0
 *
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Gfni_Raffle_Core
 * @subpackage Gfni_Raffle_Core/public
 * @author     Get Found NI <ryan@getfoundni.co.uk>
 */
class Gfni_Raffle_Core_Public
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
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-raffle-core-public.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-raffle-core-public.js', array( 'jquery' ), $this->version, false);
        //if (!is_null(get_field('question_countdown_timer', 'option')) && get_field('question_countdown_timer', 'option')) {
        //    wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-reveal-question.js', array( 'jquery' ), $this->version, false);
        //}
    }


    public function custom_my_orders_gfni($args)
    {
        $args['status'] = array(
            //'wc-pending',
            'wc-processing',
            'wc-on-hold',
            'wc-completed',
            //'wc-cancelled',
            'wc-refunded',
            'wc-failed',
        );

        return $args;
    }

    public function gfni_order_details_table($order_id)
    {
        $order = wc_get_order($order_id);
        if (!$order->has_status('processing') && !$order->has_status('completed')) {
            remove_action('woocommerce_view_order', 'woocommerce_order_details_table', 10);
        }
    }

    public function product_card_progress()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }


        $min_tickets                = $product->get_min_tickets();
        $max_tickets                = $product->get_max_tickets();
        $lottery_participants_count = !empty($product->get_lottery_participants_count()) ? $product->get_lottery_participants_count() : '0';

        ob_start(); ?>

            <div class="wc-comps-tickets-progress-wrapper" style="margin-top:0px;margin-bottom:0px;">
                <div class="wc-comps-tickets-progress">
                    <span class="wc-comps-tickets-progress-sold"><?php echo number_format($lottery_participants_count*100/$max_tickets, 0) ?>%</span>
                    <div class="wc-comps-tickets-progress-bar"
                        role="progressbar"
                        style="width: <?php echo $lottery_participants_count*100/$max_tickets ?>%"
                        aria-valuenow="<?php echo $lottery_participants_count*100/$max_tickets ?>"
                        aria-valuemin="<?php echo $min_tickets ?>"
                        aria-valuemax="<?php echo $max_tickets ?>">
                    </div>
                </div>
                <div class="wc-comps-tickets-progress-labels">

                    <span class="ticket-counter-label wc-comps-tickets-sold">
                        Sold:
                        <span><?php echo $lottery_participants_count ?></span>/<?php echo $max_tickets ?>
                    </span>
                    <span class="ticket-counter-label wc-comps-tickets-remaining">
                        Remaining: <?php echo $max_tickets - $lottery_participants_count ?>
                    </span>

                </div>
            </div>

        <?php
        return ob_get_clean();
    }
    public function product_card_price()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }
        ob_start(); ?>
            <div class="product-card-info">
                <p>Entry</p>
                <p><?php echo get_woocommerce_currency_symbol() . number_format($product->get_price(), 2); ?></p>
            </div>
        <?php return ob_get_clean();
    }
    public function product_card_maxtickets()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }
        ob_start(); ?>
            <div class="product-card-info">
                <p>Max</p>
                <p>
                    <?php echo $product->get_max_tickets(); ?>
                </p>
            </div>
        <?php return ob_get_clean();
    }
    public function product_card_instants()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }
        ob_start(); ?>
            <div class="product-card-info">
                <p>Instants</p>
                <p><?php echo !is_array(get_field('instant_tickets_prizes', $product->get_id())) ? '0' : count(get_field('instant_tickets_prizes', $product->get_id())); ?></p>
            </div>
        <?php return ob_get_clean();
    }
    public function product_card_enddate()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }
        $lottery_dates_to = $product->get_lottery_dates_to();

        $today = new DateTime("today");
        $match_date = DateTime::createFromFormat("Y-m-d H:i", $lottery_dates_to);

        if($match_date) {
            $match_date->setTime(0, 0, 0);
            $diff = $today->diff($match_date);
            $diffDays = (integer)$diff->format("%R%a");
            switch($diffDays) {
                case 0:
                    $showDate = "Tonight - " . date_i18n('g:i a', strtotime($lottery_dates_to));
                    break;
                case +1:
                    $showDate = "Tomorrow - " . date_i18n('g:i a', strtotime($lottery_dates_to));
                    break;
                default:
                    $showDate = date_i18n('M jS - g:i a', strtotime($lottery_dates_to));
            }
        } else {
            $showDate = '';
        }

        echo "<div class='pcard-enddate' style=''><p>" . $showDate . "</p></div>";
    }
    public function product_card_countdown()
    {
        global $product;
        if (!$product->is_type('lottery')) {
            return;
        }
        ob_start();
        if (($product->is_closed() === false) and ($product->is_started() === true)): ?>
            <div class="lottery-time" id="countdown">
                <div
                    class="main-lottery lottery-time-countdown"
                    data-time="<?php echo $product->get_seconds_remaining() ?>"
                    data-lotteryid="<?php echo $product->get_id() ?>"
                    data-format="<?php echo get_option('simple_lottery_countdown_format') ?>">
                </div>
            </div>
        <?php
        endif;
        return ob_get_clean();
    }

    public function how_to_play()
    {
        ob_start(); ?>
            <div class="product-card-info">
                <p>Instants</p>
                <p><?php echo !is_array(get_field('instant_tickets_prizes', $product->get_id())) ? '0' : count(get_field('instant_tickets_prizes', $product->get_id())); ?></p>
            </div>
        <?php return ob_get_clean();
    }

    public function options_shortcode()
    {
        /**
         * Cards
         */
        add_shortcode('product-card-progress', array($this, 'product_card_progress'));
        add_shortcode('product-card-price', array($this, 'product_card_price'));
        add_shortcode('product-card-maxtickets', array($this, 'product_card_maxtickets'));
        add_shortcode('product-card-instants', array($this, 'product_card_instants'));
        add_shortcode('product-card-enddate', array($this, 'product_card_enddate'));
        add_shortcode('product-card-countdown', array($this, 'product_card_countdown'));

        /**
         * How to play
         */
        add_shortcode('how-to-play', array($this, 'how_to_play'));

        /**
         * Winners Shortcode table
         */
        add_shortcode('winners-table', array($this, 'winners_table'));

        function options_shortcode_callback($atts)
        {
            $a = shortcode_atts(array(
                'key' => 'postal_entry_address',
            ), $atts);

            ob_start(); ?>

            <?php the_field($a['key'], 'option'); ?>

            <?php
            return ob_get_clean();
        }
        add_shortcode('options', 'options_shortcode_callback');
    }

    public function add_winners($html, $item, $args)
    {
        if (!is_wc_endpoint_url('view-order') && !$item->is_type('lottery')) {
            return $html;
        }

        $lottery_winers     = get_post_meta($item->get_product_id(), '_lottery_winners');
        $lottery_pn_winers  = get_post_meta($item->get_product_id(), '_lottery_pn_winners', true);
        $use_ticket_numbers = get_post_meta($item->get_product_id(), '_lottery_use_pick_numbers', true);

        $html.= '<ul class="wc-item-meta tpg-winner"><li><strong class="wc-item-meta-label">Winning Ticket:</strong>';


        if (! empty($lottery_pn_winers)) {
            if (count($lottery_pn_winers) > 1) {
                foreach ($lottery_pn_winers as $winner) {
                    $html.=  "<li>";
                    if (intval($winner) > 0) {
                        $html.= get_userdata($winner['userid'])->display_name;
                        if ($use_ticket_numbers === 'yes') {
                            $html.=  "<p>";
                            $html.=  apply_filters('ticket_number_display_html', $winner['ticket_number'], $item->get_product()) ;
                            $html.=  "</p>";
                        }
                    }
                    $html.=  "</li>";
                }
            } elseif (1 === count($lottery_pn_winers)) {
                $winner = reset($lottery_pn_winers);

                if (! empty($winner)) {
                    if ($use_ticket_numbers === 'yes') {
                        $html.=  "<p>";
                        $html.=  apply_filters('ticket_number_display_html', $winner['ticket_number'], $item->get_product());
                        $html.=  ' - ' . get_userdata($winner['userid'])->display_name;
                        $html.=  "</p>";
                    }
                }
            }
        } else {
            if (is_array($lottery_winers) && ! empty($lottery_winers)) {
                if (count($lottery_winers) > 1) {
                    foreach ($lottery_winers as $winner_id) {
                        $html.=  "<li>";
                        $html.=  intval($winner_id) > 0 ? get_userdata($winner_id)->display_name : $html.= esc_html_e('N/A ', 'wc-lottery-pn');
                        $html.=  "</li>";
                    }
                } elseif (isset($lottery_winers[0])) {
                    $html.= get_userdata($lottery_winers[0])->display_name;
                }
            } else {
                $html.= '<p>Check Back Soon For Winning Ticket Number</p>';
            }
        }

        return $html.= '</li><ul>';
    }

    public function empty_string()
    {
        return '';
    }

    public function xoo_checkout_login($checkout)
    {
        if (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in()) {
            echo '<style>.woocommerce-Message--info{display:none;}</style>';
            echo '<p class="signupbefore">Please login or sign up before checkout.</p>';
            echo do_shortcode('[xoo_el_inline_form active="login"]');
        }
    }

    public function overwrite_ticket_shortcode()
    {
        function ticket_amount_shortcode_new()
        {
            global $product;

            if (!$product) {
                return;
            }
            ob_start();
            if ($product->is_type('lottery')) {
                $min_tickets                = $product->get_min_tickets();
                $max_tickets                = $product->get_max_tickets();
                $lottery_participants_count = !empty($product->get_lottery_participants_count()) ? $product->get_lottery_participants_count() : '0';
                $lottery_dates_to           = $product->get_lottery_dates_to(); ?>

                <?php if ($max_tickets  && ($max_tickets > 0)  && (get_option('simple_lottery_progressbar', 'yes') == 'yes')) : ?>
                    <?php if (!$product->get_lottery_closed()) { ?>
                        <div class="wcl-progress-meter <?php if ($product->is_max_tickets_met()) {
                            echo 'full';
                        } ?>">
                        <span class="current" name="format-detection" content="telephone=no"><strong><?php echo $lottery_participants_count ?> &zwj;/ <?php echo $max_tickets ?> Sold</strong></span>
                            <progress max="<?php echo $max_tickets ?>" value="<?php echo $lottery_participants_count ?>" low="<?php echo $min_tickets ?>"></progress>
                        </div>
                    <?php } ?>
                <?php endif; ?>

                <style>
                    .home-comp-detail .value{
                        text-align:right;
                    }
                </style>

                <table class="home-comp-detail">
                    <tr>
                        <td class="key"><strong><?php _e('Entry', 'diyraffle'); ?></strong></td>
                        <td class="value"><?php echo  $product->get_price_html(); ?></td>
                    </tr>
                    <?php if ($max_tickets  && ($max_tickets > 0)) : ?>
                        <tr>
                            <td class="key"><strong><?php _e('Ticket Limit', 'diyraffle'); ?></strong></td>
                            <td class="value"> <?php echo $max_tickets ?></td>
                        </tr>
                    <?php endif; ?>
                </table>

                <?php if (($product->is_closed() === false) and ($product->is_started() === true)) : ?>

                    <div class="lottery-time" id="countdown">
                        <?php echo apply_filters('time_text', __('Time Remaining:', 'wc_lottery'), $product->get_type()); ?>
                        <div
                             class="main-lottery lottery-time-countdown"
                             data-time="<?php echo $product->get_seconds_remaining() ?>"
                             data-lotteryid="<?php echo $product->get_id() ?>"
                             data-format="<?php echo get_option('simple_lottery_countdown_format') ?>"
                             >
                        </div>
                    </div>

                <?php elseif (($product->is_closed() === false) and ($product->is_started() === false)) : ?>

                    <div class="lottery-time future" id="countdown">
                        <?php echo  __('Lottery starts in:', 'wc_lottery') ?>
                        <div class="lottery-time-countdown future"
                             data-time="<?php echo $product->get_seconds_to_lottery() ?>"
                             data-format="<?php echo get_option('simple_lottery_countdown_format') ?>">
                        </div>
                    </div>

                <?php endif; ?>

            <?php
            } else { ?>

                <style>
                    .home-comp-detail .value{
                        text-align:right;
                    }
                </style>

                <table class="home-comp-detail">
                    <tr>
                        <td class="key"><strong><?php _e('Entry', 'diyraffle'); ?></strong></td>
                        <td class="value"><?php echo  $product->get_price_html(); ?></td>
                    </tr>
                </table>
            <?php }


            return ob_get_clean();
        }
        remove_shortcode('ticket-amount');
        add_shortcode('ticket-amount', 'ticket_amount_shortcode_new');
    }

    public function v3_after_add_to_cart_btn()
    {
        if (!empty(get_field('postal_entry_address', 'option'))) {
            $freeEntry = !empty(get_field('free_entry_text', 'option')) ? get_field('free_entry_text', 'option') : 'Free Postal entry route.';
            echo "<p class='free-entry'>" . $freeEntry . "</p>";
        }
    }

    public function gfni_before_add_to_cart_btn()
    {
        global $product;
        if ($product && !empty(get_field('competition_notice', 'option'))) {
            if($product->get_price() > 0) {
                echo '<div class="bulk"><p>' . get_field('competition_notice', 'option') . '</p></div>';
            }
        }
    }

    public function change_woo_thumbnail($size)
    {
        return 'woocommerce_thumbnail';
    }

    public function reorder_checkout_fields($fields)
    {
        $fields['billing']['billing_email']['priority'] = 30;
        return $fields;
    }

    public function next_draw_short()
    {
        function new_date_sort($a, $b)
        {
            return strtotime($a['date']) - strtotime($b['date']);
        }

        function next_drawx()
        {
            if (!get_field('next_competition_banner', 'option')) {
                return;
            }

            $prod = new WC_Product_Query(
                array(
                    'status' => 'publish',
                    'orderby' => 'date',
                    'order'   => 'DESC',
                    'return' => 'ids',
                    'limit'  => 20,
                    'category' => array( 'live' )
                )
            );

            $list = [];
            foreach ($prod->get_products() as $product) {
                $date = get_post_meta($product, '_lottery_dates_to', true);
                $then = DateTime::createFromFormat('Y-m-d H:i', $date);
                $now = new DateTime();


                $check = [];
                if ($then > $now) {
                    $check['date'] = $date;
                    $check['id']   = $product;
                    $list[] = $check;
                }
            }

            ob_start();


            if (!empty($list)) {
                usort($list, "new_date_sort");
                $showDate = DateTime::createFromFormat('Y-m-d H:i', $list[0]['date']); ?>
                <h2 class="next-draw">NEXT LIVE DRAW <?php echo $showDate->format('jS F Y @ g:iA'); ?></h2>
            <?php
            } else { ?>
                <h2 class="next-draw">NEXT LIVE DRAW ANNOUNCED SOON</h2>
            <?php }

            return ob_get_clean();
        }
        add_shortcode('next-draw', 'next_drawx');
    }

    public function gfni_footer_style()
    {
        if (get_field('remove_link', 'option') || current_user_can('administrator')) {
            echo "<style>.gfni{display:none;}</style>";
        }
    }

    /**
     * Overwrite templates from other plugins etc
     * WooCommerce
     */
    public function gfni_woocommerce_lottery_participate_template($located, $template_name, $args, $template_path, $default_path)
    {
        // Add templates here to overwite them
        $paths = array(
            'single-product/participate.php'
        );
        if (in_array($template_name, $paths)) {
            $located =  plugin_dir_path(__FILE__) . 'template/woocommerce/' . $template_name;
        }
        return $located;
    }

    // define the woocommerce_email_footer_text callback
    public function filter_woocommerce_email_footer_text($footer)
    {
        if (get_field('remove_link', 'option') || current_user_can('administrator')) {
            return $footer;
        }

        if (strpos($footer, 'https://competition.demo.getfoundni.co.uk/') !== false) {
            return $footer;
        }


        return $footer . '  - <a href="https://competition.demo.getfoundni.co.uk/" target="_BLANK">Competition Website</a> By <a href="https://competition.demo.getfoundni.co.uk/" target="_BLANK">GFNI</a>';
    }

    public function winners_table()
    {
        ob_start();
        include_once('template/winners-table.php');
        return ob_get_clean();
    }
}
