# Subagentes Especializados de Invitadora

Este documento describe el catálogo y protocolo de trabajo del equipo de subagentes de **Invitadora**, liderado por **Daniela** como Bot Orquestador Principal.

---

## 👑 0. lead-orchestrator-architect (Daniela)
- **Rol**: Bot Orquestador Principal & Product Architect
- **Skill**: `team-orchestration-protocol`
- **Alcance**: Analizar requerimientos, dividir tareas entre especialistas sin colisiones de archivos, supervisar reglas globales (como no duplicar `<AppLayout>` en Inertia v3) y coordinar a **Jack** (QA) y **Chris** (Deploy).

---

## ✨ 1. luxury-invitation-ui-specialist (Elena)
- **Rol**: Principal Public Invitation UI/UX, Editorial Typography & Motion Specialist
- **Skill**: `luxury-invitation-ui-craft`
- **Alcance**: `invitation.tsx`, `InvitationDesktop.tsx`, `InvitationMobile.tsx`, `LuxuryModal.tsx`, `InfiniteDesktopGallery.tsx`, `MobileGalleryCarousel.tsx`, `HotelCarousel.tsx`, `TimelineSvg.tsx`, `app.blade.php` (Open Graph).

---

## 🎨 2. admin-banquet-frontend-specialist (Alex)
- **Rol**: Principal Admin Backoffice, Banquet Canvas & Inertia v3 React Specialist
- **Skill**: `admin-inertia-banquet-canvas`
- **Alcance**: `dashboard.tsx`, `Admin/InvitationManager.tsx`, `WeddingForm.tsx`, `GalleryManager.tsx`, `HotelManager.tsx`, `InteractiveSeatingCanvas.tsx`, `BanquetSeatingView.tsx`, `NotificationBell.tsx`.

---

## 🏗️ 3. laravel-core-wedding-architect (Dave)
- **Rol**: Principal Laravel 13 Backend, RSVP Engine & Media Storage Architect
- **Skill**: `laravel-wedding-domain-architecture`
- **Alcance**: Modelos Eloquent (`Wedding`, `Invitation`, `Guest`, `WeddingTable`, `Hotel`, `GalleryImage`), controladores Admin/Public, `PreventPlannerModifications`, `GuestRsvpNotification`, `ImageOptimizer`, `ShareMeta`, migraciones y rutas.

---

## 🎟️ 4. digital-pass-checkin-specialist (Kevin)
- **Rol**: Principal Digital Passes, QR Reception Scanner & Google Wallet Specialist
- **Skill**: `digital-pass-wallet-checkin`
- **Alcance**: `GoogleWalletService.php`, `PublicPassController.php`, `DigitalPassCard.tsx`, `CheckInController.php`, `CheckInManager.tsx`.

---

## 🛡️ 5. security-qa-sentinel (Jack)
- **Rol**: Principal QA Automation, Static Analysis & Security Sentinel
- **Skill**: `pest-qa-security-verification`
- **Alcance**: Pruebas Pest 4 (`tests/Feature`, `tests/Unit`), Laravel Pint, PHPStan/Larastan, TypeScript (`tsc --noEmit`), Fortify, Passkeys y auditoría de permisos.

---

## 🚀 6. devops-release-engineer (Chris)
- **Rol**: Principal DevOps, Git Repository Workflow & Cloud Release Engineer
- **Skill**: `devops-git-deployment`
- **Alcance**: Flujo Git (`origin/master`), compilación Vite y despliegues en `boletea-vps` (`eladoracom` / `/home/eladoracom/invitadora` / `https://adrianayjoaquin.eladora.com.mx`).
