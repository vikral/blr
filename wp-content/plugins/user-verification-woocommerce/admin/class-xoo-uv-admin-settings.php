<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class Xoo_Uv_Admin_Settings{

	protected static $_instance = null;

	public static $callbacks;

	public static function get_instance(){
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function __construct(){
		$this->hooks();
	}


	public function hooks(){
		if( current_user_can( 'manage_options' ) ){
			add_action( 'init', array( $this, 'generate_settings' ), 0 );
			add_action( 'admin_menu', array( $this, 'add_menu_pages' ) );
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts') );

		add_filter( 'plugin_action_links_' . XOO_UV_PLUGIN_BASENAME, array( $this, 'plugin_action_links' ) );

		add_action( 'xoo_tab_page_start', array( $this, 'preview_email_button' ), 10, 2 );
		add_action( 'xoo_tab_page_end', array( $this, 'preview_email_button' ), 10, 2 );

		add_action('admin_init', array($this, 'preview_email'));

		if( xoo_uv_helper()->admin->is_settings_page() ){
			xoo_uv_helper()->license->adminff = xoo_uv_helper()->admin;
			xoo_uv_helper()->license->add_license_tab();
		}

		
	}

	public function preview_email_button( $tab_id, $tab_data ){
		if( $tab_id !== 'email' ) return;
		?>
		<a target="_blank" href="<?php echo admin_url().'?xoo_el_preview_email=true'; ?>" class="button button-primary xoo-prvw-btn">Preview Email</a>
		<?php
	}


	public function generate_settings(){
		xoo_uv_helper()->admin->auto_generate_settings();
	}


	public function add_menu_pages(){

		$args = array(
			'title' 		=> 'User Verification Settings',
			'menu_title' 	=> 'User Verification',
			'icon' 			=> 'dashicons-unlock',
		);

		if( !xoo_uv_helper()->license->is_license_active() ){
			$args['callback'] = array( xoo_uv_helper()->license, 'license_form' );
		}

		if( function_exists('xoo_el') ){
			$args['parent_slug'] = 'easy-login-woocommerce-settings';
			xoo_uv_helper()->admin->register_as_submenu_page( $args );
		}
		else{
			xoo_uv_helper()->admin->register_menu_page( $args );
		}

		
	}


	public function enqueue_scripts($hook) {

		if( !xoo_uv_helper()->admin->is_settings_page() ) return;

		wp_enqueue_style( 'xoo-uv-admin-style', XOO_UV_URL . '/admin/assets/css/xoo-uv-admin-style.css', array(), XOO_UV_VERSION, 'all' );

		wp_enqueue_script( 'xoo-uv-admin-js', XOO_UV_URL . '/admin/assets/js/xoo-uv-admin-js.js', array( 'jquery','wp-color-picker'), XOO_UV_VERSION, true );

	}


	public function plugin_action_links( $links ) {
		$action_links = array(
			'settings' 	=> '<a href="' . admin_url( 'admin.php?page=user-verification-woocommerce-settings' ) . '">Settings</a>',
			'support' 	=> '<a href="https://xootix.com/support" target="__blank">Support</a>',
		);

		return array_merge( $action_links, $links );
	}


	//preview email
	public function preview_email(){
		
		if( !isset( $_GET['xoo_el_preview_email'] ) ) return;

		//Get a random user for demo email
		$args = array(
			'meta_key' 	=> 'xoo-uv-active',
			'meta_value' 	=> 'no',
			'meta_compare' 	=> '=',
			'number' 	=> 1
		);

		$query = new WP_User_Query( $args );
		$users = $query->get_results();
		if( empty($users) ){
			echo 'All users are verified, please set one of the users status to "verification pending" to generate a demo email. Go to any user\'s edit page & set "Account Status" to verification pending';
		}else{
			$user = $users[0];
			xoo_uv_email()->preview( $user->ID );
		}
		exit;

	}

}

function xoo_uv_admin_settings(){
	return Xoo_Uv_Admin_Settings::get_instance();
}
xoo_uv_admin_settings();

?>
