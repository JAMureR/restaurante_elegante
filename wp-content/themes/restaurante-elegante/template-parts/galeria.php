<?php
/**
 * Template part para la sección de Galería de la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$galeria_activo = get_theme_mod( 'nudo_galeria_activo', true );
$galeria_titulo = get_theme_mod( 'nudo_galeria_titulo', __( 'Nuestros Espacios', 'restaurante-elegante' ) );

if ( ! $galeria_activo ) {
    return;
}

// Cargar las 6 imágenes desde el Customizer
$imagenes = array();
for ( $i = 1; $i <= 6; $i++ ) {
    $img_url = get_theme_mod( "nudo_galeria_img_{$i}", get_template_directory_uri() . "/assets/images/gallery-{$i}.png" );
    if ( ! empty( $img_url ) ) {
        $imagenes[] = $img_url;
    }
}
?>

<section id="gallery" class="gallery-section" style="padding: 6rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <?php if ( ! empty( $galeria_titulo ) ) : ?>
            <h2 class="section-title"><?php echo esc_html( $galeria_titulo ); ?></h2>
        <?php endif; ?>

        <?php if ( ! empty( $imagenes ) ) : ?>
            <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 3rem;">
                <?php foreach ( $imagenes as $index => $img_url ) : ?>
                    <div class="gallery-item" style="position: relative; overflow: hidden; border: 1px solid var(--color-border); aspect-ratio: 4/3; background: var(--color-surface);">
                        <a href="<?php echo esc_url( $img_url ); ?>" class="lightbox-trigger" data-gallery="spaces" style="display: block; width: 100%; height: 100%;">
                            <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php printf( esc_attr__( 'Espacio %d', 'restaurante-elegante' ), $index + 1 ); ?>" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(85%) contrast(105%); transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), filter 0.4s ease;" onmouseover="this.style.transform='scale(1.08)'; this.style.filter='brightness(100%)';" onmouseout="this.style.transform='scale(1)'; this.style.filter='brightness(85%) contrast(105%)';">
                            
                            <!-- Hover Overlay -->
                            <div class="gallery-item-hover" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(212, 175, 55, 0.1); opacity: 0; transition: opacity 0.4s ease; display: flex; align-items: center; justify-content: center; z-index: 2;" onmouseover="this.style.opacity='1';" onmouseout="this.style.opacity='0';">
                                <span class="dashicons dashicons-search" style="color: var(--color-primary); font-size: 2rem; width: 2rem; height: 2rem;"></span>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p style="text-align: center; color: var(--color-text-muted);">
                <?php _e( 'Sube algunas imágenes en Apariencia > Personalizar > Ajustes del Restaurante > 4. Galería para mostrar tus espacios aquí.', 'restaurante-elegante' ); ?>
            </p>
        <?php endif; ?>
    </div>
</section>
