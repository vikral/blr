<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}


class Xoo_Uv_Frontend{

	public function __construct(){
		add_action('wp_enqueue_scripts',array($this,'enqueue_styles'));
		add_action('wp_enqueue_scripts',array($this,'enqueue_scripts'));
		add_action( 'wp_footer', array( $this, 'js' ) );
	}


	//Enqueue stylesheets
	public function enqueue_styles(){
		wp_enqueue_style('xoo-uv-style',XOO_UV_URL.'/assets/css/xoo-uv-style.css',array(),XOO_UV_VERSION);
		//wp_add_inline_style('xoo-uv-style','');
	}

	//Enqueue javascript
	public function enqueue_scripts(){
		
	}


	public function js(){
		?>
		<script type="text/javascript">
			jQuery(document).ready(function($){

				$('body').on('click', '.xoo-uv-rsnd-email', function(){

					if( $(this).hasClass('xoo-uv-waiting') ) return;

					$(this).addClass('xoo-uv-waiting');

					var userID = parseInt( $(this).data('id') ),
						$el = $(this);

					$.ajax({
						url: "<?php echo admin_url().'admin-ajax.php' ?>",
						type: 'POST',
						data: {xoo_uv_id: userID, action: 'xoo_uv_resend_email_front'},
						success: function(response){
							$el.html('<?php _e( 'Email sent', 'user-verification-woocommerce' ) ?>');
						}

					});
				})
			})
				
		</script>
		<?php
	}
	
}


new Xoo_Uv_Frontend();

?>
