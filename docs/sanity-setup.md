# Sanity CMS Setup

## Current state

Sanity Studio source and schemas are prepared under `sanity/`. No Sanity project, dataset, administrator, token or account was created from this workspace.

## Create the project

An authorized account owner must create a Sanity project and record the project ID. Do not paste credentials or tokens into chat.

```powershell
cd sanity
npm install
$env:SANITY_STUDIO_PROJECT_ID = '<approved-project-id>'
$env:SANITY_STUDIO_DATASET = 'production'
npm run dev
```

Open the local Studio URL, sign in through Sanity's authentication flow, and create the first administrator. The source contains no default account or password.

## Publish content

1. Create or edit Site Settings, Homepage, Contact and Registration documents.
2. Add published Static Pages, Articles, Announcements, Activities, organizational profiles and Gallery Albums.
3. Set `Status publikasi` to `Published` and publish the document.
4. Trigger a Cloudflare Pages deployment after content changes. The public build queries only documents with `status == "published"`.
5. Verify the resulting preview and production deployment.

The free-plan webhook and API limits must be confirmed in the actual Sanity project before relying on automatic publishing. If webhooks are unavailable, use the documented manual Cloudflare Pages redeploy or a GitHub workflow dispatch; do not expose a Sanity write token in the website.

## Administrator guide

- **Beranda:** edit the Homepage document and its metrics/quote.
- **Profil, sejarah, visi-misi, hymn and mars:** create or update Static Page documents with the matching slug.
- **Leadership:** create Leadership Period and Leadership Member documents; publish only verified records.
- **Departments and special bodies:** create records, assign display order, publish when ready.
- **Articles, announcements and activities:** provide title, slug, summary/content, image, status and publication date.
- **Gallery:** create an Album, upload images, provide required alt text and optional credits.
- **Contact and registration:** update singleton documents with approved contact data and URLs.

Do not store private membership records, passwords, confidential internal data or privileged tokens in the public dataset.
