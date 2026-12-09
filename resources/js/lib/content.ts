import fallback from '../content-fallback.json'

export type ImageValue = { asset?: { url?: string | null }; url?: string | null; alt?: string | null; caption?: string | null; photographer?: string | null }
export type Metric = { label: string; value: string }
export type CardItem = { title: string; slug?: string; excerpt?: string | null; description?: string | null; content?: string | null; publishedAt?: string | null; image?: ImageValue | null; mediaKind?: string | null; href?: string }
export type StaticPage = { title: string; slug: string; eyebrow?: string | null; excerpt?: string | null; content?: string | null; seoTitle?: string | null; metaDescription?: string | null }
export type Member = { name: string; bio?: string | null; position?: string | null; department?: string | null; period?: string | null; image?: ImageValue | null }
export type Department = { name: string; description?: string | null; programs?: string | null; members?: string[] }
export type GalleryAlbum = { title: string; description?: string | null; coverImage?: ImageValue | null; images?: ImageValue[] }
export type NavItem = { label: string; url: string; children?: NavItem[] }
export type Navigation = { header?: NavItem[]; 'footer-organisasi'?: NavItem[]; 'footer-terhubung'?: NavItem[] }

export type SiteContent = {
  settings: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; address?: string | null; registrationUrl?: string | null; socialLinks?: { label: string; url: string }[] }
  homepage: { heroTitle?: string | null; heroDescription?: string | null; metrics?: Metric[]; quote?: string | null }
  pages: StaticPage[]
  articles: CardItem[]
  announcements: CardItem[]
  activities: CardItem[]
  structure: { period?: string | null; members: Member[]; formerLeadership: Member[]; specialBodies: { name: string; description?: string | null; programs?: string | null }[] }
  departments: Department[]
  founders: Member[]
  gallery: GalleryAlbum[]
  registration: { title?: string | null; description?: string | null; url?: string | null }
  contact: { email?: string | null; whatsapp?: string | null; address?: string | null; socialLinks?: { label: string; url: string }[] }
  navigation?: Navigation
}

export const emptyContent = fallback as SiteContent

export function imageUrl(image?: ImageValue | null): string | null {
  return image?.asset?.url ?? image?.url ?? null
}

export function pageFor(content: SiteContent, slug: string): StaticPage | undefined {
  return content.pages.find((page) => page.slug === slug)
}

export function formatDate(value?: string | null): string | null {
  if (!value) return null
  const date = new Date(value)
  if (Number.isNaN(date.valueOf())) return null
  return new Intl.DateTimeFormat('id-ID', { dateStyle: 'long' }).format(date)
}

export function safeExternalUrl(value?: string | null): string | null {
  if (!value) return null
  try {
    const url = new URL(value)
    return ['http:', 'https:', 'mailto:', 'tel:'].includes(url.protocol) ? url.toString() : null
  } catch {
    return null
  }
}
