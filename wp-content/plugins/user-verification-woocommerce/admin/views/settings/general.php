<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$settings = array(
	

	array(
		'callback' 		=> 'checkbox',
		'section_id' 	=> 'main',
		'id' 			=> 'm-en-manual',
		'title' 		=> 'Manual approval/Disable verification link',
		'default' 		=> 'no',
		'desc' 			=> 'If enabled, user will not be allowed to login until user status is changed from "Verification pending" to "Active" under user profile page.'
	),


	array(
		'callback' 		=> 'checkbox',
		'section_id' 	=> 'main',
		'id' 			=> 'm-verify-chk',
		'title' 		=> 'Auto verify user on checkout',
		'default' 		=> 'yes',
		'desc' 			=> 'If account creation is enabled on checkout, it will auto verify user.'
	),


	array(
		'callback' 		=> 'checkbox',
		'section_id' 	=> 'main',
		'id' 			=> 'm-delay-notification',
		'title' 		=> 'New user notification email',
		'default' 		=> 'yes',
		'desc' 			=> 'Send new user notifcation email after account is verified. If unchecked, the email will be sent as soon as account is created.'
	),


	array(
		'callback' 		=> 'text',
		'section_id' 	=> 'main',
		'id' 			=> 'm-success-page',
		'title' 		=> 'Redirect to URL after verify',
		'default' 		=> '',
		'desc' 			=> 'Leave empty for home page.'
	),


	array(
		'callback' 		=> 'textarea',
		'section_id' 	=> 'texts',
		'id' 			=> 'txt-onregister',
		'title' 		=> 'Registration Notice',
		'default' 		=> __( "Thank you for signing up. We need to verify your email address. Please check your inbox.", 'user-verification-woocommerce' ),
		'desc' 			=> 'Shortcodes: [resend] - Resend email link',
	),


	array(
		'callback' 		=> 'textarea',
		'section_id' 	=> 'texts',
		'id' 			=> 'txt-login-error',
		'title' 		=> 'Login Error notice',
		'default' 		=> __( "Your email verification is pending. Please check your inbox & verify your email address. [resend]", 'user-verification-woocommerce' ),
		'desc' 			=> 'Shortcodes: [resend] - Resend email link',
	),


);

return $settings;

?>
