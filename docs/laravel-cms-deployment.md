# Laravel CMS Deployment (Namecheap)

Current host: Namecheap Stellar, `server376.web-hosting.com`, PHP 8.4.28.

## Layout

| Path | Purpose |
|---|---|
| `/home/kmsguoal/kmsgd-cms` | Laravel application, `.env`, `vendor`, `storage` |
| `/home/kmsguoal/public_html` | Static React site |
| `/home/kmsguoal/public_html/cms/index.php` | Laravel front controller |
| `/home/kmsguoal/public_html/css/filament` | Filament CSS |
| `/home/kmsguoal/public_html/js/filament` | Filament JS |
| `/home/kmsguoal/public_html/fonts/filament` | Filament fonts |
| `/home/kmsguoal/public_html/storage` | Symlink to `kmsgd-cms/storage/app/public` |

Root `.htaccess` rewrites `/admin`, `/api`, `/livewire` and `/livewire-*` to `cms/index.php`; everything else uses the React static files.

## Database

MySQL database and user are prefixed with the cPanel user:

```text
kmsguoal_kmsgd
```

The password and application key live only in `/home/kmsguoal/kmsgd-cms/.env` and the local ignored `.cms.env`.

## Application environment

Required values in `kmsgd-cms/.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://kmsgd.online
ASSET_URL=https://kmsgd.online
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=kmsguoal_kmsgd
DB_USERNAME=kmsguoal_kmsgd
DB_PASSWORD=...
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
```

## First-time installation

1. Upload the application source (without `node_modules`; `vendor` may be uploaded as a compressed archive) outside `public_html`.
2. Create `public_html/cms/index.php` pointing to the app's `vendor/autoload.php` and `bootstrap/app.php`.
3. Create writable `storage` and `bootstrap/cache` directories.
4. Run:

```bash
cd /home/kmsguoal/kmsgd-cms
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force
php artisan filament:assets
php artisan optimize:clear
```

5. Copy `public/css/filament`, `public/js/filament` and `public/fonts/filament` to the corresponding `public_html` directories.
6. Create `public_html/storage` as a symlink to `storage/app/public`.
7. Create the first administrator:

```bash
php artisan admin:create --name="KMSGD Administrator" --email="..."
```

The command prompts for a password of at least 12 characters and assigns `super_admin`.

## Updating application code

1. Upload changed app files to `kmsgd-cms` (or a zip extracted over it).
2. Run:

```bash
cd /home/kmsguoal/kmsgd-cms
php artisan migrate --force
php artisan optimize:clear
```

3. If Filament assets changed, rerun `php artisan filament:assets` and copy them to `public_html`.

## Updating the public frontend

```powershell
npm run typecheck
npm run build
npm run deploy:ftp
```

`dist/.htaccess` contains the Laravel rewrite rules, so the static deploy keeps `/admin` and `/api` working.

## Backups

- Dump `kmsguoal_kmsgd` from cPanel → phpMyAdmin or **Backup**.
- Back up `kmsgd-cms/storage/app/public` for uploaded media.
- Back up `kmsgd-cms/.env` securely; do not commit it.

## Health checks

- `https://kmsgd.online/api/v1/health`
- `https://kmsgd.online/api/v1/site`
- `https://kmsgd.online/admin/login`
