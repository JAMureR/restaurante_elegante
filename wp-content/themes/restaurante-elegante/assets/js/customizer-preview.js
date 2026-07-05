/**
 * Previsualización en tiempo real del Customizer (JS postMessage).
 *
 * @package Restaurante_Elegante
 */

( function( $ ) {

    // Título del Hero
    wp.customize( 'nudo_hero_titulo', function( value ) {
        value.bind( function( newval ) {
            $( '.hero-title' ).text( newval );
        } );
    } );

    // Subtítulo del Hero
    wp.customize( 'nudo_hero_subtitulo', function( value ) {
        value.bind( function( newval ) {
            $( '.hero-subtitle' ).text( newval );
        } );
    } );

    // Texto del botón del Hero
    wp.customize( 'nudo_hero_texto_boton', function( value ) {
        value.bind( function( newval ) {
            $( '.hero .btn-gold' ).text( newval );
        } );
    } );

    // Título de Historia
    wp.customize( 'nudo_historia_titulo', function( value ) {
        value.bind( function( newval ) {
            $( '#story .section-title' ).text( newval );
        } );
    } );

    // Título de la Carta
    wp.customize( 'nudo_carta_titulo', function( value ) {
        value.bind( function( newval ) {
            $( '#menu .section-title' ).text( newval );
        } );
    } );

    // Título de Reservas
    wp.customize( 'nudo_reservas_titulo', function( value ) {
        value.bind( function( newval ) {
            $( '#booking .section-title' ).text( newval );
        } );
    } );

} )( jQuery );
