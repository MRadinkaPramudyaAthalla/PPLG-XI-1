# Joyful Classroom UI Design

## Intent

Redesign the public and admin areas of WebKelas into a fresh, friendly, joyful
classroom experience while preserving every existing route, feature, data model,
and action.

## Approved Direction

Use the "Fresh & Cerah" A palette:

- Primary gradient: blue-violet through sky blue to mint green.
- Accent colors: warm yellow, coral, sky, mint, and soft lilac.
- Main surfaces: warm white or white with low-contrast warm borders.
- Buttons and status elements use pill or rounded-rectangle shapes.
- Cards use soft shadows and 16-24px radii.
- Decorative depth is CSS-only: gradients, highlights, shadows, and 3D-style
  geometric forms. Do not install a 3D rendering library for this redesign.
- Emoji are not used as interface icons. Use consistent stroke SVG icons.
- Preserve readable Indonesian copy and responsive behavior.

## Goals

- Apply one visual language across the public pages, login, and admin dashboard.
- Improve visual hierarchy for navigation, announcements, schedules, members,
  galleries, forms, tables, and feedback messages.
- Keep all existing Blade views and Laravel controllers operational.
- Preserve keyboard focus visibility and sufficient text/background contrast.

## Non-goals

- Replacing Blade or introducing a frontend framework.
- Adding new application features or changing database behavior.
- Adding Three.js or another 3D library.
- Performing broad copy rewrites unrelated to the visual redesign.

## Anti-goals

- A crowded children's-theme style with emoji, excessive motion, or oversized
  decorations.
- A dark-only admin theme or any contrast-reducing visual treatment.
- Utility changes that break form submission, route names, or asset paths.

## Constraints

- Continue using Tailwind CSS and the existing Vite build.
- Shared public and admin layouts own their global navigation styles.
- Public page-specific layouts keep their existing Blade data contracts.
- Admin CRUD pages keep their existing fields and server validation.
- Decorative animations must respect `prefers-reduced-motion`.

## Approaches

1. **Shared layout and utility classes** - Centralize the joyful palette and
   reusable visual patterns in `resources/css/app.css`, then update existing
   Blade layouts and pages. This is the approved approach because it is small,
   consistent, and works with the current stack.
2. **New component framework** - Add shadcn or a React island. Rejected because
   it does not improve this Blade/Laravel application's existing UX and adds
   dependency and migration risk.
3. **Pixel-only per-page CSS** - Give every page unrelated custom styles.
   Rejected because it would create inconsistent and harder-to-maintain UI.

## Left to the Builder

- Exact SVG source shapes, icon sizing, and decorative geometry.
- Which existing repeated Tailwind combinations become CSS component classes.
- Exact mobile breakpoint spacing within the approved visual direction.
