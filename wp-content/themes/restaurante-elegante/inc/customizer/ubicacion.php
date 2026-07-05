<?php
/**
 * Registro de la sección Ubicación y Horarios en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 6. Sección Ubicación
$wp_customize->add_section( 'nudo_ubicacion_section', array(
    'title'    => __( '6. Ubicación & Horario', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 60,
) );

// Habilitar/Deshabilitar Ubicación
$wp_customize->add_setting( 'nudo_ubicacion_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_ubicacion_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_ubicacion_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_ubicacion_orden', array(
    'default'           => 60,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_ubicacion_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_ubicacion_section',
    'type'     => 'number',
) );

// Dirección física
$wp_customize->add_setting( 'nudo_ubicacion_direccion', array(
    'default'           => __( 'Calle de la Cocina Elegante, 12, Sevilla, España', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_ubicacion_direccion', array(
    'label'   => __( 'Dirección física', 'restaurante-elegante' ),
    'section' => 'nudo_ubicacion_section',
    'type'    => 'text',
) );

// Iframe del mapa de Google Maps
$wp_customize->add_setting( 'nudo_ubicacion_mapa_iframe', array(
    'default'           => '',
    'sanitize_callback' => 'nudo_sanitize_iframe',
) );
$wp_customize->add_control( 'nudo_ubicacion_mapa_iframe', array(
    'label'       => __( 'Iframe de Google Maps', 'restaurante-elegante' ),
    'description' => __( 'Pega aquí el código HTML <iframe> del mapa desde Google Maps.', 'restaurante-elegante' ),
    'section'     => 'nudo_ubicacion_section',
    'type'        => 'textarea',
) );

// Horario de Apertura
$wp_customize->add_setting( 'nudo_ubicacion_horario', array(
    'default'           => __( "Lunes a Domingo:\nAlmuerzos: 13:00 a 16:00\nCenas: 20:00 a 23:30", 'restaurante-elegante' ),
    'sanitize_callback' => 'nudo_sanitize_textarea',
) );
$wp_customize->add_control( 'nudo_ubicacion_horario', array(
    'label'       => __( 'Horario de apertura', 'restaurante-elegante' ),
    'description' => __( 'Escribe los horarios en líneas separadas.', 'restaurante-elegante' ),
    'section'     => 'nudo_ubicacion_section',
    'type'        => 'textarea',
) );
