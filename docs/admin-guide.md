# Admin Dashboard Guide

Login: `https://kmsgd.online/admin/login`

The dashboard stores content in MySQL.

## Dashboard menu

Use **Halaman Publik -> Semua Halaman** for a direct map of every public Tentang page to its editor. **Dewan Pembina** in the public menu is the `/badan-khusus` page, so edit it under **Badan Khusus / Special Body**.

The sidebar follows the public site navigation:

- **Beranda** — dashboard
- **Tentang** — Halaman Tentang, Pendiri, Struktur, Departemen, Badan Khusus, Demisioner
- **Kegiatan** — Kegiatan, Kategori Kegiatan, Artikel, Kategori Artikel, Tag Artikel
- **Pengumuman** — Pengumuman, Kategori Pengumuman
- **Galeri** — Album Galeri, Media Foto/Video
- **Kontak** — Pesan Masuk
- **Pengaturan Website** — Pengaturan, Navigasi Website
- **Sistem** — Audit Log

The public site reads `/api/v1/site` at runtime, so published edits appear after reload without rebuilding the site.

## Kegiatan

1. Open **Kegiatan → Kegiatan → Buat**.
2. Fill **Title**, **Slug**, **Excerpt**, **Content**, **Starts at**, **Location**.
3. Under **Upload foto / video kegiatan**, upload a photo or video and wait for **Pengunggahan selesai**.
4. The file is stored in Media automatically and becomes the activity cover.
5. Set **Status = Published** and save.

Published activities appear on `/kegiatan` and in the homepage **Fokus Kegiatan** section. Images render as photos; videos render as a video player.

## Articles

1. Open **Article → Create**.
2. Fill **Title**, **Slug**, optional **Excerpt**, and **Content**.
3. Set **Status** to **Published**.
4. Set **Published at** to the current date/time.
5. Save.

Published articles appear at `/artikel`, at `/artikel/{slug}`, and under **Kegiatan → Artikel** in the navigation.

## Footer

- **Pengaturan Website -> Link Footer** edits the footer **Organisasi** column (Sejarah, Visi & Misi, Struktur Organisasi, Hymne & Mars).
- Footer **Terhubung** links come from Settings.

## Navigation

Open **Navigation Item**.

- **Location**: `header` or `footer-organisasi`.
- Footer **Terhubung** links (email, WhatsApp, social media) come from **Pengaturan Website -> Pengaturan**; edit `contact_email`, `contact_whatsapp`, and `social_links` there.
- **Parent**: leave empty for a top-level item; choose a parent for a dropdown.
- **URL**: `/artikel`, `/kegiatan`, `/profil`, `mailto:...`, or `https://...`.
- **Sort order**: lower numbers appear first.
- **Tampilkan**: enable to show the item.

The seeded header contains:

- The **Tentang** label is a link to `/tentang`; its caret opens the dropdown.

- Beranda
- Tentang (langsung ke `/tentang`) → Profil, Struktur Organisasi, Departemen, Badan Khusus, Demisioner
- Kegiatan → Agenda Kegiatan, Artikel
- Pengumuman
- Galeri
- Kontak

## Pages

Open **Static Page** and edit the matching slug:

| Slug | Page |
|---|---|
| `tentang-kmsgd` | Tentang KMSGD |
| `profil` | Profil Organisasi |
| `sejarah` | Sejarah |
| `visi-misi` | Visi & Misi |
| `hymne` | Hymne & Mars |
| `mars` | Mars |

Set **Status** to **Published** and fill **Published at**. Headings can be written as `## Heading`, lists as `- item`.

## Media and gallery

1. Open **Media → Create**.
2. Upload the file under **Path**; choose **Kind** (image/video/audio/document).
3. Fill **Alt text**, optional caption and credit.
4. Save.
5. Open **Gallery Album** to create an album, then assign uploaded media to that album in the Media record.

Images are stored under `storage/app/public/media` and served at `/storage/media/...`.

## Articles with images

Upload the image in **Media** first, then select it as **Featured media** on the article.

## Site settings

Open **Setting** and edit these keys:

| Key | Purpose |
|---|---|
| `site_name` | Site name |
| `site_description` | Footer description |
| `contact_email` | Contact email |
| `contact_whatsapp` | WhatsApp number or URL |
| `contact_address` | Address |
| `social_links` | JSON array of `{label,url}` |
| `registration_url` | Registration form URL |
| `hero_title` | Homepage title |
| `hero_description` | Homepage description |
| `homepage_metrics` | JSON array of `{label,value}` |
| `homepage_quote` | Founder quote |

Use the **json** type for `social_links` and `homepage_metrics`.

## Organization

- **Founder**, **Department**, and **Leadership Member** forms include **Upload foto**. Wait for **Pengunggahan selesai**, then save; the photo is stored in Media automatically.

- **Founder** — founder cards on the homepage.
- **Leadership Period** — create the active period and mark it current.
- **Leadership Member** — attach members to the current period, position and department.
- **Department**, **Special Body**, **Former Leadership** — organization pages.
- **Activity**, **Announcement**, **Article** — published content.

## Account

Open the user menu → **Profile** to change the administrator name, email or password.

If an item does not appear on the public site:

1. Confirm **Status = Published** and **Published at** is not in the future.
2. Reload the page.
3. Check `https://kmsgd.online/api/v1/site` for the record.
