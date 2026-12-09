import { FormEvent, useEffect, useMemo, useState } from 'react'
import {
  ArrowDown,
  ArrowRight,
  CalendarDays,
  ChevronDown,
  Instagram,
  Mail,
  MapPin,
  Menu,
  MessageCircle,
  Quote,
  Send,
  X,
} from 'lucide-react'

type PageKey = 'home' | 'profil' | 'struktur' | 'departemen' | 'kegiatan' | 'pengumuman' | 'galeri' | 'kontak'

type EmptyStateProps = {
  title: string
  description: string
}

const navItems: Array<{ key: PageKey; label: string }> = [
  { key: 'home', label: 'Beranda' },
  { key: 'kegiatan', label: 'Kegiatan' },
  { key: 'pengumuman', label: 'Pengumuman' },
  { key: 'galeri', label: 'Galeri' },
  { key: 'kontak', label: 'Kontak' },
]

const aboutItems: Array<{ key: PageKey; label: string }> = [
  { key: 'profil', label: 'Profil' },
  { key: 'struktur', label: 'Struktur Organisasi' },
  { key: 'departemen', label: 'Departemen' },
]

const missions = [
  'Mempererat tali silaturahmi antar anggota melalui kegiatan rutin dan insidental.',
  'Mengembangkan potensi akademik dan non-akademik anggota secara berkelanjutan.',
  'Berperan aktif dalam pengabdian masyarakat di lingkungan Jabodetabek.',
  'Menjalin sinergi dengan instansi dan organisasi lain yang sejalan.',
]

function getPage(): PageKey {
  const value = window.location.hash.replace(/^#\/?/, '') as PageKey
  return [...navItems, ...aboutItems].some((item) => item.key === value) ? value : 'home'
}


function EmptyState({ title, description }: EmptyStateProps) {
  return (
    <div className="empty-state">
      <span className="empty-mark" aria-hidden="true">—</span>
      <h3>{title}</h3>
      <p>{description}</p>
    </div>
  )
}

function Header({ page }: { page: PageKey }) {
  const [mobileOpen, setMobileOpen] = useState(false)
  const [aboutOpen, setAboutOpen] = useState(false)

  useEffect(() => {
    setMobileOpen(false)
    setAboutOpen(false)
  }, [page])

  return (
    <header className="site-header">
      <div className="nav-wrap">
        <a className="brand" href="#home" aria-label="KMSGD Jabodetabek, beranda">
          <span className="brand-mark">K</span>
          <span>KMSGD <strong>JABODETABEK</strong></span>
        </a>
        <button
          className="nav-toggle"
          type="button"
          aria-expanded={mobileOpen}
          aria-controls="primary-navigation"
          onClick={() => setMobileOpen((open) => !open)}
        >
          {mobileOpen ? <X aria-hidden="true" /> : <Menu aria-hidden="true" />}
          <span className="sr-only">Buka navigasi</span>
        </button>
        <nav id="primary-navigation" className={`nav-links ${mobileOpen ? 'open' : ''}`} aria-label="Navigasi utama">
          <a href="#home" aria-current={page === 'home' ? 'page' : undefined}>Beranda</a>
          <div className={`about-wrap ${aboutOpen ? 'open' : ''}`}>
            <button
              type="button"
              className="about-toggle"
              aria-expanded={aboutOpen}
              onClick={() => setAboutOpen((open) => !open)}
            >
              Tentang <ChevronDown size={15} aria-hidden="true" />
            </button>
            <div className="about-menu" aria-label="Tentang KMSGD">
              {aboutItems.map((item) => (
                <a key={item.key} href={`#${item.key}`} aria-current={page === item.key ? 'page' : undefined}>{item.label}</a>
              ))}
            </div>
          </div>
          {navItems.slice(1).map((item) => (
            <a key={item.key} href={`#${item.key}`} aria-current={page === item.key ? 'page' : undefined}>{item.label}</a>
          ))}
        </nav>
      </div>
    </header>
  )
}

function Hero() {
  return (
    <section className="hero" aria-labelledby="hero-title">
      <span className="eyebrow">KELUARGA MAHASISWA SUNAN GUNUNG DJATI</span>
      <h1 id="hero-title">Bersama <span className="gold-text">Bertumbuh</span>,<br />Bersama Berdampak.</h1>
      <p>Wadah kekeluargaan, kolaborasi, dan pengabdian mahasiswa Sunan Gunung Djati di wilayah Jabodetabek.</p>
      <div className="actions">
        <a className="button gold" href="#kontak">Mulai Berkolaborasi <ArrowRight size={16} aria-hidden="true" /></a>
        <a className="button outline" href="#profil">Kenali KMSGD</a>
      </div>
      <a className="hero-scroll" href="#home-metrics" aria-label="Gulir ke statistik"><ArrowDown aria-hidden="true" /></a>
    </section>
  )
}

function Metrics() {
  return (
    <section className="metrics" id="home-metrics" aria-label="Statistik organisasi">
      <div><strong>—</strong><span>Anggota</span></div>
      <div><strong>43</strong><span>Tahun Berdiri</span></div>
      <div><strong>13</strong><span>Wilayah Jabodetabek</span></div>
    </section>
  )
}

function Founders() {
  return (
    <section className="section founders-section">
      <div className="section-head">
        <span className="eyebrow">AKAR PERJALANAN</span>
        <h2>Para Pendiri</h2>
        <p>Menghormati mereka yang menanamkan gagasan awal KMSGD.</p>
      </div>
      <div className="founder-card">
        <div className="founder-avatar" aria-hidden="true">SD</div>
        <div>
          <h3>Surya Darma</h3>
          <p>Dewan Pendiri · 1928–1968</p>
        </div>
      </div>
      <blockquote><Quote size={21} aria-hidden="true" /> Al-Fatihah untuk para pendiri yang telah berpulang. Jasa mu abadi dalam sanubari kami.</blockquote>
    </section>
  )
}

function Home() {
  return <>
    <Hero />
    <Metrics />
    <Founders />
    <section className="section split-section">
      <div>
        <span className="eyebrow">PERGERAKAN KAMI</span>
        <h2>Fokus Kegiatan</h2>
        <p>Pilar utama pergerakan organisasi kami.</p>
        <EmptyState title="Belum ada kegiatan" description="Program kegiatan akan dikelola melalui dashboard admin." />
      </div>
      <div>
        <span className="eyebrow">KABAR TERKINI</span>
        <h2>Pengumuman</h2>
        <p>Informasi resmi dan kabar terbaru KMSGD.</p>
        <EmptyState title="Belum ada pengumuman" description="Pengumuman yang diterbitkan akan tampil di sini." />
      </div>
    </section>
    <section className="cta">
      <span className="eyebrow">TUMBUH BERSAMA</span>
      <h2>Siap Berkontribusi &amp; Tumbuh Bersama?</h2>
      <p>Jadilah bagian dari keluarga besar KMSGD Jabodetabek. Bersama kita belajar, berkarya, dan mengabdi.</p>
      <a className="button dark" href="#kontak">Hubungi KMSGD <ArrowRight size={16} aria-hidden="true" /></a>
    </section>
  </>
}

function PageTitle({ eyebrow, title, description }: { eyebrow: string; title: string; description: string }) {
  return <header className="page-title"><span className="eyebrow">{eyebrow}</span><h1>{title}</h1><p>{description}</p></header>
}

function Profile() {
  return <>
    <PageTitle eyebrow="TENTANG KAMI" title="Profil Organisasi" description="Mengenal lebih dekat identitas, sejarah, dan arah gerak Keluarga Mahasiswa Sunan Gunung Djati di wilayah Jabodetabek." />
    <section className="section profile-grid">
      <article className="profile-card"><span className="profile-icon">◉</span><h2>Visi</h2><p>Mewujudkan wadah kekeluargaan yang solid, progresif, dan berintegritas bagi mahasiswa Sunan Gunung Djati di Jabodetabek, serta menjadi inisiator perubahan positif bagi masyarakat.</p></article>
      <article className="profile-card"><span className="profile-icon">✦</span><h2>Misi</h2><ul>{missions.map((mission) => <li key={mission}>{mission}</li>)}</ul></article>
    </section>
    <section className="section centered-section"><span className="eyebrow">JEJAK LANGKAH</span><h2>Bergerak Lintas Generasi</h2><p>KMSGD lahir dari sebuah visi besar untuk menciptakan wadah kolaborasi, inovasi, dan pengabdian yang nyata. Sejak awal berdiri, organisasi ini terus berkomitmen menjadi jembatan bagi pengembangan potensi, kreativitas, serta karakter kepemimpinan yang adaptif terhadap perkembangan zaman.</p><p>Melalui program kerja strategis, aksi sosial, dan kolaborasi lintas generasi, setiap jejak langkah adalah fondasi berkelanjutan untuk memberikan dampak positif bagi masyarakat.</p></section>
    <section className="section split-section media-placeholder"><div className="media-card"><h3>Hymne KMSGD Jabodetabek</h3><p>Audio dapat ditambahkan melalui CMS.</p></div><div className="media-card"><h3>Mars KMSGD Jabodetabek</h3><p>Audio dapat ditambahkan melalui CMS.</p></div></section>
  </>
}

function ListingPage({ kind }: { kind: 'kegiatan' | 'pengumuman' | 'galeri' }) {
  const config = {
    kegiatan: ['AGENDA', 'Kegiatan Kami', 'Jelajahi agenda, seminar, kompetisi, dan kegiatan sosial KMSGD Jabodetabek.', 'Belum ada kegiatan', 'Konten kegiatan akan tersedia setelah dikelola melalui CMS.'],
    pengumuman: ['INFORMASI', 'Pengumuman', 'Informasi terbaru, edaran resmi, dan kabar penting seputar KMSGD Jabodetabek.', 'Belum ada pengumuman', 'Pengumuman yang diterbitkan akan tersedia di sini.'],
    galeri: ['DOKUMENTASI', 'Momen Kami', 'Koleksi visual perjalanan, kegiatan, dan kebersamaan KMSGD Jabodetabek.', 'Belum ada dokumentasi', 'Foto dan video yang diunggah melalui CMS akan tampil di sini.'],
  } as const
  const [eyebrow, title, description, emptyTitle, emptyDescription] = config[kind]
  return <><PageTitle eyebrow={eyebrow} title={title} description={description} /><section className="section listing-section"><div className="filter"><CalendarDays size={15} aria-hidden="true" /> Semua</div><EmptyState title={emptyTitle} description={emptyDescription} /></section></>
}

function OrganizationPage({ kind }: { kind: 'struktur' | 'departemen' }) {
  const structure = kind === 'struktur'
  return <><PageTitle eyebrow="KEPENGURUSAN" title={structure ? 'Struktur Organisasi Aktif' : 'Departemen Organisasi'} description={structure ? 'Susunan kepengurusan aktif Keluarga Mahasiswa Sunan Gunung Djati Jabodetabek periode saat ini.' : 'Mengenal berbagai departemen yang menjadi motor penggerak kegiatan KMSGD Jabodetabek.'} /><section className="section listing-section"><EmptyState title={structure ? 'Belum ada data struktur organisasi' : 'Belum ada data departemen'} description="Data organisasi akan dikelola administrator melalui dashboard CMS." /></section></>
}

function Contact() {
  const [status, setStatus] = useState('')
  const handleSubmit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault()
    setStatus('Formulir tervalidasi. Endpoint penyimpanan akan dihubungkan ke backend Laravel.')
  }
  return <><PageTitle eyebrow="TERHUBUNG" title="Hubungi Kami" description="Kami terbuka untuk berdiskusi, berkolaborasi, dan menjawab pertanyaan Anda seputar KMSGD Jabodetabek." /><section className="contact-grid"><div className="contact-info"><h2>Mari Terhubung</h2><p className="muted">Informasi kontak resmi dapat dikonfigurasi administrator melalui CMS.</p><div className="contact-list"><span><MapPin size={18} aria-hidden="true" /> Jabodetabek</span><span><Mail size={18} aria-hidden="true" /> Email organisasi belum dikonfigurasi</span><span><Instagram size={18} aria-hidden="true" /> Media sosial akan ditampilkan di sini</span></div><div className="map-note">Peta dan alamat kantor dapat ditambahkan dari pengaturan website.</div></div><form className="contact-form" onSubmit={handleSubmit}><label>Nama Lengkap<input name="name" required placeholder="Masukkan nama Anda" /></label><label>Alamat Email<input name="email" type="email" required placeholder="contoh@email.com" /></label><label>Subjek<input name="subject" required placeholder="Tujuan pesan" /></label><label>Pesan<textarea name="message" required rows={5} placeholder="Tuliskan pesan Anda di sini..." /></label><button className="button dark" type="submit">Kirim Pesan <Send size={16} aria-hidden="true" /></button><p className="form-status" aria-live="polite">{status}</p></form></section></>
}

function Footer() {
  return <footer className="site-footer"><div className="footer-grid"><div><a className="brand" href="#home"><span className="brand-mark">K</span><span>KMSGD <strong>JABODETABEK</strong></span></a><p>Wadah kekeluargaan, kolaborasi, dan pengabdian mahasiswa Sunan Gunung Djati di Jabodetabek.</p></div><div><h3>Navigasi</h3><a href="#profil">Profil</a><a href="#kegiatan">Kegiatan</a><a href="#pengumuman">Pengumuman</a></div><div><h3>Terhubung</h3><a href="#kontak">Kontak</a><a href="#galeri">Galeri</a><a href="#kontak">Media sosial</a></div></div><div className="footer-bottom">© {new Date().getFullYear()} KMSGD Jabodetabek. Konten dikelola melalui CMS.</div></footer>
}

function App() {
  const [page, setPage] = useState<PageKey>(getPage)
  useEffect(() => { const onHashChange = () => setPage(getPage()); window.addEventListener('hashchange', onHashChange); return () => window.removeEventListener('hashchange', onHashChange) }, [])
  const content = useMemo(() => {
    switch (page) {
      case 'profil': return <Profile />
      case 'struktur': case 'departemen': return <OrganizationPage kind={page} />
      case 'kegiatan': case 'pengumuman': case 'galeri': return <ListingPage kind={page} />
      case 'kontak': return <Contact />
      default: return <Home />
    }
  }, [page])
  return <><a className="skip" href="#content">Lewati ke konten</a><Header page={page} /><main id="content" className="main">{content}</main><a className="chat-float" href="#kontak" aria-label="Hubungi KMSGD"><MessageCircle size={25} aria-hidden="true" /></a><Footer /></>
}

export default App

