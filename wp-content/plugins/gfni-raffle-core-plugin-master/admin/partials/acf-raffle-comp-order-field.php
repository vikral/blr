<?php
acf_add_local_field_group(array(
    'key' => 'group_61c1df9029fd6',
    'title' => 'Order By',
    'fields' => array(
        array(
            'key' => 'field_61c1df9814879',
            'label' => 'Competition Order',
            'name' => 'competition_order',
            'type' => 'date_time_picker',
            'instructions' => 'This date will automatically update on save and then be used to order your competitions on the homepage.',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
                'width' => '',
                'class' => '',
                'id' => '',
            ),
            'display_format' => 'd/m/Y g:i a',
            'return_format' => 'd/m/Y g:i a',
            'first_day' => 1,
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'product',
            ),
        ),
    ),
    'menu_order' => 5,
    'position' => 'side',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => '',
    'active' => true,
    'description' => 'This date will automatically update on save.',
    'show_in_rest' => 0,
));
