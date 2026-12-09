# KMSGD Jabodetabek Project Status

Updated: 2026-12-09

## Current implementation

- Standalone React 18 + TypeScript + Vite 6 public website under `resources/js`.
- React Router routes with SPA fallback in `public/.htaccess` and `public/_redirects`.
- Reference preview content imported into `resources/js/content-fallback.json` (profile, founders, metrics, registration, contact, social links).
- Founder portraits and logo extracted from the reference preview into `public/images`.
- Home, navigation, footer, contact page and 404 aligned with the reference preview.
- Sanity Studio source and validated schemas under `sanity/`.
- Build-time Sanity published-content query in `scripts/build-content.mjs`.
- FTPS deployment script at `scripts/deploy-ftp.mjs` (`npm run deploy:ftp`).

## Deployment state

- Live at `https://kmsgd.online` on Namecheap Stellar hosting (`server376.web-hosting.com`, IP `162.213.251.89`).
- `www.kmsgd.online` redirects to the canonical apex; HTTP redirects to HTTPS.
- SSL certificate issued for `kmsgd.online` and `www.kmsgd.online`, installed and verified.
- DNS parking records replaced with the hosting A record and CNAME; SPF TXT preserved.

## Remaining work

- Sanity project ID, dataset and administrator login are not connected. The live site currently uses the approved fallback content JSON.
- No Laravel/Filament admin is deployed; the public site is static.
- GitHub repository push and CI are not configured.
- The reference preview shows `0+ Anggota Aktif`; replace it with a verified membership count when available.

## Acceptance rule

The public website is live and verified at `https://kmsgd.online` with HTTPS and correct `www` redirect. CMS-managed publishing remains outstanding until Sanity is connected and a publish-to-deploy workflow is verified.

No payment functionality is included.
