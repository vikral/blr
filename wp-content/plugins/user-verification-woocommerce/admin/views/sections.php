<?php

$sections = array(

	/* Email TAB Sections */
	array(
		'title' => 'Main',
		'id' 	=> 'main',
		'tab' 	=> 'email',
	),

	array(
		'title' => 'Style',
		'id' 	=> 'style',
		'tab' 	=> 'email',
	),

	/* General TAB Sections */

	array(
		'title' => 'Main',
		'id' 	=> 'main',
		'tab' 	=> 'general',
	),

	array(
		'title' => 'Texts',
		'id' 	=> 'texts',
		'tab' 	=> 'general',
	),

);

return apply_filters( 'xoo_uv_admin_settings_sections', $sections );