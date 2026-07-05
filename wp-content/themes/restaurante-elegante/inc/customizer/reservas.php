<?php
/**
 * Registro de la sección Reservas en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 5. Sección Reservas
$wp_customize->add_section( 'nudo_reservas_section', array(
    'title'    => __( '5. Reservas', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 50,
) );

// Habilitar/Deshabilitar Reservas
$wp_customize->add_setting( 'nudo_reservas_activo', array(
    'default'           => true,
    'sanitize_callback' => 'nudo_sanitize_checkbox',
) );
$wp_customize->add_control( 'nudo_reservas_activo', array(
    'label'    => __( 'Mostrar esta sección en la Home', 'restaurante-elegante' ),
    'section'  => 'nudo_reservas_section',
    'type'     => 'checkbox',
) );

// Orden de la sección
$wp_customize->add_setting( 'nudo_reservas_orden', array(
    'default'           => 50,
    'sanitize_callback' => 'absint',
) );
$wp_customize->add_control( 'nudo_reservas_orden', array(
    'label'    => __( 'Orden de la sección', 'restaurante-elegante' ),
    'section'  => 'nudo_reservas_section',
    'type'     => 'number',
) );

// Título de la sección
$wp_customize->add_setting( 'nudo_reservas_titulo', array(
    'default'           => __( 'Reservar Mesa', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_reservas_titulo', array(
    'label'   => __( 'Título de la sección', 'restaurante-elegante' ),
    'section' => 'nudo_reservas_section',
    'type'    => 'text',
) );

// Texto
$wp_customize->add_setting( 'nudo_reservas_texto', array(
    'default'           => __( 'Te recomendamos reservar con antelación para asegurar tu mesa en el salón principal o en nuestra terraza climatizada.', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_reservas_texto', array(
    'label'   => __( 'Texto descriptivo', 'restaurante-elegante' ),
    'section' => 'nudo_reservas_section',
    'type'    => 'textarea',
) );

// Modo de Reservas (Formulario directo o Botón CTA)
$wp_customize->add_setting( 'nudo_reservas_modo', array(
    'default'           => 'embebido',
    'sanitize_callback' => 'nudo_sanitize_select',
) );
$wp_customize->add_control( 'nudo_reservas_modo', array(
    'label'    => __( 'Modo de visualización', 'restaurante-elegante' ),
    'section'  => 'nudo_reservas_section',
    'type'     => 'radio',
    'choices'  => array(
        'embebido' => __( 'Formulario directo en la Home', 'restaurante-elegante' ),
        'cta'      => __( 'Solo botón a página de reservas dedicada', 'restaurante-elegante' ),
    ),
) );

// URL de la página de reservas (Si el modo es CTA)
$wp_customize->add_setting( 'nudo_reservas_url_cta', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_reservas_url_cta', array(
    'label'       => __( 'Enlace del botón a reservas (URL)', 'restaurante-elegante' ),
    'description' => __( 'Escribe la URL si seleccionaste el modo "Solo botón".', 'restaurante-elegante' ),
    'section'     => 'nudo_reservas_section',
    'type'        => 'text',
) );

// Imagen de fondo
$wp_customize->add_setting( 'nudo_reservas_imagen_fondo', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nudo_reservas_imagen_fondo', array(
    'label'       => __( 'Imagen de fondo', 'restaurante-elegante' ),
    'description' => __( 'Imagen para la sección de reservas en la home.', 'restaurante-elegante' ),
    'section'     => 'nudo_reservas_section',
) ) );
