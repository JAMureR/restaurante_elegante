<?php
/**
 * Template part para la sección de Reservas en la página de inicio.
 *
 * @package Restaurante_Elegante
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

$reservas_activo       = get_theme_mod( 'nudo_reservas_activo', true );
$reservas_titulo       = get_theme_mod( 'nudo_reservas_titulo', __( 'Reservar Mesa', 'restaurante-elegante' ) );
$reservas_texto        = get_theme_mod( 'nudo_reservas_texto', '' );
$reservas_modo         = get_theme_mod( 'nudo_reservas_modo', 'embebido' );
$reservas_url_cta      = get_theme_mod( 'nudo_reservas_url_cta', '' );
$reservas_imagen_fondo = get_theme_mod( 'nudo_reservas_imagen_fondo', get_template_directory_uri() . '/assets/images/booking-bg.png' );

if ( empty( $reservas_url_cta ) ) {
    $page_reservas = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/page-reservas.php',
        'number'     => 1,
    ) );
    if ( ! empty( $page_reservas ) ) {
        $reservas_url_cta = get_permalink( $page_reservas[0]->ID );
    }
}

if ( ! $reservas_activo ) {
    return;
}

// Estilo en línea para el fondo
$reservas_style = '';
if ( ! empty( $reservas_imagen_fondo ) ) {
    $reservas_style = 'style="background-image: linear-gradient(rgba(18, 18, 18, 0.9), rgba(18, 18, 18, 0.9)), url(\'' . esc_url( $reservas_imagen_fondo ) . '\'); background-attachment: fixed; background-size: cover; background-position: center;"';
}
?>

<section id="booking" class="reservation-section" <?php echo $reservas_style; ?>>
    <div class="container">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 4rem;">
            <?php if ( ! empty( $reservas_titulo ) ) : ?>
                <h2 class="section-title"><?php echo esc_html( $reservas_titulo ); ?></h2>
            <?php endif; ?>

            <?php if ( ! empty( $reservas_texto ) ) : ?>
                <p style="color: var(--color-text-muted); margin-top: -2rem; font-size: 1.05rem; line-height: 1.7;">
                    <?php echo esc_html( $reservas_texto ); ?>
                </p>
            <?php endif; ?>
        </div>

        <?php if ( $reservas_modo === 'cta' && ! empty( $reservas_url_cta ) ) : ?>
            <!-- MODO CTA -->
            <div style="text-align: center; margin-top: 2rem;">
                <a href="<?php echo esc_url( $reservas_url_cta ); ?>" class="btn-gold" style="font-size: 1rem; padding: 1.2rem 3rem;">
                    <?php _e( 'Solicitar Reserva Online', 'restaurante-elegante' ); ?>
                </a>
            </div>
        <?php else : ?>
            <!-- MODO EMBEBIDO -->
            <form id="nudo-booking-form" class="reservation-form" action="#" method="POST">
                
                <!-- Honeypot (campo oculto para bots) -->
                <div style="display: none !important;">
                    <label for="website_hp">Website HP</label>
                    <input type="text" id="website_hp" name="website_hp" value="" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="res-name"><?php _e( 'Nombre Completo', 'restaurante-elegante' ); ?></label>
                    <input type="text" id="res-name" name="nombre" class="form-control" placeholder="<?php esc_attr_e( 'Ej. Javier Mure', 'restaurante-elegante' ); ?>" required>
                </div>
                
                <div>
                    <label for="res-email"><?php _e( 'Correo Electrónico', 'restaurante-elegante' ); ?></label>
                    <input type="email" id="res-email" name="email" class="form-control" placeholder="<?php esc_attr_e( 'Ej. contacto@ejemplo.com', 'restaurante-elegante' ); ?>" required>
                </div>
                
                <div>
                    <label for="res-phone"><?php _e( 'Teléfono de Contacto', 'restaurante-elegante' ); ?></label>
                    <input type="tel" id="res-phone" name="telefono" class="form-control" placeholder="<?php esc_attr_e( 'Ej. +34 600 000 000', 'restaurante-elegante' ); ?>" required>
                </div>

                <div>
                    <label for="res-guests"><?php _e( 'Número de Comensales', 'restaurante-elegante' ); ?></label>
                    <select id="res-guests" name="comensales" class="form-control">
                        <?php for ( $g = 1; $g <= 10; $g++ ) : ?>
                            <option value="<?php echo $g; ?>" <?php selected( $g, 2 ); ?>>
                                <?php printf( _n( '%d Persona', '%d Personas', $g, 'restaurante-elegante' ), $g ); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label for="res-date"><?php _e( 'Fecha', 'restaurante-elegante' ); ?></label>
                    <input type="date" id="res-date" name="fecha" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div>
                    <label for="res-time"><?php _e( 'Hora', 'restaurante-elegante' ); ?></label>
                    <select id="res-time" name="hora" class="form-control">
                        <!-- Almuerzos -->
                        <optgroup label="<?php esc_attr_e( 'Almuerzos', 'restaurante-elegante' ); ?>">
                            <option value="13:30">13:30</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                        </optgroup>
                        <!-- Cenas -->
                        <optgroup label="<?php esc_attr_e( 'Cenas', 'restaurante-elegante' ); ?>">
                            <option value="20:30">20:30</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group-full">
                    <label for="res-notes"><?php _e( 'Peticiones Especiales / Alergias', 'restaurante-elegante' ); ?></label>
                    <textarea id="res-notes" name="comentarios" rows="4" class="form-control" placeholder="<?php esc_attr_e( 'Ej. Alergias, mesa en terraza, celebración...', 'restaurante-elegante' ); ?>"></textarea>
                </div>

                <div class="form-group-full" style="margin-top: 0.5rem;">
                    <label style="display: flex; align-items: flex-start; text-transform: none; font-size: 0.9rem; letter-spacing: 0; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="privacidad" style="margin-top: 4px;" required>
                        <span>
                            <?php
                            $privacidad_url = '';
                            $page_privacidad = get_page_by_path( 'politica-privacidad' );
                            if ( $page_privacidad ) {
                                $privacidad_url = get_permalink( $page_privacidad->ID );
                            } else {
                                $privacidad_url = '#';
                            }
                            printf(
                                __( 'Acepto la <a href="%s" target="_blank" style="text-decoration: underline; color: var(--color-primary);">Política de Privacidad</a> y autorizo el tratamiento de mis datos para gestionar la reserva.', 'restaurante-elegante' ),
                                esc_url( $privacidad_url )
                            );
                            ?>
                        </span>
                    </label>
                </div>

                <div class="btn-submit-container">
                    <button type="submit" class="btn-gold"><?php _e( 'Confirmar Reserva', 'restaurante-elegante' ); ?></button>
                </div>

                <!-- Contenedor para mensajes de feedback AJAX -->
                <div id="nudo-booking-feedback" class="form-group-full" style="display: none; margin-top: 1.5rem; padding: 1rem; text-align: center; font-size: 0.95rem; border-radius: 2px;"></div>
            </form>
        <?php endif; ?>
    </div>
</section>
