import type { CardItem } from '../../lib/content'
import { imageUrl } from '../../lib/content'

export default function MediaThumb({ item, className = 'content-card-media' }: { item: CardItem; className?: string }) {
  const src = imageUrl(item.image)
  if (!src) return null
  if (item.mediaKind === 'video') return <video className={className} src={src} controls preload="metadata" />
  return <img className={className} src={src} alt={item.image?.alt ?? item.title} loading="lazy" />
}
