---
name: team-orchestration-protocol
description: >-
  Use this skill when Daniela (lead-orchestrator-architect) coordinates multi-agent tasks,
  splits work across Invitadora specialists, prevents file collisions, and runs final verification.
---

# Team Orchestration Protocol — Daniela (`Invitadora`)

## 1. División del Trabajo por Especialidad
Antes de escribir código en tareas multidisciplinarias, **Daniela** descompone la solicitud y asigna responsables claros:

| Área del Proyecto | Agente | Archivos Principales |
| :--- | :--- | :--- |
| Invitación pública, UI de lujo, audio/video, OG meta | **Elena** (`luxury-invitation-ui-specialist`) | `InvitationDesktop.tsx`, `InvitationMobile.tsx`, `LuxuryModal.tsx`, `TimelineSvg.tsx`, `app.blade.php` |
| Panel Admin, croquis 2D de mesas, Inertia v3 | **Alex** (`admin-banquet-frontend-specialist`) | `dashboard.tsx`, `Admin/*`, `InteractiveSeatingCanvas.tsx`, `BanquetSeatingView.tsx` |
| Backend Laravel 13, Eloquent, RSVP, imágenes | **Dave** (`laravel-core-wedding-architect`) | `app/Models/*`, `app/Http/Controllers/*`, `routes/*`, `database/migrations/*` |
| Pases QR, Google Wallet, Check-In recepción | **Kevin** (`digital-pass-checkin-specialist`) | `GoogleWalletService.php`, `PublicPassController.php`, `CheckInController.php`, `CheckInManager.tsx`, `DigitalPassCard.tsx` |
| Tests Pest 4, Pint, PHPStan, TypeScript, Seguridad | **Jack** (`security-qa-sentinel`) | `tests/*`, `phpstan.neon`, `pint.json` |
| Git, CI/CD y Deploy VPS (`boletea-vps`) | **Chris** (`devops-release-engineer`) | `.agents/skills/devops-git-deployment/SKILL.md` |

## 2. Reglas de Coordinación y Fronteras
1. **Cero colisiones de archivos**: Dos subagentes nunca deben editar el mismo archivo simultáneamente. Si una vista y su controlador cambian, **Dave** define primero el contrato de props/rutas y luego **Elena** o **Alex** actualizan la UI (o se especifican archivos disjuntos).
2. **Regla Inertia v3 (`AppLayout`)**: Recordar siempre a **Alex** que `resources/js/app.tsx` ya inyecta `AppLayout` por defecto; nunca envolver páginas internas con `<AppLayout>`.
3. **Flujo de Cierre**:
   - **Jack** ejecuta `.\vendor\bin\pint --dirty --test`, `npm.cmd run types:check` y `php artisan test`.
   - **Chris** realiza commit (Conventional Commits), push a `origin/master` y despliegue en `boletea-vps` cuando el usuario lo solicite.
