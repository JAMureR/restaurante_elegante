<?php
/**
 * Plantilla de la página de inicio (Home) con secciones modulares y ordenables.
 *
 * @package Restaurante_Elegante
 */

get_header();

// Obtener las secciones de la home activas y ordenadas
$secciones = nudo_get_secciones_activas_ordenadas();

if ( ! empty( $secciones ) ) {
    foreach ( $secciones as $seccion ) {
        get_template_part( 'template-parts/' . $seccion );
    }
} else {
    // Si no hay ninguna sección activa, mostrar un aviso de bienvenida por defecto
    ?>
    <section class="container" style="text-align: center; padding: 100px 20px;">
        <h2><?php _e( 'Bienvenido a Restaurante Elegante', 'restaurante-elegante' ); ?></h2>
        <p style="color: var(--color-text-muted);"><?php _e( 'Activa las secciones desde Apariencia > Personalizar > Ajustes del Restaurante para componer tu página de inicio.', 'restaurante-elegante' ); ?></p>
    </section>
    <?php
}

get_footer();
