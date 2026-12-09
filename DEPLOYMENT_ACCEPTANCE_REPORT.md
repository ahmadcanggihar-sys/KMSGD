# Deployment Acceptance Report

## Production deployment (2026-12-09)

- Host: Namecheap Stellar shared hosting, `server376.web-hosting.com`.
- Account IP: `162.213.251.89`.
- PHP: 8.4.28 with `mbstring`, `fileinfo`, `pdo_mysql`, `openssl`, `gd`, `zip`, DOM and `exec`.
- Public document root: `/home/kmsguoal/public_html`.
- Laravel application: `/home/kmsguoal/kmsgd-cms`.
- Database: MySQL, migrated and seeded with preview content, settings, pages, founders and navigation.
- Admin: Filament at `/admin/login`.
- API: `/api/v1/site`; health at `/api/v1/health`.
- Media: `/storage/...` symlink to `storage/app/public`.
- Static frontend fetches live CMS content at runtime.

## Verified

- `https://kmsgd.online/` → 200 React site.
- `https://kmsgd.online/api/v1/site` → 200 published content JSON.
- `https://kmsgd.online/admin/login` → 200; login succeeds as `super_admin`.
- Creating and deleting a test article changed `/api/v1/site` and the public article routes.
- Header navigation includes `Kegiatan → Artikel`.
- `http://kmsgd.online/` → 301 to HTTPS.
- `https://www.kmsgd.online/` → 301 to the apex.
- Certificate SAN covers `kmsgd.online` and `www.kmsgd.online`.
- `npm run typecheck` and `npm run build` pass.

## Notes

- The preview content still contains placeholder values (`0+ Anggota Aktif`, sample phone and address).
- Sanity is not used in this deployment.
- Initial administrator credentials were delivered separately; change the password from the admin profile.
- CI builds the public site and Sanity source; it does not deploy Laravel or run migrations.

No payment functionality is included.
