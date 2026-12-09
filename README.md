# KMSGD Jabodetabek

Public React website and Sanity CMS source for KMSGD Jabodetabek.

## Final architecture

- React 18 + TypeScript + Vite 6.
- React Router and Tailwind CSS.
- Sanity Studio under `sanity/` with validated organizational schemas.
- Sanity published content fetched during the Vite build.
- Namecheap Stellar shared hosting serves the generated `dist/` directory at `https://kmsgd.online`.
- GitHub repository `ahmadcanggihar-sys/KMSGD` stores the source (currently public).
- Namecheap remains the registrar for `kmsgd.online`.

Laravel, Filament, PHP, Composer, application databases and VPS deployment are not part of the final architecture.

## Public site development

```powershell
npm install
npm run typecheck
npm run build
npm run dev
```

Set these optional build variables to load published Sanity content:

```text
VITE_SANITY_PROJECT_ID=
VITE_SANITY_DATASET=production
VITE_SANITY_API_VERSION=2025-01-01
```

Without a project ID, the build uses safe empty-state content and does not invent organizational facts.

## Sanity Studio

```powershell
cd sanity
npm install
# copy .env.example to .env and set the approved project ID
npm run dev
```

Sign in using Sanity authentication. No admin credentials are seeded in source. See `docs/sanity-setup.md` for content-management instructions.

## Admin dashboard

The Laravel/Filament dashboard is available at `/admin/login` when the PHP application is deployed. It edits settings, homepage sections, static pages, articles, announcements, activities, gallery, founders, departments, leadership, special bodies, former leadership and contact messages.

Import the supplied preview data after migrations:

```powershell
php artisan db:seed
```

Create the first administrator interactively; credentials are never stored in source:

```powershell
php artisan admin:create --name="KMSGD Admin" --email="admin@example.com"
```

Namecheap shared hosting serves the static public site only. Use a separate PHP-capable backend host for `/admin` if the Laravel dashboard is retained.

## Verification

```powershell
npm ci
npm run typecheck
npm run build
cd sanity
npm ci
npm run build
```

## Deployment

Read `DEPLOYMENT.md`, `docs/publishing-workflow.md` and `docs/github-release.md`. The public site is live at `https://kmsgd.online` on Namecheap hosting; GitHub push and Sanity account setup remain outstanding.

No payment gateway, checkout, shopping cart, billing, subscription or transaction functionality is included.
