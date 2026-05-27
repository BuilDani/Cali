<?php
/* --- ADD FIELDS TO EDIT ADDRESS (MY ACCOUNT) --- */
add_filter( 'woocommerce_address_to_edit', function( $fields, $load_address ) {

    if ($load_address !== 'shipping') return $fields;

    // REMOVE FIRST + LAST NAME
    unset($fields['first_name']);
    unset($fields['last_name']);

    // FULL NAME FIELD
    $fields['full_name'] = [
        'label'     => 'Full name',
        'type'      => 'text',
        'required'  => true,
        'class'     => ['form-row-wide'],
        'priority'  => 9,
    ];

    // RADIO
    $fields['is_access_point'] = [
        'label'     => 'Is this an Access Point or Business?',
        'type'      => 'radio',
        'options'   => [
            'no'  => 'No',
            'yes' => 'Yes'
        ],
        'class'     => ['form-row-wide'],
        'priority'  => 91,
    ];

    // BUSINESS NAME
    $fields['access_point_name'] = [
        'label'     => 'Name of access point/business',
        'type'      => 'text',
        'class'     => ['form-row-first', 'access-point-extra'],
        'priority'  => 92,
    ];

    // RECEIVER
    $fields['receiver_name'] = [
        'label'     => 'Name of receiver',
        'type'      => 'text',
        'class'     => ['form-row-last', 'access-point-extra'],
        'priority'  => 93,
    ];

    return $fields;

}, 10, 2);


/* --- JS TOGGLE FOR EDIT ADDRESS PAGE --- */
add_action( 'wp_footer', function() {

    if ( ! is_account_page() ) return;

    echo "
    <script>
        jQuery(function($){
            function toggleAP() {
                let val = $('input[name=\"is_access_point\"]:checked').val();
                if (val === 'yes') {
                    $('.access-point-extra').show();
                } else {
                    $('.access-point-extra').hide();
                }
            }

            toggleAP();
            $(document).on('change', 'input[name=\"is_access_point\"]', toggleAP);
        });
    </script>
    ";
});


/* --- ADDRESS FORM CSS (OPTIONAL) --- */
add_action( 'wp_head', function() {
    if ( ! is_checkout() ) return;

    echo "
    <style>
        #ywcmas_save_address {
            margin-top: 15px !important;
            padding: 10px 20px !important;
        }
        div.pp_woocommerce .pp_content_container {
            background: #444 !important;
            color: #fff !important;
        }
    </style>
    ";
});

#difffffff

/* ======================================================
 * 1) Adiciona novamente o campo "Access Point" no Multi-Shipping
 *    (mesma estrutura usada no checkout principal)
 * ====================================================== */
add_filter( 'woocommerce_default_address_fields', function( $fields ) {

    // Adiciona o campo de rádio (não obrigatório)
    $fields['is_access_point'] = [
        'type'     => 'radio',
        'label'    => 'Is this an Access Point or Business?',
        'options'  => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
        'required' => false,
        'priority' => 100,
    ];

    return $fields;
});

/* ======================================================
 * 2) CSS – deixa o fundo do modal preto + inputs visíveis
 * ====================================================== */
add_action( 'wp_head', function() {
    ?>
    <style>
        /* Fundo da janela PrettyPhoto usada no multishipping */
        .pp_pic_holder.pp_woocommerce,
        .pp_content_container,
        .pp_content {
            background: #000 !important;
        }

        /* remove brancão interno */
        .pp_content {
            padding: 25 !important;
        }

        /* texto, labels e títulos */
        .pp_woocommerce *, 
        .pp_woocommerce label, 
        .pp_woocommerce h3 {
            color: #fff !important;
        }

        /* inputs */
        .pp_woocommerce input,
        .pp_woocommerce select,
        .pp_woocommerce textarea {
            background: #1a1a1a !important;
            color: #fff !important;
            border: 1px solid #444 !important;
        }

        /* radios do Access Point */
        .pp_woocommerce input[type="radio"] {
            accent-color: #fff !important;
        }

        /* botão salvar */
        #ywcmas_save_address {
            background: #111 !important;
            color: #fff !important;
            border: 1px solid #444 !important;
			margin-top: 200px !important;
        }

        /* botão fechar */
        .pp_close {
            color: #fff !important;
        }
    </style>
    <?php
});




