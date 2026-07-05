<?php
/**
 * Registro de la sección Historia en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 2. Sección Historia
$wp_customize->add_section( 'nudo_historia_section', array(
    'title'    => __( '2. Historia / Sobre Nosotros', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 20,
) );

// Habilitar/Deshabilitar Historia
$wp_customize->add_setting( 'nudo_historia_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_historia_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_historia_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_historia_orden', array(
    'default'           => 20,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_historia_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_historia_section',
    'type'     => 'number',
) );

// Título de la sección
$wp_customize->add_setting( 'nudo_historia_titulo', array(
    'default'           => __( 'Nuestra Historia', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_historia_titulo', array(
    'label'   => __( 'Título de la sección', 'restaurante-elegante' ),
    'section' => 'nudo_historia_section',
    'type'    => 'text',
) );

// Texto
$wp_customize->add_setting( 'nudo_historia_texto', array(
    'default'           => __( 'Escribe una breve reseña sobre el origen, la filosofía o el concepto culinario de tu restaurante. Idealmente entre 2 y 3 párrafos cortos que cuenten la esencia culinaria.', 'restaurante-elegante' ),
    'sanitize_callback' => 'nudo_sanitize_textarea',
) );
$wp_customize->add_control( 'nudo_historia_texto', array(
    'label'   => __( 'Texto descriptivo', 'restaurante-elegante' ),
    'section' => 'nudo_historia_section',
    'type'    => 'textarea',
) );

// Imagen
$wp_customize->add_setting( 'nudo_historia_imagen', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nudo_historia_imagen', array(
    'label'       => __( 'Imagen de presentación', 'restaurante-elegante' ),
    'description' => __( 'Recomendado: 800x1000px vertical (WebP)', 'restaurante-elegante' ),
    'section'     => 'nudo_historia_section',
) ) );

// Texto del Botón
$wp_customize->add_setting( 'nudo_historia_texto_boton', array(
    'default'           => __( 'Conoce nuestra historia', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_historia_texto_boton', array(
    'label'   => __( 'Texto del botón', 'restaurante-elegante' ),
    'section' => 'nudo_historia_section',
    'type'    => 'text',
) );

// Enlace del Botón
$wp_customize->add_setting( 'nudo_historia_url_boton', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_historia_url_boton', array(
    'label'       => __( 'Enlace del botón (URL)', 'restaurante-elegante' ),
    'description' => __( 'Enlaza a una página interna o déjalo vacío si no deseas botón.', 'restaurante-elegante' ),
    'section'     => 'nudo_historia_section',
    'type'        => 'text',
) );
