# PROMPT MAESTRO — Web WordPress para restaurante (estilo NUDO Sevilla)

> Copia y pega este prompt completo en tu IA agéntica (Claude Code, Cursor, etc.) como primer mensaje. El agente debe leer también el resto de archivos de esta carpeta `docs-ia/` antes de escribir código.

---

## CONTEXTO

Voy a construir un **tema de WordPress a medida** para un restaurante, con la estética de referencia de `https://www.nudorestaurante.com/`: diseño mediterráneo contemporáneo, tonos tierra y madera clara, tipografía elegante y minimalista, vídeo/imagen de cabecera a pantalla completa, secciones amplias con mucho espacio en blanco, y un tono cálido y cercano.

**No se debe copiar ni un solo texto, imagen o vídeo real de esa web** (derechos de autor). Es solo referencia de estilo, estructura y experiencia de usuario. Todo el contenido final (textos, fotos, vídeos) será sustituido por el cliente desde el panel de personalización.

## OBJETIVO

Construir un tema de WordPress **100% personalizable desde Apariencia > Personalizar**, con las siguientes secciones en la home, en este orden:

1. **Hero** (vídeo o imagen de fondo a pantalla completa + logo + CTA "Reservar")
2. **Historia / Sobre nosotros**
3. **Carta** (destacados + enlace a carta completa)
4. **Espacios / Galería** (interior, terraza, ambiente)
5. **Reservas** (formulario de reserva embebido o CTA)
6. **Ubicación** (mapa + horario + dirección)
7. **Footer** (redes sociales, contacto, enlaces legales)

Cada sección debe:
- Poder activarse/desactivarse individualmente.
- Permitir editar textos, imágenes y vídeos sin tocar código.
- Reordenarse o mostrarse en el orden configurado (usar `wp_customize` con `priority` o un builder de secciones).

## FUNCIONALIDADES OBLIGATORIAS

1. **Tema personalizable vía Customizer** (ver `02-CUSTOMIZER-PERSONALIZACION.md`).
2. **Sistema de reservas propio** con emails de confirmación automáticos (ver `04-SISTEMA-RESERVAS.md`).
3. **Carta/menú digital gestionable** desde el admin, multilingüe ES/EN (ver `05-CARTA-DIGITAL.md`).
4. **Página de ubicación e historia** editables.
5. **Cumplimiento legal español/UE**: aviso de cookies, política de privacidad, política de cookies, aviso legal, términos de reserva (ver `06-LEGAL-COOKIES-RGPD.md`).
6. **Buenas prácticas de rendimiento, SEO y accesibilidad** (ver `07-SEO-RENDIMIENTO-ACCESIBILIDAD.md`).
7. **Responsive** (mobile-first) y compatible con los navegadores actuales.

## STACK TÉCNICO

- WordPress (última versión estable), PHP 8.1+.
- Tema **hijo o a medida** (no builder pesado como Elementor salvo que se indique lo contrario) construido con:
  - `_s`/`underscores` como base o tema desde cero con `functions.php` modular.
  - Customizer API nativo (`WP_Customize_Manager`) — nada de plugins de "page builder" para las secciones clave, para mantener rendimiento y control total.
  - ACF (Advanced Custom Fields) **solo si es necesario** para repetidores complejos (galería, carta), pero todo lo de la home vía Customizer según petición.
- Sin dependencias innecesarias de plugins de terceros pesados.
- Base de datos: tabla propia `wp_nudo_reservas` para las reservas (ver archivo 04).
- Envío de correo: `wp_mail()` configurado con SMTP (recomendar plugin WP Mail SMTP o Brevo/SendGrid API).

## FORMA DE TRABAJAR (para el agente)

1. Lee TODOS los archivos `.md` de esta carpeta antes de generar nada.
2. Propón primero la **estructura de carpetas del tema** y espera confirmación.
3. Desarrolla de forma incremental: primero estructura y Customizer, luego secciones, luego reservas, luego legal, luego SEO/performance.
4. Después de cada bloque, genera un resumen de qué se ha creado y qué queda pendiente.
5. Sigue los **Estándares de Codificación de WordPress** (WPCS): naming, escaping (`esc_html`, `esc_url`, `esc_attr`), sanitización (`sanitize_text_field`, nonces en formularios), prefijo único para funciones/hooks (ej. `nudo_`).
6. Todo el texto visible debe ir con `__()` / `_e()` para que la web sea traducible (aunque de partida solo se use en español).
7. No hardcodees textos, imágenes ni vídeos del sitio de referencia: usa placeholders y valores por defecto neutros.
8. Entrega también un `README.md` del tema explicando cómo instalarlo, activarlo y configurar cada sección desde el Customizer.

## CRITERIOS DE ACEPTACIÓN

- [ ] Todas las secciones de la home son editables desde Apariencia > Personalizar sin tocar código.
- [ ] Se pueden subir/cambiar vídeos e imágenes desde el Customizer (Media Uploader nativo).
- [ ] El sistema de reservas guarda la reserva en BBDD, envía email de confirmación al cliente y notificación al restaurante, y valida los datos (fecha futura, aforo, campos obligatorios).
- [ ] La carta se gestiona como contenido estructurado (categorías, platos, precios, alérgenos opcionales) editable desde el admin.
- [ ] Existe banner de cookies funcional que bloquea scripts no esenciales hasta consentimiento.
- [ ] Existen páginas legales: Política de Privacidad, Política de Cookies, Aviso Legal, Condiciones de Reserva.
- [ ] Lighthouse (mobile) ≥ 85 en Performance, ≥ 90 en Accesibilidad, SEO y Buenas Prácticas.
- [ ] El tema no genera errores ni warnings con `WP_DEBUG` activado.

---

Continúa con `01-ARQUITECTURA-TECNICA.md`.
