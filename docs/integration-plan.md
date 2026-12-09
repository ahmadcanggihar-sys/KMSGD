# Laravel/Inertia integration plan

## Decision

`frontend/` is a temporary public UI foundation, not a second production application. The target is one Laravel repository with one Vite entrypoint:

- Move the React entrypoint to `resources/js/app.tsx`.
- Move reusable UI to `resources/js/Components` and public pages to `resources/js/Pages/Public`.
- Replace hash navigation with Inertia `<Link>` routes and server-provided page props.
- Keep Filament Livewire resources in the same Laravel application at `/admin`; do not rebuild Filament in React.
- Remove the standalone `frontend/` package after the Laravel root Vite setup is working and the components have been migrated.

## Compatible target

- Laravel 13 and PHP 8.4+
- Inertia Laravel adapter + `@inertiajs/react`
- React + TypeScript + Vite
- Tailwind CSS v4 and shadcn/ui primitives
- Filament 5 for `/admin`
- PostgreSQL in production; SQLite only for isolated local tests if PostgreSQL is unavailable

## Migration order after PHP approval

1. Create Laravel in the repository root without overwriting `docs`, `.gitignore`, or the existing frontend source.
2. Install Inertia, React, Sanctum, and Filament 5; pin resolved versions.
3. Configure the root Vite entrypoint and migrate `main.tsx`/`styles.css` into `resources/js` and `resources/css`.
4. Add named public routes and Inertia controllers; preserve the current visual tokens and accessibility behavior.
5. Add database-backed props for settings, articles, announcements, activities, media, and organization records.
6. Remove `frontend/` only after the root Laravel build and browser smoke checks pass.
