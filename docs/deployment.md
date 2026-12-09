# Deployment plan

## Origin

Use a PHP-compatible VPS or managed PHP host with PostgreSQL or a verified compatible database, SSH/deploy support, cron, queue support if required and automated backups. Laravel must run at the origin; Cloudflare Pages is not the application host.

## Cloudflare

1. Inspect current DNS and mail records before changing anything.
2. Keep `kmsgd.online` canonical and redirect `www.kmsgd.online` to it.
3. Proxy web traffic through Cloudflare, enforce HTTPS and configure origin TLS.
4. Store media in R2 only after bucket policy, lifecycle, credentials and delivery URLs are approved.
5. Add Turnstile only if public contact abuse requires it and keys are supplied.
6. Keep admin, authenticated pages, API responses and contact data out of public caching.
7. Preserve MX, SPF, DKIM and DMARC records.

## Release gates

No DNS, nameserver, hosting, paid service, GitHub push or production change is authorized in the current workspace. The project has no payment integration; registration and contact remain non-payment workflows.
