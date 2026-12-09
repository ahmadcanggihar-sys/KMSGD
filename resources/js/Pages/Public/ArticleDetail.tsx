import { ArrowLeft } from 'lucide-react'
import { Link } from 'react-router-dom'
import type { CardItem } from '../../lib/content'
import { formatDate, imageUrl } from '../../lib/content'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type Props = { article?: CardItem; siteProps: { siteName: string; description?: string | null }; loading?: boolean }

export default function ArticleDetail({ article, siteProps, loading = false }: Props) {
  if (!article && loading) return <SiteLayout {...siteProps}><Seo title="Memuat..." /><section className="section empty-state"><h3>Memuat konten...</h3></section></SiteLayout>
  if (!article) return <SiteLayout {...siteProps}><Seo title="Artikel tidak ditemukan" /><section className="section empty-state"><h3>Artikel tidak ditemukan</h3><Link className="button outline" to="/artikel"><ArrowLeft size={16} /> Kembali ke artikel</Link></section></SiteLayout>
  const image = imageUrl(article.image)
  return <SiteLayout {...siteProps}><Seo title={article.title} description={article.excerpt} image={image} /><header className="page-title"><span className="eyebrow">ARTIKEL</span><h1>{article.title}</h1>{formatDate(article.publishedAt) && <time dateTime={article.publishedAt ?? undefined}>{formatDate(article.publishedAt)}</time>}</header><section className="section prose">{image && (article.mediaKind === 'video' ? <video className="article-image" src={image} controls preload="metadata" /> : <img className="article-image" src={image} alt={article.image?.alt ?? article.title} />)}{article.excerpt && <p className="content-copy">{article.excerpt}</p>}{article.content ? <div className="article-content">{article.content.split(/\n/).map((line, index) => line.startsWith("## ") ? <h2 key={index}>{line.slice(3)}</h2> : line.trim() ? <p key={index}>{line}</p> : null)}</div> : !article.excerpt && <div className="empty-state"><p>Isi artikel belum tersedia.</p></div>}<Link className="button outline" to="/artikel"><ArrowLeft size={16} /> Kembali ke artikel</Link></section></SiteLayout>
}
