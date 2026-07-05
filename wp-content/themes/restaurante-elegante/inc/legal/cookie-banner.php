<?php
/**
 * Implementación nativa del banner de cookies RGPD.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Renderizar el HTML del banner de cookies en el footer.
 */
function nudo_render_cookie_banner() {
    ?>
    <div id="nudo-cookie-banner" class="cookie-banner" style="display: none; position: fixed; bottom: 20px; left: 20px; right: 20px; max-width: 500px; background: var(--color-surface); border: 1px solid var(--color-border); padding: 25px; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border-radius: 4px; font-family: var(--font-body);">
        <div class="cookie-banner-content">
            <h4 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.1rem; margin-bottom: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">
                <?php _e( 'Control de Cookies', 'restaurante-elegante' ); ?>
            </h4>
            <p style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1.5rem;">
                <?php _e( 'Utilizamos cookies propias y de terceros para analizar nuestros servicios y mostrarle publicidad relacionada con sus preferencias mediante el análisis de sus hábitos de navegación.', 'restaurante-elegante' ); ?>
            </p>
            
            <!-- Panel de Configuración Oculto -->
            <div id="nudo-cookie-config-panel" style="display: none; border-top: 1px solid var(--color-border); padding-top: 15px; margin-bottom: 1.5rem; font-size: 0.8rem; color: var(--color-text-muted);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label style="font-weight: 600; color: var(--color-text-main);">
                        <input type="checkbox" checked disabled> <?php _e( 'Necesarias / Técnicas (Obligatorio)', 'restaurante-elegante' ); ?>
                    </label>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label style="font-weight: 600; color: var(--color-text-main); cursor: pointer;">
                        <input type="checkbox" id="nudo-cookie-analytics-chk" checked> <?php _e( 'Analíticas e Historial', 'restaurante-elegante' ); ?>
                    </label>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label style="font-weight: 600; color: var(--color-text-main); cursor: pointer;">
                        <input type="checkbox" id="nudo-cookie-marketing-chk"> <?php _e( 'Publicidad y Marketing', 'restaurante-elegante' ); ?>
                    </label>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="cookie-buttons" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button id="nudo-cookie-accept-all" class="btn-gold" style="font-size: 0.75rem; padding: 0.6rem 1.2rem; flex: 1; min-width: 120px;">
                    <?php _e( 'Aceptar Todas', 'restaurante-elegante' ); ?>
                </button>
                <button id="nudo-cookie-reject-all" class="btn-gold" style="font-size: 0.75rem; padding: 0.6rem 1.2rem; flex: 1; min-width: 120px; border-color: #666; color: #aaa;">
                    <?php _e( 'Rechazar Todas', 'restaurante-elegante' ); ?>
                </button>
                <button id="nudo-cookie-configure" class="btn-gold" style="font-size: 0.75rem; padding: 0.6rem 1.2rem; flex: 1; min-width: 120px; border-color: #333; color: var(--color-text-muted);">
                    <?php _e( 'Configurar', 'restaurante-elegante' ); ?>
                </button>
                <button id="nudo-cookie-save-config" class="btn-gold" style="display: none; font-size: 0.75rem; padding: 0.6rem 1.2rem; flex: 1; min-width: 120px; background: var(--color-primary); color: var(--color-bg);">
                    <?php _e( 'Guardar Selección', 'restaurante-elegante' ); ?>
                </button>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'wp_footer', 'nudo_render_cookie_banner' );

/**
 * Función para crear las páginas legales por defecto al activar el tema si no existen.
 */
function nudo_crear_paginas_legales() {
    $paginas_legales = array(
        'aviso-legal' => array(
            'title'   => __( 'Aviso Legal', 'restaurante-elegante' ),
            'content' => __( '<h2>1. DATOS IDENTIFICATIVOS</h2><p>En cumplimiento con el deber de información recogido en artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y del Comercio Electrónico (LSSI-CE), a continuación se reflejan los siguientes datos: el titular de este sitio web es el responsable de tratamiento configurado en la empresa.</p>', 'restaurante-elegante' ),
        ),
        'politica-privacidad' => array(
            'title'   => __( 'Política de Privacidad', 'restaurante-elegante' ),
            'content' => __( '<h2>INFORMACIÓN AL USUARIO</h2><p>Nos tomamos muy en serio la privacidad de tus datos personales. De acuerdo con el Reglamento General de Protección de Datos (RGPD) de la UE, te informamos de que tus datos de reservas e información de contacto se conservarán únicamente con la finalidad de gestionar la reserva de mesas e informarte de cambios referentes a la misma.</p>', 'restaurante-elegante' ),
        ),
        'politica-cookies' => array(
            'title'   => __( 'Política de Cookies', 'restaurante-elegante' ),
            'content' => __( '<h2>¿QUÉ SON LAS COOKIES?</h2><p>Una cookie es un fichero que se descarga en su ordenador al acceder a determinadas páginas web. Las cookies permiten a una página web, entre otras cosas, almacenar y recuperar información sobre los hábitos de navegación de un usuario o de su equipo.</p>', 'restaurante-elegante' ),
        ),
        'condiciones-reserva' => array(
            'title'   => __( 'Condiciones de Reserva', 'restaurante-elegante' ),
            'content' => __( '<h2>TÉRMINOS Y CONDICIONES DE RESERVA</h2><p>Para asegurar una excelente experiencia de todos nuestros comensales, rogamos puntualidad con respecto a la hora de reserva. La mesa se mantendrá por un período de cortesía de máximo 15 minutos. Si deseas cancelar o modificar tu reserva, te rogamos hacerlo mediante el enlace provisto en tu email de confirmación con al menos 2 horas de antelación.</p>', 'restaurante-elegante' ),
        ),
    );

    foreach ( $paginas_legales as $slug => $data ) {
        // Comprobar si la página ya existe
        $page = get_page_by_path( $slug );
        if ( ! $page ) {
            wp_insert_post( array(
                'post_title'    => $data['title'],
                'post_content'  => $data['content'],
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_name'     => $slug,
            ) );
        }
    }

    // Crear la página de Reservas si no existe
    $page_reservas_exists = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-reservas.php',
        'number'     => 1,
    ) );
    if ( empty( $page_reservas_exists ) ) {
        $page_reservas = get_page_by_path( 'reservas' );
        if ( ! $page_reservas ) {
            $inserted_id = wp_insert_post( array(
                'post_title'   => __( 'Reservas', 'restaurante-elegante' ),
                'post_content' => __( 'Realiza tu reserva de mesa online de forma rápida y sencilla.', 'restaurante-elegante' ),
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_name'    => 'reservas',
            ) );
            if ( ! is_wp_error( $inserted_id ) ) {
                update_post_meta( $inserted_id, '_wp_page_template', 'page-templates/page-reservas.php' );
            }
        } else {
            update_post_meta( $page_reservas->ID, '_wp_page_template', 'page-templates/page-reservas.php' );
        }
    }

    // Crear la página de Historia si no existe
    $page_historia_exists = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-historia.php',
        'number'     => 1,
    ) );
    if ( empty( $page_historia_exists ) ) {
        $page_historia = get_page_by_path( 'historia' );
        if ( ! $page_historia ) {
            $inserted_id = wp_insert_post( array(
                'post_title'   => __( 'Nuestra Historia', 'restaurante-elegante' ),
                'post_content' => __( '<p>Nuestra andadura comenzó con un sueño: fusionar los sabores tradicionales de la cocina mediterránea con técnicas contemporáneas y un ambiente de máxima elegancia.</p><p>Cada plato servido en nuestras mesas es el resultado de años de investigación, pasión por el producto local de temporada y dedicación al arte de la hospitalidad.</p>', 'restaurante-elegante' ),
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_name'    => 'historia',
            ) );
            if ( ! is_wp_error( $inserted_id ) ) {
                update_post_meta( $inserted_id, '_wp_page_template', 'page-templates/page-historia.php' );
            }
        } else {
            update_post_meta( $page_historia->ID, '_wp_page_template', 'page-templates/page-historia.php' );
        }
    }
}
add_action( 'after_switch_theme', 'nudo_crear_paginas_legales' );
add_action( 'admin_init', 'nudo_crear_paginas_legales' );
