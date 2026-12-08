<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$settings = array(


	array(
		'callback' 		=> 'checkbox',
		'section_id' 	=> 'main',
		'id' 			=> 'm-en-email',
		'title' 		=> 'Send Email on Signup',
		'default' 		=> 'yes',
	),


	array(
		'callback' 		=> 'text',
		'section_id' 	=> 'main',
		'id' 			=> 'm-send-name',
		'title' 		=> '"From" Name"',
		'default' 		=> get_bloginfo( 'name' ),
		'desc' 			=> ''
	),


	array(
		'callback' 		=> 'text',
		'section_id' 	=> 'main',
		'id' 			=> 'm-send-email',
		'title' 		=> '"From" Email"',
		'desc' 			=> '',
		'default' 		=> get_bloginfo( 'admin_email' ),
	),


	array(
		'callback' 		=> 'text',
		'section_id' 	=> 'main',
		'id' 			=> 'm-subject-txt',
		'title' 		=> 'Subject',
		'desc' 			=> '',
		'default' 		=> __('Please verify your email')
	),

	
	array(
		'callback' 		=> 'upload',
		'section_id' 	=> 'main',
		'id'			=> 'm-header-img',
		'title' 		=> 'Header Image',
		'desc'			=> 'Supported format: JPEG,PNG',
		'default'		=> '',
	),


	array(
		'callback' 		=> 'textarea',
		'section_id' 		=> 'main',
		'id' 			=> 'm-body-txt',
		'title' 		=> 'Body Text',
		'desc' 			=> 'Shortcodes: [br] - Line Break, [username] - Username, [firstname] - First Name, [lastname] - Last Name, [b] - Bold',
		'default' 		=> __("[b]Hello,[/b][br][br]Please activate the button below to verify your email address.",'user-verification-woocommerce')
	),


	array(
		'callback' 		=> 'textarea',
		'section_id' 		=> 'main',
		'id' 			=> 'm-footer-txt',
		'title' 		=> 'Footer Text',
		'desc' 			=> 'Shortcodes: [br] - Line Break, [username] - Username, [firstname] - First Name, [lastname] - Last Name, [b] - Bold',
		'default' 		=> __("Regards,[br]XootiX",'user-verification-woocommerce'),
	),


	array(
		'callback' 		=> 'text',
		'section_id' 		=> 'main',
		'id' 			=> 'm-verifybtn-txt',
		'title' 		=> 'Verify Button Text',
		'desc' 			=> '',
		'default' 		=> __("Verify my Email address",'user-verification-woocommerce')
	),

	array(
		'callback' 		=> 'select',
		'section_id' 	=> 'style',
		'id'			=> 'sy-email-temp',
		'title' 		=> 'Email Template',
		'default' 		=> class_exists( 'woocommerce' ) ? 'woocommerce' : 'plugin',
		'args'			=> array(
			'options' => array(
				'woocommerce' 	=> 'Woocommerce',
				'plugin' 		=> 'Plugin'
			)	
		)
	),


	array(	
		'callback' 		=> 'color',
		'section_id' 	=> 'style',
		'id'			=> 's-footer-bgcolor',
		'title' 		=> 'Footer BG Color',
		'default' 		=> '#444444'
	),


	array(	
		'callback' 		=> 'color',
		'section_id' 	=> 'style',
		'id'			=> 's-footer-txtcolor',
		'title' 		=> 'Footer Font Color',
		'default' 		=> '#ffffff'
	),


	array(	
		'callback' 		=> 'color',
		'section_id' 	=> 'style',
		'id'			=> 's-verify-btn-bgcolor',
		'title' 		=> 'Verify Button BG Color',
		'default' 		=> '#5bc255'
	),


	array(	
		'callback' 		=> 'color',
		'section_id' 	=> 'style',
		'id'			=> 's-verify-btn-txtcolor',
		'title' 		=> 'Verify Button Text Color',
		'default' 		=> ' #ffffff'
	),


	array(
		'callback' 		=> 'number',
		'section_id' 	=> 'style',
		'id' 			=> 's-verify-btn-hpad',
		'title' 		=> 'Verify Button Padding ↔',
		'desc' 			=> 'size in px',
		'default' 		=> '20'
	),


	array(
		'callback' 		=> 'number',
		'section_id' 	=> 'style',
		'id' 			=> 's-verify-btn-vpad',
		'title' 		=> 'Verify Button Padding ↨',
		'desc' 			=> 'size in px',
		'default' 		=> '10'
	),
);

return $settings;

?>
