<?php
/**
 * Inicialización y orquestación del Customizer nativo de WordPress.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Registrar panel principal del restaurante y cargar las secciones.
 */
function nudo_customize_register( $wp_customize ) {
    // 1. Registrar el panel principal
    $wp_customize->add_panel( 'nudo_panel', array(
        'title'       => __( 'Ajustes del Restaurante', 'restaurante-elegante' ),
        'description' => __( 'Configuración completa de la landing page y las secciones de la web.', 'restaurante-elegante' ),
        'priority'    => 30,
    ) );

    // 2. Cargar las secciones modulares
    require_once get_template_directory() . '/inc/customizer/hero.php';
    require_once get_template_directory() . '/inc/customizer/historia.php';
    require_once get_template_directory() . '/inc/customizer/carta.php';
    require_once get_template_directory() . '/inc/customizer/galeria.php';
    require_once get_template_directory() . '/inc/customizer/reservas.php';
    require_once get_template_directory() . '/inc/customizer/ubicacion.php';
    require_once get_template_directory() . '/inc/customizer/footer.php';
}
add_action( 'customize_register', 'nudo_customize_register' );

/**
 * Encolar scripts para la vista previa del Personalizador en tiempo real.
 */
function nudo_customize_preview_js() {
    wp_enqueue_script(
        'nudo-customizer-preview',
        get_template_directory_uri() . '/assets/js/customizer-preview.js',
        array( 'customize-preview' ),
        '1.0.0',
        true
    );
}
add_action( 'customize_preview_init', 'nudo_customize_preview_js' );
