<?php
/* --- SHOW FIELDS IN ADMIN ORDER (READ-ONLY) --- */
add_action( 'woocommerce_admin_order_data_after_shipping_address', function( $order ) {
    if ( ! $order instanceof WC_Order ) return;

    $ap  = $order->get_meta( 'shipping_is_access_point', true );
    $apn = $order->get_meta( 'shipping_access_point_name', true );
    $rv  = $order->get_meta( 'shipping_receiver_name', true );

    echo '<div style="background: #f8f8f8; padding: 10px; margin-top: 10px; border: 1px solid #ddd;">';
    echo '<h4>Access Point Information</h4>';
    echo '<p><strong>Access Point?</strong> ' . ( $ap === 'yes' ? 'Yes' : 'No' ) . '</p>';

    if ( $ap === 'yes' ) {
        if ( $apn ) echo '<p><strong>Access Point / Business:</strong> ' . esc_html( $apn ) . '</p>';
        if ( $rv ) echo '<p><strong>Receiver:</strong> ' . esc_html( $rv ) . '</p>';
    }
    echo '</div>';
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
