<?php
/**
 * Panel de administración de reservas en WordPress (wp-admin).
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Añadir menú de administración de Reservas.
 */
function nudo_reservas_menu() {
    add_menu_page(
        __( 'Gestión de Reservas', 'restaurante-elegante' ),
        __( 'Reservas', 'restaurante-elegante' ),
        'manage_options',
        'nudo-reservas',
        'nudo_reservas_page_callback',
        'dashicons-calendar-alt',
        25
    );
}
add_action( 'admin_menu', 'nudo_reservas_menu' );

/**
 * Interceptar acciones administrativas de reservas (Confirmar/Cancelar/Eliminar/Exportar).
 */
function nudo_procesar_acciones_admin_reserva() {
    if ( ! is_admin() || ! isset( $_GET['page'] ) || $_GET['page'] !== 'nudo-reservas' ) {
        // Interceptar exportación CSV que no necesariamente requiere cargar la interfaz HTML
        if ( isset( $_GET['nudo_action'] ) && $_GET['nudo_action'] === 'exportar_csv' ) {
            if ( current_user_can( 'manage_options' ) ) {
                nudo_exportar_reservas_csv();
            }
        }
        return;
    }

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( isset( $_GET['nudo_action'] ) && isset( $_GET['id'] ) ) {
        $id = (int) $_GET['id'];
        $action = sanitize_text_field( $_GET['nudo_action'] );

        // Verificar Nonce de seguridad
        if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( $_GET['_wpnonce'], 'nudo_action_' . $id ) ) {
            wp_die( __( 'Verificación de seguridad fallida.', 'restaurante-elegante' ) );
        }

        global $wpdb;
        $table_name = nudo_get_reservas_table_name();

        if ( $action === 'confirmar' ) {
            nudo_actualizar_estado_reserva( $id, 'confirmada' );
            nudo_enviar_email_cambio_estado( $id, 'confirmada' );
            wp_safe_redirect( admin_url( 'admin.php?page=nudo-reservas&msg=confirmed' ) );
            exit;
        } elseif ( $action === 'cancelar' ) {
            nudo_actualizar_estado_reserva( $id, 'cancelada' );
            nudo_enviar_email_cambio_estado( $id, 'cancelada' );
            wp_safe_redirect( admin_url( 'admin.php?page=nudo-reservas&msg=cancelled' ) );
            exit;
        } elseif ( $action === 'eliminar' ) {
            $wpdb->delete( $table_name, array( 'id' => $id ), array( '%d' ) );
            wp_safe_redirect( admin_url( 'admin.php?page=nudo-reservas&msg=deleted' ) );
            exit;
        }
    }
}
add_action( 'admin_init', 'nudo_procesar_acciones_admin_reserva' );

/**
 * Renderizar la página del listado de reservas.
 */
function nudo_reservas_page_callback() {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();

    // Obtener parámetros de filtros y búsquedas
    $paged = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1;
    $limit = 20;
    $offset = ( $paged - 1 ) * $limit;

    $filtro_estado = isset( $_GET['estado'] ) ? sanitize_text_field( $_GET['estado'] ) : '';
    $filtro_fecha  = isset( $_GET['fecha'] ) ? sanitize_text_field( $_GET['fecha'] ) : '';
    $busqueda      = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';

    // Construir la consulta SQL
    $where = array( '1=1' );
    $params = array();

    if ( ! empty( $filtro_estado ) ) {
        $where[] = "estado = %s";
        $params[] = $filtro_estado;
    }

    if ( ! empty( $filtro_fecha ) ) {
        $where[] = "fecha = %s";
        $params[] = $filtro_fecha;
    }

    if ( ! empty( $busqueda ) ) {
        $where[] = "(nombre LIKE %s OR email LIKE %s OR telefono LIKE %s)";
        $like_busqueda = '%' . $wpdb->esc_like( $busqueda ) . '%';
        $params[] = $like_busqueda;
        $params[] = $like_busqueda;
        $params[] = $like_busqueda;
    }

    $where_sql = implode( ' AND ', $where );

    // Contar total de registros
    $count_sql = "SELECT COUNT(*) FROM $table_name WHERE $where_sql";
    if ( ! empty( $params ) ) {
        $total_items = $wpdb->get_var( $wpdb->prepare( $count_sql, $params ) );
    } else {
        $total_items = $wpdb->get_var( $count_sql );
    }

    // Obtener registros paginados
    $select_sql = "SELECT * FROM $table_name WHERE $where_sql ORDER BY fecha ASC, hora ASC LIMIT %d OFFSET %d";
    $query_params = array_merge( $params, array( $limit, $offset ) );
    $items = $wpdb->get_results( $wpdb->prepare( $select_sql, $query_params ) );

    // Calcular paginación
    $total_pages = ceil( $total_items / $limit );

    // Mostrar notificaciones
    $msg = isset( $_GET['msg'] ) ? sanitize_text_field( $_GET['msg'] ) : '';
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline"><?php _e( 'Listado de Reservas', 'restaurante-elegante' ); ?></h1>
        
        <a href="<?php echo esc_url( add_query_arg( 'nudo_action', 'exportar_csv', admin_url( 'admin.php' ) ) ); ?>" class="page-title-action">
            <?php _e( 'Exportar a CSV', 'restaurante-elegante' ); ?>
        </a>

        <?php if ( $msg === 'confirmed' ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php _e( 'La reserva ha sido confirmada y se ha notificado al cliente.', 'restaurante-elegante' ); ?></p></div>
        <?php elseif ( $msg === 'cancelled' ) : ?>
            <div class="notice notice-warning is-dismissible"><p><?php _e( 'La reserva ha sido cancelada y se ha notificado al cliente.', 'restaurante-elegante' ); ?></p></div>
        <?php elseif ( $msg === 'deleted' ) : ?>
            <div class="notice notice-error is-dismissible"><p><?php _e( 'La reserva ha sido eliminada del sistema.', 'restaurante-elegante' ); ?></p></div>
        <?php endif; ?>

        <!-- Filtros y buscador -->
        <form method="GET" style="margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <input type="hidden" name="page" value="nudo-reservas">
            
            <input type="search" name="s" value="<?php echo esc_attr( $busqueda ); ?>" placeholder="<?php _e( 'Buscar cliente...', 'restaurante-elegante' ); ?>">
            
            <select name="estado">
                <option value=""><?php _e( 'Todos los estados', 'restaurante-elegante' ); ?></option>
                <option value="pendiente" <?php selected( $filtro_estado, 'pendiente' ); ?>><?php _e( 'Pendientes', 'restaurante-elegante' ); ?></option>
                <option value="confirmada" <?php selected( $filtro_estado, 'confirmada' ); ?>><?php _e( 'Confirmadas', 'restaurante-elegante' ); ?></option>
                <option value="cancelada" <?php selected( $filtro_estado, 'cancelada' ); ?>><?php _e( 'Canceladas', 'restaurante-elegante' ); ?></option>
            </select>

            <input type="date" name="fecha" value="<?php echo esc_attr( $filtro_fecha ); ?>">

            <button type="submit" class="button button-primary"><?php _e( 'Filtrar / Buscar', 'restaurante-elegante' ); ?></button>
            <?php if ( ! empty( $busqueda ) || ! empty( $filtro_estado ) || ! empty( $filtro_fecha ) ) : ?>
                <a href="admin.php?page=nudo-reservas" class="button"><?php _e( 'Limpiar', 'restaurante-elegante' ); ?></a>
            <?php endif; ?>
        </form>

        <table class="wp-list-table widefat fixed striped posts">
            <thead>
                <tr>
                    <th style="width: 5%;"><?php _e( 'ID', 'restaurante-elegante' ); ?></th>
                    <th style="width: 20%;"><?php _e( 'Cliente', 'restaurante-elegante' ); ?></th>
                    <th style="width: 15%;"><?php _e( 'Contacto', 'restaurante-elegante' ); ?></th>
                    <th style="width: 12%;"><?php _e( 'Fecha', 'restaurante-elegante' ); ?></th>
                    <th style="width: 8%;"><?php _e( 'Hora', 'restaurante-elegante' ); ?></th>
                    <th style="width: 8%; text-align: center;"><?php _e( 'Pax', 'restaurante-elegante' ); ?></th>
                    <th><?php _e( 'Peticiones / Alergias', 'restaurante-elegante' ); ?></th>
                    <th style="width: 10%; text-align: center;"><?php _e( 'Estado', 'restaurante-elegante' ); ?></th>
                    <th style="width: 15%; text-align: center;"><?php _e( 'Acciones', 'restaurante-elegante' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $items ) ) : ?>
                    <?php foreach ( $items as $item ) : 
                        $nonce = wp_create_nonce( 'nudo_action_' . $item->id );
                        ?>
                        <tr>
                            <td><?php echo esc_html( $item->id ); ?></td>
                            <td><strong><?php echo esc_html( $item->nombre ); ?></strong></td>
                            <td>
                                <div><?php echo esc_html( $item->telefono ); ?></div>
                                <div style="font-size: 11px; color: #50575e;"><?php echo esc_html( $item->email ); ?></div>
                            </td>
                            <td><?php echo esc_html( date( 'd/m/Y', strtotime( $item->fecha ) ) ); ?></td>
                            <td><?php echo esc_html( date( 'H:i', strtotime( $item->hora ) ) ); ?></td>
                            <td style="text-align: center;"><?php echo esc_html( $item->comensales ); ?></td>
                            <td><span style="font-size: 12px; color: #50575e;"><?php echo esc_html( $item->comentarios ? $item->comentarios : '—' ); ?></span></td>
                            <td style="text-align: center;">
                                <?php if ( $item->estado === 'pendiente' ) : ?>
                                    <span class="badge-status pending" style="background:#f0b849; color:#fff; padding:3px 8px; border-radius:3px; font-size:11px; font-weight:bold;"><?php _e( 'Pendiente', 'restaurante-elegante' ); ?></span>
                                <?php elseif ( $item->estado === 'confirmada' ) : ?>
                                    <span class="badge-status confirmed" style="background:#46b450; color:#fff; padding:3px 8px; border-radius:3px; font-size:11px; font-weight:bold;"><?php _e( 'Confirmada', 'restaurante-elegante' ); ?></span>
                                <?php else : ?>
                                    <span class="badge-status cancelled" style="background:#dc3232; color:#fff; padding:3px 8px; border-radius:3px; font-size:11px; font-weight:bold;"><?php _e( 'Cancelada', 'restaurante-elegante' ); ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if ( $item->estado === 'pendiente' ) : ?>
                                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=nudo-reservas&nudo_action=confirmar&id=' . $item->id . '&_wpnonce=' . $nonce ) ); ?>" class="button button-small button-primary" style="background:#46b450; border-color:#46b450;" title="<?php _e( 'Confirmar Reserva', 'restaurante-elegante' ); ?>">&#10003;</a>
                                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=nudo-reservas&nudo_action=cancelar&id=' . $item->id . '&_wpnonce=' . $nonce ) ); ?>" class="button button-small button-secondary" style="color:#dc3232; border-color:#dc3232;" title="<?php _e( 'Cancelar Reserva', 'restaurante-elegante' ); ?>">&#10007;</a>
                                <?php elseif ( $item->estado === 'confirmada' ) : ?>
                                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=nudo-reservas&nudo_action=cancelar&id=' . $item->id . '&_wpnonce=' . $nonce ) ); ?>" class="button button-small button-secondary" style="color:#dc3232; border-color:#dc3232;" title="<?php _e( 'Cancelar Reserva', 'restaurante-elegante' ); ?>">&#10007;</a>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=nudo-reservas&nudo_action=eliminar&id=' . $item->id . '&_wpnonce=' . $nonce ) ); ?>" class="button button-small" onclick="return confirm('¿Seguro que deseas eliminar permanentemente esta reserva?');" title="<?php _e( 'Eliminar Registro', 'restaurante-elegante' ); ?>">&times;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 20px; color: #72777c;"><?php _e( 'No se encontraron reservas registradas.', 'restaurante-elegante' ); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Paginación -->
        <?php if ( $total_pages > 1 ) : ?>
            <div class="tablenav" style="margin-top: 15px;">
                <div class="tablenav-pages">
                    <span class="displaying-num"><?php printf( _n( '1 registro', '%s registros', $total_items, 'restaurante-elegante' ), $total_items ); ?></span>
                    <span class="pagination-links">
                        <?php
                        echo paginate_links( array(
                            'base'      => add_query_arg( 'paged', '%#%' ),
                            'format'    => '',
                            'prev_text' => '&laquo;',
                            'next_text' => '&raquo;',
                            'total'     => $total_pages,
                            'current'   => $paged,
                        ) );
                        ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Exportar el listado de reservas a formato CSV descargable.
 */
function nudo_exportar_reservas_csv() {
    global $wpdb;
    $table_name = nudo_get_reservas_table_name();

    // Obtener todas las reservas de la base de datos
    $results = $wpdb->get_results( "SELECT id, nombre, email, telefono, fecha, hora, comensales, comentarios, estado, creado_en, ip_origen FROM $table_name ORDER BY fecha DESC, hora DESC", ARRAY_A );

    // Nombre del archivo CSV
    $filename = 'reservas_' . date( 'Ymd_His' ) . '.csv';

    // Headers HTTP para forzar descarga de archivo
    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
    header( 'Pragma: no-cache' );
    header( 'Expires: 0' );

    // Abrir salida PHP como stream de escritura
    $output = fopen( 'php://output', 'w' );

    // Imprimir marca UTF-8 BOM para soporte correcto de caracteres especiales en Excel
    fprintf( $output, chr(0xEF).chr(0xBB).chr(0xBF) );

    // Escribir cabeceras de columnas del CSV
    fputcsv( $output, array( 'ID', 'Nombre', 'Email', 'Teléfono', 'Fecha', 'Hora', 'Comensales', 'Comentarios', 'Estado', 'Fecha de Registro', 'IP' ) );

    // Escribir filas del CSV
    if ( ! empty( $results ) ) {
        foreach ( $results as $row ) {
            fputcsv( $output, $row );
        }
    }

    fclose( $output );
    exit;
}
