<?php
/**
 * Gestión de la base de datos para el sistema de reservas.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Retornar el nombre completo de la tabla de reservas.
 *
 * @return string
 */
function nudo_get_reservas_table_name() {
    global $wpdb;
    return $wpdb->prefix . 'nudo_reservas';
}

/**
 * Crear la tabla de reservas en la base de datos al activar el tema.
 */
function nudo_crear_tabla_reservas() {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        nombre varchar(120) NOT NULL,
        email varchar(190) NOT NULL,
        telefono varchar(30) NOT NULL,
        fecha date NOT NULL,
        hora time NOT NULL,
        comensales smallint(5) NOT NULL,
        comentarios text DEFAULT NULL,
        estado enum('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'pendiente',
        token_confirmacion varchar(64) NOT NULL DEFAULT '',
        creado_en datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        ip_origen varchar(45) NOT NULL,
        PRIMARY KEY  (id),
        KEY email (email),
        KEY fecha (fecha),
        KEY token_confirmacion (token_confirmacion)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_switch_theme', 'nudo_crear_tabla_reservas' );

// También asegurar la creación si la tabla no existe al cargar el admin
add_action( 'admin_init', function() {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();
    if ( $wpdb->get_var( "SHOW TABLES LIKE '$table_name'" ) !== $table_name ) {
        nudo_crear_tabla_reservas();
    }
} );

/**
 * Función para insertar una nueva reserva.
 *
 * @param array $data Datos de la reserva.
 * @return int|bool ID de la reserva insertada o false en caso de error.
 */
function nudo_insertar_reserva( $data ) {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();

    $inserted = $wpdb->insert(
        $table_name,
        array(
            'nombre'             => $data['nombre'],
            'email'              => $data['email'],
            'telefono'           => $data['telefono'],
            'fecha'              => $data['fecha'],
            'hora'               => $data['hora'],
            'comensales'         => (int) $data['comensales'],
            'comentarios'        => $data['comentarios'],
            'estado'             => isset( $data['estado'] ) ? $data['estado'] : 'pendiente',
            'token_confirmacion' => $data['token_confirmacion'],
            'ip_origen'          => $data['ip_origen'],
        ),
        array( '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s' )
    );

    if ( $inserted ) {
        return $wpdb->insert_id;
    }

    return false;
}

/**
 * Cambiar el estado de una reserva.
 *
 * @param int $id ID de la reserva.
 * @param string $nuevo_estado Nuevo estado ('pendiente', 'confirmada', 'cancelada').
 * @return bool
 */
function nudo_actualizar_estado_reserva( $id, $nuevo_estado ) {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();

    if ( ! in_array( $nuevo_estado, array( 'pendiente', 'confirmada', 'cancelada' ) ) ) {
        return false;
    }

    $updated = $wpdb->update(
        $table_name,
        array( 'estado' => $nuevo_estado ),
        array( 'id' => (int) $id ),
        array( '%s' ),
        array( '%d' )
    );

    return $updated !== false;
}

/**
 * Buscar una reserva por su ID.
 *
 * @param int $id
 * @return object|null
 */
function nudo_obtener_reserva_por_id( $id ) {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();
    return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE id = %d", $id ) );
}

/**
 * Buscar una reserva por su token de confirmación.
 *
 * @param string $token
 * @return object|null
 */
function nudo_obtener_reserva_por_token( $token ) {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();
    return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE token_confirmacion = %s", $token ) );
}
