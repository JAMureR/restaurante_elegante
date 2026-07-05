<?php
/**
 * Funciones de ayuda (Helpers) para el tema Restaurante Elegante.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Obtener las secciones activas ordenadas por su prioridad.
 *
 * @return array Lista de secciones a renderizar.
 */
function nudo_get_secciones_activas_ordenadas() {
    $secciones_config = array(
        'hero' => array(
            'activo' => get_theme_mod( 'nudo_hero_activo', true ),
            'orden'  => get_theme_mod( 'nudo_hero_orden', 10 ),
            'template' => 'hero',
        ),
        'historia' => array(
            'activo' => get_theme_mod( 'nudo_historia_activo', true ),
            'orden'  => get_theme_mod( 'nudo_historia_orden', 20 ),
            'template' => 'historia',
        ),
        'carta-destacada' => array(
            'activo' => get_theme_mod( 'nudo_carta_activo', true ),
            'orden'  => get_theme_mod( 'nudo_carta_orden', 30 ),
            'template' => 'carta-destacada',
        ),
        'galeria' => array(
            'activo' => get_theme_mod( 'nudo_galeria_activo', true ),
            'orden'  => get_theme_mod( 'nudo_galeria_orden', 40 ),
            'template' => 'galeria',
        ),
        'reservas' => array(
            'activo' => get_theme_mod( 'nudo_reservas_activo', true ),
            'orden'  => get_theme_mod( 'nudo_reservas_orden', 50 ),
            'template' => 'reservas',
        ),
        'ubicacion' => array(
            'activo' => get_theme_mod( 'nudo_ubicacion_activo', true ),
            'orden'  => get_theme_mod( 'nudo_ubicacion_orden', 60 ),
            'template' => 'ubicacion',
        ),
    );

    // Filtrar las activas
    $secciones_activas = array_filter( $secciones_config, function( $sec ) {
        return (bool) $sec['activo'];
    } );

    // Ordenar por el campo 'orden'
    uasort( $secciones_activas, function( $a, $b ) {
        return (int) $a['orden'] - (int) $b['orden'];
    } );

    // Retornar solo los nombres de los templates
    return array_map( function( $sec ) {
        return $sec['template'];
    }, $secciones_activas );
}

/**
 * Sanitizar un campo checkbox del Customizer.
 */
function nudo_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true === $checked ) ? true : false );
}

/**
 * Sanitizar un campo numérico del Customizer.
 */
function nudo_sanitize_number( $number, $setting ) {
    $number = intval( $number );
    return ( $number ? $number : $setting->default );
}

/**
 * Sanitizar un select contra una lista de opciones permitidas.
 */
function nudo_sanitize_select( $input, $setting ) {
    $input = sanitize_key( $input );
    $choices = $setting->manager->get_control( $setting->id )->choices;
    return ( array_key_exists( $input, $choices ) ? $input : $setting->default );
}

/**
 * Sanitizar un textarea admitiendo etiquetas HTML seguras (br, strong, em, etc.).
 */
function nudo_sanitize_textarea( $input ) {
    return wp_kses_post( $input );
}

/**
 * Sanitizar un código iframe de mapa de Google Maps.
 */
function nudo_sanitize_iframe( $input ) {
    return wp_kses( $input, array(
        'iframe' => array(
            'src'             => true,
            'width'           => true,
            'height'          => true,
            'style'           => true,
            'allowfullscreen' => true,
            'loading'         => true,
            'border'          => true,
            'frameborder'     => true,
        ),
    ) );
}

