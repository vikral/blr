<?php

global $wpdb;

$winners_table_data = wp_cache_get('winners_table');
if ($winners_table_data === false) {
    $competitions = $wpdb->get_results(
        "SELECT
        {$wpdb->prefix}posts.id as id,
        {$wpdb->prefix}posts.post_title as post_title,
        winner.meta_value as winner,
        {$wpdb->prefix}posts.post_modified
        FROM {$wpdb->prefix}posts
        INNER JOIN $wpdb->postmeta AS winner ON winner.post_id=id
            AND winner.meta_key='_lottery_pn_winners'
        WHERE {$wpdb->prefix}posts.post_type = 'product'
        ORDER BY post_modified DESC
        LIMIT 100", ARRAY_A
    );

    $winners_table_data = [];
    foreach($competitions as $competition){

        foreach ( unserialize($competition['winner']) as $key => $winner ) {
            if ( $winner ) {
                $competition['winners'][$key]['winner_name']   = get_userdata( $winner['userid'] )->display_name;
                $competition['winners'][$key]['ticket_number'] = $winner['ticket_number'];
            }
        }
        $time = strtotime($competition['post_modified']);
        $newformat = date('D jS M H:iA',$time);

        $competition['date_formated'] = $newformat;
        $winners_table_data[] = $competition;

    }

    wp_cache_set('winners_table', $winners_table_data, 'gfni', 240);
}
?>
<div class="winning">
   <h2>Our Latest 100 Winners!</h2>
    <table id="winner-datatable">
        <thead>
            <tr>
                <th>Competition</th>
                <th>Winner</th>
                <th>Ticket</th>
                <th class="hidden-mobile">Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($winners_table_data as $competition):?>
                <tr>
                    <td><?php echo $competition['post_title'] ?></td>
                    <?php if(isset($competition['winners'])): ?>

                        <td>
                            <?php foreach($competition['winners'] as $win):?>
                            <?php echo $win['winner_name'] ?>
                                <?php if(count($competition['winners']) > 1){echo '<br/>';}?>
                            <?php endforeach;?>
                        </td>

                    <?php else: ?>
                        <td>Pending</td>
                    <?php endif; ?>

                    <?php if(isset($competition['winners'])): ?>
                        <td>
                            <?php foreach($competition['winners'] as $win):?>
                            <?php echo $win['ticket_number'] ?>
                                <?php if(count($competition['winners']) > 1){echo '<br/>';}?>
                            <?php endforeach;?>
                        </td>

                    <?php else: ?>
                        <td>Pending</td>
                    <?php endif; ?>


                    <td class="hidden-mobile"><?php echo $competition['date_formated'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
(function( $ ) {
	'use strict';

	$(document).ready(function() {
		if($("#winner-datatable").length){
			$('#winner-datatable').DataTable({
                "ordering": false,
                "bInfo" : false,
                "responsive": true,
                "bLengthChange" : false,
                "language": {
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search..."
                }
            });
		}
	  });

})( jQuery );
</script>
