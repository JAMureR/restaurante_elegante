<?php
/**
 * Marcado estructurado Schema.org (JSON-LD) para restaurante y optimizaciones SEO.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

/**
 * Inyectar marcado estructurado JSON-LD de tipo Restaurant en el head.
 */
function nudo_inject_seo_schema() {
    // Solo inyectar en la página de inicio (front page)
    if ( ! is_front_page() ) {
        return;
    }

    $site_name = get_bloginfo( 'name' );
    $site_url  = home_url( '/' );
    $logo_id   = get_theme_mod( 'custom_logo' );
    $logo_url  = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

    $direccion = get_theme_mod( 'nudo_ubicacion_direccion', __( 'Calle de la Cocina Elegante, 12, Sevilla, España', 'restaurante-elegante' ) );
    $telefono  = get_theme_mod( 'nudo_telefono_contacto', '' );
    $email     = get_theme_mod( 'nudo_email_contacto', get_option( 'admin_email' ) );

    // Intentar obtener la imagen del hero como foto destacada del local
    $hero_img  = get_theme_mod( 'nudo_hero_imagen', '' );

    // Estructura JSON-LD
    $schema = array(
        '@context' => 'https://schema.org',
        '@type'    => 'Restaurant',
        'name'     => esc_html( $site_name ),
        'url'      => esc_url( $site_url ),
        'priceRange' => '$$$',
        'servesCuisine' => 'Alta Cocina, Mediterránea Contemporánea',
    );

    if ( ! empty( $logo_url ) ) {
        $schema['logo'] = esc_url( $logo_url );
    }

    if ( ! empty( $hero_img ) ) {
        $schema['image'] = esc_url( $hero_img );
    }

    if ( ! empty( $direccion ) ) {
        $schema['address'] = array(
            '@type'          => 'PostalAddress',
            'streetAddress' => esc_html( $direccion ),
            'addressLocality' => 'Sevilla',
            'addressCountry'  => 'ES',
        );
    }

    if ( ! empty( $telefono ) ) {
        $schema['telephone'] = esc_html( $telefono );
    }

    if ( ! empty( $email ) ) {
        $schema['email'] = esc_html( $email );
    }

    // Configurar especificación básica de horarios
    $schema['openingHoursSpecification'] = array(
        array(
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
            'opens'     => '13:00',
            'closes'    => '16:00',
        ),
        array(
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
            'opens'     => '20:00',
            'closes'    => '23:30',
        ),
    );

    echo "\n<!-- Schema JSON-LD de Restaurante Elegante -->\n";
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nudo_inject_seo_schema' );
