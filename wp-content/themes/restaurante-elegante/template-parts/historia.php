<?php
/**
 * Template part para la sección Historia de la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$historia_activo    = get_theme_mod( 'nudo_historia_activo', true );
$historia_titulo    = get_theme_mod( 'nudo_historia_titulo', __( 'Nuestra Historia', 'restaurante-elegante' ) );
$historia_texto     = get_theme_mod( 'nudo_historia_texto', __( 'Nuestra andadura comenzó con un sueño: fusionar los sabores tradicionales de la cocina mediterránea con técnicas contemporáneas y un ambiente de máxima elegancia.<br><br>Cada plato servido en nuestras mesas es el resultado de años de investigación, pasión por el producto local de temporada y dedicación al arte de la hospitalidad.', 'restaurante-elegante' ) );
$historia_imagen    = get_theme_mod( 'nudo_historia_imagen', get_template_directory_uri() . '/assets/images/story-img.png' );
$historia_txt_btn   = get_theme_mod( 'nudo_historia_texto_boton', __( 'Conoce nuestra historia', 'restaurante-elegante' ) );
$historia_url_btn   = get_theme_mod( 'nudo_historia_url_boton', '' );

if ( empty( $historia_url_btn ) ) {
    $page_historia = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-historia.php',
        'number'     => 1,
    ) );
    if ( ! empty( $page_historia ) ) {
        $historia_url_btn = get_permalink( $page_historia[0]->ID );
    }
}

if ( ! $historia_activo ) {
    return;
}
?>

<section id="story" class="story-section" style="padding: 6rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <div class="story-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; align-items: center;">
            
            <!-- Columna Texto -->
            <div class="story-content-col" style="display: flex; flex-direction: column; justify-content: center;">
                <?php if ( ! empty( $historia_titulo ) ) : ?>
                    <h2 class="section-title" style="text-align: left; margin-bottom: 2rem;"><?php echo esc_html( $historia_titulo ); ?></h2>
                <?php endif; ?>

                <?php if ( ! empty( $historia_texto ) ) : ?>
                    <div class="story-text" style="color: var(--color-text-muted); margin-bottom: 2.5rem; line-height: 1.8;">
                        <?php echo wp_kses_post( wpautop( $historia_texto ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $historia_url_btn ) && ! empty( $historia_txt_btn ) ) : ?>
                    <div>
                        <a href="<?php echo esc_url( $historia_url_btn ); ?>" class="btn-gold"><?php echo esc_html( $historia_txt_btn ); ?></a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Columna Imagen -->
            <div class="story-image-col">
                <?php if ( ! empty( $historia_imagen ) ) : ?>
                    <div class="story-image-wrapper" style="position: relative; overflow: hidden; border: 1px solid var(--color-border); padding: 10px; background: var(--color-surface);">
                        <img src="<?php echo esc_url( $historia_imagen ); ?>" alt="<?php echo esc_attr( $historia_titulo ); ?>" style="width: 100%; height: auto; display: block; filter: grayscale(20%); transition: var(--transition-smooth);" onmouseover="this.style.filter='grayscale(0%)';" onmouseout="this.style.filter='grayscale(20%)';">
                    </div>
                <?php else : ?>
                    <!-- Imagen de marcador de posición si no hay imagen asignada -->
                    <div style="background: var(--color-surface); height: 400px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--color-border); color: var(--color-text-muted);">
                        <?php _e( 'Sube una imagen desde el Personalizador', 'restaurante-elegante' ); ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
