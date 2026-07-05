# 07 — SEO, rendimiento y accesibilidad

## SEO

- Meta `title` y `description` únicos por página, configurables (usar **Yoast SEO** o **Rank Math** en vez de reinventar campos, salvo que se prefiera 100% custom).
- **Datos estructurados Schema.org tipo `Restaurant`**: nombre, dirección, teléfono, horario (`openingHoursSpecification`), rango de precios, tipo de cocina, enlaces a redes sociales, geolocalización — insertado como JSON-LD en `<head>`.
- URLs limpias y semánticas (`/carta`, `/reservas`, `/ubicacion`, `/historia`).
- Sitemap XML automático (plugin SEO o `wp-sitemap.xml` nativo de WP).
- Etiquetas `alt` descriptivas en todas las imágenes (obligatorio también por accesibilidad).
- Open Graph y Twitter Cards para que al compartir en redes se vea bien (imagen, título, descripción).
- Google Business Profile: recomendar vincular la web y mantener coherencia NAP (Name, Address, Phone) exacta entre la web y la ficha de Google.

## Rendimiento

- Objetivo: **Core Web Vitals en verde** (LCP < 2.5s, CLS < 0.1, INP < 200ms).
- Vídeo del hero: comprimir a H.264, resolución adaptada, `poster` con imagen ligera, considerar servir imagen estática en conexiones lentas (`prefers-reduced-data` / detección de `navigator.connection`).
- Imágenes en WebP/AVIF con fallback, `srcset` y `sizes` correctos.
- CSS crítico inline para el above-the-fold del hero; el resto de CSS diferido.
- Minimizar JS: nada de librerías pesadas para cosas simples (lightbox, slider) — usar vanilla JS o librerías muy ligeras.
- Cache de página (plugin de caché o cache a nivel de servidor) + cache de objetos si el hosting lo soporte (Redis/Memcached).
- CDN para assets estáticos si el presupuesto lo permite.
- Lazy loading de imágenes y del mapa embebido de la sección Ubicación.

## Accesibilidad (WCAG 2.1 AA)

- Contraste de texto sobre fondo del hero y overlay suficiente (mínimo 4.5:1 para texto normal).
- Jerarquía de encabezados correcta (`h1` único por página, orden lógico `h2`, `h3`...).
- Navegación completa por teclado (foco visible, sin trampas de foco en el banner de cookies o modales de galería).
- Formularios con `<label>` asociado a cada campo, mensajes de error anunciados (`aria-live`).
- Vídeo de fondo con opción de pausa si dura más de 5s en bucle (requisito WCAG 2.2.2), o marcarlo como puramente decorativo sin audio.
- Texto alternativo en botones de icono (redes sociales, WhatsApp) con `aria-label`.

## Testing antes de entrega

- Lighthouse (Chrome DevTools) en mobile y desktop.
- Validar HTML (W3C validator) sin errores críticos.
- Probar formulario de reservas con datos reales en entorno de staging (verificar llegada de ambos emails).
- Revisar banner de cookies bloqueando efectivamente scripts de terceros antes del consentimiento (inspeccionar pestaña Network).
- Probar en al menos: Chrome, Safari (iOS), Firefox, y un Android real.

Continúa con `08-CHECKLIST-QA-ENTREGA.md`.
