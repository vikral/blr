<?php

class Xoo_Uv_Helper extends Xoo_Helper{

	protected static $_instance = null;

	public static function get_instance( $slug, $path, $helperArgs = array() ){
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self( $slug, $path, $helperArgs = array() );
		}
		return self::$_instance;
	}

	public function __construct(...$args){
		parent::__construct(...$args);
		$this->include_license();
	}

	public function get_general_option( $subkey = '' ){
		return self::get_option( 'xoo-uv-general-options', $subkey );
	}

	public function get_email_option( $subkey = '' ){
		return self::get_option( 'xoo-uv-email-options', $subkey );
	}

	public function include_license(){
		require_once XOO_UV_PATH.'/license/class-xoo-license-helper.php';
		$this->license = new Xoo_License_Helper( 'user-verification-woocommerce', XOO_UV_PLUGIN_FILE );
	}

}

function xoo_uv_helper(){
	return Xoo_Uv_Helper::get_instance( 'user-verification-woocommerce', XOO_UV_PATH );
}
xoo_uv_helper();

?>