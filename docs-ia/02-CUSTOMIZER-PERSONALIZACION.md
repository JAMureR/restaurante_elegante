# 02 — Apariencia > Personalizar (Customizer)

Todo debe registrarse bajo un **Panel** principal: `Ajustes NUDO-Theme`, con una **Sección por cada bloque de la home** más una de ajustes globales. Cada sección con sus controles y con **transporte `postMessage`** siempre que sea posible para previsualización instantánea (JS en `customizer-preview.js`).

## Panel: "Ajustes del Restaurante"

### Sección 0 — Identidad y globales
- `logo` (ya soportado por `custom-logo` de WP, pero añadir `logo_alternativo` para footer/fondo oscuro).
- `color_primario`, `color_secundario`, `color_acento` (controles de color, valores por defecto en tonos tierra/madera).
- `fuente_titulares`, `fuente_texto` (select entre 4-5 combinaciones tipográficas precargadas vía `wp_enqueue_style` de Google Fonts o fuentes locales).
- `telefono_reservas`, `email_contacto`, `whatsapp` (para botones flotantes/CTA).
- `orden_secciones` (control tipo *sortable* — puede requerir un control custom `WP_Customize_Control` con JS de arrastrar y soltar, o alternativamente una lista de checkboxes con campo numérico de orden si se prioriza simplicidad).

### Sección 1 — Hero
- `hero_tipo` (radio: "Vídeo" / "Imagen").
- `hero_video` (control de subida de archivo, `mp4`).
- `hero_imagen_fallback` / `hero_imagen` (media uploader, imagen).
- `hero_titulo`, `hero_subtitulo` (texto).
- `hero_texto_boton`, `hero_url_boton` (por defecto enlaza a la página de Reservas).
- `hero_activo` (checkbox mostrar/ocultar sección).

### Sección 2 — Historia
- `historia_titulo`
- `historia_texto` (textarea/WYSIWYG vía `WP_Customize_Control` extendido o remitir a página vinculada).
- `historia_imagen`
- `historia_activo`

### Sección 3 — Carta destacada
- `carta_titulo`, `carta_subtitulo`
- `carta_platos_destacados` (relación con CPT `plato`, selección múltiple de hasta 4-6 platos destacados).
- `carta_texto_boton` / enlaza automáticamente a `page-carta.php`.
- `carta_activo`

### Sección 4 — Galería / Espacios
- `galeria_titulo`
- `galeria_imagenes` (control de galería múltiple, guardar array de IDs de adjuntos).
- `galeria_activo`

### Sección 5 — Reservas (home)
- `reservas_titulo`, `reservas_texto`
- `reservas_imagen_fondo`
- `reservas_modo` (radio: "Formulario embebido" / "Solo botón CTA a página dedicada").
- `reservas_activo`

### Sección 6 — Ubicación
- `ubicacion_direccion`, `ubicacion_lat`, `ubicacion_lng` (para el mapa embebido).
- `ubicacion_horario` (repetidor simple día/horario, o textarea estructurado).
- `ubicacion_activo`

### Sección 7 — Footer / Redes sociales
- `rrss_instagram`, `rrss_facebook`, `rrss_tiktok`, `rrss_tripadvisor`
- `footer_texto_legal` (copyright dinámico con `date('Y')`)
- Enlaces automáticos a páginas legales (se generan solas si existen).

## Notas de implementación

- Cada `add_setting` con `sanitize_callback` explícito (`sanitize_text_field`, `absint`, `wp_kses_post`, `esc_url_raw`, según el tipo).
- Usar `WP_Customize_Media_Control` para vídeo/imagen, no un simple `text`.
- Para el "orden de secciones", si el drag&drop resulta muy complejo para el alcance inicial, alternativa aceptable: cada sección tiene un control numérico `orden` (1-7) y `front-page.php` ordena por ese valor con `usort()`. Documentarlo igualmente como mejora futura con JS custom control.
- Todos los valores por defecto (`default`) deben ser neutros (ej. "Escribe aquí el título de tu restaurante"), nunca contenido copiado del sitio de referencia.
- Añadir botón "Restablecer valores por defecto" por sección si es viable (opcional, buena práctica de UX).

Continúa con `03-SECCIONES-CONTENIDO.md`.
