# Deployment Acceptance Report

## Local preparation

- Standalone Vite/React source built successfully with `npm run typecheck` and `npm run build`.
- Reference preview content, founders, images, profile copy, contact details and WhatsApp CTA imported into the fallback content.
- Reference navigation, footer, 404, home sections and brand logo ported to React.
- Stale Laravel/Filament public assets removed from the static release.
- Apache SPA fallback and canonical HTTPS redirect configured in `public/.htaccess`.
- Sanity Studio schemas and configuration: source prepared; account/project not connected.
- GitHub release: no remote or commits; push not performed.

## Production deployment (2026-12-09)

- Host: Namecheap Stellar shared hosting, `server376.web-hosting.com`.
- Account IP: `162.213.251.89`.
- Document root: `/home/kmsguoal/public_html`.
- Release: `dist/` uploaded over FTPS; `deploy:ftp` script added.
- DNS: `@` A → `162.213.251.89`; `www` CNAME → `kmsgd.online.`; SPF TXT preserved; parking redirect removed.
- TLS: Standard SSL (SSL.com) issued for `kmsgd.online` and `www.kmsgd.online`, installed in cPanel.
- Canonical: HTTP → HTTPS and `www` → apex 301 redirects verified.

## Verified production checks

- `https://kmsgd.online/` → `200`, React site renders with logo, founders and real content.
- `https://kmsgd.online/profil` → `200` (SPA fallback).
- `https://kmsgd.online/images/logo-kmsgd.webp` → `200 image/webp`.
- `http://kmsgd.online/` → `301` to `https://kmsgd.online/`.
- `https://www.kmsgd.online/` → `301` to `https://kmsgd.online/`.
- Certificate SAN covers `kmsgd.online` and `www.kmsgd.online`.
- Mobile and desktop layouts verified locally against the production build.

## Remaining non-public work

- Sanity project/dataset and administrator login are not connected; content is currently served from the approved fallback JSON.
- The Laravel/Filament admin is not deployed; Namecheap shared hosting serves the static site only.
- GitHub repository push is not completed.

No payment functionality is included.
