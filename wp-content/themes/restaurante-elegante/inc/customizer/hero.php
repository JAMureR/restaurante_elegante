<?php
/**
 * Registro de la sección Hero en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 1. Sección Hero
$wp_customize->add_section( 'nudo_hero_section', array(
    'title'    => __( '1. Hero / Cabecera', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 10,
) );

// Habilitar/Deshabilitar Hero
$wp_customize->add_setting( 'nudo_hero_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_hero_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_hero_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_hero_orden', array(
    'default'           => 10,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_hero_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_hero_section',
    'type'     => 'number',
) );

// Tipo de fondo (Imagen o Vídeo)
$wp_customize->add_setting( 'nudo_hero_tipo', array(
    'default'           => 'imagen',
    'sanitize_callback' => 'nudo_sanitize_select',
) );
$wp_customize->add_control( 'nudo_hero_tipo', array(
    'label'    => __( 'Tipo de fondo del Hero', 'restaurante-elegante' ),
    'section'  => 'nudo_hero_section',
    'type'     => 'radio',
    'choices'  => array(
        'imagen' => __( 'Imagen estática', 'restaurante-elegante' ),
        'video'  => __( 'Vídeo MP4', 'restaurante-elegante' ),
    ),
) );

// Imagen de fondo
$wp_customize->add_setting( 'nudo_hero_imagen', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nudo_hero_imagen', array(
    'label'       => __( 'Imagen de fondo', 'restaurante-elegante' ),
    'description' => __( 'Recomendado: 1920x1080px (WebP)', 'restaurante-elegante' ),
    'section'     => 'nudo_hero_section',
) ) );

// Vídeo de fondo
$wp_customize->add_setting( 'nudo_hero_video', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( new WP_Customize_Upload_Control( $wp_customize, 'nudo_hero_video', array(
    'label'       => __( 'Vídeo MP4 de fondo', 'restaurante-elegante' ),
    'description' => __( 'Sube un archivo de vídeo MP4 comprimido y sin audio.', 'restaurante-elegante' ),
    'section'     => 'nudo_hero_section',
    'mime_type'   => 'video',
) ) );

// Titular del Hero
$wp_customize->add_setting( 'nudo_hero_titulo', array(
    'default'           => get_bloginfo( 'name' ),
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'postMessage',
) );
$wp_customize->add_control( 'nudo_hero_titulo', array(
    'label'   => __( 'Título principal', 'restaurante-elegante' ),
    'section' => 'nudo_hero_section',
    'type'    => 'text',
) );

// Subtítulo
$wp_customize->add_setting( 'nudo_hero_subtitulo', array(
    'default'           => __( 'Alta Cocina & Experiencia Exclusiva', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'postMessage',
) );
$wp_customize->add_control( 'nudo_hero_subtitulo', array(
    'label'   => __( 'Subtítulo', 'restaurante-elegante' ),
    'section' => 'nudo_hero_section',
    'type'    => 'text',
) );

// Texto del Botón CTA
$wp_customize->add_setting( 'nudo_hero_texto_boton', array(
    'default'           => __( 'Reservar una Mesa', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'postMessage',
) );
$wp_customize->add_control( 'nudo_hero_texto_boton', array(
    'label'   => __( 'Texto del botón', 'restaurante-elegante' ),
    'section' => 'nudo_hero_section',
    'type'    => 'text',
) );

// Enlace del Botón CTA
$wp_customize->add_setting( 'nudo_hero_url_boton', array(
    'default'           => '#booking',
    'sanitize_callback' => 'sanitize_text_field', // Permitir anclas #booking
) );
$wp_customize->add_control( 'nudo_hero_url_boton', array(
    'label'   => __( 'Enlace del botón', 'restaurante-elegante' ),
    'section' => 'nudo_hero_section',
    'type'    => 'text',
) );
