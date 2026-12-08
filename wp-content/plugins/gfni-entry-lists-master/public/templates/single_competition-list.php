<?php get_header();
$product_data = wc_get_product(get_field('competition'));
$data = $product_data ? wp_cache_get('list_2_' . $product_data->get_id(), 'gfni') : false;
if ($data === false || current_user_can('administrator')) {
    $lottery_history = $wpdb->get_results("SELECT
        first_name.meta_value as f_name,
        last_name.meta_value as l_name,
        pn.ticket_number as ticket,
        ". $wpdb->prefix . "wc_lottery_log.date
        FROM ". $wpdb->prefix . "wc_lottery_log
        LEFT JOIN ". $wpdb->prefix . "wc_lottery_pn_log AS pn ON pn.log_id=". $wpdb->prefix . "wc_lottery_log.id
        LEFT JOIN ". $wpdb->prefix . "postmeta AS first_name ON first_name.post_id=". $wpdb->prefix . "wc_lottery_log.orderid
            AND first_name.meta_key='_billing_first_name'
        LEFT JOIN ". $wpdb->prefix . "postmeta AS last_name ON last_name.post_id=". $wpdb->prefix . "wc_lottery_log.orderid
            AND last_name.meta_key='_billing_last_name'
        WHERE
            ". $wpdb->prefix . "wc_lottery_log.lottery_id = " . $product_data->get_id());

    $data=[];
    if ($lottery_history) :
        foreach ($lottery_history as $history_value):
            $tickk = apply_filters('ticket_number_display_html', $history_value->ticket, $product_data);
            if(!empty($tickk)) {
                $name = $history_value->f_name . ' ' . $history_value->l_name;
                if(get_field('entry_list_initial_surname_only', 'options')) {
                    $name = $history_value->f_name . ' ' . strtoupper(substr($history_value->l_name, 0, 1));
                }

                array_push($data, [
                    'name' => $name,
                    'date' => date_i18n('M jS', strtotime($history_value->date)),
                    'ticket' => $tickk
                ]);
            }
        endforeach;
    endif;

    wp_cache_set('list_2_' . $product_data->get_id(), $data, 'gfni', 60);
}?>


<main id="page-content" class="l-main">
    <section class="l-section wpb_row height_medium">
        <div class="l-section-h i-cf">
            <div class="list-content">
                <h1><?php echo $product_data->get_title(); ?></h1>
                <?php if (get_field('winner_text')): ?>
                    <p class="winnter-text"><?php echo get_field('winner_text'); ?></p>
                <?php endif; ?>
            </div>

            <table class="lottery-table" id="ticket-datatable2">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td center colspan="3" style="text-align:center;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<?php if (current_user_can('administrator')): ?>
    <script defer src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script defer src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<?php endif; ?>

<script>
    jQuery(document).ready(function () {
        var data = <?php echo json_encode($data); ?>;
        jQuery('#ticket-datatable2').dataTable({
            "dom": "Bfrtip",
            "searching": true,
            "data": data,
            "lengthMenu": [[10,25, 50, 250, 500],[10,25, 50, 250, "Max"]],
            "order": [[ 2, "asc" ]],
            "pageLength": 50,
            "responsive": true,
            "columns": [
                {"data": "name"},
                {"data": "date"},
                {"data": "ticket"}
            ],
            <?php if (current_user_can('administrator')): ?>
                "buttons": ["csvHtml5"],
            <?php endif; ?>
            "language": {
                "emptyTable": "No Entries",
                "search": "_INPUT_",
                "searchPlaceholder": "Search...",
            }
        });
    });
</script>

<?php get_footer(); ?>
