/* ============================================================
 * 1) CAMPOS Access Point (Checkout normal + YITH Multiple Shipping)
 * ============================================================ */

function dani_add_accesspoint_fields( $fields, $context = '' ) {

    $new_fields = [

        'is_access_point' => [
            'label'     => 'Is this an Access Point or Business?',
            'type'      => 'radio',
            'options'   => [
                'no'  => 'No',
                'yes' => 'Yes'
            ],
            'required'  => false,
            'class'     => ['form-row-wide', 'ap-radio'],
            'priority'  => 200,
        ],

        'access_point_name' => [
            'label'     => 'Name of access point/business',
            'type'      => 'text',
            'required'  => false,
            'class'     => ['form-row-wide', 'access-point-extra'],
            'priority'  => 201,
        ],

        'receiver_name' => [
            'label'     => 'Name of receiver',
            'type'      => 'text',
            'required'  => false,
            'class'     => ['form-row-wide', 'access-point-extra'],
            'priority'  => 202,
        ],
    ];

    foreach( $new_fields as $key => $data ) {
        $fields[$key] = $data;
    }

    return $fields;
}

/* Checkout normal */
add_filter( 'woocommerce_shipping_fields', 'dani_add_accesspoint_fields', 10, 2 );



/* ============================================================
 * 2) CSS — usa EXATAMENTE o seu CSS PrettyPhoto que funcionava
 * ============================================================ */
/* ============================================================
 * 4) INJETAR CAMPOS NO MODAL (SEM DEPENDER DOS FILTROS DO YITH)
 * ============================================================ */

add_action('wp_footer', function () {
?>
<script>
(function($){

    function injectAPFieldsIntoModal(){

        // Seleciona o conteúdo interno do modal
        const modal = document.querySelector('.ywcmas-modal-content');
        if(!modal) return;

        // container onde os fields aparecem
        const container = modal.querySelector('.ywcmas-address-fields');
        if(!container) return;

        // impedir duplicação
        if(container.querySelector('.ap-manual-injected')) return;

        // HTML dos campos
        const html = `
            <div class="ap-manual-injected" style="margin-top:15px;">
                
                <p class="form-row form-row-wide">
                    <label for="access_point_name">Name of access point/business</label>
                    <input type="text" id="access_point_name" name="access_point_name">
                </p>

                <p class="form-row form-row-wide">
                    <label for="receiver_name">Name of receiver</label>
                    <input type="text" id="receiver_name" name="receiver_name">
                </p>

            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    }

    // Observar qualquer mudança no DOM (modal abre via AJAX)
    const observer = new MutationObserver(() => {
        injectAPFieldsIntoModal();
    });

    observer.observe(document.body, { childList: true, subtree: true });

    // Primeira tentativa
    injectAPFieldsIntoModal();

})(jQuery);
</script>
<?php
});

add_action( 'wp_head', function() {
    ?>
    <style>
        /* modal PrettyPhoto — preto mais claro */
        .pp_pic_holder.pp_woocommerce,
        .pp_content_container,
        .pp_content {
            background: #141414 !important;
            color: #f2f2f2 !important;
            border-radius: 10px !important;
        }

        .pp_woocommerce *,
        .pp_woocommerce label,
        .pp_woocommerce h3,
        .pp_woocommerce .woocommerce-input-wrapper {
            color: #f2f2f2 !important;
        }

        .pp_woocommerce input,
        .pp_woocommerce select,
        .pp_woocommerce textarea {
            background: #1a1a1a !important;
            color: #f2f2f2 !important;
            border: 1px solid #333 !important;
        }

        .pp_woocommerce input[type="radio"] {
            accent-color: #f2f2f2 !important;
            width: auto !important;
            height: auto !important;
            transform: scale(1.05);
            margin-right: 6px;
        }

        .pp_woocommerce .ap-radio label {
            margin-right: 12px !important;
        }

        /* botão salvar */
        .pp_woocommerce #ywcmas_save_address,
        .pp_woocommerce .edit-address input[type="submit"] {
            margin-top: 30px !important;
            padding: 10px 18px !important;
            background: #1a1a1a !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            border-radius: 6px !important;
        }

        /* impedir margens gigantes injetadas */
        .pp_woocommerce p { margin-top: 0 !important; }

        /* overlay escuro */
        .pp_overlay { background: rgba(0,0,0,0.75) !important; }

        /* extras escondidos inicialmente — mas só no checkout */
        form.checkout .access-point-extra { display: none; }
    </style>
    <?php
});



/* ============================================================
 * 3) JS — SEU toggle completo (checkout + modal + AJAX)
 * ============================================================ */

add_action( 'wp_footer', function() {
    ?>
    <script>
    (function($){

        function toggleAPWithinForm($form){

            let $radios = $form.find('input[name="shipping_is_access_point"], input[name="is_access_point"]');
            if (!$radios.length) return;

            $radios.each(function(){
                let name = $(this).attr('name');
                let $checked = $form.find('input[name="'+name+'"]:checked');
                let val = $checked.val();

                let show = (val === 'yes');

                $form.find('.access-point-extra').each(function(){
                    if (show) $(this).slideDown(120);
                    else $(this).slideUp(120);
                });
            });
        }

        // inicializa em todos forms ao carregar
        $('form').each(function(){
            toggleAPWithinForm($(this));
        });

        // quando clicar no radio
        $(document).on('change', 'input[name="shipping_is_access_point"], input[name="is_access_point"]', function(){
            toggleAPWithinForm($(this).closest('form'));
        });

        // quando PrettyPhoto abrir o modal
        $(document).on('click', '.pp_open, .pp_pic_holder', function(){
            setTimeout(() => {
                $('.pp_woocommerce form').each(function(){
                    toggleAPWithinForm($(this));
                });
            }, 180);
        });

        // quando YITH recarregar via AJAX
        $(document).ajaxComplete(function(){
            $('form').each(function(){
                toggleAPWithinForm($(this));
            });
        });

    })(jQuery);
    </script>
    <?php
});
