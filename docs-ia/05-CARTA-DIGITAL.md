# 05 — Carta digital

## Modelo de contenido

- **Custom Post Type** `plato` (`nudo_plato` internamente) — no usar `post` estándar para no mezclar con el blog.
  - Campos vía ACF o meta boxes nativos: `precio`, `descripcion_corta`, `alergenos` (checkbox múltiple: gluten, lactosa, frutos secos, marisco...), `imagen_destacada` (usar `featured image` nativo), `destacado` (boolean, para aparecer en home), `disponible` (boolean, para retirar temporalmente un plato sin borrarlo).
- **Taxonomía** `categoria_carta`: Entrantes, Para compartir, Principales, Postres, Bebidas, Coctelería (editable, el admin puede añadir más).
- Orden de platos dentro de cada categoría: usar `menu_order` nativo con drag&drop (`page-attributes` + JS o plugin ligero de orden).

## Página de carta (`page-carta.php`)

- Navegación por categorías (tabs o anclas con scroll suave).
- Cada plato: nombre, descripción corta, precio, iconos de alérgenos, foto opcional (no obligatoria para no sobrecargar si no hay fotos de todos los platos).
- Botón de descarga en PDF (opcional, generar automáticamente o subir manualmente un PDF de refuerzo para quien lo prefiera).
- Selector de idioma ES/EN si se activa Polylang: cada plato con su traducción vinculada.

## Gestión desde el admin

- Listado estándar de WP con columnas personalizadas: categoría, precio, destacado, disponible.
- Filtro rápido por categoría.
- Duplicar plato (función útil para crear variantes rápido).

## Rendimiento

- Cachear la consulta de la carta completa con `transient` (invalidar al guardar/editar un plato) para no recalcular en cada visita.

Continúa con `06-LEGAL-COOKIES-RGPD.md`.
