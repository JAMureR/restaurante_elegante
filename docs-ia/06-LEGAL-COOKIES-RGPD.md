# 06 — Cumplimiento legal (RGPD / LSSI-CE / Ley de Cookies)

> Nota importante: esto es una guía técnica de implementación, **no asesoramiento legal**. El texto final de las políticas debe revisarlo un abogado o gestoría antes de publicar, especialmente los datos del responsable del tratamiento, la base legal exacta y los plazos de conservación reales del negocio.

## Banner de cookies

- Debe **bloquear cualquier script no esencial** (Google Analytics, mapas embebidos de terceros, píxeles de redes sociales, vídeo de YouTube/Vimeo embebido) **hasta que el usuario dé su consentimiento explícito**, según exige la AEPD.
- Opciones mínimas visibles con el mismo nivel de prominencia (nada de "Aceptar" grande y "Rechazar" escondido, la AEPD lo penaliza):
  - **Aceptar todas**
  - **Rechazar todas** (igual de accesible)
  - **Configurar** (panel con categorías: necesarias/técnicas, analíticas, personalización, marketing)
- Guardar el consentimiento (categoría por categoría) en cookie propia + registro con fecha, para poder demostrar cumplimiento.
- Implementación: puede construirse a medida (JS vanilla + `wp_localize_script`) o apoyarse en un plugin especializado (ej. **Complianz** o **CookieYes**) para reducir riesgo legal y mantenerse actualizado con cambios normativos — **recomendado usar plugin especializado** en vez de banner 100% custom, dado que la normativa cambia y estos plugins se actualizan.
- El mapa de Google Maps de la sección Ubicación debe ir detrás de un "click to load" con aviso, o cargarse solo tras aceptar cookies de terceros (Google Maps deja cookies).

## Páginas legales obligatorias

1. **Política de Privacidad**
   - Identidad y contacto del responsable del tratamiento.
   - Finalidad del tratamiento (gestionar reservas, atención al cliente, envío de comunicaciones si aplica).
   - Base legal (consentimiento / ejecución de un contrato al reservar).
   - Plazo de conservación de los datos de reservas.
   - Derechos ARCO+ (acceso, rectificación, supresión, oposición, portabilidad, limitación) y cómo ejercerlos.
   - Si hay transferencias internacionales (ej. proveedor de email en EE.UU.), mencionarlo con las garantías aplicables.

2. **Política de Cookies**
   - Listado de cookies usadas (nombre, finalidad, duración, propia/tercero), agrupadas por categoría.
   - Cómo revocar el consentimiento en cualquier momento (enlace/botón persistente, ej. en el footer: "Configurar cookies").

3. **Aviso Legal**
   - Datos identificativos de la empresa (razón social, NIF, dirección, registro mercantil si aplica, email de contacto) — requisito de la LSSI-CE para cualquier web con actividad comercial en España.

4. **Condiciones de Reserva** (recomendado, aunque no obligatorio por ley, buena práctica comercial)
   - Política de cancelación/no-show, tiempo de cortesía de la mesa, política sobre grupos grandes.

## Formulario de reservas y contacto

- Checkbox de aceptación de la Política de Privacidad **no premarcado** (el consentimiento debe ser un acto afirmativo, no por omisión).
- Enlazar la política real, no un placeholder, antes de publicar.

## Accesibilidad legal (EAA / futuro requisito UE)

- Contraste de color AA mínimo, navegación por teclado, `alt` en todas las imágenes, foco visible en el banner de cookies y formularios (ver también `07-SEO-RENDIMIENTO-ACCESIBILIDAD.md`).

Continúa con `07-SEO-RENDIMIENTO-ACCESIBILIDAD.md`.
