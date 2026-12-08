(function( $ ) {
	'use strict';

	$(document).ready(function() {
		if($("#ticket-datatable").length){
			$('#ticket-datatable').DataTable({
				paging:false,
				order: [[ 2, "asc" ]],
				language: {
					"emptyTable": "No Entries"
				}
			});
		}
	  });

})( jQuery );
