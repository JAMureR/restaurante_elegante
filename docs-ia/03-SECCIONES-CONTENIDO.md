# 03 — Secciones de la página de inicio

Orden por defecto (configurable, ver archivo 02):

## 1. Hero
- Vídeo o imagen a pantalla completa (`100vh`, `object-fit: cover`).
- Overlay oscuro semitransparente para legibilidad del texto.
- Logo centrado o esquina superior, título principal, subtítulo corto, botón CTA "Reservar mesa".
- Scroll indicator sutil (flecha animada) para invitar a bajar.
- En móvil: sustituir vídeo por imagen estática (ahorro de datos) salvo que el hosting soporte bien vídeo comprimido.

## 2. Historia / Sobre nosotros
- Layout dos columnas: imagen + texto (o texto + imagen alterno).
- Título, texto editorial breve (2-3 párrafos vía Customizer o vinculado a página "Nuestra Historia" con más extensión).
- Botón opcional "Conoce nuestra historia" → enlaza a `page-historia.php` con el relato completo.

## 3. Carta destacada
- Grid de 3-6 tarjetas con: foto del plato, nombre, precio, descripción corta.
- Botón "Ver carta completa" → `page-carta.php`.
- Los platos destacados se seleccionan desde el Customizer entre los registrados como CPT `plato`.

## 4. Galería / Espacios
- Mosaico responsive (CSS grid) de fotos del interior, terraza, detalles.
- Lightbox ligero al hacer clic (JS vanilla, sin dependencias pesadas).

## 5. Reservas
- Si `reservas_modo = embebido`: formulario directo en la home (ver campos en `04-SISTEMA-RESERVAS.md`).
- Si `reservas_modo = cta`: bloque con imagen de fondo, texto persuasivo y botón grande a `page-reservas.php`.

## 6. Ubicación
- Mapa embebido (Google Maps o OpenStreetMap/Leaflet para no depender de API key de pago) usando lat/lng del Customizer.
- Dirección, horario de apertura (tabla clara por días), botón "Cómo llegar" (enlace directo a Google Maps con las coordenadas).

## 7. Footer
- Logo, redes sociales, teléfono/email clicables, horario resumido.
- Enlaces legales: Política de Privacidad · Política de Cookies · Aviso Legal · Condiciones de Reserva.
- Copyright dinámico.

## Páginas internas dedicadas

- **`page-carta.php`**: carta completa organizada por categorías (Entrantes, Para compartir, Principales, Postres, Bebidas/Coctelería), con toggle de idioma ES/EN si se activa Polylang.
- **`page-historia.php`**: relato largo de la historia del restaurante, con línea temporal opcional (hitos con fecha).
- **`page-ubicacion.php`**: mapa grande, transporte público cercano, parking, accesibilidad del local.
- **`page-reservas.php`**: formulario completo de reservas con validación y confirmación.
- **Páginas legales**: generadas automáticamente al activar el tema (`register_activation_hook`-equivalente con `after_switch_theme`) si no existen: Política de Privacidad, Política de Cookies, Aviso Legal, Condiciones de Reserva.

Continúa con `04-SISTEMA-RESERVAS.md`.
