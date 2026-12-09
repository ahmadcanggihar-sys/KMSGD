import fs from 'node:fs/promises'
import path from 'node:path'

const root = process.cwd()
const fallbackPath = path.join(root, 'resources/js/content-fallback.json')
const outputPath = path.join(root, 'resources/js/generated-content.json')
const fallback = JSON.parse(await fs.readFile(fallbackPath, 'utf8'))
const projectId = process.env.VITE_SANITY_PROJECT_ID
const dataset = process.env.VITE_SANITY_DATASET || 'production'
const apiVersion = process.env.VITE_SANITY_API_VERSION || '2025-01-01'

const query = `{
  "settings": *[_type == "siteSettings"][0]{siteName, description, email, whatsapp, address, registrationUrl, socialLinks[]{label, url}},
  "homepage": *[_type == "homepage" && status == "published"][0]{heroTitle, heroDescription, metrics[]{label, value}, quote},
  "pages": *[_type == "staticPage" && status == "published"]|order(title asc){title, slug, eyebrow, excerpt, content, seoTitle, metaDescription},
  "articles": *[_type == "article" && status == "published"]|order(publishedAt desc)[0...24]{title, slug, excerpt, publishedAt, "image": featuredImage{asset->{url}, alt, caption}},
  "announcements": *[_type == "announcement" && status == "published"]|order(publishedAt desc)[0...24]{title, slug, excerpt, publishedAt, "image": coverImage{asset->{url}, alt, caption}},
  "activities": *[_type == "activity" && status == "published"]|order(startAt desc)[0...24]{title, slug, description, startAt, "image": coverImage{asset->{url}, alt, caption}},
  "structure": {"period": *[_type == "leadershipPeriod" && status == "published"]|order(startDate desc)[0].title, "members": *[_type == "leadershipMember" && status == "published"]|order(displayOrder asc){name, bio, position, department, "image": photo{asset->{url}, alt}}, "formerLeadership": *[_type == "formerLeadership" && status == "published"]|order(displayOrder asc){name, bio, position, period}, "specialBodies": *[_type == "specialBody" && status == "published"]|order(displayOrder asc){name, description, programs}},
  "departments": *[_type == "department" && status == "published"]|order(displayOrder asc){name, description, programs, "members": members[]->name},
  "founders": *[_type == "founder" && status == "published"]|order(displayOrder asc){name, bio, "image": photo{asset->{url}, alt}},
  "gallery": *[_type == "galleryAlbum" && status == "published"]|order(displayOrder asc){title, description, "coverImage": coverImage{asset->{url}, alt}, "images": images[]{asset->{url}, alt, caption, photographer}},
  "registration": *[_type == "registrationInfo"][0]{title, description, url},
  "contact": *[_type == "contactInfo"][0]{email, whatsapp, address, socialLinks[]{label, url}}
}`

let content = fallback
if (projectId) {
  const endpoint = `https://${projectId}.api.sanity.io/v${apiVersion}/data/query/${dataset}?query=${encodeURIComponent(query)}`
  const response = await fetch(endpoint, { headers: { Accept: 'application/json' } })
  if (!response.ok) throw new Error(`Sanity query failed: ${response.status} ${response.statusText}`)
  const payload = await response.json()
  const result = payload.result ?? {}
  content = Object.fromEntries(Object.entries(fallback).map(([key, fallbackValue]) => {
    const value = result[key]
    if (value == null) return [key, fallbackValue]
    if (Array.isArray(value)) return [key, value]
    if (typeof value === 'object' && !Array.isArray(fallbackValue)) return [key, { ...fallbackValue, ...value }]
    return [key, value]
  }))
}

await fs.writeFile(outputPath, `${JSON.stringify(content, null, 2)}\n`)
console.log(projectId ? `Sanity content written from ${dataset}` : 'Sanity project not configured; fallback content written')
