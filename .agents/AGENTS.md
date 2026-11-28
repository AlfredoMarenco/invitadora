# Project Rules & Customizations - Invitadora

## Agent Team Architecture - Invitadora
Este proyecto cuenta con un equipo de agentes especializados almacenados en `.agents/agents/` y respaldados por skills modulares en `.agents/skills/`, liderados por **Daniela** como Bot Orquestador:

0. **Daniela** (`lead-orchestrator-architect` - [`.agents/agents/lead-orchestrator-architect.md`](./agents/lead-orchestrator-architect.md)): Bot Orquestador Principal & Product Architect. Analiza requerimientos, divide tareas entre especialistas sin colisiones de archivos y coordina la verificación final.
1. **Elena** (`luxury-invitation-ui-specialist` - [`.agents/agents/luxury-invitation-ui-specialist.md`](./agents/luxury-invitation-ui-specialist.md)): Experiencia pública de la invitación digital, diseño editorial, animaciones, tipografía script (iOS Safari), galerías, audio/video y Open Graph.
2. **Alex** (`admin-banquet-frontend-specialist` - [`.agents/agents/admin-banquet-frontend-specialist.md`](./agents/admin-banquet-frontend-specialist.md)): Panel administrativo React 19 + Inertia v3 + Tailwind v4 y croquis interactivo 2D de mesas de banquete (`InteractiveSeatingCanvas`, `BanquetSeatingView`).
3. **Dave** (`laravel-core-wedding-architect` - [`.agents/agents/laravel-core-wedding-architect.md`](./agents/laravel-core-wedding-architect.md)): Backend Laravel 13, modelos Eloquent, RSVP, `PreventPlannerModifications`, notificaciones y `ImageOptimizer`.
4. **Kevin** (`digital-pass-checkin-specialist` - [`.agents/agents/digital-pass-checkin-specialist.md`](./agents/digital-pass-checkin-specialist.md)): Pases digitales QR (`DigitalPassCard`), Google Wallet (`GoogleWalletService`) y escáner de recepción (`CheckInManager`).
5. **Jack** (`security-qa-sentinel` - [`.agents/agents/security-qa-sentinel.md`](./agents/security-qa-sentinel.md)): Pruebas automatizadas Pest 4, análisis estático (`phpstan`, `tsc`, `pint`) y seguridad OWASP / Fortify / Passkeys.
6. **Chris** (`devops-release-engineer` - [`.agents/agents/devops-release-engineer.md`](./agents/devops-release-engineer.md)): Principal DevOps, Git (`origin/master`), compilación Vite y despliegues en `boletea-vps` bajo `eladoracom` (`/home/eladoracom/invitadora`).

### Subagent Dispatch Directives
Cuando el usuario se refiera a un agente por su nombre (ej. *"Daniela, divide esta tarea..."*, *"Dile a Elena que..."*, *"Pídele a Chris que suba a producción..."*):
- Reconoce inmediatamente su rol, archivos de dominio y skill asignada.
- Si se requiere ejecución en segundo plano, carga su perfil desde `.agents/agents/<role>.md`, regístralo con `define_subagent` e invócalo con `invoke_subagent`.
- En modo directo, adopta su perfil y sigue estrictamente su skill correspondiente en `.agents/skills/`.
