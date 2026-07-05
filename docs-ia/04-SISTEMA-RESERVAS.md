# 04 — Sistema de reservas con confirmación por email

## Decisión de enfoque

Dos caminos válidos, el agente debe preguntar cuál prefiere el usuario si no está claro, pero por defecto construir la **Opción A** (control total, sin dependencias de pago):

- **Opción A — Sistema propio** (recomendado por defecto): tabla `wp_nudo_reservas` + formulario + AJAX + emails. Cero cuotas mensuales, control total del dato (importante para RGPD).
- **Opción B — Integración con plugin especializado** (Amelia, Bookly, o similar) si se necesita gestión avanzada de aforo/turnos/pagos. Más rápido de montar pero con coste de licencia y menos control de estética.

Este documento detalla la **Opción A**.

## Modelo de datos

Tabla `wp_nudo_reservas`:

| Campo | Tipo | Notas |
|---|---|---|
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK |
| nombre | VARCHAR(120) | obligatorio |
| email | VARCHAR(190) | obligatorio, validado |
| telefono | VARCHAR(30) | obligatorio |
| fecha | DATE | obligatorio, debe ser >= hoy |
| hora | TIME | obligatorio, dentro del horario configurado |
| comensales | SMALLINT | obligatorio, min 1, max configurable |
| comentarios | TEXT | opcional (alergias, ocasión especial...) |
| estado | ENUM('pendiente','confirmada','cancelada') | default 'pendiente' |
| token_confirmacion | VARCHAR(64) | para enlace de confirmación/cancelación en el email |
| creado_en | DATETIME | default NOW() |
| ip_origen | VARCHAR(45) | para control anti-spam/auditoría |

Creación vía `dbDelta()` en la activación del tema, prefijo respetando `$wpdb->prefix`.

## Flujo de reserva

1. Usuario rellena formulario (nombre, email, teléfono, fecha, hora, nº comensales, comentarios) + checkbox obligatorio de aceptación de Política de Privacidad (enlazada).
2. Validación **cliente** (JS: campos obligatorios, formato email/teléfono, fecha no pasada) + validación **servidor** (nunca confiar solo en el JS).
3. Protección anti-spam: **honeypot** simple + límite de envíos por IP/tiempo (`transient` de WP) en lugar de reCAPTCHA si se quiere evitar dependencia de Google; si se prioriza robustez, añadir reCAPTCHA v3 o Cloudflare Turnstile (mencionarlo como opción en el banner de cookies/consentimiento si se usa).
4. Comprobación de nonce (`wp_verify_nonce`) y `check_ajax_referer`.
5. Inserción en `wp_nudo_reservas` con estado `pendiente`.
6. Envío de **dos emails**:
   - **Al cliente**: confirmación con resumen de la reserva (fecha, hora, comensales), enlace para cancelar si cambia de planes, datos de contacto del restaurante, y aviso de política de cancelación.
   - **Al restaurante**: notificación interna con todos los datos + enlace directo al panel de gestión en wp-admin.
7. El restaurante puede cambiar el estado a "confirmada" desde el admin, lo que dispara (opcional) un segundo email al cliente confirmando definitivamente si se opta por doble confirmación manual.

## Emails (plantillas HTML simples, responsive, sin frameworks pesados)

- Usar `wp_mail()` con `Content-Type: text/html` y una plantilla PHP en `inc/reservas/emails.php` con estructura tipo:
  - Cabecera con logo del restaurante (dinámico desde Customizer).
  - Cuerpo con los datos de la reserva.
  - Pie con dirección, teléfono, redes sociales y enlace a política de privacidad.
- Configurar **WP Mail SMTP** (o similar) apuntando a un proveedor real (Brevo, SendGrid, Amazon SES, o el SMTP del hosting) para evitar que los correos caigan en spam — el `wp_mail()` por defecto de muchos hostings es poco fiable.
- Asuntos claros: "Tu reserva en [Nombre Restaurante] — [fecha] a las [hora]".

## Panel de gestión en wp-admin

- Página de administración personalizada (`add_menu_page`) "Reservas NUDO" con:
  - Listado con filtro por fecha/estado, tipo `WP_List_Table` para aprovechar UI nativa de WP.
  - Acciones rápidas: confirmar, cancelar, eliminar, exportar a CSV.
  - Buscador por nombre/email/teléfono.
- Restringir acceso con `current_user_can('manage_options')` o un rol específico `gestor_reservas` si hay varios empleados.

## Reglas de negocio configurables (vía Customizer o página de ajustes propia)

- Horario de apertura por día (para no permitir reservas fuera de horario).
- Antelación mínima (ej. no reservar con menos de 2h de antelación).
- Aforo máximo simultáneo por franja horaria (opcional, fase 2).
- Tamaño máximo de grupo permitido online (ej. grupos de +10 → mensaje pidiendo llamar directamente).

## Cumplimiento legal específico de reservas

- Checkbox de aceptación de política de privacidad **obligatorio** antes de enviar.
- Guardar consentimiento explícito (fecha/hora de aceptación) junto a la reserva.
- Los datos de reservas se tratan como datos personales: definir plazo de conservación y purga automática (ej. borrar reservas +24 meses vía `wp_cron`) — documentarlo en la Política de Privacidad.

Continúa con `05-CARTA-DIGITAL.md`.
