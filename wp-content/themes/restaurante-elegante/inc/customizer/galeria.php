<?php
/**
 * Registro de la sección Galería en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 4. Sección Galería
$wp_customize->add_section( 'nudo_galeria_section', array(
    'title'    => __( '4. Galería / Espacios', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 40,
) );

// Habilitar/Deshabilitar Galería
$wp_customize->add_setting( 'nudo_galeria_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_galeria_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_galeria_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_galeria_orden', array(
    'default'           => 40,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_galeria_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_galeria_section',
    'type'     => 'number',
) );

// Título de la sección
$wp_customize->add_setting( 'nudo_galeria_titulo', array(
    'default'           => __( 'Nuestros Espacios', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_galeria_titulo', array(
    'label'   => __( 'Título de la sección', 'restaurante-elegante' ),
    'section' => 'nudo_galeria_section',
    'type'    => 'text',
) );

// Registrar 6 controles individuales de imagen para la galería (recomendación del plan)
for ( $i = 1; $i <= 6; $i++ ) {
    $wp_customize->add_setting( "nudo_galeria_img_{$i}", array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "nudo_galeria_img_{$i}", array(
        /* translators: %d: Image number */
        'label'       => sprintf( __( 'Imagen %d de la Galería', 'restaurante-elegante' ), $i ),
        'section'     => 'nudo_galeria_section',
    ) ) );
}
