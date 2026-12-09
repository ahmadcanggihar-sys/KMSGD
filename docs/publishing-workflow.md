# Sanity to Cloudflare Pages Publishing

## Intended workflow

1. Administrator publishes a document in Sanity Studio.
2. A Sanity webhook, if supported by the selected plan, calls the Cloudflare Pages deploy hook.
3. Cloudflare Pages runs `npm ci` and `npm run build`.
4. `scripts/build-content.mjs` queries the Sanity published dataset at build time.
5. Vite outputs `dist/`, including the SPA fallback.
6. Cloudflare serves the new deployment at the custom domain after its deployment checks pass.

## Required secrets/configuration

Cloudflare Pages build variables:

- `VITE_SANITY_PROJECT_ID`
- `VITE_SANITY_DATASET=production`
- `VITE_SANITY_API_VERSION=2025-01-01`

The build query is read-only and uses no Sanity token. The dataset must contain only content approved for public reading.

Webhook/deploy-hook URLs are platform secrets. They must be configured in Sanity/Cloudflare dashboards and never committed to source or sent to the browser.

## Free-plan fallback

If Sanity Free does not provide the required webhook capability, redeploy manually from the Cloudflare Pages dashboard after publishing, or use a protected GitHub Actions workflow dispatch that triggers the Pages deploy hook. This is an account-plan limitation, not a reason to add a Laravel backend.

## Draft protection

The build query filters editorial documents by `status == "published"`. Draft documents are not included in the generated JSON. Sanity Studio authentication protects writes; the public website has no write credentials.
