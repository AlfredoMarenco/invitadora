---
name: laravel-wedding-domain-architecture
description: >-
  Use this skill when modifying Laravel 13 models, migrations, controllers,
  RSVP logic, planner permissions (PreventPlannerModifications), or image optimization
  in Invitadora.
---

# Laravel 13 Wedding Domain Architecture (`Dave`)

## 1. Modelos Principales (`app/Models/`)
- `Wedding`: Configuración central de la boda, fechas, sedes, textos, colores y `og_image_path`.
- `Invitation`: Código único de invitación, pases asignados, estado de confirmación y relación con `Guest`.
- `Guest`: Invitados individuales vinculados a `Invitation` y `WeddingTable`.
- `WeddingTable`, `Hotel`, `GalleryImage`, `User`.

## 2. Reglas de Negocio y Seguridad
- **RSVP (`PublicRsvpController.php` / `routes/public.php`)**: Mantener `Route::match(['put', 'post'], '/public/rsvp/{token}', ...)` con `POST` como método primario del cliente para evitar bloqueos WAF (`OWASP CRS 911100`), validar cupo máximo de pases, actualizar asistencia en transacción preservando el `checkin_code` generado al crear cada `Guest`, y disparar `GuestRsvpNotification`.
- **Permisos de Planner**: Respetar el middleware `PreventPlannerModifications` para restringir acciones destructivas o administrativas según el rol.
- **Optimización de Imágenes**: Usar `app/Support/ImageOptimizer.php` al subir fotos en `GalleryController` o portadas en `WeddingController`.

## 3. Estilo y Calidad PHP
- Seguir Laravel Pint (`.\vendor\bin\pint --dirty`) y tipado compatible con Larastan/PHPStan (`phpstan.neon`).
