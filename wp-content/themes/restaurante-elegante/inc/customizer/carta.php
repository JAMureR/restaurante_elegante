<?php
/**
 * Registro de la sección Carta en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 3. Sección Carta
$wp_customize->add_section( 'nudo_carta_section', array(
    'title'    => __( '3. Carta Destacada', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 30,
) );

// Habilitar/Deshabilitar Carta
$wp_customize->add_setting( 'nudo_carta_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_carta_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_carta_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_carta_orden', array(
    'default'           => 30,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_carta_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_carta_section',
    'type'     => 'number',
) );

// Título de la sección
$wp_customize->add_setting( 'nudo_carta_titulo', array(
    'default'           => __( 'Nuestra Carta', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_carta_titulo', array(
    'label'   => __( 'Título de la sección', 'restaurante-elegante' ),
    'section' => 'nudo_carta_section',
    'type'    => 'text',
) );

// Subtítulo
$wp_customize->add_setting( 'nudo_carta_subtitulo', array(
    'default'           => __( 'Alta Cocina & Sabores Exclusivos', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_carta_subtitulo', array(
    'label'   => __( 'Subtítulo de la sección', 'restaurante-elegante' ),
    'section' => 'nudo_carta_section',
    'type'    => 'text',
) );

// Texto del Botón
$wp_customize->add_setting( 'nudo_carta_texto_boton', array(
    'default'           => __( 'Ver Carta Completa', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_carta_texto_boton', array(
    'label'   => __( 'Texto del botón', 'restaurante-elegante' ),
    'section' => 'nudo_carta_section',
    'type'    => 'text',
) );

// Enlace del Botón (Página de Carta)
$wp_customize->add_setting( 'nudo_carta_url_boton', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_carta_url_boton', array(
    'label'       => __( 'Enlace del botón (URL)', 'restaurante-elegante' ),
    'description' => __( 'Escribe la URL de la página de la carta completa.', 'restaurante-elegante' ),
    'section'     => 'nudo_carta_section',
    'type'        => 'text',
) );
