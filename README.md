# KMSGD Jabodetabek

Public React website with a self-hosted Laravel/Filament admin dashboard.

## Final architecture

- React 18 + TypeScript + Vite 6 public site.
- Runtime content from `GET /api/v1/site`; `resources/js/content-fallback.json` is the initial/offline fallback.
- Laravel 13 + Filament 5 admin at `/admin`, backed by MySQL.
- Namecheap Stellar shared hosting, PHP 8.4.
- Static release in `dist/` served from `public_html`.
- Laravel app outside the webroot at `/home/kmsguoal/kmsgd-cms`; entry point at `public_html/cms/index.php`.
- Filament assets and uploaded media are served from the domain root.
- FTPS deployment through `npm run deploy:ftp`.

Sanity is not used in this deployment.

## Public site development

```powershell
npm install
npm run typecheck
npm run build
npm run dev
```

`npm run build` writes the fallback content to `resources/js/generated-content.json`, then builds the static site. In the browser, the site immediately uses the fallback and then replaces it with live CMS content from `/api/v1/site`.

## Admin dashboard

- URL: `https://kmsgd.online/admin/login`
- Content: Articles, Announcements, Activities, Static Pages, Founders, Leadership, Departments, Special Bodies, Former Leadership, Gallery, Media and Navigation.
- Articles appear at `/artikel` and under **Kegiatan → Artikel**.
- Navigation is managed in **Navigation Item**; header and footer locations are available.
- Media uploads go to `storage/app/public/media` and are served from `/storage/media/...`.

See `docs/admin-guide.md`.

## Laravel CMS development

```powershell
php artisan serve
```

Requires PHP 8.4+ with `mbstring`, `fileinfo`, `pdo_mysql`, `openssl`, `gd`, `zip`, and DOM. For local SQLite, enable `pdo_sqlite`.

The production `.env` is on the server outside the webroot. Do not commit it.

## Verification

```powershell
npm run typecheck
npm run build
```

Health endpoints:

- `https://kmsgd.online/api/v1/health`
- `https://kmsgd.online/api/v1/site`

No payment gateway, checkout, shopping cart, billing, subscription or transaction functionality is included.
