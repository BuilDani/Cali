
/* Admin: radios reais, inputs condicionais, move antes do Shipping Email e salva */

/* Render view (non-editable) + editable (only on edit mode) */
add_action( 'woocommerce_admin_order_data_after_shipping_address', function( $order ) {

    if ( ! $order instanceof WC_Order ) return;

    $ap  = $order->get_meta( 'shipping_is_access_point', true );
    $apn = $order->get_meta( 'shipping_access_point_name', true );
    $rv  = $order->get_meta( 'shipping_receiver_name', true );

    // Container (we'll move it before shipping email via JS when in admin)
    echo '<div id="wc-custom-access-point" class="wc-custom-access-point" style="margin-top:12px; padding-top:10px; border-top:1px solid #e1e1e1">';

    // If we are in edit mode, show radios + inputs (editable)
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'edit' ) {

        // Radios
        $ap = $ap === '' ? 'no' : $ap;
        echo '<p style="margin:0 0 8px 0;"><strong>Access Point?</strong></p>';
        echo '<p style="margin:0 0 10px 0;">';
            echo '<label style="margin-right:12px; display:inline-flex; align-items:center; gap:6px;">';
                echo '<input type="radio" name="shipping_is_access_point" value="no" ' . checked( $ap, 'no', false ) . '> No';
            echo '</label>';
            echo '<label style="display:inline-flex; align-items:center; gap:6px;">';
                echo '<input type="radio" name="shipping_is_access_point" value="yes" ' . checked( $ap, 'yes', false ) . '> Yes';
            echo '</label>';
        echo '</p>';

        // Fields container (shown only if yes)
        $display = $ap === 'yes' ? '' : 'style="display:none;"';
        echo '<div id="wc-ap-fields" ' . $display . '>';

            // Access point name
            echo '<p class="form-field form-field-wide" style="margin:6px 0;">';
            echo '<label for="shipping_access_point_name"><strong>Access Point / Business Name</strong></label><br>';
            echo '<input type="text" name="shipping_access_point_name" id="shipping_access_point_name" value="' . esc_attr( $apn ) . '" style="width:95%; max-width:520px; padding:6px 8px;">';
            echo '</p>';

            // Receiver name
            echo '<p class="form-field form-field-wide" style="margin:6px 0 12px 0;">';
            echo '<label for="shipping_receiver_name"><strong>Receiver Name</strong></label><br>';
            echo '<input type="text" name="shipping_receiver_name" id="shipping_receiver_name" value="' . esc_attr( $rv ) . '" style="width:95%; max-width:520px; padding:6px 8px;">';
            echo '</p>';

        echo '</div>';

    } else {
        // View mode (not editable) — only show text
        echo '<p style="margin:0 0 6px 0;"><strong>Access Point?</strong> ' . ( $ap === 'yes' ? 'Yes' : 'No' ) . '</p>';
        if ( $ap === 'yes' ) {
            if ( $apn ) echo '<p style="margin:0 0 4px 0;"><strong>Access Point / Business:</strong> ' . esc_html( $apn ) . '</p>';
            if ( $rv )  echo '<p style="margin:0 0 8px 0;"><strong>Receiver:</strong> ' . esc_html( $rv ) . '</p>';
        }
    }

    echo '</div>';

    // JS to toggle inputs & move container before shipping email field
    if ( is_admin() ) {
        ?>
        <script>
        jQuery(function($){
            // Move the custom block before the shipping email input if exists
            var $block = $('#wc-custom-access-point');
            if($block.length){
                // prefer input[name="shipping_email"] as anchor
                var $emailInput = $('input[name="shipping_email"]');
                if($emailInput.length){
                    // find closest paragraph wrapper and insert before it
                    var $emailP = $emailInput.closest('p');
                    if($emailP.length){
                        $block.insertBefore($emailP);
                    } else {
                        // fallback: find label containing "Shipping Email" (in case structure differs)
                        var $label = $("label:contains('Shipping Email')");
                        if($label.length){
                            $label.closest('p').before($block);
                        }
                    }
                } else {
                    // fallback: try to find any field with 'Shipping Email' text
                    var $label2 = $("label:contains('Shipping Email')");
                    if($label2.length){
                        $label2.closest('p').before($block);
                    }
                }
            }

            // Toggle ap fields when radios change (only in edit mode)
            $(document).on('change', 'input[name="shipping_is_access_point"]', function(){
                if($(this).val() === 'yes'){
                    $('#wc-ap-fields').slideDown();
                } else {
                    $('#wc-ap-fields').slideUp();
                }
            });
        });
        </script>
        <style>
            #wc-custom-access-point input[type="radio"]{ transform:scale(1.05); margin-right:6px; }
            #wc-custom-access-point input[type="text"]{ box-sizing:border-box; }
        </style>
        <?php
    }
});

/* Save meta when order is updated in admin */
add_action( 'woocommerce_process_shop_order_meta', function( $order_id ){
    if ( ! current_user_can( 'edit_shop_orders', $order_id ) ) return;

    $ap  = isset( $_POST['shipping_is_access_point'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_is_access_point'] ) ) : 'no';
    $apn = isset( $_POST['shipping_access_point_name'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_access_point_name'] ) ) : '';
    $rv  = isset( $_POST['shipping_receiver_name'] ) ? sanitize_text_field( wp_unslash( $_POST['shipping_receiver_name'] ) ) : '';

    update_post_meta( $order_id, 'shipping_is_access_point', $ap );

    if ( $ap === 'yes' ) {
        update_post_meta( $order_id, 'shipping_access_point_name', $apn );
        update_post_meta( $order_id, 'shipping_receiver_name', $rv );
    } else {
        // clear if no
        update_post_meta( $order_id, 'shipping_access_point_name', '' );
        update_post_meta( $order_id, 'shipping_receiver_name', '' );
    }
});
