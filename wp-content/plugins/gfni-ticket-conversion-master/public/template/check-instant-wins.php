<?php

$order = wc_get_order($order_id);
$order_data = $order->get_data();
$order_status = $order_data['status'];

if ($order_status === 'pending' || $order_status === 'on-hold' || $order_status === 'failed') {
    //if its not a completed order.
    return;
}

$parsedTickets = [];
$parsedTickets[] = ['title' => 'placeholder', 'image' => 'placeholder', 'ticket' => 'placeholder', 'autopay' => 'placeholder'];

foreach ($order->get_items() as $item) {

    $product_id = $item->get_product_id();
    $product =  wc_get_product($product_id);
    if (!$product || !have_rows('grouped_instant_wins', $product_id)) {
        continue;
    }

    $wrongAnswer = false;

    foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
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
        continue;
    }

    $image = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'single-post-thumbnail');
    $instantWins = get_field('grouped_instant_wins', $product_id);

    foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {

        $productTickets = [];

        if ($meta->key === 'Ticket number') {
            $productTickets['title'] = $product->get_title();
            $productTickets['image'] = isset($image[0]) ? $image[0] : '/wp-content/uploads/woocommerce-placeholder-600x600.png';
            $productTickets['ticket'] = 'Ticket: '.$meta->value;

            foreach($instantWins as $instantWin):

                $tickets = json_decode($instantWin['tickets'], true);

                $productTickets['autopay'] = false;
                $productTickets['prize'] = "No Win";
                $productTickets['winner'] = false;

                foreach($tickets as $ticket) {

                    if ($ticket == $meta->value) {
                        // Winner
                        $productTickets['prize'] = $instantWin['prize'];
                        $productTickets['winner'] = true;

                        if (function_exists('woo_wallet')) {
                            if (get_sub_field('auto_payout')) {
                                $productTickets['autopay'] = true;
                                $productTickets['autopay_amount'] = get_woocommerce_currency_symbol() . $instantWin['payout_amount'];
                            }
                        }
                        break 2;
                    }
                }
            endforeach;
        }

        if(!empty($productTickets)) {
            $parsedTickets[] = $productTickets;
        }

    }

}

if(count($parsedTickets) == 1) {
    return;
}
ob_start();
?>
    <div class="instants_display">
        <div x-data="instants_show()" x-init="rollThough()" class="flex justify-center">

            <!-- Modal -->
            <div
                x-show="open"
                style="display: none"
                x-on:keydown.escape.prevent.stop="open = false"
                role="dialog"
                aria-modal="true"
                x-id="['modal-title']"
                :aria-labelledby="$id('modal-title')"
                class="fixed inset-0 overflow-y-auto z-999"
            >
                <!-- Overlay -->
                <div x-show="open" x-transition.opacity class="fixed inset-0 bg-opacity-50"></div>

                <!-- Panel -->
                <div
                    x-show="open" x-transition
                    x-on:click="open = false"
                    class="relative flex min-h-screen items-center justify-center p-4 instant-blur"
                >
                    <div
                        x-on:click.stop
                        class="instant-modal w-full max-w-xl overflow-y-auto rounded-xl p-4 shadow-lg secondary"
                    >
                        <p class="instants_display-exit" x-on:click="open = false">
                            X
                        </p>

                        <img class="instants_display-image" :src="img"/>

                        <div class="instants_display-wrap">
                            <h2 class="instants_display-header" :id="$id('modal-title')">Checking Instant Wins...</h2>
                        </div>
                        <h3 :class="isWon ? 'is_won btn--jump' : ''" class="instants_display-winner" x-text="isWon ? 'WINNER!!!' : 'No Instant Win Found On ' + ticket"></h3>
                        <div class="flex justify-between">
                            <p :class="isWon ? 'is_won btn--jump' : ''" class="instants_display-ticket" x-text="ticket"></p>
                            <p :class="isWon ? 'is_won btn--jump' : ''" class="instants_display-prize" x-text="prize"></p>
                        </div>

                        <p class="instants_display-check" x-text="check + '/' + ticket_count"></p>

                        <div class="wc-comps-tickets-progress">
                            <span class="wc-comps-tickets-progress-sold" x-text="check + '/' + ticket_count"></span>
                            <div
                                class="wc-comps-tickets-progress-bar"
                                role="progressbar"
                                :style="'width: ' + progress + '%'">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-4 flex justify-between space-x-2">
                            <button  x-show="ticket_count != check"
                                    type="button"
                                    x-on:click="override = !override; override ? '' : rollThough()" class="w-btn us-btn-style_2 usg_btn_1">
                                    <span class="w-btn-label" x-text="override ? 'Start' : 'Stop'"></span>
                            </button>
                            <div class="flex space-x-2" style="margin-left: auto;">
                                <button type="button" x-on:click="previousTicket()" class="w-btn us-btn-style_2 usg_btn_1">
                                    <span class="w-btn-label">Back</span>
                                </button>

                                <button type="button" x-show="ticket_count != check" x-on:click="nextTicket()" class="w-btn us-btn-style_2 usg_btn_1">
                                    <span class="w-btn-label">Next Ticket</span>
                                </button>

                                <button type="button" x-show="ticket_count == check" x-on:click="open = false" class="w-btn us-btn-style_2 usg_btn_1">
                                    <span class="w-btn-label">Close</span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function instants_show(){
            return {
                open: false,
                tickets: <?= json_encode($parsedTickets); ?>,
                title: <?= "'".$parsedTickets[1]['title'] . "'" ?>,
                ticket: <?= "'".$parsedTickets[1]['ticket'] . "'" ?>,
                isWon: <?= "'".$parsedTickets[1]['winner'] . "'" ?>,
                img: <?= "'".$parsedTickets[1]['image'] . "'" ?>,
                check: 1,
                prize: <?= "'".$parsedTickets[1]['prize'] . "'" ?>,
                override: false,
                progress: 0,
                ticket_count: <?= count($parsedTickets) - 1; ?>,
                interval: <?= get_option('lottery_instant_win_check_interval', 1000); ?>,
                rollThough(){
                    if(this.ticket_count == 0){
                        return;
                    }
                    var self = this;
                    this.open = true;
                    this.progress = 100 / this.ticket_count * this.check;
                    var iterate = setInterval(function(){
                        if(self.override || !self.tickets[self.check + 1]){
                            clearInterval(iterate);
                            self.override = true;
                        } else {
                            self.getTicket(++self.check);
                        }

                    }, this.interval);
                },
                nextTicket(){
                    this.override = true;
                    if(this.check < this.ticket_count){
                        this.getTicket(++this.check);
                    }
                },
                previousTicket(){
                    this.override = true;
                    if(this.check > 1){
                        this.getTicket(--this.check);
                    }
                },
                getTicket(id){
                    this.progress = 100 / this.ticket_count * this.check;
                    item = this.tickets[id];
                    this.title = item.title;
                    this.ticket = item.ticket;
                    this.img = item.image;
                    this.isWon = item.winner;
                    this.prize = item.prize;
                    if(item.winner){
                        this.override = true;
                        this.runConfetti();
                    }
                },
                runConfetti(){
                    var duration = 3 * 1000;
                    var animationEnd = Date.now() + duration;
                    var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

                    function randomInRange(min, max) {
                        return Math.random() * (max - min) + min;
                    }

                    var interval = setInterval(function() {
                    var timeLeft = animationEnd - Date.now();

                    if (timeLeft <= 0) {
                        return clearInterval(interval);
                    }

                    var particleCount = 20 * (timeLeft / duration);
                        confetti({ ...defaults, particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } });
                        confetti({ ...defaults, particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } });
                    }, 250);
                }


            }
        }

    </script>


<?= ob_get_clean();
