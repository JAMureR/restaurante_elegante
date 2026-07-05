<?php
/**
 * Envío de correos electrónicos y plantillas HTML para reservas.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Enviar los correos iniciales tras registrar una solicitud de reserva.
 *
 * @param int   $reserva_id   ID de la reserva.
 * @param array $reserva_data Datos de la reserva.
 */
function nudo_enviar_emails_reserva( $reserva_id, $reserva_data ) {
    // Configurar cabeceras para emails en HTML
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
    );

    // Obtener URLs para la cancelación/confirmación por parte del cliente
    $home_url = home_url( '/' );
    $url_cancelar = add_query_arg( array(
        'nudo_action' => 'cancelar_reserva',
        'token'       => $reserva_data['token_confirmacion'],
    ), $home_url );

    $site_title = get_bloginfo( 'name' );

    // --- EMAIL AL CLIENTE ---
    $asunto_cliente = sprintf( __( 'Solicitud de reserva recibida — %s', 'restaurante-elegante' ), $site_title );
    $mensaje_cliente = nudo_get_email_template(
        __( 'Solicitud en proceso', 'restaurante-elegante' ),
        sprintf( __( 'Hola %s,', 'restaurante-elegante' ), esc_html( $reserva_data['nombre'] ) ),
        array(
            __( 'Hemos recibido tu solicitud de mesa y estamos comprobando la disponibilidad. Te enviaremos un correo tan pronto como esté confirmada.', 'restaurante-elegante' ),
            '<strong>' . __( 'Detalles de la Reserva:', 'restaurante-elegante' ) . '</strong>',
            '• ' . __( 'Fecha:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['fecha'] ),
            '• ' . __( 'Hora:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['hora'] ),
            '• ' . __( 'Comensales:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['comensales'] ),
            '• ' . __( 'Peticiones especiales:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['comentarios'] ? $reserva_data['comentarios'] : 'Ninguna' ),
        ),
        sprintf( '<a href="%s" class="btn-email">%s</a>', esc_url( $url_cancelar ), __( 'Cancelar Reserva', 'restaurante-elegante' ) )
    );

    wp_mail( $reserva_data['email'], $asunto_cliente, $mensaje_cliente, $headers );

    // --- EMAIL AL RESTAURANTE (ADMIN) ---
    $admin_email = get_option( 'admin_email' );
    $asunto_admin = sprintf( __( '[NUEVA RESERVA] %s — %s comensales', 'restaurante-elegante' ), esc_html( $reserva_data['nombre'] ), esc_html( $reserva_data['comensales'] ) );
    
    $admin_panel_url = admin_url( 'admin.php?page=nudo-reservas' );
    $mensaje_admin = nudo_get_email_template(
        __( 'Nueva Reserva Pendiente', 'restaurante-elegante' ),
        __( 'Nueva solicitud recibida:', 'restaurante-elegante' ),
        array(
            '• ' . __( 'Cliente:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['nombre'] ),
            '• ' . __( 'Email:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['email'] ),
            '• ' . __( 'Teléfono:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['telefono'] ),
            '• ' . __( 'Fecha:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['fecha'] ),
            '• ' . __( 'Hora:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['hora'] ),
            '• ' . __( 'Comensales:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['comensales'] ),
            '• ' . __( 'Peticiones:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['comentarios'] ),
            '• ' . __( 'IP origen:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva_data['ip_origen'] ),
        ),
        sprintf( '<a href="%s" class="btn-email">%s</a>', esc_url( $admin_panel_url ), __( 'Gestionar Reservas', 'restaurante-elegante' ) )
    );

    wp_mail( $admin_email, $asunto_admin, $mensaje_admin, $headers );
}

/**
 * Enviar email al cambiar el estado de la reserva.
 *
 * @param int    $reserva_id
 * @param string $nuevo_estado
 */
function nudo_enviar_email_cambio_estado( $reserva_id, $nuevo_estado ) {
    $reserva = nudo_obtener_reserva_por_id( $reserva_id );
    if ( ! $reserva ) {
        return;
    }

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
    );

    $site_title = get_bloginfo( 'name' );

    if ( $nuevo_estado === 'confirmada' ) {
        $asunto = sprintf( __( '¡Mesa confirmada! — %s', 'restaurante-elegante' ), $site_title );
        $mensaje = nudo_get_email_template(
            __( '¡Tu reserva ha sido confirmada!', 'restaurante-elegante' ),
            sprintf( __( 'Hola %s,', 'restaurante-elegante' ), esc_html( $reserva->nombre ) ),
            array(
                __( 'Nos complace informarte de que tu reserva ha sido confirmada y tenemos todo listo para recibirte.', 'restaurante-elegante' ),
                '<strong>' . __( 'Resumen de la Reserva:', 'restaurante-elegante' ) . '</strong>',
                '• ' . __( 'Fecha:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva->fecha ),
                '• ' . __( 'Hora:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva->hora ),
                '• ' . __( 'Comensales:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva->comensales ),
                __( '¡Te esperamos para hacerte disfrutar de una experiencia única!', 'restaurante-elegante' )
            ),
            sprintf( '<a href="%s" class="btn-email">%s</a>', esc_url( home_url( '/' ) ), __( 'Visitar Web', 'restaurante-elegante' ) )
        );
        wp_mail( $reserva->email, $asunto, $mensaje, $headers );
    } elseif ( $nuevo_estado === 'cancelada' ) {
        $asunto = sprintf( __( 'Reserva cancelada — %s', 'restaurante-elegante' ), $site_title );
        $mensaje = nudo_get_email_template(
            __( 'Tu reserva ha sido cancelada', 'restaurante-elegante' ),
            sprintf( __( 'Hola %s,', 'restaurante-elegante' ), esc_html( $reserva->nombre ) ),
            array(
                __( 'Te confirmamos que la reserva indicada a continuación ha sido cancelada correctamente.', 'restaurante-elegante' ),
                '<strong>' . __( 'Detalles de la Reserva:', 'restaurante-elegante' ) . '</strong>',
                '• ' . __( 'Fecha:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva->fecha ),
                '• ' . __( 'Hora:', 'restaurante-elegante' ) . ' ' . esc_html( $reserva->hora ),
                __( 'Esperamos poder atenderte en otra ocasión.', 'restaurante-elegante' )
            ),
            sprintf( '<a href="%s" class="btn-email">%s</a>', esc_url( home_url( '/' ) ), __( 'Volver a Reservar', 'restaurante-elegante' ) )
        );
        wp_mail( $reserva->email, $asunto, $mensaje, $headers );
    }
}

/**
 * Plantilla HTML de email común.
 *
 * @param string $titulo    Título del bloque principal.
 * @param string $saludo    Saludo o primera línea.
 * @param array  $parrafos  Lista de párrafos o detalles.
 * @param string $cta_html  Código HTML del botón opcional.
 * @return string HTML final del correo.
 */
function nudo_get_email_template( $titulo, $saludo, $parrafos, $cta_html = '' ) {
    $color_bg = '#0b0b0b';
    $color_surface = '#121212';
    $color_primary = '#d4af37';
    $color_text = '#f5f5f5';
    $color_muted = '#a0a0a0';
    $color_border = '#2c2c2c';

    $mensaje = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . esc_html( $titulo ) . '</title>
        <style>
            body { background-color: ' . $color_bg . '; color: ' . $color_text . '; font-family: Arial, sans-serif; margin: 0; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background-color: ' . $color_surface . '; border: 1px solid ' . $color_border . '; padding: 30px; border-radius: 4px; }
            .header { text-align: center; border-bottom: 1px solid ' . $color_border . '; padding-bottom: 20px; margin-bottom: 20px; }
            .logo { font-size: 24px; font-weight: bold; color: ' . $color_primary . '; letter-spacing: 2px; text-transform: uppercase; }
            .title { color: ' . $color_primary . '; font-size: 20px; margin-bottom: 20px; font-weight: normal; border-bottom: 1px dotted ' . $color_border . '; padding-bottom: 10px; }
            .content { line-height: 1.6; font-size: 14px; }
            .paragraph { margin-bottom: 15px; }
            .btn-email { display: inline-block; background-color: transparent; border: 1px solid ' . $color_primary . '; color: ' . $color_primary . ' !important; text-decoration: none; padding: 10px 20px; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin-top: 20px; border-radius: 2px; }
            .btn-email:hover { background-color: ' . $color_primary . '; color: ' . $color_bg . ' !important; }
            .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid ' . $color_border . '; font-size: 11px; color: ' . $color_muted . '; text-align: center; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <span class="logo">' . esc_html( get_bloginfo( 'name' ) ) . '</span>
            </div>
            <div class="content">
                <h2 class="title">' . esc_html( $titulo ) . '</h2>
                <p class="paragraph"><strong>' . esc_html( $saludo ) . '</strong></p>';
                
                foreach ( $parrafos as $p ) {
                    $mensaje .= '<p class="paragraph">' . wp_kses_post( $p ) . '</p>';
                }

                if ( ! empty( $cta_html ) ) {
                    $mensaje .= '<div style="text-align: center;">' . $cta_html . '</div>';
                }

    $mensaje .= '
            </div>
            <div class="footer">
                <p>&copy; ' . date( 'Y' ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . '. ' . __( 'Todos los derechos reservados.', 'restaurante-elegante' ) . '</p>
            </div>
        </div>
    </body>
    </html>';

    return $mensaje;
}

/**
 * Escuchar cancelaciones por parte del cliente mediante parámetros URL.
 */
function nudo_procesar_cancelacion_url() {
    if ( isset( $_GET['nudo_action'] ) && $_GET['nudo_action'] === 'cancelar_reserva' && isset( $_GET['token'] ) ) {
        $token = sanitize_text_field( $_GET['token'] );
        $reserva = nudo_obtener_reserva_por_token( $token );

        if ( $reserva ) {
            if ( $reserva->estado !== 'cancelada' ) {
                nudo_actualizar_estado_reserva( $reserva->id, 'cancelada' );
                nudo_enviar_email_cambio_estado( $reserva->id, 'cancelada' );
            }
            
            // Mostrar pantalla de confirmación sutil
            wp_die(
                '<div style="text-align:center; padding: 50px; background:#0b0b0b; color:#f5f5f5; font-family: sans-serif; border: 1px solid #2c2c2c; max-width: 500px; margin: 100px auto; border-radius:4px;">
                    <h1 style="color:#d4af37; font-weight: normal; letter-spacing:1px;">Reserva Cancelada</h1>
                    <p style="color:#a0a0a0; margin: 20px 0 30px;">Tu reserva para el día ' . esc_html( $reserva->fecha ) . ' a las ' . esc_html( $reserva->hora ) . ' ha sido cancelada correctamente.</p>
                    <a href="' . esc_url( home_url( '/' ) ) . '" style="border: 1px solid #d4af37; color: #d4af37; text-decoration:none; padding: 10px 20px; font-size:12px; text-transform:uppercase; letter-spacing: 1px;">Volver a la Web</a>
                </div>',
                __( 'Reserva Cancelada', 'restaurante-elegante' ),
                array( 'response' => 200 )
            );
        } else {
            wp_die( __( 'El enlace de cancelación no es válido o ha expirado.', 'restaurante-elegante' ), __( 'Error', 'restaurante-elegante' ), array( 'response' => 400 ) );
        }
    }
}
add_action( 'init', 'nudo_procesar_cancelacion_url' );
