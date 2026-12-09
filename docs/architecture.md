# KMSGD architecture blueprint

## Application boundaries

- Public site: Inertia React pages under `resources/js/Pages/Public`.
- CMS: Filament 5 panel at `/admin`, backed by Laravel authorization and Spatie roles/permissions.
- API: versioned Laravel JSON endpoints under `/api/v1`, returning resources with pagination metadata.
- Media: database metadata plus S3-compatible objects; Cloudflare R2 is optional configuration, not a local dependency.
- Database: SQLite is the verified local database. PostgreSQL is the preferred production target only after host support and cost are verified.

## Core aggregates

- Editorial: articles, categories, tags, announcements, activities and activity categories.
- Organization: departments, positions, leadership periods/members and founders.
- Media: albums and media assets.
- Presentation: static pages, navigation items, homepage sections and settings.
- Operations: contact messages, users/roles/permissions and audit logs.

## Publishing invariants

1. Public queries only return records with a published state and a publication window that includes the current time.
2. Slugs are unique within their content type and generated/validated before persistence.
3. Scheduled publication runs through the Laravel scheduler and is idempotent.
4. Public settings are selected by `is_public`; credentials and secrets never enter Inertia props or public API responses.
5. Destructive editorial actions are authorized, soft-deleted where appropriate and audited.
6. Department administrator restrictions are enforced in resource authorization, not only hidden UI.
7. There are no payment gateways, payment tables, checkout or billing workflows.

## Verified commands

```powershell
$php = "$env:LOCALAPPDATA\Programs\PHP\8.6.0\ts\x64\php.exe"
& $php -c .tools/php.ini artisan migrate:status
& $php -c .tools/php.ini vendor\bin\phpunit
npm run typecheck
npm run build
```
