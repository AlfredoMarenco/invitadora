---
name: luxury-invitation-ui-craft
description: >-
  Use this skill when building or fixing the public wedding invitation experience
  (InvitationDesktop.tsx, InvitationMobile.tsx, LuxuryModal, galleries, audio/video,
  iOS Safari script font rendering, and WhatsApp Open Graph metadata).
---

# Luxury Invitation UI Craft (`Elena`)

## 1. Arquitectura de Vistas Públicas
- `resources/js/pages/invitation.tsx` actúa como punto de entrada y selecciona `InvitationDesktop.tsx` o `InvitationMobile.tsx`.
- Mantener paridad funcional entre Desktop y Móvil (sobre interactivo, sello, cuenta regresiva, itinerario con `TimelineSvg.tsx`, carrusel de hoteles `HotelCarousel.tsx`, galería y confirmación RSVP).

## 2. Reglas de Renderizado y Portales (iOS Safari / Tablet)
- **Tipografía Script**: En iOS Safari, las fuentes script pueden recortarse en ascendentes/descendentes si el contenedor tiene `overflow-hidden` o `line-height` muy ajustado. Usar padding vertical suficiente y `overflow-visible` donde corresponda.
- **Modales (`LuxuryModal.tsx`)**: Renderizar mediante React Portal (`createPortal`) sobre `document.body` para evitar problemas de `z-index` o `transform` en contenedores padres.
- **Imágenes en iOS**: Evitar transformaciones CSS que rompan el renderizado de imágenes pesadas en Safari móvil; usar rutas optimizadas generadas por `ImageOptimizer`.

## 3. SEO & Open Graph (WhatsApp / Redes)
- La metadata personalizada por boda/invitado se resuelve en `app/Support/ShareMeta.php` y se inyecta en `resources/views/app.blade.php`.
- Verificar que `og:title`, `og:description`, `og:image` y favicons (`/favicon.svg`, `/apple-touch-icon.png`) apunten a URLs absolutas válidas.

## 4. Confirmación RSVP Resiliente a WAF
- Usar `router.post(\`/public/rsvp/\${invitation.token}\`, payload)` en ambas vistas (`InvitationDesktop.tsx` e `InvitationMobile.tsx`) para evitar bloqueos de métodos `PUT` en firewalls/WAF.
- Verificar `page?.props?.invitation?.status === 'responded'` dentro de `onSuccess` antes de mostrar `<DigitalPassCard>`, mostrando un mensaje de error/reintento (`setRsvpError(...)`) si el estado persistido no cambió.
