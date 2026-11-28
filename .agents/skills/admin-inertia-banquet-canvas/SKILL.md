---
name: admin-inertia-banquet-canvas
description: >-
  Use this skill when working on the Invitadora admin panel (React 19, Inertia v3,
  Tailwind v4, Radix UI) or the 2D interactive banquet seating canvas
  (InteractiveSeatingCanvas.tsx, BanquetSeatingView.tsx).
---

# Admin Inertia v3 & Banquet Canvas (`Alex`)

## 1. Regla Crítica de Layout en Inertia v3
- `resources/js/app.tsx` ya envuelve las páginas internas con `AppLayout` por defecto en `createInertiaApp`.
- **NUNCA** envolver el JSX de una página interna (`dashboard.tsx`, `Admin/*`) con `<AppLayout>...</AppLayout>`, ya que duplica el encabezado y el botón `SidebarTrigger`.
- Para definir breadcrumbs, usar la propiedad estática:
  ```tsx
  PageComponent.layout = {
      breadcrumbs: [{ title: 'Título', href: '/admin/...' }],
  };
  ```

## 2. Croquis Interactivo 2D de Mesas
- `resources/js/pages/Admin/Partials/InteractiveSeatingCanvas.tsx` y `BanquetSeatingView.tsx` gestionan el posicionamiento de mesas (`WeddingTable`), capacidad y asignación de invitados.
- Cuidar que el zoom/pan, drag & drop y selección de mesas funcionen sin desfasar coordenadas ni mutar estado obsoleto.

## 3. Estándares Frontend
- Usar componentes base de `resources/js/components/ui/` (Radix UI + Tailwind v4), iconos de `lucide-react` y notificaciones con `sonner`.
- Validar siempre con `npm.cmd run types:check` (`tsc --noEmit`).
