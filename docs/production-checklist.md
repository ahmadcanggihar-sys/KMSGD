# KMSGD Cloudflare Pages Production Checklist

## Required account access

- Approved private GitHub repository and push authorization.
- Sanity project owner/admin access and project ID.
- Cloudflare account with Pages project and custom-domain permission.
- Namecheap DNS/registrar access or the account owner's authorization to update records.
- Verified organizational content, images, contact details and registration URL.

## Local checks

```powershell
npm ci
npm run typecheck
npm run build
cd sanity
npm ci
npm run build
```

## Cloudflare Pages configuration

- Repository: approved private GitHub repository.
- Production branch: `main`.
- Build command: `npm run build`.
- Output directory: `dist`.
- Build variables: `VITE_SANITY_PROJECT_ID`, `VITE_SANITY_DATASET`, `VITE_SANITY_API_VERSION`.
- Do not add a Sanity write token to Pages variables.

## Sanity configuration

- Configure `SANITY_STUDIO_PROJECT_ID` and `SANITY_STUDIO_DATASET` locally or in the Studio deployment environment.
- Create the first administrator through Sanity authentication.
- Publish only verified public content.
- Verify whether the selected Sanity plan supports webhooks. If not, use manual Pages redeploys.

## Domain configuration

- Inspect and preserve existing mail records before any nameserver or DNS change.
- Attach `kmsgd.online` to Cloudflare Pages only after the Pages deployment is healthy.
- Configure `www.kmsgd.online` to redirect to the canonical apex.
- Verify HTTPS, canonical URL, SPA routes, 404, robots, sitemap and metadata.

No paid plan, purchase, DNS change, nameserver change or publication is authorized by this workspace.
