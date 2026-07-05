<?php
/**
 * Registro de la sección Footer en el Customizer.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 7. Sección Footer
$wp_customize->add_section( 'nudo_footer_section', array(
    'title'    => __( '7. Footer & Datos de Contacto', 'restaurante-elegante' ),
    'panel'    => 'nudo_panel',
    'priority' => 70,
) );

// Teléfono de Contacto
$wp_customize->add_setting( 'nudo_telefono_contacto', array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_telefono_contacto', array(
    'label'   => __( 'Teléfono de contacto', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// Email de Contacto
$wp_customize->add_setting( 'nudo_email_contacto', array(
    'default'           => get_option( 'admin_email' ),
    'sanitize_callback' => 'sanitize_email',
) );
$wp_customize->add_control( 'nudo_email_contacto', array(
    'label'   => __( 'Email de contacto', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// Logo alternativo para footer
$wp_customize->add_setting( 'nudo_footer_logo_alternativo', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nudo_footer_logo_alternativo', array(
    'label'       => __( 'Logo alternativo (Claro/Footer)', 'restaurante-elegante' ),
    'description' => __( 'Sube un logo claro para fondos oscuros.', 'restaurante-elegante' ),
    'section'     => 'nudo_footer_section',
) ) );

// Instagram
$wp_customize->add_setting( 'nudo_rrss_instagram', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_rrss_instagram', array(
    'label'   => __( 'Instagram URL', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// Facebook
$wp_customize->add_setting( 'nudo_rrss_facebook', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_rrss_facebook', array(
    'label'   => __( 'Facebook URL', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// TikTok
$wp_customize->add_setting( 'nudo_rrss_tiktok', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_rrss_tiktok', array(
    'label'   => __( 'TikTok URL', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// TripAdvisor
$wp_customize->add_setting( 'nudo_rrss_tripadvisor', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
) );
$wp_customize->add_control( 'nudo_rrss_tripadvisor', array(
    'label'   => __( 'TripAdvisor URL', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );

// Texto de copyright legal
$wp_customize->add_setting( 'nudo_footer_texto_legal', array(
    'default'           => __( 'Todos los derechos reservados.', 'restaurante-elegante' ),
    'sanitize_callback' => 'sanitize_text_field',
) );
$wp_customize->add_control( 'nudo_footer_texto_legal', array(
    'label'   => __( 'Texto de Copyright', 'restaurante-elegante' ),
    'section' => 'nudo_footer_section',
    'type'    => 'text',
) );
