<?php
/**
 * Procesamiento AJAX del formulario de reservas y validaciones.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Manejar el envío del formulario de reserva mediante AJAX.
 */
function nudo_ajax_submit_reserva() {
    // 1. Verificar Nonce por seguridad
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'nudo_reserva_nonce' ) ) {
        wp_send_json_error( array( 'message' => __( 'Error de seguridad. Recarga la página e inténtalo de nuevo.', 'restaurante-elegante' ) ) );
    }

    // 2. Honeypot anti-spam (el campo debe estar vacío)
    if ( ! empty( $_POST['website_hp'] ) ) {
        // Simular éxito para despistar al bot, pero no hacer nada en la base de datos
        wp_send_json_success( array( 'message' => __( 'Reserva solicitada correctamente.', 'restaurante-elegante' ) ) );
    }

    // 3. Control de spam por IP (Máximo 3 reservas por hora por IP)
    $ip = nudo_get_client_ip();
    $transient_key = 'nudo_limit_' . md5( $ip );
    $request_count = get_transient( $transient_key );

    if ( $request_count === false ) {
        set_transient( $transient_key, 1, HOUR_IN_SECONDS );
    } elseif ( $request_count >= 3 ) {
        wp_send_json_error( array( 'message' => __( 'Has realizado demasiados intentos de reserva. Por favor, inténtalo de nuevo más tarde.', 'restaurante-elegante' ) ) );
    } else {
        set_transient( $transient_key, $request_count + 1, HOUR_IN_SECONDS );
    }

    // 4. Recoger y sanitizar campos
    $nombre      = sanitize_text_field( $_POST['nombre'] );
    $email       = sanitize_email( $_POST['email'] );
    $telefono    = sanitize_text_field( $_POST['telefono'] );
    $fecha       = sanitize_text_field( $_POST['fecha'] );
    $hora        = sanitize_text_field( $_POST['hora'] );
    $comensales  = absint( $_POST['comensales'] );
    $comentarios = sanitize_textarea_field( $_POST['comentarios'] );
    $privacidad  = isset( $_POST['privacidad'] ) ? true : false;

    // 5. Validaciones del Servidor
    if ( empty( $nombre ) || empty( $email ) || empty( $telefono ) || empty( $fecha ) || empty( $hora ) || empty( $comensales ) ) {
        wp_send_json_error( array( 'message' => __( 'Por favor, rellena todos los campos obligatorios.', 'restaurante-elegante' ) ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'Por favor, introduce una dirección de correo electrónico válida.', 'restaurante-elegante' ) ) );
    }

    if ( ! $privacidad ) {
        wp_send_json_error( array( 'message' => __( 'Debes aceptar la Política de Privacidad para poder realizar la reserva.', 'restaurante-elegante' ) ) );
    }

    // Validar fecha futura
    $hoy = date( 'Y-m-d' );
    if ( $fecha < $hoy ) {
        wp_send_json_error( array( 'message' => __( 'La fecha seleccionada no puede ser anterior al día de hoy.', 'restaurante-elegante' ) ) );
    }

    // Validar antelación mínima (ej. 2 horas si reserva para hoy)
    if ( $fecha === $hoy ) {
        $hora_actual = current_time( 'H:i' );
        $timestamp_actual = strtotime( $hora_actual );
        $timestamp_reserva = strtotime( $hora );
        
        // Diferencia en segundos menor a 2 horas (7200 segundos)
        if ( ( $timestamp_reserva - $timestamp_actual ) < 7200 ) {
            wp_send_json_error( array( 'message' => __( 'Las reservas online deben realizarse con al menos 2 horas de antelación. Para reservas de última hora por favor llámanos.', 'restaurante-elegante' ) ) );
        }
    }

    // Validar rango de horas del restaurante (13:00 a 16:00 o 20:00 a 23:30)
    $timestamp_hora = strtotime( $hora );
    $almuerzo_inicio = strtotime( '13:00' );
    $almuerzo_fin    = strtotime( '16:00' );
    $cena_inicio     = strtotime( '20:00' );
    $cena_fin        = strtotime( '23:30' );

    $es_valido_almuerzo = ( $timestamp_hora >= $almuerzo_inicio && $timestamp_hora <= $almuerzo_fin );
    $es_valido_cena     = ( $timestamp_hora >= $cena_inicio && $timestamp_hora <= $cena_fin );

    if ( ! $es_valido_almuerzo && ! $es_valido_cena ) {
        wp_send_json_error( array( 'message' => __( 'El restaurante está cerrado en el horario seleccionado. Nuestro horario de cocina es de 13:00 a 16:00 y de 20:00 a 23:30.', 'restaurante-elegante' ) ) );
    }

    // Validar límite de comensales (máximo 10 personas para reserva online)
    if ( $comensales > 10 ) {
        wp_send_json_error( array( 'message' => __( 'Para reservas de más de 10 comensales, por favor ponte en contacto directamente con nosotros por teléfono.', 'restaurante-elegante' ) ) );
    }

    // 6. Generar token único para confirmación/cancelación
    $token_confirmacion = wp_generate_password( 32, false );

    // 7. Preparar e insertar en base de datos
    $reserva_data = array(
        'nombre'             => $nombre,
        'email'              => $email,
        'telefono'           => $telefono,
        'fecha'              => $fecha,
        'hora'               => $hora,
        'comensales'         => $comensales,
        'comentarios'        => $comentarios,
        'estado'             => 'pendiente',
        'token_confirmacion' => $token_confirmacion,
        'ip_origen'          => $ip,
    );

    $insert_id = nudo_insertar_reserva( $reserva_data );

    if ( $insert_id ) {
        // 8. Enviar correos
        nudo_enviar_emails_reserva( $insert_id, $reserva_data );
        wp_send_json_success( array( 'message' => __( 'Reserva solicitada correctamente. Te hemos enviado un email para la confirmación de la mesa.', 'restaurante-elegante' ) ) );
    } else {
        wp_send_json_error( array( 'message' => __( 'Hubo un error al guardar tu reserva. Por favor, inténtalo de nuevo por teléfono.', 'restaurante-elegante' ) ) );
    }
}
add_action( 'wp_ajax_nudo_submit_reserva', 'nudo_ajax_submit_reserva' );
add_action( 'wp_ajax_nopriv_nudo_submit_reserva', 'nudo_ajax_submit_reserva' );

/**
 * Obtener la IP real del cliente.
 *
 * @return string
 */
function nudo_get_client_ip() {
    $ipaddress = '';
    if ( isset( $_SERVER['HTTP_CLIENT_IP'] ) ) {
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    } elseif ( isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif ( isset( $_SERVER['HTTP_X_FORWARDED'] ) ) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    } elseif ( isset( $_SERVER['HTTP_FORWARDED_FOR'] ) ) {
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    } elseif ( isset( $_SERVER['HTTP_FORWARDED'] ) ) {
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    } elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    } else {
        $ipaddress = '127.0.0.1';
    }
    return sanitize_text_field( $ipaddress );
}
