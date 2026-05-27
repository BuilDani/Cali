<?php
/* -----------------------------------------
   1) Adiciona os campos
------------------------------------------*/
add_filter( 'woocommerce_checkout_fields', function( $fields ) {

    $fields['shipping']['shipping_is_access_point'] = [
        'type'     => 'radio',
        'label'    => 'Is this an Access Point or Business?',
        'options'  => [
            'no'  => 'No',
            'yes' => 'Yes'
        ],
        'required' => false,
        'class'    => ['form-row-wide', 'ap-radio'],
        'priority' => 250,
    ];

    // extra fields (not required by default)
    $fields['shipping']['shipping_access_point_name'] = [
        'label'    => 'Name of access point/business',
        'type'     => 'text',
        'required' => false,
        'class'    => ['form-row-wide', 'access-point-extra'],
        'priority' => 251,
    ];

    $fields['shipping']['shipping_receiver_name'] = [
        'label'    => 'Name of receiver',
        'type'     => 'text',
        'required' => false,
        'class'    => ['form-row-wide', 'access-point-extra'],
        'priority' => 252,
    ];

    return $fields;
});


/* 2) Ensure the same Access Point fields appear inside "Edit shipping address" (my account / multishipping modal) */
add_filter( 'woocommerce_address_to_edit', function( $fields, $load_address ) {

    if ( $load_address !== 'shipping' ) return $fields;

    // Add radio (same name as checkout so JS can target uniformly)
    $fields['is_access_point'] = [
        'label'     => 'Is this an Access Point or Business?',
        'type'      => 'radio',
        'options'   => [
            'no'  => 'No',
            'yes' => 'Yes'
        ],
        'required'  => true,
        'class'     => ['form-row-wide', 'ap-radio'],
        'priority'  => 200,
    ];

    // extras
    $fields['access_point_name'] = [
        'label'     => 'Name of access point/business',
        'type'      => 'text',
        'required'  => true,
        'class'     => ['form-row-wide', 'access-point-extra'],
        'priority'  => 201,
    ];

    $fields['receiver_name'] = [
        'label'     => 'Name of receiver',
        'type'      => 'text',
        'required'  => true,
        'class'     => ['form-row-wide', 'access-point-extra'],
        'priority'  => 202,
    ];

    return $fields;

}, 10, 2);


/* 3) CSS: dark modal (preto mais claro) + inputs + button spacing */
add_action( 'wp_head', function() {
    ?>
    <style>
        /* modal prettyPhoto — preto mais claro */
        .pp_pic_holder.pp_woocommerce,
        .pp_content_container,
        .pp_content {
            background: #141414 !important; /* preto mais claro */
            color: #f2f2f2 !important;
            border-radius: 10px !important;
        }

        /* Make sure inner wrappers are dark too */
        .pp_woocommerce *,
        .pp_woocommerce label,
        .pp_woocommerce h3,
        .pp_woocommerce .woocommerce-input-wrapper {
            color: #f2f2f2 !important;
        }

        /* inputs / selects inside modal */
        .pp_woocommerce input,
        .pp_woocommerce select,
        .pp_woocommerce textarea {
            background: #1a1a1a !important;
            color: #f2f2f2 !important;
            border: 1px solid #333 !important;
        }

        /* radios visible (use accent-color where supported) */
        .pp_woocommerce input[type="radio"] {
            accent-color: #f2f2f2 !important;
            width: auto !important;
            height: auto !important;
            transform: scale(1.05);
            margin-right: 6px;
        }

        .pp_woocommerce .ap-radio label { margin-right: 12px !important; }

        /* botão salvar: força margin/padding — override mesmo com inline weirdness */
        .pp_woocommerce #ywcmas_save_address,
        .pp_woocommerce .edit-address input[type="submit"] {
            margin-top: 30px !important;
            padding: 10px 18px !important;
            display: inline-block !important;
            background: #1a1a1a !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            border-radius: 6px !important;
        }

        /* Caso o botão esteja dentro de um <p style="margin-top:200px"> — escondemos/ajustamos esse p (apenas dentro do modal) */
        .pp_woocommerce p { margin-top: 0 !important; }

        /* Ajustes gerais para evitar flashes brancos */
        .pp_overlay { background: rgba(0,0,0,0.75) !important; }
    </style>
    <?php
});


/* 4) JS: show/hide access-point extras per form instance (works for checkout, edit-address modal, multishipping)
      - Do NOT force required; only toggles visibility.
      - Also fixes parent <p> margin if plugin injects inline style big margin.
*/
add_action( 'wp_footer', function() {
    ?>
    <script>
    (function($){
        $(document).ready(function(){

            function toggleAPWithinForm($form){
                // find radio inside this form
                var $radioYes = $form.find('input[name="shipping_is_access_point"], input[name="is_access_point"]');
                if($radioYes.length === 0) return;

                // for each radio group, check selected
                $radioYes.each(function(){
                    var name = $(this).attr('name');
                    // find checked within the same form context
                    var $checked = $form.find('input[name="'+name+'"]:checked');
                    var val = $checked.length ? $checked.val() : null;

                    var show = (val === 'yes');

                    // Find extras inside this form and toggle
                    $form.find('.access-point-extra').each(function(){
                        if(show) $(this).slideDown(120);
                        else $(this).slideUp(120);
                    });
                });
            }

            // Initialize for known forms on page load
            $('form').each(function(){
                toggleAPWithinForm($(this));
            });

            // When any access-point radio changes, toggle on its closest form
            $(document).on('change', 'input[name="shipping_is_access_point"], input[name="is_access_point"]', function(){
                var $form = $(this).closest('form');
                toggleAPWithinForm($form);
            });

            // Specific: if PrettyPhoto modal appears, re-run (some plugins inject HTML after AJAX)
            $(document).on('click', '.pp_open, .pp_close, .pp_pic_holder, .pp_woocommerce', function(){
                // short delay so DOM inserted HTML finishes
                setTimeout(function(){
                    $('.pp_woocommerce form').each(function(){
                        toggleAPWithinForm($(this));
                        // fix parent p margin if plugin left huge inline style
                        var $parentP = $(this).find('#ywcmas_save_address').closest('p');
                        if($parentP.length){
                            $parentP.css('margin-top','30px');
                        }
                    });
                }, 200);
            });

            // Also run once after AJAX completes (many multiship plugins use AJAX)
            $(document).ajaxComplete(function(){
                $('form').each(function(){ toggleAPWithinForm($(this)); });
                // fix specific save button parent margin if present
                var $p = $('#ywcmas_save_address').closest('p');
                if($p.length) $p.css('margin-top','30px');
            });

        });
    })(jQuery);
    </script>
    <?php
});
