<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'gfni-ticket-conversion',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
