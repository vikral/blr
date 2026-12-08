

<?php
global $product;

$random_ticket_numbers 	= get_post_meta($product->get_id(), '_lottery_pick_numbers_random', true);

if (have_rows('instant_tickets_prizes') && $random_ticket_numbers == "yes"):
    global $wpdb;

    $lottery_history = $product ? wp_cache_get('instant_' . $product->get_id()) : false;
    if ($lottery_history === false) {
        $lottery_history = $wpdb->get_results("SELECT
            order_id as orderid,
            ticket_number as ticket
            FROM " . $wpdb->prefix . "wc_lottery_pn_log
            WHERE lottery_id = " . $product->get_id());

        //Add dummy ticket to move array index to start at 1
        //array_search was showing index 0 and flagging as false
        array_unshift($lottery_history, ["orderid" => "0","ticket"=>"0"]);

        wp_cache_set('instant_' . $product->get_id(), $lottery_history, '', 90);
    }

    $instantWinCards = wp_cache_get('instant_cards_' . $product->get_id());
    if($instantWinCards === false) {
        $instantWinCards = [];
        $col = array_column($lottery_history, 'ticket');
        while (have_rows('instant_tickets_prizes')):
            the_row();
            $row = [];
            $row['is_won'] = array_search(get_sub_field('winning_ticket'), $col);
            $row['winning_ticket'] = get_sub_field('winning_ticket');

            if($row['is_won'] !== false) {
                $row['fname'] = get_post_meta($lottery_history[$row['is_won']]->orderid, '_billing_first_name', true);
                $row['lname'] = get_post_meta($lottery_history[$row['is_won']]->orderid, '_billing_last_name', true);
            }

            $row['instant_prize'] = get_sub_field('instant_prize');
            $row['credit_wallet_automatically'] = get_sub_field('credit_wallet_automatically');
            $instantWinCards[] = $row;
        endwhile;
        wp_cache_set('instant_cards_' . $product->get_id(), $instantWinCards, '', 120);
    }




    echo '<div class="instant-wins-title">
            <h2>Instant Ticket Wins!</h2>
            <p>No need to wait for the draw date! - '.count(get_field('instant_tickets_prizes')).' Instant Wins! Randomly draw any of the following tickets numbers and win the prize!</p>
          </div>';

    if(get_field('instant_wins_table_layout', 'options')): ?>
        <div class="instant-wins-table">
            <table>
                <thead>
                    <tr>
                        <th>Winning Ticket</th>
                        <th>Prize</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($instantWinCards as $card):
                        ?>
                            <tr class="instant-win <?php echo $card['is_won'] ? 'instant-won' : ''; ?> ">

                                <?php if ($card['is_won']):  ?>

                                    <td>Winner! - #<?php echo $card['winning_ticket'] ?> - <span class="instant-winner"><?php echo $card['fname']; ?> <?php echo $card['lname']; ?></span></td>
                                    <td>
                                        <span class="instant-strike"><?php echo $card['instant_prize']?></span>
                                    </td>

                                <?php else: ?>

                                    <td>
                                        <?php
                                            if(function_exists('woo_wallet')) {
                                                if($card['credit_wallet_automatically']) {
                                                    echo '<span class="instant-payout">Instant <br/>PAYOUT!</span>';
                                                }
                                            }
                                    ?>
                                        <span>#<?php echo $card['winning_ticket'] ?></span>
                                    </td>
                                    <td> <?php echo $card['instant_prize'] ?> </td>

                                <?php endif; ?>
                            </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>

        <div class="instant-wins">

            <?php  foreach($instantWinCards as $card): ?>

            <div class="instant-win <?php echo $card['is_won'] ? 'instant-won' : ''; ?> ">
                <?php if ($card['is_won']): ?>
                    <span class="instant-stamp"><span>Winner!</span></span>
                    <p>
                        <span class="instant-winner" style="text-transform:capitalize;">
                            <?php echo $card['fname']; ?> <?php echo $card['lname']; ?>
                        </span>
                        <br>
                        <span class="winning-ticket">#<?php echo $card['winning_ticket'] ?></span> - <span class="winning-prize"><?php echo $card['instant_prize'] ?></span></p>
                <?php else:
                    if(function_exists('woo_wallet')) {
                        if($card['credit_wallet_automatically']) {
                            echo '<span class="instant-pay-stamp"><span>INSTANT PAYOUT!</span></span>';
                        }
                    }?>
                    <p><span class="winning-ticket">#<?php echo $card['winning_ticket'] ?></span><br><span class="winning-prize"><?php echo $card['instant_prize'] ?></span></p>
                <?php endif; ?>
            </div>

            <?php endforeach; ?>
        </div>

    <?php endif; ?>


<?php endif; ?>


<?php if (!empty(get_field('prize_details'))): ?>
    <div class="new-prize-detail" style="margin-bottom:2rem;">
        <h2>About This Competition</h2>
        <?php echo get_field('prize_details') ?>
    </div>
<?php endif; ?>
