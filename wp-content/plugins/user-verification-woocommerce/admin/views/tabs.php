<?php

$tabs = array(
	'email' => array(
		'title'			=> 'Email',
		'id' 			=> 'email',
		'option_key' 	=> 'xoo-uv-email-options'
	),

	'general' => array(
		'title'			=> 'General',
		'id' 			=> 'general',
		'option_key' 	=> 'xoo-uv-general-options'
	),


);

return apply_filters( 'xoo_uv_admin_settings_tabs', $tabs );