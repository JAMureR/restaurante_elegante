# 08 — Checklist final de QA y entrega

## Personalización
- [ ] Todas las secciones de home editables desde Apariencia > Personalizar.
- [ ] Se pueden activar/desactivar secciones individualmente.
- [ ] Se pueden reordenar (o al menos configurar orden numérico) las secciones.
- [ ] Vídeo e imágenes del hero sustituibles desde el Customizer.
- [ ] Galería editable (añadir/quitar imágenes) sin código.
- [ ] Colores y tipografía globales configurables.

## Reservas
- [ ] Formulario valida en cliente y servidor.
- [ ] Reserva se guarda correctamente en `wp_nudo_reservas`.
- [ ] Email de confirmación llega al cliente (revisar spam).
- [ ] Email de notificación llega al restaurante.
- [ ] Panel de gestión de reservas funcional en wp-admin (filtrar, confirmar, cancelar, exportar).
- [ ] Protección anti-spam activa (honeypot y/o captcha).
- [ ] No se pueden reservar fechas/horas pasadas ni fuera de horario.

## Carta
- [ ] CPT `plato` y taxonomía `categoria_carta` funcionando.
- [ ] Página de carta muestra platos agrupados y ordenados correctamente.
- [ ] Se pueden marcar platos como no disponibles sin borrarlos.
- [ ] (Si aplica) Multiidioma ES/EN funcionando.

## Legal
- [ ] Banner de cookies bloquea scripts no esenciales hasta consentimiento.
- [ ] Botón "Rechazar todas" con el mismo nivel de visibilidad que "Aceptar todas".
- [ ] Páginas publicadas: Política de Privacidad, Política de Cookies, Aviso Legal, Condiciones de Reserva.
- [ ] Checkbox de privacidad obligatorio y no premarcado en el formulario de reservas.
- [ ] Enlace "Configurar cookies" accesible desde el footer en todo momento.

## SEO y rendimiento
- [ ] JSON-LD `Restaurant` presente y validado (Rich Results Test de Google).
- [ ] Meta title/description configurados en todas las páginas.
- [ ] Sitemap XML accesible.
- [ ] Lighthouse mobile: Performance ≥ 85, Accesibilidad/SEO/Buenas Prácticas ≥ 90.
- [ ] Imágenes con `alt`, lazy loading activo.

## General
- [ ] Sin errores/warnings con `WP_DEBUG` activo.
- [ ] Responsive correcto en móvil, tablet y desktop.
- [ ] Probado en Chrome, Safari, Firefox y un Android/iOS real.
- [ ] Copia de seguridad configurada (plugin de backups o backups del hosting).
- [ ] `README.md` del tema entregado explicando cómo editar cada sección.
- [ ] Ningún texto/imagen/vídeo copiado literalmente del sitio de referencia (todo contenido es propio del cliente).
