<?php
/**
 * Plantilla principal del tema.
 *
 * @package WordPress
 * @subpackage Restaurante_Elegante
 * @since 1.0.0
 */

get_header();
?>

<!-- 1. HERO / BIENVENIDA -->
<section id="welcome" class="hero">
    <div class="hero-content">
        <p class="hero-subtitle">Alta Cocina & Experiencia Exclusiva</p>
        <h1 class="hero-title"><?php bloginfo( 'name' ); ?></h1>
        <p style="margin-bottom: 2rem; color: var(--color-text-muted); font-size: 1.1rem; letter-spacing: 0.05em;">
            <?php bloginfo( 'description' ); ?>
        </p>
        <a href="#booking" class="btn-gold">Reservar una Mesa</a>
    </div>
</section>

<!-- 2. NUESTRA CARTA (SECCIÓN DE MENÚ) -->
<section id="menu" class="menu-section">
    <div class="container">
        <h2 class="section-title">Nuestra Carta</h2>
        
        <div class="menu-grid">
            <!-- Entrante 1 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Tartar de Atún Rojo Bluefin</span>
                    <span class="menu-item-price">28€</span>
                </div>
                <p class="menu-item-description">Atún salvaje picado a cuchillo, aguacate, aliño de sésamo tostado y perlas de soja.</p>
            </div>

            <!-- Entrante 2 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Croquetas Cremosas de Carabinero</span>
                    <span class="menu-item-price">18€</span>
                </div>
                <p class="menu-item-description">Sobre emulsión de su propia cabeza y brotes tiernos (6 unidades).</p>
            </div>

            <!-- Principal 1 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Solomillo de Buey Gallego</span>
                    <span class="menu-item-price">34€</span>
                </div>
                <p class="menu-item-description">A la brasa con patatas confitadas, pimientos del padrón y reducción de vino tinto Ribera del Duero.</p>
            </div>

            <!-- Principal 2 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Bacalao Glaseado al Miso</span>
                    <span class="menu-item-price">31€</span>
                </div>
                <p class="menu-item-description">Cocinado a baja temperatura con crema ligera de hinojo y crujiente de algas.</p>
            </div>

            <!-- Postre 1 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Texturas de Chocolate Belga</span>
                    <span class="menu-item-price">12€</span>
                </div>
                <p class="menu-item-description">Combinación de mousse de chocolate negro al 70%, ganache de chocolate con leche y helado de chocolate blanco.</p>
            </div>

            <!-- Postre 2 -->
            <div class="menu-item">
                <div class="menu-item-header">
                    <span class="menu-item-title">Torrija Brioche Caramelizada</span>
                    <span class="menu-item-price">10€</span>
                </div>
                <p class="menu-item-description">Empapada en leche infusionada con canela y vainilla Bourbon, servida con helado de canela artesanal.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. RESERVAS -->
<section id="booking" class="reservation-section">
    <div class="container">
        <h2 class="section-title">Reservar Mesa</h2>
        
        <form class="reservation-form" action="#" method="POST" onsubmit="event.preventDefault(); alert('Reserva solicitada correctamente (demostración).');">
            <div>
                <label for="res-name">Nombre Completo</label>
                <input type="text" id="res-name" class="form-control" placeholder="Ej. Javier Mure" required>
            </div>
            
            <div>
                <label for="res-email">Correo Electrónico</label>
                <input type="email" id="res-email" class="form-control" placeholder="Ej. contacto@ejemplo.com" required>
            </div>
            
            <div>
                <label for="res-phone">Teléfono de Contacto</label>
                <input type="tel" id="res-phone" class="form-control" placeholder="Ej. +34 600 000 000" required>
            </div>

            <div>
                <label for="res-guests">Número de Comensales</label>
                <select id="res-guests" class="form-control">
                    <option value="1">1 Persona</option>
                    <option value="2" selected>2 Personas</option>
                    <option value="3">3 Personas</option>
                    <option value="4">4 Personas</option>
                    <option value="5">5 Personas</option>
                    <option value="6">6+ Personas (Evento)</option>
                </select>
            </div>

            <div>
                <label for="res-date">Fecha</label>
                <input type="date" id="res-date" class="form-control" required>
            </div>

            <div>
                <label for="res-time">Hora</label>
                <select id="res-time" class="form-control">
                    <option value="13:30">13:30 (Almuerzo)</option>
                    <option value="14:00">14:00 (Almuerzo)</option>
                    <option value="14:30">14:30 (Almuerzo)</option>
                    <option value="20:30">20:30 (Cena)</option>
                    <option value="21:00">21:00 (Cena)</option>
                    <option value="21:30">21:30 (Cena)</option>
                </select>
            </div>

            <div class="form-group-full">
                <label for="res-notes">Peticiones Especiales / Alergias</label>
                <textarea id="res-notes" rows="4" class="form-control" placeholder="Ej. Alergias, mesa en terraza, celebración..."></textarea>
            </div>

            <div class="btn-submit-container">
                <button type="submit" class="btn-gold">Confirmar Reserva</button>
            </div>
        </form>
    </div>
</section>

<?php
get_footer();
?>
