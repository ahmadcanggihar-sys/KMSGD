# KMSGD Final Architecture

## Public website

- React 18 + TypeScript + Vite 6.
- Tailwind CSS and the existing dark/gold visual system.
- React Router with an Apache SPA fallback in `public/.htaccess` (plus `_redirects` for other static hosts).
- `scripts/build-content.mjs` reads published Sanity documents during the production build and writes generated content JSON. Without a Sanity project it writes the approved fallback content.
- No browser write token, Sanity mutation client or backend runtime is included.

## CMS

- Sanity Studio source under `sanity/`.
- Sanity Content Lake stores public organizational content and Sanity assets store images/media.
- Schemas cover settings, homepage, static pages, articles, announcements, activities, contact, registration, founders, leadership, departments, special bodies, former leadership and gallery albums.
- Editorial queries filter `status == "published"`; drafts are excluded from public builds.

## Hosting and publishing

- Namecheap Stellar shared hosting serves the Vite `dist/` output at `https://kmsgd.online`.
- Uploads use FTPS through `scripts/deploy-ftp.mjs` (`npm run deploy:ftp`).
- GitHub repository `ahmadcanggihar-sys/KMSGD` is the intended source of truth; the initial local commit exists but has not been pushed.
- DNS uses Namecheap BasicDNS: `@` A to the hosting IP and `www` CNAME to the apex. The SSL certificate covers both names.
- Until Sanity is connected, publishing is a rebuild plus `npm run deploy:ftp`. Once Sanity is configured, a webhook or manual redeploy can rebuild from published content.
- Namecheap remains registrar and DNS provider.

## Security invariants

1. Sanity write access exists only in the authenticated Studio; no write token ships to the browser.
2. The website queries generated published content only; drafts are not bundled.
3. `.env`, `.deploy.env`, tokens, deploy hooks and account credentials remain outside Git.
4. Build environment variables contain only the public Sanity project ID, dataset and API version.
5. The public dataset must not contain confidential membership records, passwords or private personal data.
6. No payment gateways, checkout, shopping carts, subscriptions, billing or transaction workflows exist.
