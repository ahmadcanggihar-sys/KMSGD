import { Menu, X } from 'lucide-react'
import { useState, type PropsWithChildren } from 'react'
import { Link, NavLink } from 'react-router-dom'
import { safeExternalUrl } from '../../lib/content'

type SiteLayoutProps = PropsWithChildren<{
  siteName?: string
  description?: string | null
  email?: string | null
  whatsapp?: string | null
  socialLinks?: { label: string; url: string }[]
}>

const navClass = ({ isActive }: { isActive: boolean }) => isActive ? 'active' : undefined

export default function SiteLayout({ children, siteName = 'KMSGD Jabodetabek', description, email, whatsapp, socialLinks = [] }: SiteLayoutProps) {
  const [menuOpen, setMenuOpen] = useState(false)
  const closeMenu = () => setMenuOpen(false)
  const digits = whatsapp?.replace(/\D/g, '') ?? ''
  const chatHref = digits ? `https://wa.me/${digits}` : '/kontak'

  return <>
    <a className="skip" href="#content">Lewati ke konten</a>
    <header className="site-header"><div className="nav-wrap">
      <Link className="brand" to="/" aria-label={`${siteName}, beranda`} onClick={closeMenu}>
        <img src="/images/logo-kmsgd.webp" alt="" width={38} height={38} />
        <span>KMSGD <strong>JABODETABEK</strong></span>
      </Link>
      <nav className={`nav-links${menuOpen ? ' open' : ''}`} aria-label="Navigasi utama">
        <NavLink to="/" end className={navClass} onClick={closeMenu}>Beranda</NavLink>
      <details className="desktop-about"><summary>Tentang</summary><div className="about-menu">
        <NavLink to="/profil" className={navClass} onClick={closeMenu}>Profil</NavLink>
        <NavLink to="/struktur" className={navClass} onClick={closeMenu}>Struktur Organisasi</NavLink>
        <NavLink to="/departemen" className={navClass} onClick={closeMenu}>Departemen</NavLink>
        <NavLink to="/badan-khusus" className={navClass} onClick={closeMenu}>Badan Khusus</NavLink>
        <NavLink to="/demisioner" className={navClass} onClick={closeMenu}>Demisioner</NavLink>
      </div></details>
        <NavLink to="/kegiatan" className={navClass} onClick={closeMenu}>Kegiatan</NavLink>
        <NavLink to="/pengumuman" className={navClass} onClick={closeMenu}>Pengumuman</NavLink>
        <NavLink to="/galeri" className={navClass} onClick={closeMenu}>Galeri</NavLink>
        <NavLink to="/kontak" className={navClass} onClick={closeMenu}>Kontak</NavLink>
      </nav>
      <button className="nav-toggle" type="button" aria-label={menuOpen ? 'Tutup navigasi' : 'Buka navigasi'} aria-expanded={menuOpen} onClick={() => setMenuOpen((open) => !open)}>{menuOpen ? <X aria-hidden="true" /> : <Menu aria-hidden="true" />}</button>
    </div></header>
    <main id="content" className="main">{children}</main>
    <a className="chat-float" href={chatHref} target={digits ? '_blank' : undefined} rel={digits ? 'noopener noreferrer' : undefined} aria-label="Chat via WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.2-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.4-.2-3 .8.8-2.9-.2-.4A8 8 0 1 1 12 20zm4.4-5.8c-.2-.1-1.3-.7-1.5-.8-.2-.1-.4-.1-.5.1l-.7.8c-.1.2-.3.2-.5.1-1.3-.6-2.2-1.2-3-2.6-.2-.3.2-.4.6-1 .1-.2 0-.4 0-.5l-.7-1.6c-.2-.4-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.8.8-1.1 1.7-.9 2.8.3 1.6 1.8 3.4 3.2 4.3 2 1.3 3.8 1.5 4.8 1.1.6-.3 1.1-1 1.2-1.5.1-.5 0-.8-.2-.9z" /></svg></a>
    <footer className="site-footer"><div className="footer-grid">
      <div>
        <h3>{siteName}</h3>
        <p>{description ?? 'Keluarga Mahasiswa Sunan Gunung Djati Jabodetabek. Wadah silaturahmi dan pengembangan diri mahasiswa.'}</p>
        <p>Jakarta · Bogor · Depok · Tangerang · Bekasi</p>
      </div>
      <div>
        <h3>Organisasi</h3>
        <Link to="/sejarah">Sejarah</Link>
        <Link to="/visi-misi">Visi &amp; Misi</Link>
        <Link to="/struktur">Struktur Organisasi</Link>
        <Link to="/hymne">Hymne &amp; Mars</Link>
      </div>
      <div>
        <h3>Terhubung</h3>
        {email && <a href={`mailto:${email}`}>{email}</a>}
        {digits && <a href={`https://wa.me/${digits}`} target="_blank" rel="noopener noreferrer">+{digits.replace(/^62/, '62 ').replace(/(\d{3})(\d{4})(\d+)/, '$1-$2-$3')}</a>}
        {socialLinks.map((social) => <a key={social.label} href={safeExternalUrl(social.url) ?? '#'} target="_blank" rel="noopener noreferrer">{social.label}</a>)}
      </div>
    </div><div className="footer-bottom">© {new Date().getFullYear()} {siteName}</div></footer>
  </>
}
