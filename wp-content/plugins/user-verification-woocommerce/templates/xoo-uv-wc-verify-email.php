<?php

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<p><?php echo $bodytxt; ?></p>

<?php if( !xoo_uv_core()->isManual ): ?>
                      
	<p><?php echo $verify_button; ?></p>

<?php endif; ?>
                          
<p><?php echo $footertxt; ?></p>


<?php
/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );