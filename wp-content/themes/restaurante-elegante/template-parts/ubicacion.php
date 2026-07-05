<?php
/**
 * Template part para la sección de Ubicación de la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$ubicacion_activo    = get_theme_mod( 'nudo_ubicacion_activo', true );
$ubicacion_direccion = get_theme_mod( 'nudo_ubicacion_direccion', 'Calle San Eloy, 12, 41001 Sevilla, España' );
$ubicacion_mapa      = get_theme_mod( 'nudo_ubicacion_mapa_iframe', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3170.155799981881!2d-5.9972322!3d37.3892344!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd126c117b4c9103%3A0x8681283d5bc02c89!2sC.%20San%20Eloy%2C%2041001%20Sevilla!5e0!3m2!1ses!2ses!4v1783267923456" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>' );
$ubicacion_horario   = get_theme_mod( 'nudo_ubicacion_horario', "Lunes a Domingo:\nAlmuerzos: 13:30 a 16:00\nCenas: 20:30 a 23:30" );

if ( ! $ubicacion_activo ) {
    return;
}
?>

<section id="location" class="location-section" style="padding: 6rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <h2 class="section-title"><?php _e( 'Ubicación & Horarios', 'restaurante-elegante' ); ?></h2>
        
        <div class="location-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; margin-top: 3rem; align-items: start;">
            
            <!-- Columna Datos e Horario -->
            <div class="location-info-col" style="display: flex; flex-direction: column; gap: 2.5rem;">
                <!-- Dirección -->
                <div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 0.8rem; border-bottom: 1px dotted var(--color-border); padding-bottom: 0.5rem; text-transform: uppercase;">
                        <?php _e( 'Dirección', 'restaurante-elegante' ); ?>
                    </h3>
                    <p style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.6;">
                        <?php echo esc_html( $ubicacion_direccion ); ?>
                    </p>
                    <a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . urlencode( $ubicacion_direccion ) ); ?>" target="_blank" rel="noopener" class="btn-gold" style="font-size: 0.75rem; padding: 0.5rem 1rem; margin-top: 1rem;">
                        <?php _e( 'Cómo Llegar', 'restaurante-elegante' ); ?>
                    </a>
                </div>

                <!-- Horarios -->
                <?php if ( ! empty( $ubicacion_horario ) ) : ?>
                    <div>
                        <h3 style="font-size: 1.3rem; margin-bottom: 0.8rem; border-bottom: 1px dotted var(--color-border); padding-bottom: 0.5rem; text-transform: uppercase;">
                            <?php _e( 'Horarios de Cocina', 'restaurante-elegante' ); ?>
                        </h3>
                        <div style="color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.8; white-space: pre-line;">
                            <?php echo esc_html( $ubicacion_horario ); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Columna Mapa -->
            <div class="location-map-col">
                <?php if ( ! empty( $ubicacion_mapa ) ) : ?>
                    <div class="map-wrapper" style="border: 1px solid var(--color-border); padding: 10px; background: var(--color-surface); height: 420px; overflow: hidden;">
                        <!-- Forzar estilos en el iframe del mapa para encaje responsivo completo -->
                        <?php 
                        // Sanitizar el iframe pero asegurando que ocupe el 100% de ancho y alto
                        $mapa_output = preg_replace( '/width="\d+"/', 'width="100%"', $ubicacion_mapa );
                        $mapa_output = preg_replace( '/height="\d+"/', 'height="100%"', $mapa_output );
                        $mapa_output = preg_replace( '/style="[^"]*"/', 'style="border:0; width:100%; height:100%; display:block;"', $mapa_output );
                        
                        echo nudo_sanitize_iframe( $mapa_output ); 
                        ?>
                    </div>
                <?php else : ?>
                    <div style="background: var(--color-surface); height: 420px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--color-border); color: var(--color-text-muted); text-align: center; padding: 20px;">
                        <div>
                            <p style="margin-bottom: 1rem;"><?php _e( 'No se ha configurado mapa interactivo.', 'restaurante-elegante' ); ?></p>
                            <p style="font-size: 0.85rem; color: var(--color-text-muted);"><?php _e( 'Copia el iframe desde Google Maps y pégalo en la sección de Ubicación del Personalizador.', 'restaurante-elegante' ); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
