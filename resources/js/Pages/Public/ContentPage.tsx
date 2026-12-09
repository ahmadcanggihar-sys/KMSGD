import { ArrowRight } from 'lucide-react'
import type { ReactNode } from 'react'
import { Link } from 'react-router-dom'
import { safeExternalUrl } from '../../lib/content'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type Props = { title: string; eyebrow: string; description: string; content?: string | null; seoTitle?: string | null; metaDescription?: string | null; externalUrl?: string | null; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[] } }

function renderContent(content: string) {
  const blocks: ReactNode[] = []
  let list: string[] = []
  const flush = () => {
    if (!list.length) return
    blocks.push(<ul key={`list-${blocks.length}`}>{list.map((item) => <li key={item}>{item}</li>)}</ul>)
    list = []
  }
  for (const raw of content.split(/\n/)) {
    const line = raw.trim()
    if (!line) continue
    if (line.startsWith('## ')) { flush(); blocks.push(<h2 key={`heading-${blocks.length}`}>{line.slice(3)}</h2>); continue }
    if (line.startsWith('- ')) { list.push(line.slice(2)); continue }
    flush()
    blocks.push(<p key={`paragraph-${blocks.length}`}>{line}</p>)
  }
  flush()
  return blocks
}

export default function ContentPage({ title, eyebrow, description, content, seoTitle, metaDescription, externalUrl, siteProps }: Props) {
  const url = safeExternalUrl(externalUrl)
  return <SiteLayout {...siteProps}><Seo title={seoTitle ?? title} description={metaDescription ?? description} /><header className="page-title"><span className="eyebrow">{eyebrow}</span><h1>{title}</h1><p>{description}</p></header><section className="section prose">{content ? renderContent(content) : <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>Konten belum diterbitkan</h3><p>Administrator dapat mengelola halaman ini melalui Sanity Studio.</p></div>}{url ? <a className="button gold" href={url} target="_blank" rel="noreferrer">Buka tautan <ArrowRight size={16} aria-hidden="true" /></a> : null}</section></SiteLayout>
}
