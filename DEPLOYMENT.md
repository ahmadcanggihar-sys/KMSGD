# KMSGD Deployment

## Current target: Namecheap shared hosting

The purchased Namecheap hosting serves the Vite `dist/` output as a static site. No PHP, Laravel, database or Node runtime is required on the host.

```powershell
npm ci
npm run typecheck
npm run build
Copy-Item .deploy.env.example .deploy.env
# Fill the cPanel FTP host, user and password in .deploy.env
npm run deploy:ftp
```

Create a cPanel FTP account rooted at `public_html`, then set `DEPLOY_FTP_REMOTE=.` in `.deploy.env`. A master FTP account rooted at the home directory needs `DEPLOY_FTP_REMOTE=public_html` instead. `.deploy.env` is ignored by Git; never commit it.

DNS: keep Namecheap BasicDNS and preserve all MX, SPF, DKIM and DMARC records. Replace only the parking records:

- `@` A record: the shared IP shown in cPanel (remove `162.255.119.61` parking).
- `www` CNAME: `kmsgd.online` (remove `parkingpage.namecheap.com`).

Do not change nameservers unless the full mail record set is migrated first. After DNS resolves, enable AutoSSL in cPanel and force HTTPS.

See `docs/laravel-cms-deployment.md` for the Laravel/Filament application, MySQL, rewrites, migrations and admin setup.

## Final architecture

- Public website: React + TypeScript + Vite.
- CMS/admin: Laravel + Filament at `/admin`, backed by the project database.
- Public host: Namecheap Stellar shared hosting (static `dist/`).
- Source: GitHub repository `ahmadcanggihar-sys/KMSGD` (currently public).
- Registrar/DNS: Namecheap BasicDNS (parking A/CNAME replaced with hosting records).
- Namecheap shared hosting serves only the static site; Laravel/Filament would need a separate PHP host.

The website is not complete until the actual production URL, Sanity admin, publishing workflow, HTTPS and `www` redirect are tested. Local builds alone are not acceptance.

The admin dashboard is not deployed. The Namecheap host serves only the static public build; it cannot execute Laravel/Filament without a separate PHP deployment.

## External approvals and accounts

- Private GitHub repository owner/name and push authorization.
- Sanity project/account owner, project ID, dataset and administrator login/MFA.
- Cloudflare account with Pages and custom-domain access.
- Namecheap DNS/registrar account access or approved operator.
- Approved public organizational content, image/media rights, contact details and registration URL.

No credentials should be pasted into chat. No service purchase, nameserver change, DNS change or publication occurs without explicit approval.

## Local release preparation

```powershell
npm ci
npm run typecheck
npm run build

cd sanity
npm ci
npm run build
```

`npm run build` runs `scripts/build-content.mjs` first. With `VITE_SANITY_PROJECT_ID` configured, it retrieves only published Sanity documents. Without a project ID, it writes the documented empty-state fallback and does not invent organizational facts.

## GitHub release

1. Create an empty private repository under the approved GitHub account.
2. Review the release candidate and secret scan.
3. Add the approved remote and commit/push `main` using `docs/github-release.md`.
4. Require `.github/workflows/frontend.yml` to pass before merging.
5. Do not add Sanity tokens, deploy hooks or account credentials to the repository.

## Optional alternative: Cloudflare Pages

Cloudflare Pages is not the active deployment. The live site runs on Namecheap shared hosting.

Create the Pages project from the approved private GitHub repository:

- Production branch: `main`.
- Framework: Vite.
- Build command: `npm run build`.
- Output directory: `dist`.
- Node version: 20 or the version supported by the locked dependencies.
- Build variables:
  - `VITE_SANITY_PROJECT_ID` — public project identifier only.
  - `VITE_SANITY_DATASET=production`.
  - `VITE_SANITY_API_VERSION=2025-01-01`.

The project includes `public/_redirects` so client routes resolve through `index.html`. Verify a Pages preview before attaching the custom domain.

## Sanity Studio

1. Copy `sanity/.env.example` to a local `sanity/.env`.
2. Set the approved project ID and dataset.
3. Run `cd sanity; npm install; npm run dev`.
4. Sign in through Sanity's authentication flow and create the first administrator.
5. Publish verified Site Settings, Homepage, static pages, articles, activities, announcements, organizational records and gallery albums.
6. Confirm drafts are not included by the public build query.

Sanity webhook support must be verified against the actual plan. If available, configure a Sanity webhook to the Cloudflare Pages deploy hook in provider dashboards. If unavailable, use a manual Pages redeploy after publishing; do not add a backend server or expose a deploy-hook URL.

## Legacy Cloudflare DNS notes

Inspect current Namecheap records before any change and preserve mail records. The previous inspection found Namecheap forwarding MX records and an SPF record, but historical data must be rechecked immediately before migration.

After the Pages deployment is healthy and the account owner approves the exact records:

- Attach `kmsgd.online` to Cloudflare Pages using the Pages-provided DNS target.
- Configure `www.kmsgd.online` as the Pages custom domain/redirect to the canonical apex.
- Keep MX, SPF, DKIM and DMARC records unchanged unless the mail provider gives an approved replacement.
- Do not change nameservers without a complete record migration and explicit approval.
- Enable HTTPS and canonical redirect behavior only after both hostnames resolve to Pages.

See `docs/cloudflare-dns-proposal.md` for the inspected records and proposed safe sequence.

## Publishing acceptance

1. Sign in to Sanity Studio.
2. Edit a harmless test field in a non-sensitive published document.
3. Publish it.
4. Trigger the approved webhook or manual Pages deployment.
5. Confirm the new value appears on the Pages preview/production site.
6. Revert or replace test content with approved organizational content.
7. Confirm an unpublished draft is absent from a new build.

## Rollback

- Cloudflare Pages retains previous deployments; use the dashboard to restore the last verified deployment.
- Revert the Git commit and redeploy if the build source is wrong.
- Unpublish the Sanity document if the content itself is wrong.
- Rotate webhook/deploy-hook credentials in provider dashboards if exposed.

## Payment exclusion

No payment gateway, checkout, shopping cart, subscription, billing, payment reconciliation or financial transaction feature exists or is planned.
