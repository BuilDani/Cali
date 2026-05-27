<?php
/* --- ADD FIELDS IN CHECKOUT --- */
add_filter( 'woocommerce_checkout_fields', function( $fields ) {

    // RADIO
    $fields['shipping']['shipping_is_access_point'] = [
        'type'      => 'radio',
        'label'     => 'Is this an Access Point or Business?',
        'required'  => true,
        'options'   => [
            'no'  => 'No',
            'yes' => 'Yes'
        ],
        'default'   => 'no',
        'class'     => ['form-row-wide'],
        'priority'  => 91,
    ];

    // BUSINESS NAME
    $fields['shipping']['shipping_access_point_name'] = [
        'label'     => 'Name of access point/business',
        'type'      => 'text',
        'required'  => false,
        'class'     => ['form-row-first', 'access-point-extra'],
        'priority'  => 92,
    ];

    // RECEIVER NAME
    $fields['shipping']['shipping_receiver_name'] = [
        'label'     => 'Name of receiver',
        'type'      => 'text',
        'required'  => false,
        'class'     => ['form-row-last', 'access-point-extra'],
        'priority'  => 93,
    ];

    return $fields;
});


/* --- JS TOGGLE FOR CHECKOUT FIELDS --- */
add_action( 'wp_footer', function() {
    if ( ! is_checkout() ) return;

    echo "
    <script>
        jQuery(function($){
            function toggleAP() {
                let val = $('input[name=\"shipping_is_access_point\"]:checked').val();
                if (val === 'yes') {
                    $('.access-point-extra').show();
                } else {
                    $('.access-point-extra').hide();
                }
            }

            toggleAP();
            $(document).on('change', 'input[name=\"shipping_is_access_point\"]', toggleAP);
        });
    </script>
    ";
});


/* --- SAVE CUSTOM FIELDS TO ORDER META --- */
add_action( 'woocommerce_checkout_update_order_meta', function( $order_id ) {

    $fields = [
        'shipping_is_access_point',
        'shipping_access_point_name',
        'shipping_receiver_name'
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta(
                $order_id,
                $field,
                sanitize_text_field($_POST[$field])
            );
        }
    }
});
