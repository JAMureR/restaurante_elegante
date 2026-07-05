<?php
/**
 * Template Name: Carta Completa
 *
 * @package Restaurante_Elegante
 */

get_header();
?>

<div class="container" style="padding-top: 6rem; padding-bottom: 6rem;">
    <!-- Encabezado de la Carta -->
    <header class="archive-header" style="text-align: center; margin-bottom: 4rem;">
        <p style="color: var(--color-primary); font-family: var(--font-heading); font-size: 1rem; letter-spacing: 0.3em; text-transform: uppercase; margin-bottom: 0.5rem;">
            <?php _e( 'NUESTRA SELECCIÓN', 'restaurante-elegante' ); ?>
        </p>
        <h1 class="section-title" style="margin-bottom: 1.5rem; font-size: 3.2rem; text-transform: none;"><?php the_title(); ?></h1>
        <div style="width: 50px; height: 2px; background-color: var(--color-primary); margin: 0 auto 2.5rem;"></div>
        <?php if ( has_excerpt() ) : ?>
            <div class="archive-description" style="color: var(--color-text-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                <?php the_excerpt(); ?>
            </div>
        <?php endif; ?>
    </header>

    <?php
    // Obtener las categorías de la carta
    $categorias = get_terms( array(
        'taxonomy'   => 'categoria_carta',
        'hide_empty' => true,
        'orderby'    => 'slug',
        'order'      => 'ASC',
    ) );

    if ( ! empty( $categorias ) && ! is_wp_error( $categorias ) ) :
        // 1. Navegación por pestañas (Tabs)
        ?>
        <nav class="carta-nav-traditional" style="display: flex; justify-content: center; gap: 3rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0; margin-bottom: 4rem; flex-wrap: wrap;">
            <?php 
            $active_class = 'active';
            foreach ( $categorias as $cat ) : 
            ?>
                <a href="#" class="carta-tab-link <?php echo $active_class; ?>" data-category="<?php echo esc_attr( $cat->slug ); ?>" style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-text-muted); text-decoration: none; padding-bottom: 0.8rem; transition: var(--transition-smooth); border-bottom: 2px solid transparent;">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
                <?php 
                $active_class = ''; // Solo el primero activo por defecto
            endforeach; 
            ?>
        </nav>

        <!-- Estilos específicos de las pestañas -->
        <style>
            .carta-tab-link.active {
                color: var(--color-primary) !important;
                border-bottom-color: var(--color-primary) !important;
            }
            .carta-tab-link:hover {
                color: var(--color-text-white) !important;
            }
        </style>

        <!-- 2. Contenedor de platos por categoría -->
        <div class="carta-contenido">
            <?php
            foreach ( $categorias as $cat ) :
                // Consultar platos de la categoría actual
                $args = array(
                    'post_type'      => 'nudo_plato',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC',
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'categoria_carta',
                            'field'    => 'slug',
                            'terms'    => $cat->slug,
                        ),
                    ),
                    'meta_query'     => array(
                        'relation' => 'OR',
                        array(
                            'key'     => '_nudo_plato_disponible',
                            'value'   => 'yes',
                            'compare' => '=',
                        ),
                        array(
                            'key'     => '_nudo_plato_disponible',
                            'compare' => 'NOT EXISTS',
                        ),
                    ),
                );

                $query = new WP_Query( $args );

                if ( $query->have_posts() ) :
                    ?>
                    <div id="cat-<?php echo esc_attr( $cat->slug ); ?>" class="carta-categoria-section" style="scroll-margin-top: 100px; display: none;">
                        <div class="menu-grid">
                            <?php
                            while ( $query->have_posts() ) :
                                $query->the_post();
                                $precio = get_post_meta( get_the_ID(), '_nudo_plato_precio', true );
                                $destacado = get_post_meta( get_the_ID(), '_nudo_plato_destacado', true );
                                $alergenos = get_post_meta( get_the_ID(), '_nudo_plato_alergenos', true );
                                if ( ! is_array( $alergenos ) ) {
                                    $alergenos = array();
                                }
                                ?>
                                <div class="menu-item-traditional">
                                    <div class="menu-item-traditional-header">
                                        <span class="menu-item-traditional-title"><?php the_title(); ?></span>
                                        <span class="menu-item-traditional-leader"></span>
                                        <span class="menu-item-traditional-price"><?php echo esc_html( $precio ? $precio . '€' : '' ); ?></span>
                                    </div>

                                    <div class="menu-item-traditional-description">
                                        <?php the_content(); ?>
                                    </div>

                                    <?php if ( $destacado === 'yes' ) : ?>
                                        <div style="margin-top: 0.5rem; margin-bottom: 0.5rem;">
                                            <span style="font-family: var(--font-body); font-size: 0.7rem; background: var(--color-primary); color: var(--color-bg); padding: 0.25rem 0.7rem; border-radius: 20px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.05em; display: inline-block;">
                                                <?php _e( 'Más Vendido', 'restaurante-elegante' ); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $alergenos ) ) : ?>
                                        <div class="menu-item-alergenos" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.5rem;">
                                            <?php foreach ( $alergenos as $al ) : ?>
                                                <span class="alergeno-tag" title="<?php echo esc_attr( ucfirst( str_replace('-', ' ', $al) ) ); ?>" style="font-size: 0.75rem; background: rgba(197, 160, 89, 0.1); color: var(--color-primary); padding: 0.2rem 0.6rem; border-radius: 2px; text-transform: uppercase; letter-spacing: 0.05em;">
                                                    <?php echo esc_html( $al ); ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                    <?php
                endif;
            endforeach;
            ?>
        </div>

        <!-- Lógica JS interactiva para cambiar entre pestañas -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.carta-tab-link');
            const sections = document.querySelectorAll('.carta-categoria-section');

            // Mostrar el primer tab por defecto
            if (sections.length > 0) {
                sections[0].style.display = 'block';
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Desactivar todos los links
                    tabs.forEach(t => t.classList.remove('active'));
                    // Activar link clickeado
                    this.classList.add('active');

                    // Ocultar todas las secciones
                    sections.forEach(sec => sec.style.display = 'none');

                    // Mostrar la sección correspondiente
                    const targetCat = this.getAttribute('data-category');
                    const targetSec = document.getElementById('cat-' + targetCat);
                    if (targetSec) {
                        targetSec.style.display = 'block';
                    }
                });
            });
        });
        </script>
        <?php
    else :
        ?>
        <p style="text-align: center; color: var(--color-text-muted);">
            <?php _e( 'Aún no se han añadido platos a la carta.', 'restaurante-elegante' ); ?>
        </p>
        <?php
    endif;
    ?>
</div>

<?php
get_footer();
