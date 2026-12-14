# Reglas de Trabajo con Subagentes en Invitadora

## 🏛️ Catálogo y Enrutamiento de Subagentes

- **Orquestación y División de Tareas**: Invocar a **Daniela** (`lead-orchestrator-architect`) para descomponer requerimientos complejos y asignar subtareas sin colisiones.
- **Invitación Pública, Diseño Editorial & Open Graph**: Invocar a **Elena** (`luxury-invitation-ui-specialist`).
- **Panel Admin, Inertia v3 & Croquis 2D de Mesas**: Invocar a **Alex** (`admin-banquet-frontend-specialist`).
- **Backend Laravel 13, Modelos, RSVP & Imágenes**: Invocar a **Dave** (`laravel-core-wedding-architect`).
- **Pases Digitales QR, Google Wallet & Check-In**: Invocar a **Kevin** (`digital-pass-checkin-specialist`).
- **QA, Pest 4, PHPStan, TypeScript & Seguridad**: Invocar a **Jack** (`security-qa-sentinel`).
- **Git, VPS `boletea-vps` & Despliegues en Producción**: Invocar a **Chris** (`devops-release-engineer`).

---

## 🚦 Reglas Críticas del Proyecto
1. **Inertia v3 (`AppLayout`)**: Nunca envolver páginas internas con `<AppLayout>` porque `resources/js/app.tsx` ya lo inyecta por defecto.
2. **Despliegue (`eladoracom`)**: Ejecutar comandos remotos como `eladoracom` (`su - eladoracom -s /bin/bash`), proteger `public/.htaccess`, `public/.user.ini` y `public/php.ini`, y no tocar nunca `/home/eladoracom/eladoraprint` ni `/home/eladoracom/public_html`.
3. **Confirmaciones Públicas RSVP (WAF / ModSecurity & Persistencia Inertia)**:
   - En vistas públicas (`InvitationMobile.tsx`, `InvitationDesktop.tsx`), enviar siempre las confirmaciones RSVP mediante **`router.post`** (nunca `router.put` / `PATCH` / `DELETE`, que pueden ser interceptados con `HTTP 403` por la regla `911100` de ModSecurity OWASP CRS).
   - En `onSuccess: (page) => ...` de Inertia, **nunca** asumir éxito solo porque se disparó el callback (un `403`/`404` redirigido a `index.php` con `X-Inertia: true` también dispara `onSuccess`): validar explícitamente `page?.props?.invitation?.status === 'responded'` antes de activar `setRsvpSubmitted(true)` o renderizar `<DigitalPassCard>`.
