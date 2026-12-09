# Google Indexing

## Search Console
- Property: `https://kmsgd.online/` (URL-prefix)
- Verification: HTML file `googlef73b0b5d53d87de8.html` in the site root
- Sitemap submitted: `https://kmsgd.online/sitemap.xml`
- Sitemap status: **Success**, 29 URLs discovered
- Homepage URL inspection: **Indexing requested**

Search Console:
<https://search.google.com/search-console?resource_id=https%3A%2F%2Fkmsgd.online%2F>

## Technical SEO
- `robots.txt` allows public pages and points to the sitemap.
- `/sitemap.xml` is generated dynamically by Laravel from published static pages, articles, activities and announcements.
- Every page has a canonical URL, meta description and Open Graph tags.
- `Organization` JSON-LD is included with the organization name, logo, address, email, phone and social profiles.
- `www.kmsgd.online` and HTTP requests redirect to `https://kmsgd.online/`.

## After publishing new content
New published pages, articles, activities and announcements appear in the dynamic sitemap automatically. Google still needs time to crawl and index them.

In Search Console:
1. Open **Sitemaps** and confirm `/sitemap.xml` remains **Success**.
2. Open **URL Inspection**, enter the new URL, and use **Request indexing** for important pages.
3. Monitor **Page indexing** for exclusions.

Indexing is decided by Google and can take days to weeks. Requesting indexing does not guarantee immediate inclusion.
