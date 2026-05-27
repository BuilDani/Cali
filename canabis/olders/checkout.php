<?php
/* -----------------------------------------
   1) Adiciona os campos
------------------------------------------*/
add_filter( 'woocommerce_checkout_fields', function( $fields ) {


    $fields['shipping']['shipping_is_access_point'] = [
        'type'      => 'radio',
        'label'     => 'Is this an Access Point or Business?',
        'options'   => [
            'no'  => 'No',
            'yes' => 'Yes'
        ],
		'required'  => false,
        'class'     => ['form-row-wide'],
        'priority'  => 91,
    ];

    // BUSINESS NAME
    $fields['shipping']['shipping_access_point_name'] = [
        'label'     => 'Name of access point/business',
        'type'      => 'text',
        'required'  => true,
        'class'     => ['form-row-wide', 'access-point-extra'],
        'priority'  => 92,
    ];

    // RECEIVER NAME
    $fields['shipping']['shipping_receiver_name'] = [
        'label'     => 'Name of receiver',
        'type'      => 'text',
        'required'  => true,
        'class'     => ['form-row-wide', 'access-point-extra'],
        'priority'  => 93,
    ];

    return $fields;
});


add_action( 'wp_footer', function() {
    if ( ! is_checkout() ) return; ?>

    <script>
    jQuery(function($){

        function toggleAP() {
            let val = $('input[name="shipping_is_access_point"]:checked').val();

            if (val === 'yes') {
                $('.access-point-extra').show();
            } else {
                $('.access-point-extra').hide();
            }
        }

        toggleAP();
        $(document).on('change', 'input[name="shipping_is_access_point"]', toggleAP);
    });
    </script>

<?php });


/* -----------------------------------------
   3) Remove "Optional" desses campos
------------------------------------------*/
add_filter( 'woocommerce_form_field_args', function( $args, $key ) {

    if ( in_array( $key, [
        'shipping_access_point_name',
        'shipping_receiver_name'
    ] ) ) {
        $args['required'] = false;
        $args['label_class'] = [''];
    }

    return $args;
}, 20, 2);


/* -----------------------------------------
   4) Salva na ordem
------------------------------------------*/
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


/* -------------------------------------------------------
   REMOVE todos os "(optional)" do checkout — universal
--------------------------------------------------------*/
add_filter( 'woocommerce_form_field', function( $field, $key, $args ) {

    $field = str_replace('(optional)', '', $field);
    $field = str_replace(' (optional)', '', $field);

    return $field;

}, 9999, 3);


/* -------------------------------------------------------
   REMOVE a classe que gera o optional no Fluid Checkout
--------------------------------------------------------*/
add_filter( 'fc_field_is_optional', function( $is_optional, $field_key ) {

    return false; // nunca optional

}, 9999, 2);

