<?php
/**
 * Funciones y definiciones del tema Restaurante Elegante.
 *
 * @package Restaurante_Elegante
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente.
}

// 1. Configuración básica y encolado de scripts/estilos
require_once get_template_directory() . '/inc/setup.php';

// 2. Funciones de ayuda (Helpers)
require_once get_template_directory() . '/inc/helpers.php';

// 3. Tipos de contenido personalizados (CPT)
require_once get_template_directory() . '/inc/post-types/carta.php';

// 4. Sistema de reservas (Base de datos, AJAX, Administración y Emails)
require_once get_template_directory() . '/inc/reservas/db.php';
require_once get_template_directory() . '/inc/reservas/ajax.php';
require_once get_template_directory() . '/inc/reservas/emails.php';
require_once get_template_directory() . '/inc/reservas/admin-panel.php';

// 5. Personalizador (Customizer API)
require_once get_template_directory() . '/inc/customizer/customizer.php';

// 6. Aspecto Legal (Banner de cookies)
require_once get_template_directory() . '/inc/legal/cookie-banner.php';

// 7. SEO y Marcado estructurado Schema.org
require_once get_template_directory() . '/inc/seo/schema.php';

