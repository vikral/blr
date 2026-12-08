<?php

global $product;

$random_ticket_numbers 	= get_post_meta($product->get_id(), '_lottery_pick_numbers_random', true);
if (have_rows('grouped_instant_wins') && $random_ticket_numbers == "yes"):

    global $wpdb;

    $instantWinCards = wp_cache_get('group_instant_cards_' . $product->get_id());
    if($instantWinCards === false) {

        $lottery_history = $wpdb->get_results("SELECT
            order_id as orderid,
            ticket_number as ticket
            FROM " . $wpdb->prefix . "wc_lottery_pn_log
            WHERE lottery_id = " . $product->get_id());

        //Add dummy ticket to move array index to start at 1
        //array_search was showing index 0 and flagging as false
        array_unshift($lottery_history, ["ticket"=>"0"]);


        $instantWinCards = [];
        $col = array_column($lottery_history, 'ticket');
        $totalInstantTickets = 0;
        $totalWinsWon = 0;
        while (have_rows('grouped_instant_wins')):
            the_row();
            $row = [];
            $tickets = json_decode(get_sub_field('tickets'), true);

            $row['prize'] = get_sub_field('prize');
            $row['auto_payout'] = get_sub_field('auto_payout');
            $row['image'] = get_sub_field('image');
            $row['count'] = count($tickets);

            $row['name'] = 'empty'; // default name if no winner

            $row['tickets'] = [];
            $totalWon = 0;
            foreach($tickets as $ticket) {
                $array_search = array_search($ticket, $col);
                $search = $array_search > 0 ? true : false;

                $setTicket = [
                    'ticket' => $ticket,
                    'is_won' => $search,
                    'name'  => ''
                ];

                if($search) {
                    $nameCache = wp_cache_get('instant_winner_name_' . $ticket . $lottery_history[$array_search]->orderid);

                    if ($nameCache === false) {

                        $name = get_post_meta($lottery_history[$array_search]->orderid, '_billing_first_name', true) . ' ' . get_post_meta($lottery_history[$array_search]->orderid, '_billing_last_name', true);
                        wp_cache_set('instant_winner_name_' . $ticket . $lottery_history[$array_search]->orderid, $name,172800);

                    } else {
                        $name = $nameCache;
                    }

                    $setTicket['name'] = $name;

                    $totalWon++;
                    $totalWinsWon++;

                }
                $row['tickets'][] = $setTicket;
                $totalInstantTickets++;
            }
            $row['won_count'] = $totalWon;
            $instantWinCards['cards'][] = $row;

        endwhile;

        $instantWinCards['totalWins'] = $totalInstantTickets;
        $instantWinCards['totalWinsWon'] = $totalWinsWon;
        wp_cache_set('group_instant_cards_' . $product->get_id(), $instantWinCards, '', 120);
    }

    ?>
    <div class="instant-wins-title">
        <h2>Instant Ticket Wins!</h2>
        <p class="wins-remaining"><?= $instantWinCards['totalWins'] - $instantWinCards['totalWinsWon']  ?>/<?= $instantWinCards['totalWins'] ?> Instant Wins Remaining.</p>
        <p>No need to wait for the draw date! - <?= $instantWinCards['totalWins'] ?>  Instant Wins! Randomly draw any of the following tickets numbers and win the prize!</p>
    </div>

    <div class="instant-win-group">
        <?php foreach($instantWinCards['cards'] as $instantWin):?>
            <div
                x-data="{open:false}"
                @click="open = !open"
                class="instant-win-group-item">

                <?php if($instantWin['auto_payout']): ?>
                    <p class="autopayout">Auto Payout</p>
                <?php endif; ?>

                <div class="instant-win-group-image">
                    <img src="<?=$instantWin['image']['sizes']['thumbnail']?>" alt="">
                </div>

                <div class="instant-win-group-info">
                    <h3><?= $instantWin['prize'] ?></h3>
                    <p class="instant-win-group-remain  <?= $instantWin['count'] - $instantWin['won_count'] == 0 ? 'instant-win-group-remain-sold': ''?>"><?= $instantWin['count'] - $instantWin['won_count'] ?>/<?= $instantWin['count'] ?> Remain</p>
                </div>

                <div class="instant-win-group-indicator">
                    <p class="instant-win-group-show" x-text="open ? '↑' : '↓'">↓</p>
                </div>

                <div
                x-show="open"
                x-collapse
                x-cloak
                class="instant-win-group-tickets-wrap">

                    <div class="instant-win-group-tickets">
                        <?php foreach($instantWin['tickets'] as $ticket): ?>
                            <div class="iww">
                                <div class="iwt <?= $ticket['is_won'] ? 'ticket-won' :'' ?>"><?= $ticket['ticket'] ?></div>
                                <div class="iwti <?= $ticket['is_won'] ? 'ticket-won' :'' ?>"><?= $ticket['is_won'] ? $ticket['name'] :'WIN' ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif;
