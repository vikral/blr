<?php

/**
 * Lottery add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/lottery.php.
 *
 */
if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly


global $product;
if (!$product->is_purchasable()) {
    return;
}

if (!$product->is_in_stock()) {
    return;
}

if ($product->get_max_purchase_quantity() <= 0) { ?>
    <p class="lottery-max-ticket-txt">
       <?php printf(esc_html__('The maximum allowed quantity for %1$s is %2$d.', 'wc_lottery'), $product->get_title(), $product->get_max_tickets_per_user()); ?>
    </p>
<?php
    return;
}
$use_answers            = wc_lottery_use_answers($product->get_id());
$use_ticket_numbers     = get_post_meta($product->get_id(), '_lottery_use_pick_numbers', true);
$random_ticket_numbers     = get_post_meta($product->get_id(), '_lottery_pick_numbers_random', true);
$price = $product->get_price();
$max = $product->get_max_tickets();

do_action('woocommerce_before_add_to_cart_form'); ?>

<form class="cart pick-number <?php echo ("yes" !== $random_ticket_numbers && 'yes' === $use_ticket_numbers)  ? 'hidden-qty' : '' ?> " action="<?php echo esc_url(get_permalink()); ?>" method="post" enctype='multipart/form-data'>
    <?php


    if ("no" !== $random_ticket_numbers): ?>
    <div class="flex flex-wrap pt-4">

    <?php if (!get_field('enable_spot_the_ball')): ?>
        <div class="flex flex-wrap fit w-65">
            <div class="w-100 one-ticket" data-price="<?php echo $price;?>">
                <h3> Select Tickets</h3>
            </div>
            <?php

            function gcd($a, $b)
            {
                $a = abs($a);
                $b = abs($b);
                if ($a < $b) {
                    list($b, $a) = array($a,$b);
                }
                if ($b == 0) {
                    return $a;
                }
                $r = $a % $b;
                while ($r > 0) {
                    $a = $b;
                    $b = $r;
                    $r = $a % $b;
                }
                return $b;
            }

        function simplify($num, $den)
        {
            $g = gcd($num, $den);
            return array($num/$g,$den/$g);
        }


        // Check rows exists.
        if (have_rows('ticket_cards') && get_field('custom_ticket_cards')):
            while (have_rows('ticket_cards')) : the_row();
                $ticket = get_sub_field('ticket_amount');
                $discount = get_sub_field('discount_percentage');
                $discount_calc = $discount / 100;
                $odds = simplify($ticket, $max);
                $instantCount = get_field('instant_tickets_prizes') ? count(get_field('instant_tickets_prizes')) : 0;
                $wins = $instantCount + $product->get_lottery_num_winners();


                if ($discount > 0) {
                    $ticket_price = ($ticket * $price) - ($discount_calc * ($ticket * $price));
                } else {
                    $ticket_price = $ticket * $price;
                }
                ?>
                        <div class="tick">
                            <div class="ticket-box" data-currency-symbol="<?php echo get_woocommerce_currency_symbol() ?>">
                                <span class="ticket-wrap" data-price="<?php echo $ticket_price ?>" data-ticket="<?php echo $ticket ?>">
                                    <h4 class="delta"><?php echo $ticket ?></h4>
                                    <p>Ticket<?php
                                if ($ticket > 1) {
                                    echo 's';
                                } ?> </p>

                                    <?php if (!get_field('disable_odds_calculator')): ?>
                                        <p class="odds">Odds <?php echo (float) number_format(($max/$ticket)/$wins, 2, '.', '') ?>/1</p>
                                    <?php endif; ?>

                                    <h5 class="echo"><?php echo get_woocommerce_currency_symbol() . number_format($ticket_price, 2) ?></h5>
                                </span>
                            </div>
                            <?php if ($discount > 0) : ?>
                                <div class="saving">
                                    <p>Save <?php echo get_woocommerce_currency_symbol() . number_format($discount_calc * ($ticket * $price), 2) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php
            endwhile;
    elseif (have_rows('default_ticket_cards', 'option')):
        while (have_rows('default_ticket_cards', 'option')) : the_row();
            $ticket = get_sub_field('ticket_amount');
            $discount = get_sub_field('discount_percentage');
            $discount_calc = $discount / 100;
            $odds = simplify($ticket, $max);

            $instantCount = get_field('instant_tickets_prizes') ? count(get_field('instant_tickets_prizes')) : 0;
            $wins = $instantCount + $product->get_lottery_num_winners();

            if ($discount > 0) {
                $ticket_price = ($ticket * $price) - ($discount_calc * ($ticket * $price));
            } else {
                $ticket_price = $ticket * $price;
            }
            ?>
                            <div class="tick">
                                <div class="ticket-box" data-currency-symbol="<?php echo get_woocommerce_currency_symbol() ?>">
                                    <span class="ticket-wrap" data-price="<?php echo $ticket_price ?>" data-ticket="<?php echo $ticket ?>">
                                        <h4 class="delta"><?php echo $ticket ?></h4>
                                        <p>Ticket<?php
                                            if ($ticket > 1) {
                                                echo 's';
                                            } ?> </p>
                                        <?php if (!get_field('disable_odds_calculator')): ?>
                                            <p class="odds">Odds <?php echo (float) number_format(($max/$ticket)/$wins, 2, '.', '') ?>/1</p>
                                        <?php endif; ?>

                                        <h5 class="echo"><?php echo get_woocommerce_currency_symbol() . number_format($ticket_price, 2) ?></h5>
                                    </span>
                                </div>
                                <?php if ($discount > 0) : ?>
                                    <div class="saving">
                                        <p>Save <?php echo get_woocommerce_currency_symbol() . number_format($discount_calc * ($ticket * $price), 2) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php
        endwhile;

?>
    <?php endif; ?>
            <div class="charity w-100">
            </div>

            <div class="w-100">
                <p class="ticket-total">TOTAL PRICE: <?php echo $product->get_price_html() ?></p>
            </div>

        </div>

        <div class="<?php echo !get_field('enable_spot_the_ball') ? 'w-35' : 'w-100'?> form-padding">
            <?php
    endif;
else:?>
        <div style="margin-left: auto;" class="<?php echo !get_field('enable_spot_the_ball') ? 'w-35' : 'w-100'?> form-padding">
        <?php
endif;

/**
 * @since 2.1.0.
 */
do_action('woocommerce_before_add_to_cart_button');

do_action('woocommerce_before_add_to_cart_quantity');


if(get_field("disable_slider") || $random_ticket_numbers != 'yes' || get_field('enable_spot_the_ball')) {
    woocommerce_quantity_input(array(
        'min_value'   => apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product),
        'max_value'   => apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product),
        'input_value' => isset($_POST['quantity']) ? wc_stock_amount($_POST['quantity']) : $product->get_min_purchase_quantity(),
    ), $product);
} else {
    $max = $product->get_max_purchase_quantity();
    $min = $product->get_min_purchase_quantity();
    $override_max = get_field("override_max");


    if(empty($override_max)) {
        if($max > 1000) {
            $max = 1000;
        }
    } else {
        if($max > $override_max) {
            $max = $override_max;
        }
    }


    $rangeval = get_field("default_start_value");

    if(! $rangeval) {
        $rangeval = 20;
    }


    echo '<div class="gfni-slider">
        <input
            class="rangeslide"
            type="range"
            name="quantity"
            value="' . $rangeval . '"
            min="' . $min . '"
            max="' . $max . '"
            >
            <div class="range__minmax">
                <p>' . $min . '</p>
                <p>' . $max . '</p>
            </div>
        </div>';
    echo '<div class="range__buttons">
                <div class="range__buttons-minus" data-rangevalue="1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
              </div>
                <div class="range__buttons-plus" data-rangevalue="1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="range__buttons-plus ten" data-rangevalue="10">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                <span>10</span></div>
            </div>';
}

/**
 * @since 3.0.0.
 */
do_action('woocommerce_after_add_to_cart_quantity');

if ('yes' === $use_ticket_numbers && "yes" !== $random_ticket_numbers) : ?>
                <input type="hidden" value="" name='lottery_tickets_number'>
                <input type="hidden" name='quantity' value="">
                <?php if ($product->get_max_purchase_quantity()) { ?>
                    <input type="hidden" name='max_quantity' value="<?php echo intval($product->get_max_purchase_quantity()) ?>">
            <?php }
                endif;
if (true === $use_answers) :
    echo '<input type="hidden" value="" name="lottery_answer">';
endif;
?>

            <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" class="single_add_to_cart_button button alt <?php echo 'yes' === $use_ticket_numbers && "yes" !== $random_ticket_numbers ? ' lottery-must-pick ' : '';
echo true === $use_answers ? ' lottery-must-answer ' : ''; ?>"><?php echo wp_kses_post($product->single_add_to_cart_text()); ?></button>

            <?php
            /**
             * @since 2.1.0.
             */
            do_action('woocommerce_after_add_to_cart_button');
if ("no" !== $random_ticket_numbers):
    ?>
            </div>
            <?php endif; ?>
    </div>

</form>

<?php do_action('woocommerce_after_add_to_cart_form'); ?>
