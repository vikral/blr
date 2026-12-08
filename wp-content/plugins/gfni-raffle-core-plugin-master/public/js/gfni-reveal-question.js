(function( $ ) {
	'use strict';

    $( window ).ready(function() {
        $('<div><span class="button gfni-reveal">Reveal Question</span></div>').insertAfter('.lottery-pn-answers');
        $('.lottery-question').hide();
        $('.lottery-pn-answers').hide();
    });


    $(window).ready(function() {
        $('.gfni-reveal').on('click', function(e) {
            console.log('a')
            $(this).hide();
            $('<span id="counter"></span>').insertAfter(this);
            $('.lottery-question').show();
            $('.lottery-pn-answers').show();
            countdownReveal();
        });
    });


})( jQuery );

function countdownReveal() {
    var seconds = 59;
    function tick() {
      var counter = document.getElementById("counter");
      seconds--;
      counter.innerHTML =
        "Time Remaining - 0:" + (seconds < 10 ? "0" : "") + String(seconds);
      if (seconds > 0) {
        setTimeout(tick, 1000);
      } else {
        jQuery('.lottery-question').remove();
		jQuery('input[name="lottery_answer"]').remove();
        jQuery('.lottery-pn-answers').remove();
        counter.innerHTML = "Time Limit Reached";
      }
    }
    tick();
}
