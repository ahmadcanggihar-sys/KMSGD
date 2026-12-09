# Sanity CMS Setup (deprecated)

Sanity is not used in the current deployment. The live CMS is Laravel/Filament; see `docs/admin-guide.md` and `docs/laravel-cms-deployment.md`. This file is retained for reference only.


The public website is a static Vite build on Namecheap. Sanity Studio is the editing UI; Sanity hosts it, so no PHP or Node runtime is needed on Namecheap.

## 1. Create the Sanity project

1. Sign in at <https://www.sanity.io/manage>.
2. Create a project named `KMSGD Jabodetabek`.
3. Create dataset `production`.
4. Copy the **Project ID** (8 characters).
5. Keep the dataset publicly readable: the production build queries published documents without a read token. If the dataset is private, the build fails with `401`.

## 2. Link and run the Studio locally

```powershell
cd "C:\Users\Sahal Abdul Qohar\OneDrive\ドキュメント\KMSGD\sanity"
Copy-Item .env.example .env
notepad .env
```

Set:

```text
SANITY_STUDIO_PROJECT_ID=<your-project-id>
SANITY_STUDIO_DATASET=production
```

Then:

```powershell
npm ci
npx sanity login
npm run dev
```

Open `http://localhost:3333`, sign in, and invite administrators from the Sanity project members page. There is no seeded password.

Node 22 or newer is recommended.

## 3. Allow the website origins

In **Manage → API → CORS origins**, add:

- `http://localhost:3333`
- `https://kmsgd.online`

CLI equivalent:

```powershell
npx sanity cors add http://localhost:3333
npx sanity cors add https://kmsgd.online
```

## 4. Deploy the Studio

The Studio does not need to run on Namecheap. Deploy it to Sanity:

```powershell
cd "C:\Users\Sahal Abdul Qohar\OneDrive\ドキュメント\KMSGD\sanity"
npm run deploy
```

Choose a hostname such as `kmsgd`; the Studio becomes `https://kmsgd.sanity.studio`. If the hostname is taken, choose another.

## 5. Create content

Publish these in order. Public pages require **Status publikasi = Published**; saving a draft is not enough.

| Document | Purpose |
|---|---|
| Pengaturan Website | Site name, description, email, WhatsApp URL, address, registration URL, social links |
| Beranda | Hero title/description, metrics, quote |
| Kontak | Contact email, WhatsApp URL, address, social links |
| Pendaftaran | Registration title/description/URL |
| Halaman Statis | Slugs `profil`, `sejarah`, `visi-misi`, `hymne`, `mars` |
| Founder | Founder names, bios, photos, display order |
| Leadership Period / Member | Active structure |
| Department / Special Body | Departments and special bodies |
| Demisioner | Former leadership |
| Artikel / Pengumuman / Kegiatan | Editorial content |
| Galeri | Albums with images, alt text and credits |

Keep unpublished drafts private; the build query only reads `status == "published"`.

## 6. Build and deploy the public site with CMS content

`scripts/build-content.mjs` reads **process environment variables**, not `.env` automatically. In PowerShell:

```powershell
cd "C:\Users\Sahal Abdul Qohar\OneDrive\ドキュメント\KMSGD"
$env:VITE_SANITY_PROJECT_ID="<your-project-id>"
$env:VITE_SANITY_DATASET="production"
$env:VITE_SANITY_API_VERSION="2025-01-01"
npm run build
npm run deploy:ftp
```

The build log must say:

```text
Sanity content written from production
```

If it says `Sanity project not configured`, the environment variables were not set in that shell.

Missing Sanity documents fall back to `resources/js/content-fallback.json`; arrays that are intentionally empty still render empty states.

To avoid retyping the variables, set them in the PowerShell profile or run:

```powershell
setx VITE_SANITY_PROJECT_ID "<your-project-id>"
setx VITE_SANITY_DATASET "production"
setx VITE_SANITY_API_VERSION "2025-01-01"
```

Then open a new terminal.

## 7. Publishing workflow

After publishing in Studio:

```powershell
npm run build
npm run deploy:ftp
```

Automatic publishing is not configured. A Sanity webhook can trigger a GitHub Actions workflow that builds and uploads over FTPS using repository secrets; that requires a Sanity webhook URL and a deploy workflow. Do not put a Sanity write token in the frontend.

## Troubleshooting

- `401 Unauthorized`: dataset is private. Make it public or add read-token support to the build.
- Content does not change: the document is still a draft, or the site was not rebuilt/redeployed.
- Studio cannot find the project: `.env` is missing/wrong; stop and restart `npm run dev`.
- `npm ci` fails: use Node 22+ and delete `sanity/node_modules` before retrying.
- Homepage looks empty: create and publish the **Beranda** document; missing documents fall back, but published documents replace the fallback.
