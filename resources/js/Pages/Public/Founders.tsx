import Seo from './Seo'
import SiteLayout from './SiteLayout'
import type { Member } from '../../lib/content'
import { imageUrl } from '../../lib/content'

export default function Founders({ items, siteProps }: { items: Member[]; siteProps: { siteName: string; description?: string | null } }) {
  return <SiteLayout {...siteProps}><Seo title="Founder" /><header className="page-title"><span className="eyebrow">ORGANISASI</span><h1>Founder</h1><p>Profil founder yang diterbitkan melalui CMS.</p></header><section className="section">{items.length ? <div className="content-cards">{items.map((founder) => <article className="content-card" key={founder.name}>{imageUrl(founder.image) ? <img className="founder-photo" src={imageUrl(founder.image) ?? undefined} alt={founder.image?.alt ?? founder.name} loading="lazy" /> : null}<h2>{founder.name}</h2>{founder.bio && <p>{founder.bio}</p>}</article>)}</div> : <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>Belum ada founder</h3><p>Data founder dapat dikelola melalui CMS.</p></div>}</section></SiteLayout>
}
