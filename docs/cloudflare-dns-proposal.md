# Cloudflare Pages DNS Proposal (superseded)

Status: superseded on 2026-12-09. `kmsgd.online` now points to Namecheap hosting at `162.213.251.89`; the parking A/CNAME were replaced and an SSL certificate is installed. The notes below are retained as historical background only.


## Required reinspection

Before migration, the account owner must recheck Namecheap DNS and record every A, AAAA, CNAME, MX, TXT, DKIM and DMARC record. Previous inspection is historical evidence only.

The prior inspection returned:

- Nameservers: `dns1.registrar-servers.com`, `dns2.registrar-servers.com`.
- Apex A: `kmsgd.online -> 162.255.119.61`.
- `www`: CNAME to `parkingpage.namecheap.com`.
- Five Namecheap forwarding MX records.
- SPF TXT: `v=spf1 include:spf.efwd.registrar-servers.com ~all`.
- No `_dmarc`, `default._domainkey`, `mail` or `smtp` records in the inspected queries.
- HTTPS did not return the KMSGD application.

## Proposed Pages sequence

1. Create and verify the Cloudflare Pages project from the approved private GitHub repository.
2. Attach `kmsgd.online` in Pages and record the exact DNS target Cloudflare provides. Do not invent it.
3. Apply only the Pages-provided apex record after the account owner approves it.
4. Attach `www.kmsgd.online` to Pages and configure redirect to the canonical apex.
5. Preserve existing MX, SPF, DKIM and DMARC records exactly unless the mail provider supplies an approved replacement.
6. Verify HTTPS, redirects and mail delivery before publication.

Do not change nameservers unless the full existing DNS set has been migrated and explicit approval is given.

## Cloudflare Pages settings

- Build command: `npm run build`.
- Output directory: `dist`.
- Production branch: `main`.
- Build variables: `VITE_SANITY_PROJECT_ID`, `VITE_SANITY_DATASET`, `VITE_SANITY_API_VERSION` only.
- No Sanity write token, webhook URL or privileged credential belongs in Pages variables or browser bundles.

## Publishing hook

If the selected Sanity plan supports webhooks, configure the Sanity webhook to the Pages deploy hook in provider dashboards. If not, use a manual redeploy. Do not add a server solely for webhook forwarding.
