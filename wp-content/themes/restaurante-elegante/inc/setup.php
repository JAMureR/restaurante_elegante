<?php
/**
 * Configuración inicial del tema y encolado de scripts/estilos.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Inicializar soporte del tema.
 */
function nudo_setup() {
    // Título de página automático
    add_theme_support( 'title-tag' );

    // Habilitar imágenes destacadas
    add_theme_support( 'post-thumbnails' );

    // Habilitar logo personalizado
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Registrar menú de navegación principal
    register_nav_menus( array(
        'primary' => esc_html__( 'Menú Principal', 'restaurante-elegante' ),
    ) );

    // Estructura HTML5 limpia
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'nudo_setup' );

/**
 * Encolar scripts y estilos.
 */
function nudo_scripts() {
    // Cargar fuentes de Google (Cinzel y Montserrat)
    wp_enqueue_style(
        'nudo-fonts',
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;400;600&display=swap',
        array(),
        null
    );

    // Encolar estilo principal del tema
    wp_enqueue_style(
        'nudo-style',
        get_stylesheet_uri(),
        array( 'nudo-fonts' ),
        '1.0.0'
    );

    // Encolar JavaScript personalizado
    wp_enqueue_script(
        'nudo-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );

    // Pasar variables a JavaScript (para AJAX de reservas, cookies, etc.)
    wp_localize_script( 'nudo-js', 'nudo_ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'nudo_reserva_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'nudo_scripts' );
