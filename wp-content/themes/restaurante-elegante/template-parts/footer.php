<?php
/**
 * Template part para el pie de página (Footer) de la web.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$logo_alt      = get_theme_mod( 'nudo_footer_logo_alternativo', '' );
$instagram     = get_theme_mod( 'nudo_rrss_instagram', 'https://instagram.com/lahaciendasevilla' );
$facebook      = get_theme_mod( 'nudo_rrss_facebook', 'https://facebook.com/lahaciendasevilla' );
$tiktok        = get_theme_mod( 'nudo_rrss_tiktok', 'https://tiktok.com/@lahaciendasevilla' );
$tripadvisor   = get_theme_mod( 'nudo_rrss_tripadvisor', 'https://tripadvisor.es/lahaciendasevilla' );
$texto_legal   = get_theme_mod( 'nudo_footer_texto_legal', __( 'Todos los derechos reservados.', 'restaurante-elegante' ) );
$telefono      = get_theme_mod( 'nudo_telefono_contacto', '+34 954 987 654' );
$email         = get_theme_mod( 'nudo_email_contacto', 'contacto@lahaciendasevilla.com' );
?>

<footer class="site-footer">
    <div class="container">
        <!-- Logo en el Footer -->
        <div class="footer-logo">
            <?php if ( ! empty( $logo_alt ) ) : ?>
                <img src="<?php echo esc_url( $logo_alt ); ?>" alt="<?php bloginfo( 'name' ); ?>" style="max-width: 180px; margin: 0 auto 1.5rem;">
            <?php else : ?>
                <?php bloginfo( 'name' ); ?>
            <?php endif; ?>
        </div>

        <!-- Información de contacto rápida -->
        <div class="footer-info" style="margin-bottom: 2rem; color: var(--color-text-muted); font-size: 0.95rem;">
            <?php if ( ! empty( $telefono ) ) : ?>
                <p><?php _e( 'Teléfono:', 'restaurante-elegante' ); ?> <a href="tel:<?php echo esc_attr( str_replace(' ', '', $telefono) ); ?>" style="color: var(--color-text-main); font-weight: 600;"><?php echo esc_html( $telefono ); ?></a></p>
            <?php endif; ?>
            <?php if ( ! empty( $email ) ) : ?>
                <p><?php _e( 'Reservas y Contacto:', 'restaurante-elegante' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>" style="color: var(--color-text-main); font-weight: 600;"><?php echo esc_html( $email ); ?></a></p>
            <?php endif; ?>
        </div>

        <!-- Redes Sociales -->
        <div class="footer-socials" style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 3rem;">
            <?php if ( ! empty( $instagram ) ) : ?>
                <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener" aria-label="Instagram" style="color: var(--color-text-muted); font-size: 1.3rem;">
                    <span class="dashicons dashicons-instagram" style="font-size: 1.6rem; width: 1.6rem; height: 1.6rem;"></span>
                </a>
            <?php endif; ?>

            <?php if ( ! empty( $facebook ) ) : ?>
                <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener" aria-label="Facebook" style="color: var(--color-text-muted); font-size: 1.3rem;">
                    <span class="dashicons dashicons-facebook" style="font-size: 1.6rem; width: 1.6rem; height: 1.6rem;"></span>
                </a>
            <?php endif; ?>

            <?php if ( ! empty( $tiktok ) ) : ?>
                <a href="<?php echo esc_url( $tiktok ); ?>" target="_blank" rel="noopener" aria-label="TikTok" style="color: var(--color-text-muted); font-size: 1.3rem;">
                    <!-- Usar dashicons de compartir si no hay icono nativo de TikTok en dashicons -->
                    <span class="dashicons dashicons-share" style="font-size: 1.6rem; width: 1.6rem; height: 1.6rem;" title="TikTok"></span>
                </a>
            <?php endif; ?>

            <?php if ( ! empty( $tripadvisor ) ) : ?>
                <a href="<?php echo esc_url( $tripadvisor ); ?>" target="_blank" rel="noopener" aria-label="TripAdvisor" style="color: var(--color-text-muted); font-size: 1.3rem;">
                    <span class="dashicons dashicons-awards" style="font-size: 1.6rem; width: 1.6rem; height: 1.6rem;" title="TripAdvisor"></span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Enlaces Legales -->
        <div class="footer-legal-links" style="margin-bottom: 2rem; display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap; font-size: 0.8rem; color: var(--color-text-muted);">
            <?php
            // Obtener enlaces a las páginas legales si existen
            $paginas_legales = array(
                'aviso-legal'          => __( 'Aviso Legal', 'restaurante-elegante' ),
                'politica-privacidad'  => __( 'Política de Privacidad', 'restaurante-elegante' ),
                'politica-cookies'     => __( 'Política de Cookies', 'restaurante-elegante' ),
                'condiciones-reserva'  => __( 'Condiciones de Reserva', 'restaurante-elegante' ),
            );

            foreach ( $paginas_legales as $slug => $label ) {
                $page = get_page_by_path( $slug );
                if ( $page ) {
                    echo '<a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $label ) . '</a>';
                }
            }
            ?>
            <a href="#" id="nudo-open-cookie-settings" style="cursor: pointer;"><?php _e( 'Configurar cookies', 'restaurante-elegante' ); ?></a>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( $texto_legal ); ?></p>
        </div>
    </div>
</footer>
