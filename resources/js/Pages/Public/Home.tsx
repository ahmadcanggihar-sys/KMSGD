import { ArrowDown, ArrowUpRight, Quote } from 'lucide-react'
import { Link } from 'react-router-dom'
import type { CardItem, Member, SiteContent } from '../../lib/content'
import { imageUrl, safeExternalUrl } from '../../lib/content'
import MediaThumb from './MediaThumb'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type Props = { content: SiteContent }

function EmptyState({ title, description }: { title: string; description: string }) { return <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>{title}</h3><p>{description}</p></div> }
function Cards({ items, kind, emptyTitle, emptyDescription }: { items: CardItem[]; kind: 'artikel' | 'kegiatan' | 'pengumuman'; emptyTitle: string; emptyDescription: string }) {
  if (!items.length) return <EmptyState title={emptyTitle} description={emptyDescription} />
  return <div className="content-cards">{items.slice(0, 3).map((item) => <article className="content-card" key={`${kind}-${item.slug ?? item.title}`}><MediaThumb item={item} /><h3>{item.title}</h3><p>{item.excerpt ?? item.description}</p><Link to={item.slug ? `/${kind}/${item.slug}` : `/${kind}`}>Baca selengkapnya</Link></article>)}</div>
}

function FounderGrid({ items }: { items: Member[] }) {
  if (!items.length) return <EmptyState title="Belum ada data pendiri" description="Data pendiri belum tersedia pada sumber publik yang dapat diakses." />
  return <div className="founders">{items.map((founder) => {
    const photo = imageUrl(founder.image)
    return <article className="founder card" key={founder.name}>
      {photo ? <img src={photo} alt={founder.image?.alt ?? founder.name} loading="lazy" width={300} height={245} /> : null}
      <h3>{founder.name}</h3>
      <p>{founder.bio ?? founder.position}</p>
    </article>
  })}</div>
}

export default function Home({ content }: Props) {
  const { settings, homepage } = content
  const registration = safeExternalUrl(settings.registrationUrl)
  const title = homepage.heroTitle ?? settings.siteName
  const cut = title.lastIndexOf(' ')
  const titleLead = cut > 0 ? title.slice(0, cut) : title
  const titleTail = cut > 0 ? title.slice(cut + 1) : ''
  const galleryImages = content.gallery.flatMap((album) => album.images ?? []).slice(0, 4)

  return <SiteLayout {...settings} navigation={content.navigation}><Seo title={settings.siteName} description={homepage.heroDescription ?? settings.description} />
    <section className="hero" aria-labelledby="hero-title">
      <span className="eyebrow">KELUARGA MAHASISWA SUNAN GUNUNG DJATI</span>
      <h1 id="hero-title">{titleLead}{titleTail && <><br /><span className="gold-text">{titleTail}</span></>}</h1>
      <p>{homepage.heroDescription ?? settings.description}</p>
      <div className="actions">{registration ? <a className="button gold" href={registration} target="_blank" rel="noreferrer">Daftar Sekarang <ArrowUpRight size={16} aria-hidden="true" /></a> : <Link className="button gold" to="/pendaftaran">Daftar Sekarang <ArrowUpRight size={16} aria-hidden="true" /></Link>}</div>
      <a className="hero-scroll" href="#home-metrics" aria-label="Gulir ke statistik"><ArrowDown aria-hidden="true" /></a>
    </section>
    <section className="metrics" id="home-metrics" aria-label="Statistik organisasi">
      {homepage.metrics?.length ? homepage.metrics.map((metric) => <div key={metric.label}><strong>{metric.value}</strong><span>{metric.label}</span></div>) : <div><strong>—</strong><span>Statistik belum tersedia</span></div>}
    </section>
    <section className="section">
      <div className="section-head"><span className="eyebrow">LEGACY &amp; HONOR</span><h2>Dewan Pendiri KMSGD</h2><p>Mengenang jasa para pendiri yang telah meletakkan dasar perjuangan dan nilai-nilai luhur organisasi ini.</p></div>
      <FounderGrid items={content.founders} />
      {homepage.quote && <blockquote><Quote size={21} aria-hidden="true" /> {homepage.quote}</blockquote>}
    </section>
    <section className="section split">
      <div>
        <span className="eyebrow">PERGERAKAN KAMI</span><h2>Fokus Kegiatan</h2><p>Pilar utama pergerakan organisasi kami.</p>
        <Cards items={content.activities} kind="kegiatan" emptyTitle="Belum ada kegiatan" emptyDescription="Konten kegiatan belum tersedia pada sumber publik yang dapat diakses." />
      </div>
      <div>
        <span className="eyebrow">KABAR TERKINI</span><h2>Pengumuman</h2><p>Informasi terbaru dan edaran resmi organisasi.</p>
        <Cards items={content.announcements} kind="pengumuman" emptyTitle="Belum ada pengumuman" emptyDescription="Konten pengumuman belum tersedia pada sumber publik yang dapat diakses." />
      </div>
    </section>
    <section className="section home-gallery">
      <div className="section-head"><span className="eyebrow">KEBERSAMAAN KAMI</span><h2>Galeri Kegiatan</h2><p>Momen kebersamaan dan aksi nyata KMSGD.</p></div>
      {galleryImages.length
        ? <div className="gallery-grid">{galleryImages.map((media, index) => <figure key={media.asset?.url ?? index}>{imageUrl(media) ? <img src={imageUrl(media) ?? undefined} alt={media.alt ?? 'Galeri KMSGD'} loading="lazy" /> : null}{media.caption && <figcaption>{media.caption}</figcaption>}</figure>)}</div>
        : <EmptyState title="Belum ada foto yang diunggah." description="Dokumentasi kegiatan akan ditampilkan di sini." />}
    </section>
    <section className="cta">
      <span className="eyebrow">TUMBUH BERSAMA</span><h2>Siap Berkontribusi &amp; Tumbuh Bersama?</h2>
      <p>Jadilah bagian dari keluarga besar KMSGD Jabodetabek. Bersama kita belajar, berkarya, dan mengabdi.</p>
      {registration ? <a className="button dark" href={registration} target="_blank" rel="noreferrer">Daftar Sekarang <ArrowUpRight size={16} aria-hidden="true" /></a> : <Link className="button dark" to="/pendaftaran">Daftar Sekarang <ArrowUpRight size={16} aria-hidden="true" /></Link>}
    </section>
  </SiteLayout>
}
