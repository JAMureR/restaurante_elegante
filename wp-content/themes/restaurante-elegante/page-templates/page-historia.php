<?php
/**
 * Template Name: Página de Historia
 *
 * @package Restaurante_Elegante
 */

get_header();
?>

<div style="padding-top: 4rem; padding-bottom: 4rem;">
    <?php get_template_part( 'template-parts/historia' ); ?>

    <div class="container" style="max-width: 800px; margin-top: 4rem;">
        <!-- Contenido principal largo del editor de WordPress -->
        <article class="entry-content" style="line-height: 1.9; color: var(--color-text-muted);">
            <?php
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
            ?>
        </article>
    </div>
</div>

<?php
get_footer();
