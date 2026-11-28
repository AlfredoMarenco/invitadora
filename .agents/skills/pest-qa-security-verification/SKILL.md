---
name: pest-qa-security-verification
description: >-
  Use this skill when running or writing Pest 4 tests, static analysis (PHPStan,
  TypeScript, Laravel Pint), or auditing authentication and route security in Invitadora.
---

# Pest QA & Security Verification (`Jack`)

## 1. Pipeline de Verificación Local (Windows PowerShell)
Ejecutar antes de cualquier commit o despliegue:
1. Estilo PHP: `.\vendor\bin\pint --dirty --test`
2. Análisis estático PHP: `.\vendor\bin\phpstan analyse`
3. Tipos TypeScript: `npm.cmd run types:check`
4. Suite de pruebas Pest 4: `php artisan test`

## 2. Cobertura y Seguridad
- Escribir pruebas en `tests/Feature/` para flujos críticos (RSVP público, panel admin, pases digitales, metadata Open Graph).
- Verificar aislamiento de rutas en `routes/admin.php` vs `routes/public.php`, protección `PreventPlannerModifications` y autenticación Fortify / Passkeys.
