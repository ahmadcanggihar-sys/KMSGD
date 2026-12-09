import { useEffect } from 'react'

type SeoProps = { title: string; description?: string | null; image?: string | null }

function upsertMeta(name: string, content: string) {
  let element = document.head.querySelector<HTMLMetaElement>(`meta[name="${name}"]`)
  if (!element) { element = document.createElement('meta'); element.name = name; document.head.appendChild(element) }
  element.content = content
}

function upsertProperty(property: string, content: string) {
  let element = document.head.querySelector<HTMLMetaElement>(`meta[property="${property}"]`)
  if (!element) { element = document.createElement('meta'); element.setAttribute('property', property); document.head.appendChild(element) }
  element.content = content
}

export default function Seo({ title, description, image }: SeoProps) {
  useEffect(() => {
    const fullTitle = title === 'KMSGD Jabodetabek' ? title : `${title} — KMSGD Jabodetabek`
    const summary = description || 'Website resmi KMSGD Jabodetabek.'
    document.title = fullTitle
    upsertMeta('description', summary)
    upsertProperty('og:title', fullTitle)
    upsertProperty('og:description', summary)
    upsertProperty('og:type', 'website')
    upsertProperty('og:url', window.location.href)
    if (image) upsertProperty('og:image', image)
    let canonical = document.head.querySelector<HTMLLinkElement>('link[rel="canonical"]')
    if (!canonical) { canonical = document.createElement('link'); canonical.rel = 'canonical'; document.head.appendChild(canonical) }
    canonical.href = window.location.href
  }, [description, image, title])

  return null
}
