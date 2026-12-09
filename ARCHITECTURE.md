# KMSGD Final Architecture

## Public website

- React 18 + TypeScript + Vite 6.
- Tailwind CSS and the dark/gold visual system.
- React Router with SPA fallbacks in `static/.htaccess` (Apache) and `_redirects`.
- `app.tsx` fetches `GET /api/v1/site` at runtime and replaces the build-time fallback. Edits in the admin do not require a rebuild.
- `resources/js/content-fallback.json` is the initial/offline content and mirrors the approved preview content.
- Build output is static and served from `public_html`.

## CMS

- Laravel 13 + Filament 5 at `/admin`.
- MySQL database on the Namecheap account.
- Filament resources for site settings, homepage settings, static pages, articles, announcements, activities, categories, tags, founders, leadership, departments, special bodies, former leadership, gallery albums, media and navigation.
- Published content is exposed through `App\Http\Controllers\Api\V1\SiteController` at `/api/v1/site`.
- Articles, announcements and activities are filtered by published status and publication date.
- Images use the `public` disk and `/storage/...` URLs.

## Hosting and layout

- Namecheap Stellar shared hosting, `server376.web-hosting.com`, account IP `162.213.251.89`.
- Public document root: `/home/kmsguoal/public_html`.
- Laravel application: `/home/kmsguoal/kmsgd-cms` (outside the webroot).
- Laravel entry point: `/home/kmsguoal/public_html/cms/index.php`.
- Root `.htaccess` rewrites `/admin`, `/api`, `/livewire`, and `/livewire-*` to the Laravel entry point; all other non-file requests fall back to the React `index.html`.
- Filament assets are copied to `/css/filament`, `/js/filament`, and `/fonts/filament`.
- `public_html/storage` links to `storage/app/public`.
- DNS: apex A record to the hosting IP and `www` CNAME to `kmsgd.online`.
- TLS: SSL certificate for `kmsgd.online` and `www.kmsgd.online`; HTTP and `www` redirect to `https://kmsgd.online`.

## Security invariants

1. `/admin` is protected by Filament authentication and the `super_admin` role.
2. The API exposes only published public content; drafts are excluded.
3. `.env`, `.deploy.env`, `.cms.env`, tokens and database credentials remain outside Git and outside the webroot.
4. Database sessions are not used; file sessions live under `storage/framework/sessions`.
5. Uploaded media is limited to images, video, audio and PDF through the Media resource.
6. No payment gateways, checkout, shopping carts, subscriptions, billing or transaction workflows exist.
