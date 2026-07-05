<?php
/**
 * Template part para la sección de Carta Destacada de la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$carta_activo    = get_theme_mod( 'nudo_carta_activo', true );
$carta_titulo    = get_theme_mod( 'nudo_carta_titulo', __( 'La Carta', 'restaurante-elegante' ) );
$carta_subtitulo = get_theme_mod( 'nudo_carta_subtitulo', __( 'NUESTRA SELECCIÓN', 'restaurante-elegante' ) );
$carta_txt_btn   = get_theme_mod( 'nudo_carta_texto_boton', __( 'Ver Carta Completa', 'restaurante-elegante' ) );
$carta_url_btn   = get_theme_mod( 'nudo_carta_url_boton', '' );

if ( empty( $carta_url_btn ) ) {
    $page_carta = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-carta.php',
        'number'     => 1,
    ) );
    if ( ! empty( $page_carta ) ) {
        $carta_url_btn = get_permalink( $page_carta[0]->ID );
    }
}

if ( ! $carta_activo ) {
    return;
}

// Obtener las categorías de la carta que tengan platos destacados
$categorias = get_terms( array(
    'taxonomy'   => 'categoria_carta',
    'hide_empty' => true,
    'orderby'    => 'slug',
    'order'      => 'ASC',
) );
?>

<section id="menu" class="menu-section" style="padding: 6rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <!-- Encabezado -->
        <div style="text-align: center; margin-bottom: 4rem;">
            <?php if ( ! empty( $carta_subtitulo ) ) : ?>
                <p style="color: var(--color-primary); font-family: var(--font-heading); font-size: 1rem; letter-spacing: 0.3em; text-transform: uppercase; margin-bottom: 0.5rem;">
                    <?php echo esc_html( $carta_subtitulo ); ?>
                </p>
            <?php endif; ?>

            <?php if ( ! empty( $carta_titulo ) ) : ?>
                <h2 class="section-title" style="margin-bottom: 1.5rem; font-size: 3.2rem; text-transform: none;"><?php echo esc_html( $carta_titulo ); ?></h2>
            <?php endif; ?>
            
            <div style="width: 50px; height: 2px; background-color: var(--color-primary); margin: 0 auto;"></div>
        </div>

        <?php if ( ! empty( $categorias ) && ! is_wp_error( $categorias ) ) : ?>
            <!-- 1. Navegación por pestañas (Tabs) -->
            <nav class="home-carta-nav" style="display: flex; justify-content: center; gap: 3rem; border-bottom: 1px solid var(--color-border); padding-bottom: 0; margin-bottom: 4rem; flex-wrap: wrap;">
                <?php 
                $active_class = 'active';
                foreach ( $categorias as $cat ) : 
                ?>
                    <a href="#" class="home-carta-tab-link <?php echo $active_class; ?>" data-home-category="<?php echo esc_attr( $cat->slug ); ?>" style="font-family: var(--font-heading); font-size: 1.15rem; color: var(--color-text-muted); text-decoration: none; padding-bottom: 0.8rem; transition: var(--transition-smooth); border-bottom: 2px solid transparent;">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                    <?php 
                    $active_class = ''; // Solo el primero activo
                endforeach; 
                ?>
            </nav>

            <style>
                .home-carta-tab-link.active {
                    color: var(--color-primary) !important;
                    border-bottom-color: var(--color-primary) !important;
                }
                .home-carta-tab-link:hover {
                    color: var(--color-text-white) !important;
                }
            </style>

            <!-- 2. Contenedor de platos destacados por categoría -->
            <div class="home-carta-contenido">
                <?php
                $first_section = true;
                foreach ( $categorias as $cat ) :
                    // Consultar platos destacados de la categoría actual
                    $args = array(
                        'post_type'      => 'nudo_plato',
                        'posts_per_page' => 6,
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
                            'relation' => 'AND',
                            array(
                                'key'     => '_nudo_plato_destacado',
                                'value'   => 'yes',
                                'compare' => '=',
                            ),
                            array(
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
                        ),
                    );

                    $query = new WP_Query( $args );

                    if ( $query->have_posts() ) :
                        ?>
                        <div id="home-cat-<?php echo esc_attr( $cat->slug ); ?>" class="home-carta-categoria-section" style="display: <?php echo $first_section ? 'block' : 'none'; ?>;">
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
                        $first_section = false;
                    endif;
                endforeach;
                ?>
            </div>

            <!-- Botón de ir a la Carta Completa -->
            <?php if ( ! empty( $carta_url_btn ) && ! empty( $carta_txt_btn ) ) : ?>
                <div style="text-align: center; margin-top: 4rem;">
                    <a href="<?php echo esc_url( $carta_url_btn ); ?>" class="btn-gold"><?php echo esc_html( $carta_txt_btn ); ?></a>
                </div>
            <?php endif; ?>

            <!-- Lógica JS interactiva para cambiar entre pestañas en Home -->
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const homeTabs = document.querySelectorAll('.home-carta-tab-link');
                const homeSections = document.querySelectorAll('.home-carta-categoria-section');

                homeTabs.forEach(tab => {
                    tab.addEventListener('click', function(e) {
                        e.preventDefault();
                        homeTabs.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');

                        homeSections.forEach(sec => sec.style.display = 'none');

                        const targetCat = this.getAttribute('data-home-category');
                        const targetSec = document.getElementById('home-cat-' + targetCat);
                        if (targetSec) {
                            targetSec.style.display = 'block';
                        }
                    });
                });
            });
            </script>

        <?php else : ?>
            <p style="text-align: center; color: var(--color-text-muted);">
                <?php _e( 'Crea algunos platos en el panel de administración y márcalos como "Destacados" para verlos aquí.', 'restaurante-elegante' ); ?>
            </p>
        <?php endif; ?>
    </div>
</section>
