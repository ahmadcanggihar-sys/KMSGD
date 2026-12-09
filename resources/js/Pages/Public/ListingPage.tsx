import { ArrowRight, CalendarDays } from 'lucide-react'
import { Link } from 'react-router-dom'
import type { CardItem } from '../../lib/content'
import { formatDate } from '../../lib/content'
import MediaThumb from './MediaThumb'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type Kind = 'artikel' | 'kegiatan' | 'pengumuman'
type Props = { title: string; description: string; eyebrow: string; items: CardItem[]; emptyTitle: string; kind: Kind; siteProps: { siteName: string; description?: string | null } }

export default function ListingPage({ title, description, eyebrow, items, emptyTitle, kind, siteProps }: Props) {
  return <SiteLayout {...siteProps}><Seo title={title} description={description} /><header className="page-title"><span className="eyebrow">{eyebrow}</span><h1>{title}</h1><p>{description}</p></header><section className="section listing-section"><div className="filter"><CalendarDays size={15} aria-hidden="true" /> Semua</div>{items.length === 0 ? <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>{emptyTitle}</h3><p>Konten yang diterbitkan melalui CMS akan tampil di sini.</p></div> : <div className="content-cards">{items.map((item) => <article className="content-card" key={item.slug ?? item.title}><MediaThumb item={item} /><h3>{item.title}</h3>{formatDate(item.publishedAt) && <time dateTime={item.publishedAt ?? undefined}>{formatDate(item.publishedAt)}</time>}<p>{item.excerpt ?? item.description}</p><Link to={item.slug ? `/${kind}/${item.slug}` : `/${kind}`}>Baca selengkapnya <ArrowRight size={15} aria-hidden="true" /></Link></article>)}</div>}</section></SiteLayout>
}
