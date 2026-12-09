# Backend and CMS implementation status

## Implemented tables

`articles`, `categories`, `tags`, `article_tag`, `announcements`, `announcement_categories`, `activities`, `activity_categories`, `gallery_albums`, `media`, `static_pages`, `navigation_items`, `homepage_sections`, `settings`, `departments`, `organizational_positions`, `leadership_periods`, `leadership_members`, `founders`, `users`, Spatie roles/permissions, `contact_messages` and `audit_logs`.

## Required invariants

- Public queries return only published records inside their publication window.
- Slugs are unique and indexed.
- Foreign keys and publication/date indexes are created in migrations.
- Editorial records use soft deletes where recovery is useful.
- Settings are typed and public exposure is filtered.
- Publishing, deletion, user changes and settings changes are audited.
- No payment-related package, table, route or workflow exists.

## Roles

- `super_admin`: all panel capabilities.
- `administrator`: central operational capabilities except API credential management.
- `editor`: assigned editorial content and publishing.
- `author`: article management according to assigned permissions.
- `department_admin`: organization, activity and gallery permissions; resource authorization prevents article/settings access.

Production department-level row scoping still requires organization-approved ownership rules and test data before deployment.
