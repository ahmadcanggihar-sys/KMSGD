import type { CardItem } from '../../lib/content'
import { imageUrl } from '../../lib/content'

export default function MediaThumb({ item }: { item: CardItem }) {
  const src = imageUrl(item.image)
  if (!src) return null
  if (item.mediaKind === 'video') return <video className="content-card-media" src={src} controls preload="metadata" />
  return <img className="content-card-media" src={src} alt={item.image?.alt ?? item.title} loading="lazy" />
}
