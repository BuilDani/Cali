/* ============================================================
 * 1) CAMPOS Access Point (Checkout normal)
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

add_filter( 'woocommerce_shipping_fields', 'dani_add_accesspoint_fields', 10, 2 );



/* ============================================================
 * 2) CSS do modal PrettyPhoto
 * ============================================================ */
add_action( 'wp_head', function() {
?>
<style>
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
        transform: scale(1.05);
        margin-right: 6px;
    }

    .pp_woocommerce .ap-radio label {
        margin-right: 12px !important;
    }

    .pp_woocommerce #ywcmas_save_address,
    .pp_woocommerce .edit-address input[type="submit"] {
        margin-top: 30px !important;
        padding: 10px 18px !important;
        background: #1a1a1a !important;
        color: #fff !important;
        border: 1px solid #333 !important;
        border-radius: 6px !important;
    }

    .pp_woocommerce p { margin-top: 0 !important; }

    .pp_overlay { background: rgba(0,0,0,0.75) !important; }

    form.checkout .access-point-extra { display: none; }
</style>
<?php
});



/* ============================================================
 * 3) TOGGLE dos campos no checkout normal
 * ============================================================ */

add_action( 'wp_footer', function() {
?>
<script>
(function($){

    function toggleAPWithinForm($form){

        let $radios = $form.find('input[name="shipping_is_access_point"], input[name="is_access_point"]');
        if (!$radios.length) return;

        let $checked = $radios.filter(':checked');
        let val = $checked.val();
        let show = (val === 'yes');

        $form.find('.access-point-extra').each(function(){
            if (show) $(this).slideDown(120);
            else $(this).slideUp(120);
        });
    }

    $('form').each(function(){ toggleAPWithinForm($(this)); });

    $(document).on('change', 'input[name="shipping_is_access_point"], input[name="is_access_point"]', function(){
        toggleAPWithinForm($(this).closest('form'));
    });

})(jQuery);
</script>
<?php
});



/* ============================================================
 * 4) INJETAR CAMPOS NO MODAL YITH USANDO EVENTO DO PRETTYPHOTO
 * ============================================================ */
/* ============================================================
 * 4) INJETAR CAMPOS NO MODAL YITH — VERSÃO ROBUSTA COM LOGS
 * ============================================================ */
add_action('wp_footer', function () {
?>
<script>
(function($){
    // helper: tenta achar o wrapper do form dentro do modal
    function findWrapperInModal(modal){
        if (!modal || !modal.length) return null;
        // tentativas de seletor (fallbacks)
        const candidates = [
            '.woocommerce-address-fields__field-wrapper',
            '.woocommerce-address-fields',
            '.woocommerce-shipping-fields',
            'form'
        ];
        for (const sel of candidates){
            const w = modal.find(sel);
            if (w.length) return w;
        }
        return null;
    }

    function injectAPFieldsIntoModal(modal){
        try {
            if (typeof modal === 'undefined' || modal === null) {
                modal = $('.pp_pic_holder.pp_woocommerce:visible');
            }
            if (!modal.length) {
                console.log('[AP] inject: nenhum modal visível encontrado.');
                return;
            }

            const wrapper = findWrapperInModal(modal);
            if (!wrapper || !wrapper.length) {
                console.log('[AP] inject: wrapper não encontrado dentro do modal — procurando mais fundo.');
                // tenta injetar dentro de pp_content (último recurso)
                const ppcontent = modal.find('.pp_content, .pp_content_container');
                if (!ppcontent.length) {
                    console.log('[AP] inject: pp_content também não encontrado. Abort.');
                    return;
                }
                // usar ppcontent como wrapper
                wrapper = ppcontent;
            }

            // evita duplicar
            if (wrapper.find('input[name="access_point_name"]').length) {
                console.log('[AP] inject: campos já injetados — nada a fazer.');
                return;
            }

            const html = `
                <p class="form-row form-row-wide access-point-extra" id="access_point_name_field">
                    <label for="access_point_name">Access Point Name <span class="optional">(optional)</span></label>
                    <input type="text" class="input-text" name="access_point_name" id="access_point_name">
                </p>

                <p class="form-row form-row-wide access-point-extra" id="receiver_name_field">
                    <label for="receiver_name">Receiver Name <span class="optional">(optional)</span></label>
                    <input type="text" class="input-text" name="receiver_name" id="receiver_name">
                </p>
            `;

            wrapper.append(html);
            console.log('[AP] inject: campos injetados com sucesso.');

            // adicionar toggle localmente dentro do modal (escuta mudanças no radio lá)
            modal.find('input[name="is_access_point"], input[name="shipping_is_access_point"]').on('change.ap_toggle', function(){
                const $form = $(this).closest('form').length ? $(this).closest('form') : wrapper;
                const val = $(this).filter(':checked').val();
                const show = (val === 'yes');
                $form.find('.access-point-extra').each(function(){
                    if (show) $(this).slideDown(120);
                    else $(this).slideUp(120);
                });
            });

            // Forçar estado inicial baseado no radio (caso já venha marcado)
            modal.find('input[name="is_access_point"], input[name="shipping_is_access_point"]').each(function(){
                if ($(this).is(':checked')) $(this).trigger('change.ap_toggle');
            });

        } catch (err) {
            console.error('[AP] inject: erro ao injetar campos', err);
        }
    }

    // 1) Fallback: ouvir clique no botão Edit (mantém compatibilidade)
    $(document).on('click', '.ywcmas_shipping_address_button_edit', function(){
        console.log('[AP] clique em Edit detectado — aguardando AJAX/modal...');
        // caso o ajax seja síncrono/interno, manter tentativa atrasada
        setTimeout(function(){ injectAPFieldsIntoModal(); }, 450);
    });

    // 2) Melhor: escutar ajaxComplete e filtrar pelo action do admin-ajax
    $(document).ajaxComplete(function(event, xhr, settings){
        try {
            const url = settings && settings.url ? settings.url : '';
            // detectar o request do YITH que carrega o formulário
            if (url.indexOf('ywcmas_shipping_address_form') !== -1 || url.indexOf('action=ywcmas_shipping_address_form') !== -1) {
                console.log('[AP] ajaxComplete detectado para ywcmas_shipping_address_form — injetando...');
                // dar um pouquinho de tempo pro PrettyPhoto ou DOM completar
                setTimeout(function(){ injectAPFieldsIntoModal(); }, 80);
            }
        } catch(e) { console.error('[AP] erro no ajaxComplete handler', e); }
    });

    // 3) Tentar também com evento pp_open (caso seja suportado)
    $(document).on('pp_open', function(){
        console.log('[AP] evento pp_open detectado — injetando...');
        setTimeout(function(){ injectAPFieldsIntoModal(); }, 40);
    });

    // 4) utilitário: caso você queira forçar via console -> window.injectAPFieldsIntoModal()
    window.injectAPFieldsIntoModal = function(){ injectAPFieldsIntoModal(); };

    console.log('[AP] script carregado — pronto para injetar.');

})(jQuery);
</script>
<?php
});
