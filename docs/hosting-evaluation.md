# Hosting Evaluation

The final architecture no longer needs a PHP host or VPS. Cloudflare Pages Free is the intended public host, subject to current plan limits and account approval. The earlier Laravel-compatible provider research remains below only as a rejected alternative record; no provider was purchased.

## Final recommendation

Use **Cloudflare Pages Free** for the static React build and **Sanity Free** initially for the CMS. Expected recurring infrastructure cost: **$0/month beyond the existing domain registration**, subject to current plan limits, tax, domain renewal and any optional services. Do not assume webhook or API quotas; verify them in the actual accounts.

## Rejected PHP/VPS alternatives

| Provider | Observed cost | Why not selected |
|---|---:|---|
| Hostinger Indonesia KVM 1 | $6.49/mo first term; $11.99/mo renewal for 24 months | PHP/VPS origin is unnecessary under the final Sanity + Pages architecture. |
| DigitalOcean Singapore | $12/mo for 2GB or $24/mo for 4GB; backups extra | Unmanaged server and recurring cost are unnecessary for static Pages hosting. |
| AwanCerah Jakarta | Rp110,000/mo for 4GB | Local VPS operations and backup assurance are unnecessary for the final architecture. |
| Laravel Cloud | Starts at $5/mo usage-based | Laravel is explicitly removed; managed Laravel hosting would be duplicate infrastructure. |

No purchase, account creation or paid upgrade was performed.
