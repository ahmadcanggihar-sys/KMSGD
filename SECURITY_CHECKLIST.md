# KMSGD Security Checklist

## Source and build

- [ ] GitHub repository is private and branch protection requires CI.
- [ ] `.env` files, tokens, deploy hooks, private keys and account exports are excluded.
- [x] Root `.env.example` and `sanity/.env.example` contain placeholders only.
- [x] No Sanity write token or privileged API key is used by the public site.
- [x] Draft documents are filtered from the build query.
- [x] No payment or financial transaction surface exists.

## Sanity

- [ ] Sanity Studio administrator login and MFA are configured by the account owner.
- [ ] Dataset visibility is reviewed; only approved public organizational information is stored.
- [ ] Editors receive only permissions supported by the selected Sanity plan.
- [ ] Required image alt text and publication status validation are enabled.
- [ ] Webhook/deploy-hook secrets are stored only in Sanity/Cloudflare settings.

## Cloudflare Pages and domain

- [ ] Pages project is connected to the approved private GitHub repository.
- [ ] Build variables contain only project ID, dataset and API version.
- [ ] HTTPS and canonical redirects are verified.
- [ ] Existing MX, SPF, DKIM and DMARC records are preserved before DNS changes.
- [ ] Preview and production deployments are tested on desktop and mobile.
- [ ] Cloudflare account MFA and least-privilege access are enabled.

## Verification after publication

- [ ] Draft content is absent from the public build.
- [ ] Published CMS edits rebuild the Pages deployment.
- [ ] Browser bundles contain no token or webhook URL.
- [ ] `kmsgd.online` and `www.kmsgd.online` resolve correctly.
- [ ] 404, sitemap, robots and canonical metadata work.
