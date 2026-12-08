<?php

/**
 * Participate in lottery template
 *
 */

if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly
global $woocommerce, $product, $post;

$current_user               = wp_get_current_user();
$min_tickets                = $product->get_min_tickets();
$max_tickets                = $product->get_max_tickets();
$user_max_tickets           = $product->get_max_tickets_per_user();
$lottery_num_winners        = $product->get_lottery_num_winners();
$lottery_participants_count = !empty($product->get_lottery_participants_count()) ? $product->get_lottery_participants_count() : '0';
$lottery_dates_to           = $product->get_lottery_dates_to();
$lottery_dates_from         = $product->get_lottery_dates_from();


if (($product->is_closed() === false) and ($product->is_started() === true)) : ?>

    <div class='lottery-ajax-change'>

        <table class="comp-detail">
            <?php if (get_field('enable_accumulator')): ?>

                <tr>
                    <td><strong><?php _e('Base Prize', 'diyraffle'); ?></strong></td>
                    <td><?php echo get_woocommerce_currency_symbol() . number_format(get_field('accumulator_base_prize_amount'), 2) ?> + <?php echo get_woocommerce_currency_symbol() . number_format(get_field('accumulator_prize_increase_amount_per_ticket_sold'), 2) . ' for each ticket over ' . get_field('accumulator_min_tickets') ?> sold.</td>
                </tr>
                <tr>
                    <td><strong><?php _e('Current Total', 'diyraffle'); ?></strong></td>
                    <?php if ($lottery_participants_count > get_field('accumulator_min_tickets')): ?>
                        <td><?php echo get_woocommerce_currency_symbol() . number_format(get_field('accumulator_base_prize_amount') + (($lottery_participants_count - (int)get_field('accumulator_min_tickets'))  * get_field('accumulator_prize_increase_amount_per_ticket_sold')), 2) ?></td>
                    <?php else: ?>
                        <td><?php echo get_woocommerce_currency_symbol() . number_format(get_field('accumulator_base_prize_amount'), 2) ?></td>
                    <?php endif; ?>
                </tr>

            <?php else: ?>
                <?php if (!empty(get_field('prize'))) { ?>
                    <tr>
                        <td><strong><?php _e('Prize', 'diyraffle'); ?></strong></td>
                        <td><?php echo $product->get_title() ?></td>
                    </tr>
                <?php } ?>
            <?php endif;?>

            <?php if (!empty(get_field('delivery'))) { ?>
                <tr>
                    <td><strong><?php _e('Delivery', 'diyraffle'); ?></strong></td>
                    <td><?php echo get_field('delivery') ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td><strong><?php _e('Competition Ends', 'diyraffle'); ?></strong></td>
                <td><?php echo  date_i18n(get_option('date_format'), strtotime($lottery_dates_to));  ?> <?php echo  date_i18n(get_option('time_format'), strtotime($lottery_dates_to));  ?></td>
            </tr>


            <?php if (!get_field('hide_ticket_minmax')): ?>

                <?php if ($min_tickets && ($min_tickets > 0)) : ?>
                    <tr>
                        <td><strong><?php _e('Minimum Tickets Sold', 'diyraffle'); ?></strong></td>
                        <td> <?php echo $min_tickets ?></td>
                    </tr>
                <?php endif; ?>
                <?php if ($max_tickets  && ($max_tickets > 0)) : ?>
                    <tr>
                        <td><strong><?php _e('Ticket Limit', 'diyraffle'); ?></strong></td>
                        <td> <?php echo $max_tickets ?></td>
                    </tr>
                    <?php if($user_max_tickets > 0): ?>
                        <tr>
                            <td><strong><?php _e('User Ticket Limit', 'diyraffle'); ?></strong></td>
                            <td> <?php echo $user_max_tickets ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endif; ?>

            <?php endif; ?>


            <?php if ($lottery_num_winners > 0) : ?>
                <tr>
                    <td><strong><?php _e('This competition will have', 'diyraffle'); ?></strong></td>
                    <td><?php printf(_n("%d winner", "%d winners", $lottery_num_winners, 'wc_lottery'), $lottery_num_winners); ?></td>
                </tr>
            <?php endif; ?>
        </table>

        <?php if ($max_tickets  && ($max_tickets > 0)  && (get_option('simple_lottery_progressbar', 'yes') == 'yes')) : ?>
            <?php if (!get_field('enable_alternate_progress_bar', 'option')): ?>

                <div class="wcl-progress-meter <?php if ($product->is_max_tickets_met()) {
                    echo 'full';
                } ?>">

                    <?php if (!get_field('hide_ticket_minmax')): ?>
                        <span class="current"><strong><?php echo $lottery_participants_count ?>/<?php echo $max_tickets ?> <?php _e('Sold', 'diyraffle'); ?></strong></span>
                    <?php endif; ?>

                    <progress max="<?php echo $max_tickets ?>" value="<?php echo $lottery_participants_count ?>" low="<?php echo $min_tickets ?>"></progress>
                </div>

            <?php else: ?>

                <div class="wc-comps-tickets-progress-wrapper">
                    <div class="wc-comps-tickets-progress">
                        <div class="ticket-progress-percentage-sold" style="left: <?php echo($lottery_participants_count*100/$max_tickets) - 3 ?>%; visibility: visible;"><?php echo number_format($lottery_participants_count*100/$max_tickets) ?>%<span>sold</span></div>
                        <div class="wc-comps-tickets-progress-bar"
                            role="progressbar"
                            style="width: <?php echo $lottery_participants_count*100/$max_tickets ?>%"
                            aria-valuenow="<?php echo $lottery_participants_count*100/$max_tickets ?>"
                            aria-valuemin="<?php echo $min_tickets ?>"
                            aria-valuemax="<?php echo $max_tickets ?>">
                        </div>
                    </div>
                    <div class="wc-comps-tickets-progress-labels">

                    <?php if (!get_field('hide_ticket_minmax')): ?>
                        <span class="ticket-counter-label wc-comps-tickets-sold">
                            Tickets sold:
                            <span><?php echo $lottery_participants_count ?></span>/<?php echo $max_tickets ?>
                        </span>
                        <span class="ticket-counter-label wc-comps-tickets-remaining">
                            Tickets remaining: <?php echo $max_tickets - $lottery_participants_count ?>
                        </span>
                    <?php endif; ?>
                    </div>
                </div>

            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty(get_field('prize_details'))) { ?>
            <div class="prize-detail" style="margin-bottom:2rem;">
                <?php echo get_field('prize_details') ?>
            </div>
        <?php } ?>

        <div class="lottery-time" id="countdown"><?php echo apply_filters('time_text', __('Time Remaining:', 'wc_lottery'), $product->get_type()); ?>
            <div class="main-lottery lottery-time-countdown" data-time="<?php echo $product->get_seconds_remaining() ?>" data-lotteryid="<?php echo $product->get_id() ?>" data-format="<?php echo get_option('simple_lottery_countdown_format') ?>"></div>
        </div>

    </div>

<?php elseif (($product->is_closed() === false) and ($product->is_started() === false)) : ?>

    <div class="lottery-time future" id="countdown"><?php echo  __('Lottery starts in:', 'wc_lottery') ?>
        <div class="lottery-time-countdown future" data-time="<?php echo $product->get_seconds_to_lottery() ?>" data-format="<?php echo get_option('simple_lottery_countdown_format') ?>"></div>
    </div>

    <p class="lottery-starts"><?php echo  __('Lottery starts:', 'wc_lottery') ?> <?php echo  date_i18n(get_option('date_format'), strtotime($lottery_dates_from));  ?> <?php echo  date_i18n(get_option('time_format'), strtotime($lottery_dates_from));  ?></p>
    <p class="lottery-end"><?php echo  __('Lottery ends:', 'wc_lottery'); ?> <?php echo  date_i18n(get_option('date_format'), strtotime($lottery_dates_to));  ?> <?php echo  date_i18n(get_option('time_format'), strtotime($lottery_dates_to));  ?> </p>

<?php endif; ?>
