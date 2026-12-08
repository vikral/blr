<?php

/**
 * Fired during plugin activation
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/includes
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion_Activator
{

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public static function activate()
    {
        wp_insert_term('Checkout Upsell', 'product_cat', array(
            'description' => 'Upsell these raffles at checkout!', // optional
            'parent' => 0, // optional
            'slug' => 'checkout-upsell' // optional
        ));
    }
}
