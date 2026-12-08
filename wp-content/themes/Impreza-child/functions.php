<?php

add_action('after_setup_theme', 'my_theme_setup');
function my_theme_setup()
{
    load_theme_textdomain('diyraffle', get_template_directory() . '/languages');
}


add_filter('woocommerce_min_password_strength', 'reduce_min_strength_password_requirement');
function reduce_min_strength_password_requirement($strength)
{
    return 0;
}

/**
 * Add Suffex to woocommerce price
 */
add_filter('woocommerce_get_price_suffix', 'bbloomer_add_price_suffix', 99, 4);
function bbloomer_add_price_suffix($html, $product, $price, $qty)
{
    $html .= __(' Per Ticket', 'diyraffle');
    return $html;
}

function hide_woocommerce_payments_promotion_row() {?>
        <style>
        tr[data-gateway_id="pre_install_woocommerce_payments_promotion"] {
            display: none;
        }
        </style>
<?php 
}
add_action('admin_head', 'hide_woocommerce_payments_promotion_row');



add_filter('all_plugins', 'plugindiyraffle');
function plugindiyraffle($plugins)
{
    if (is_plugin_active('woocommerce-lottery/wc-lottery.php')) {
        unset($plugins['woocommerce-lottery/wc-lottery.php']);
    }
    if (is_plugin_active('woocommerce-lottery-pick-number/wc-lottery-pn.php')) {
        unset($plugins['woocommerce-lottery-pick-number/wc-lottery-pn.php']);
    }
	
    if (is_plugin_active('autocomplete-woocommerce-orders/autocomplete-woocommerce-orders.php')) {
        unset($plugins['autocomplete-woocommerce-orders/autocomplete-woocommerce-orders.php']);
    }
    return $plugins;
}

function redirect_to_home()
{
    if ($_SERVER['REQUEST_URI'] === '/all-competitions/') {
        wp_redirect('/');
        exit();
    }
}
add_action('template_redirect', 'redirect_to_home');



// Shortcode: [bloginfo key=""]
function blog_info_shortcode($atts)
{
    $a = shortcode_atts(array(
        'key' => 'name',
    ), $atts);

    ob_start(); ?>

	<?php echo get_bloginfo($a['key']) ?>

<?php
    return ob_get_clean();
}
add_shortcode('bloginfo', 'blog_info_shortcode');
 

add_filter('woocommerce_continue_shopping_redirect', 'bbloomer_change_continue_shopping');
function bbloomer_change_continue_shopping()
{
    return '/';
}











/** 
 * WOOCOM PERFORMANCE
**/ 
// Remove order total from my account orders
add_filter('woocommerce_my_account_my_orders_columns', 'remove_my_account_order_total', 10);

function remove_my_account_order_total($order){
  unset($order['order-total']);
  return $order;
}

// Remove order count from admin menu
add_filter( 'woocommerce_include_processing_order_count_in_menu', '__return_false' );

// Disable status dashboard widget
function disable_woocommerce_status_remove_dashboard_widgets() {
	remove_meta_box( 'woocommerce_dashboard_status', 'dashboard', 'normal');
}
add_action('wp_dashboard_setup', 'disable_woocommerce_status_remove_dashboard_widgets', 40);
 
// Disable reviews dashboard widget
function disable_woocommerce_reviews_remove_dashboard_widgets() {
	remove_meta_box( 'woocommerce_dashboard_recent_reviews', 'dashboard', 'normal');
}
add_action('wp_dashboard_setup', 'disable_woocommerce_reviews_remove_dashboard_widgets', 40);

// Hide tags, featured and type admin columns from the product list
function unset_some_columns_in_product_list( $column_headers ) { 
        unset($column_headers['product_tag']);
        unset($column_headers['featured']);
        unset($column_headers['product_type']);
        return $column_headers;
}
add_filter( 'manage_edit-product_columns', 'unset_some_columns_in_product_list' );

// Disable background image regeneration
add_filter( 'woocommerce_background_image_regeneration', '__return_false' );

// Disable password strength
function deregister_or_dequeue_scripts() {
    wp_dequeue_script('wc-password-strength-meter');
}

add_action('wp_print_scripts', 'deregister_or_dequeue_scripts', 20);

// Increase the default batch limit of 50 in the CSV product exporter to a more usable 5000
add_filter( 'woocommerce_product_export_batch_limit', function () {
    return 5000;
}, 999 );

// Remove marketplace suggestions
add_filter( 'woocommerce_allow_marketplace_suggestions', '__return_false' );

// Remove connect your store to WooCommerce.com admin notice
add_filter( 'woocommerce_helper_suppress_admin_notices', '__return_true' );

// Deregister block style from WooCommerce
add_filter( 'woocommerce_show_admin_notice', 'wc_disable_wc_admin_install_notice', 10, 2 );
function wc_disable_wc_admin_install_notice( $notice_enabled, $notice ) {
	if ( 'wc_admin' === $notice ) {
		return false;
	}
	return $notice_enabled;
}

// Disable the WooCommerce Admin
//add_filter( 'woocommerce_admin_disabled', '__return_true' );

// Disable the WooCommere Marketing Hub
add_filter( 'woocommerce_admin_features', 'disable_features' );

function disable_features( $features ) {
	$marketing = array_search('marketing', $features);
	unset( $features[$marketing] );
	return $features;
}

// Supress WooCommerce Helper Admin Notices
add_filter( 'woocommerce_helper_suppress_admin_notices', '__return_true' );

// Remove Processing Order Count in wp-admin
add_filter( 'woocommerce_menu_order_count', 'false' );

// Disable native lazy loading
add_filter( 'wp_lazy_loading_enabled', '__return_false' );

// Disable WooCommerce no-cache headers
add_filter( 'woocommerce_enable_nocache_headers', '__return_false' );

// Disable setup widget
function disable_woocommerce_setup_remove_dashboard_widgets() {
	remove_meta_box( 'wc_admin_dashboard_setup', 'dashboard', 'normal');
}
add_action('wp_dashboard_setup', 'disable_woocommerce_setup_remove_dashboard_widgets', 40);

// Hide marketplace and my subscriptions submenus
function wc_hide_woocommerce_menus() {
	remove_submenu_page('woocommerce', 'wc-addons');
	remove_submenu_page('woocommerce', 'wc-addons&section=helper');
}

add_action('admin_menu', 'wc_hide_woocommerce_menus', 71);

wp_clear_scheduled_hook( 'woocommerce_tracker_send_event' );

add_filter('woocommerce_admin_payment_gateway_suggestion_specs',  '__return_empty_array');

function get_competition_to_date() {
    global $post;
    $competition_to_date = get_post_meta($post->ID, '_lottery_dates_to', true);

    if ($competition_to_date) {
        $formatted_date = date('j F Y : g:i A', strtotime($competition_to_date));

        $competition_timestamp = strtotime($competition_to_date);
        if ($competition_timestamp < time()) {
            return 'Competition Ended';
        } else {
            return $formatted_date;
        }
    } else {
        return 'Not Set';
    }
}
add_shortcode('competition_to_date', 'get_competition_to_date');

function get_max_tickets() {
    global $post;
    $max_tickets = get_post_meta($post->ID, '_max_tickets', true);

    if ($max_tickets) {
        return ' ' . number_format($max_tickets);
    } else {
        return 'Not Set';
    }
}
add_shortcode('max_tickets', 'get_max_tickets');



function check_and_display_modal_on_event_end() {
    global $post;

    $competition_to_date = get_post_meta($post->ID, '_lottery_dates_to', true);

    if ($competition_to_date) {
        $competition_to_date_timestamp = strtotime($competition_to_date);

        $current_time = current_time('timestamp');

        if ($current_time > $competition_to_date_timestamp) {
            echo "
                <script type='text/javascript'>
                    jQuery(document).ready(function() {
                        jQuery('#event-ended-modal').fadeIn();
                    });
                </script>
            ";
        }
    }
}

add_action('wp_footer', 'check_and_display_modal_on_event_end');
function display_event_ended_modal() {
    ?>
    <div id="event-ended-modal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); color: black; text-align: center; padding-top: 150px; z-index: 9999; font-family: 'Ubuntu', sans-serif;">
        <div style="background-color: white; padding: 20px; border-radius: 8px; display: inline-block; max-width: 500px; width: 80%; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
            <h2 style="color: black;">Competition Ended</h2>
            <p style="color: black;">The competition has ended. Thank you for participating!</p>
            <button id="close-modal" style="background-color: #F44336; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-family: 'Ubuntu', sans-serif;">Close</button>
        </div>
    </div>

    <script type="text/javascript">
        jQuery('#close-modal').click(function() {
            jQuery('#event-ended-modal').fadeOut();
        });
    </script>
    <?php
}

add_action('wp_footer', 'display_event_ended_modal');

function competition_countdown_timer() {
    global $post;
    
    $competition_to_date = get_post_meta($post->ID, '_lottery_dates_to', true);

    if ($competition_to_date) {
        $competition_to_date_timestamp = strtotime($competition_to_date);
        $competition_to_date_js = date('Y-m-d H:i:s', $competition_to_date_timestamp);

        return '
        <div class="competition-timer" data-end-time="' . $competition_to_date_js . '">
            <div class="timer">
                <span class="timer-days">00</span> Days
                <span class="timer-hours">00</span> Hours
                <span class="timer-minutes">00</span> Minutes
                <span class="timer-seconds">00</span> Seconds
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var countdownElement = document.querySelector(".competition-timer");
                var endTime = new Date(countdownElement.getAttribute("data-end-time")).getTime();
                
                function updateCountdown() {
                    var now = new Date().getTime();
                    var distance = endTime - now;

                    if (distance <= 0) {
                        clearInterval(interval);
                        countdownElement.querySelector(".timer-days").textContent = "00";
                        countdownElement.querySelector(".timer-hours").textContent = "00";
                        countdownElement.querySelector(".timer-minutes").textContent = "00";
                        countdownElement.querySelector(".timer-seconds").textContent = "00";
                    } else {
                        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        countdownElement.querySelector(".timer-days").textContent = days < 10 ? "0" + days : days;
                        countdownElement.querySelector(".timer-hours").textContent = hours < 10 ? "0" + hours : hours;
                        countdownElement.querySelector(".timer-minutes").textContent = minutes < 10 ? "0" + minutes : minutes;
                        countdownElement.querySelector(".timer-seconds").textContent = seconds < 10 ? "0" + seconds : seconds;
                    }
                }
                
                // Update the countdown every second
                var interval = setInterval(updateCountdown, 1000);
                updateCountdown(); // Initial call to display the countdown immediately
            });
        </script>
        ';
    }

    return '';
}
add_shortcode('competition_countdown', 'competition_countdown_timer');


function get_lottery_num_winners() {
    global $post;
    
    // Get the value of "_lottery_num_winners" meta field
    $num_winners = get_post_meta($post->ID, '_lottery_num_winners', true);
    
    // Agar Set hai to , return the number of winners, otherwise show a default message
    if (!empty($num_winners)) {
        return '<p class="lottery-winners"> ' . esc_html($num_winners) . ' Winner</p>';
    } else {
        return '<p class="lottery-winners">Number of Winners: <strong>Not Set</strong></p>';
    }
}
add_shortcode('lottery_num_winners', 'get_lottery_num_winners');


function get_lottery_progress_bar() {
    global $post;
    
    $tickets_sold = get_post_meta($post->ID, '_tickets_sold', true);
    $max_tickets = get_post_meta($post->ID, '_max_tickets', true);

    $tickets_sold = !empty($tickets_sold) ? intval($tickets_sold) : 0;
    $max_tickets = !empty($max_tickets) ? intval($max_tickets) : 1; 

    $sold_percentage = ($tickets_sold / $max_tickets) * 100;
    
    ob_start();
    ?>
    <div class="wc-comps-tickets-progress-wrapper">
        <div class="wc-comps-tickets-progress">
            <div class="ticket-progress-percentage-sold" style="left: -3%; visibility: visible;">
                <?php echo intval($sold_percentage); ?>%<span> sold</span>
            </div>
            <div class="wc-comps-tickets-progress-bar" role="progressbar" style="width: <?php echo intval($sold_percentage); ?>%;" aria-valuenow="<?php echo intval($sold_percentage); ?>" aria-valuemin="0" aria-valuemax="<?php echo esc_attr($max_tickets); ?>">
            </div>
        </div>
        <div class="wc-comps-tickets-progress-labels">
            <span class="ticket-counter-label wc-comps-tickets-sold">
                Tickets sold: <span><?php echo esc_html($tickets_sold); ?></span>/<?php echo esc_html($max_tickets); ?>
            </span>
            <span class="ticket-counter-label wc-comps-tickets-remaining">
                Tickets remaining: <?php echo esc_html($max_tickets - $tickets_sold); ?>
            </span>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('lottery_progress', 'get_lottery_progress_bar');





function my_child_theme_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style'));
}
add_action('wp_enqueue_scripts', 'my_child_theme_enqueue_styles');




