<?php
/**
 * Template Name: Página de Reservas
 *
 * @package Restaurante_Elegante
 */

get_header();
?>

<div style="padding-top: 4rem; padding-bottom: 4rem;">
    <?php 
    // Forzar el modo de visualización embebido en la página dedicada de reservas
    add_filter( 'theme_mod_nudo_reservas_modo', function() { return 'embebido'; } );
    
    get_template_part( 'template-parts/reservas' ); 
    ?>
</div>

<?php
get_footer();
