import { ArrowLeft } from 'lucide-react'
import { Link } from 'react-router-dom'
import type { CardItem, SiteContent } from '../../lib/content'
import { formatDate } from '../../lib/content'
import MediaThumb from './MediaThumb'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type Kind = 'kegiatan' | 'pengumuman'
type SiteProps = { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }

const meta = {
  kegiatan: { eyebrow: 'AGENDA', back: 'Kembali ke kegiatan', path: '/kegiatan', missing: 'Kegiatan tidak ditemukan' },
  pengumuman: { eyebrow: 'INFORMASI RESMI', back: 'Kembali ke pengumuman', path: '/pengumuman', missing: 'Pengumuman tidak ditemukan' },
}

export default function PostDetail({ item, kind, siteProps, loading = false }: { item?: CardItem; kind: Kind; siteProps: SiteProps; loading?: boolean }) {
  const labels = meta[kind]

  if (!item && loading) return <SiteLayout {...siteProps}><Seo title="Memuat..." /><section className="section empty-state"><h3>Memuat konten...</h3></section></SiteLayout>
  if (!item) {
    return <SiteLayout {...siteProps}><Seo title={labels.missing} /><section className="section empty-state"><h3>{labels.missing}</h3><Link className="button outline" to={labels.path}><ArrowLeft size={16} aria-hidden="true" /> {labels.back}</Link></section></SiteLayout>
  }

  return <SiteLayout {...siteProps}>
    <Seo title={item.title} description={item.excerpt ?? item.description} />
    <header className="page-title">
      <span className="eyebrow">{labels.eyebrow}</span>
      <h1>{item.title}</h1>
      {formatDate(item.publishedAt) && <time dateTime={item.publishedAt ?? undefined}>{formatDate(item.publishedAt)}</time>}
      {(item.excerpt ?? item.description) && <p>{item.excerpt ?? item.description}</p>}
    </header>
    <section className="section prose">
      <MediaThumb item={item} className="article-image" />
      {item.content
        ? item.content.split(/\n/).map((line, index) => line.startsWith('## ')
          ? <h2 key={index}>{line.slice(3)}</h2>
          : line.trim() ? <p key={index}>{line}</p> : null)
        : !(item.excerpt ?? item.description) && <div className="empty-state"><p>Isi belum tersedia.</p></div>}
      <Link className="button outline" to={labels.path}><ArrowLeft size={16} aria-hidden="true" /> {labels.back}</Link>
    </section>
  </SiteLayout>
}
