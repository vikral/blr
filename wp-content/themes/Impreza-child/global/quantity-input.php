<?php
/**
 * @package     WooCommerce/Templates
 * @version    9.4.0
 */
if (! defined('ABSPATH')) {
    exit;
}
global $product;
$getidi = null;
if($product) {
    $getidi = $product->get_id();
}

if (str_replace('/', '', $_SERVER['REQUEST_URI']) != 'basket' && !is_null($getidi)) {
    if ($max_value && $min_value === $max_value) { ?>
		<div class="quantity hidden">
			<input type="hidden" id="<?php echo esc_attr($input_id); ?>" class="qty" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($min_value); ?>" />
		</div>

	<?php } elseif (! empty($max_value) && ! empty($step)) {
	    ?>
        <?php if (get_post_meta($getidi, '_lottery_pick_numbers_random', true) === 'yes') { ?>
            <div class="quantity">
                <label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php esc_html_e('Quantity', 'woocommerce'); ?></label>
                <?php do_action('woocommerce_before_quantity_input_field'); ?>
                <select name="<?php echo esc_attr($input_name); ?>" class="qty" id="<?php echo esc_attr($input_id); ?>"><?php
	               if($max_value > 250) {
	                   $max_value = 250;
	               }
	               for ($i = $min_value; $i <= $max_value; $i = $i + $step) : ?>

                        <option value="<?php echo absint($i); ?>" <?php selected($input_value, absint($i)); ?>>
                            <?php echo sprintf(_n('%d Ticket', '%d Tickets', $i, 'woocommerce'), $i); ?>
                        </option>

                        <?php
	               endfor;
            ?>
                    </select>
                <?php do_action('woocommerce_after_quantity_input_field'); ?>
            </div>
        <?php } else { ?>
            <div class="quantity">
                <?php do_action('woocommerce_before_quantity_input_field'); ?>
                <label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_attr($label); ?></label>
                <input
                    type="number"
                    id="<?php echo esc_attr($input_id); ?>"
                    class="<?php echo esc_attr(join(' ', (array) $classes)); ?>"
                    step="<?php echo esc_attr($step); ?>"
                    min="<?php echo esc_attr($min_value); ?>"
                    max=""
                    name="<?php echo esc_attr($input_name); ?>"
                    value="<?php echo esc_attr($input_value); ?>"
                    title="<?php echo esc_attr_x('Qty', 'Product quantity input tooltip', 'woocommerce'); ?>"
                    size="4"
                    placeholder="<?php echo esc_attr($placeholder); ?>"
                    inputmode="<?php echo esc_attr($inputmode); ?>" />
                <?php do_action('woocommerce_after_quantity_input_field'); ?>
            </div>
        <?php }
        } else { ?>
		<div class="quantity id">
			<label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php esc_html_e('Quantity', 'woocommerce'); ?></label>
			<input type="number" id="<?php echo esc_attr($input_id); ?>" class="input-text qty text" step="<?php echo esc_attr($step); ?>" min="<?php echo esc_attr($min_value); ?>" max="<?php echo esc_attr(0 < $max_value ? $max_value : ''); ?>" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($input_value); ?>" title="<?php echo esc_attr_x('Qty', 'Product quantity input tooltip', 'woocommerce') ?>" size="4" pattern="<?php echo esc_attr($pattern); ?>" inputmode="<?php echo esc_attr($inputmode); ?>" aria-labelledby="<?php echo ! empty($args['product_name']) ? sprintf(esc_attr__('%s quantity', 'woocommerce'), $args['product_name']) : ''; ?>" />
		</div>
	<?php }
        } else {
            if ($max_value && $min_value === $max_value) {
                ?>
		<div class="quantity hidden">
			<input type="hidden" id="<?php echo esc_attr($input_id); ?>" class="qty" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($min_value); ?>" />
		</div>
		<?php
            } else {
                /* translators: %s: Quantity. */
                $label = ! empty($args['product_name']) ? sprintf(esc_html__('%s quantity', 'woocommerce'), wp_strip_all_tags($args['product_name'])) : esc_html__('Quantity', 'woocommerce'); ?>
		<div class="quantity <?php echo $getidi; ?>">
			<?php do_action('woocommerce_before_quantity_input_field'); ?>
			<label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_attr($label); ?></label>
			<input
				type="number"
				id="<?php echo esc_attr($input_id); ?>"
				class="<?php echo esc_attr(join(' ', (array) $classes)); ?>"
				step="<?php echo esc_attr($step); ?>"
				min="<?php echo esc_attr($min_value); ?>"
				max=""
				name="<?php echo esc_attr($input_name); ?>"
				value="<?php echo esc_attr($input_value); ?>"
				title="<?php echo esc_attr_x('Qty', 'Product quantity input tooltip', 'woocommerce'); ?>"
				size="4"
				placeholder="<?php echo esc_attr($placeholder); ?>"
				inputmode="<?php echo esc_attr($inputmode); ?>" />
			<?php do_action('woocommerce_after_quantity_input_field'); ?>
		</div>
		<?php
            }
        }
