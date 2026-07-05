<?php
/**
 * Template part para la sección Hero de la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$hero_activo    = get_theme_mod( 'nudo_hero_activo', true );
$hero_tipo      = get_theme_mod( 'nudo_hero_tipo', 'imagen' );
$hero_video     = get_theme_mod( 'nudo_hero_video', '' );
$hero_imagen    = get_theme_mod( 'nudo_hero_imagen', get_template_directory_uri() . '/assets/images/hero-bg.png' );
$hero_titulo    = get_theme_mod( 'nudo_hero_titulo', 'La Hacienda' );
$hero_subtitulo = get_theme_mod( 'nudo_hero_subtitulo', __( 'Alta Cocina Mediterránea & Espacio Exclusivo', 'restaurante-elegante' ) );
$hero_txt_btn   = get_theme_mod( 'nudo_hero_texto_boton', __( 'Reservar una Mesa', 'restaurante-elegante' ) );
$hero_url_btn   = get_theme_mod( 'nudo_hero_url_boton', '#booking' );

if ( ! $hero_activo ) {
    return;
}

// Estilo en línea para el fondo del hero (si es tipo imagen)
$hero_style = '';
if ( $hero_tipo === 'imagen' && ! empty( $hero_imagen ) ) {
    $hero_style = 'style="background-image: linear-gradient(rgba(11, 11, 11, 0.8), rgba(11, 11, 11, 0.8)), url(\'' . esc_url( $hero_imagen ) . '\');"';
}
?>

<section id="welcome" class="hero" <?php echo $hero_style; ?>>
    <?php if ( $hero_tipo === 'video' && ! empty( $hero_video ) ) : ?>
        <video class="hero-video-bg" autoplay loop muted playsinline poster="<?php echo esc_url( $hero_imagen ); ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
            <source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
        </video>
        <div class="hero-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 11, 11, 0.75); z-index: 2;"></div>
    <?php endif; ?>

    <div class="hero-content" style="position: relative; z-index: 3;">
        <?php if ( ! empty( $hero_subtitulo ) ) : ?>
            <p class="hero-subtitle"><?php echo esc_html( $hero_subtitulo ); ?></p>
        <?php endif; ?>
        
        <?php if ( ! empty( $hero_titulo ) ) : ?>
            <h1 class="hero-title"><?php echo esc_html( $hero_titulo ); ?></h1>
        <?php endif; ?>

        <?php if ( ! empty( $hero_txt_btn ) ) : ?>
            <a href="<?php echo esc_attr( $hero_url_btn ); ?>" class="btn-gold"><?php echo esc_html( $hero_txt_btn ); ?></a>
        <?php endif; ?>
    </div>

    <a href="#menu" class="scroll-indicator" aria-label="<?php esc_attr_e( 'Bajar a la carta', 'restaurante-elegante' ); ?>" style="position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 3; color: var(--color-primary); font-size: 1.5rem; animation: bounce 2s infinite;">
        <span class="dashicons dashicons-arrow-down-alt2"></span>
    </a>
</section>
