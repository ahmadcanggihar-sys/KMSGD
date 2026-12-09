import Seo from './Seo'
import SiteLayout from './SiteLayout'
import type { Department } from '../../lib/content'

export default function Departments({ items, siteProps }: { items: Department[]; siteProps: { siteName: string; description?: string | null } }) {
  return <SiteLayout {...siteProps}><Seo title="Departemen" description="Informasi departemen KMSGD Jabodetabek." /><header className="page-title"><span className="eyebrow">ORGANISASI</span><h1>Departemen</h1><p>Informasi departemen dan program yang diterbitkan melalui CMS.</p></header><section className="section">{items.length ? <div className="content-cards">{items.map((department) => <article className="content-card" key={department.name}><h2>{department.name}</h2><p>{department.description || 'Deskripsi belum diisi melalui CMS.'}</p>{department.programs && <p>{department.programs}</p>}{department.members?.length ? <p><strong>Anggota:</strong> {department.members.join(', ')}</p> : null}</article>)}</div> : <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>Belum ada departemen</h3><p>Data departemen akan tampil setelah dipublikasikan melalui CMS.</p></div>}</section></SiteLayout>
}
