# KMSGD Jabodetabek Project Status

Updated: 2026-12-09

## Live systems

- Public site: `https://kmsgd.online` (React/Vite, static, HTTPS).
- Admin: `https://kmsgd.online/admin/login` (Laravel 13 + Filament 5, MySQL).
- API: `https://kmsgd.online/api/v1/site` (published content only).
- Hosting: Namecheap Stellar, `server376.web-hosting.com`, PHP 8.4.28.
- DNS: apex A to `162.213.251.89`; `www` CNAME to apex.
- TLS: certificate valid for `kmsgd.online` and `www.kmsgd.online`.

## Content management

- Site settings, homepage, static pages, articles, announcements, activities, founders, leadership, departments, special bodies, former leadership, gallery, media and navigation are editable in Filament.
- Header and footer navigation come from the `navigation_items` table.
- Kegiatan is a parent menu with `Agenda Kegiatan` and `Artikel`.
- Articles are published at `/artikel`; article detail renders the stored body content.
- The public site fetches live content after load; no rebuild is needed for content edits.

## Verified

- Admin login succeeds.
- Creating an article through the database/API flow appears at `/artikel` and `/artikel/{slug}`.
- Navigation API returns the CMS menu tree.
- Public fallback remains available if the API is unreachable.
- Typecheck and production build pass.

## Remaining

- Change the initial administrator password from the profile page.
- Review placeholder data inherited from the preview: `0+ Anggota Aktif`, `+62 812-3456-7890`, and `Jl. Margonda Raya No. 100, Depok`.
- Upload real photos/media and attach them to albums/articles.
- Sanity source remains in the repository but is not used.
- GitHub CI does not deploy the Laravel app or database automatically.

No payment functionality is included.
