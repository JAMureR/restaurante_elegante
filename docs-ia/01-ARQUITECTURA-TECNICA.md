# 01 — Arquitectura técnica

## Estructura de carpetas del tema

```
nudo-theme/
├── style.css                  # Cabecera del tema + estilos base
├── functions.php              # Carga de módulos, no lógica pesada aquí
├── screenshot.png
├── inc/
│   ├── setup.php              # add_theme_support, menús, tamaños de imagen
│   ├── customizer/
│   │   ├── customizer.php     # Registro de panels/sections/settings/controls
│   │   ├── hero.php
│   │   ├── historia.php
│   │   ├── carta.php
│   │   ├── galeria.php
│   │   ├── reservas.php
│   │   ├── ubicacion.php
│   │   └── footer.php
│   ├── post-types/
│   │   ├── carta.php          # CPT "plato" + taxonomía "categoria_carta"
│   │   └── reserva.php        # CPT o tabla propia "reserva"
│   ├── reservas/
│   │   ├── db.php             # Creación/consulta tabla wp_nudo_reservas
│   │   ├── ajax.php           # Endpoints AJAX del formulario
│   │   ├── emails.php         # Plantillas y envío de confirmaciones
│   │   └── admin-panel.php    # Listado/gestión de reservas en wp-admin
│   ├── legal/
│   │   └── cookie-banner.php
│   ├── seo/
│   │   └── schema.php         # JSON-LD Restaurant, meta tags
│   └── helpers.php
├── template-parts/
│   ├── hero.php
│   ├── historia.php
│   ├── carta-destacada.php
│   ├── galeria.php
│   ├── reservas.php
│   ├── ubicacion.php
│   └── footer.php
├── page-templates/
│   ├── page-carta.php
│   ├── page-reservas.php
│   ├── page-ubicacion.php
│   ├── page-historia.php
│   └── page-legal.php
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
├── languages/
└── front-page.php             # Compone las secciones según Customizer
```

## Principios de arquitectura

- **`functions.php` como orquestador**: solo `require_once` de los módulos en `inc/`. Nada de lógica de negocio ahí.
- **Prefijo único** `nudo_` para todas las funciones, hooks, opciones y tablas, para evitar colisiones con plugins.
- **Separación de responsabilidades**: Customizer solo registra controles; la lógica de render vive en `template-parts/`.
- **`front-page.php` dinámico**: recorre un array de secciones (definido por el orden guardado en Customizer, ver `02-CUSTOMIZER-PERSONALIZACION.md`) e incluye el `template-part` correspondiente solo si la sección está activa.

```php
// front-page.php (esquema)
$secciones = nudo_get_secciones_activas_ordenadas();
foreach ( $secciones as $seccion ) {
    get_template_part( 'template-parts/' . $seccion );
}
```

- **Child theme opcional**: si en el futuro se usa un theme base de terceros, todo lo anterior se monta como child theme. Si se construye desde cero, se aplica igual la misma estructura.
- **Composer/npm opcional**: si el proyecto crece, usar `npm` para compilar SCSS/JS (Sass + esbuild o Vite), pero mantener un fallback funcional sin build step para no romper la edición rápida.

## Seguridad y buenas prácticas WordPress

- Escapar toda salida: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()` cuando el contenido venga de un editor enriquecido.
- Sanitizar toda entrada: `sanitize_text_field()`, `sanitize_email()`, `absint()`.
- **Nonces** en todos los formularios (reservas, contacto) y verificación con `check_ajax_referer()` / `wp_verify_nonce()`.
- Capacidades: comprobar `current_user_can()` en cualquier acción de admin.
- No usar `eval()`, no incluir archivos por parámetros GET/POST sin whitelist.
- Sanitizar y validar antes de insertar en BBDD (usar `$wpdb->prepare()` siempre).
- Mantener el tema actualizable sin perder personalización: valores en Customizer (no hardcodeados), y exportables/importables (usar `Customizer export/import` o Kirki si se permite dependencia extra).

## Rendimiento

- Registrar y encolar assets solo en las páginas donde se usan (`wp_enqueue_scripts` condicional).
- Imágenes: usar `wp_get_attachment_image()` con `srcset` automático; forzar formatos modernos (WebP) si el hosting lo permite.
- Vídeo de hero: comprimido, `preload="none"` o `metadata`, con imagen de fallback en `poster`, y versión `mp4` ligera para móvil (o mostrar imagen estática en móvil para ahorrar datos).
- Lazy loading nativo (`loading="lazy"`) en imágenes fuera del viewport inicial.
- Minimizar peticiones: evitar jQuery si no es necesario, usar JS vanilla en los módulos nuevos.

## Multiidioma (opcional pero recomendado, como el original ES/EN)

- Usar **Polylang** (gratuito) o **WPML** si el presupuesto lo permite.
- Todo el tema con `__()`/`_e()` y dominio de texto `nudo-theme` para que sea traducible además del contenido.

Continúa con `02-CUSTOMIZER-PERSONALIZACION.md`.
