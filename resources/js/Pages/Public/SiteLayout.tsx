import { Menu, X } from 'lucide-react'
import { useEffect, useLayoutEffect, useRef, useState, type PropsWithChildren } from 'react'
import { Link, NavLink, useLocation } from 'react-router-dom'
import { safeExternalUrl, type NavItem, type Navigation } from '../../lib/content'

type SiteLayoutProps = PropsWithChildren<{
  siteName?: string
  description?: string | null
  email?: string | null
  whatsapp?: string | null
  socialLinks?: { label: string; url: string }[]
  navigation?: Navigation
}>

const navClass = ({ isActive }: { isActive: boolean }) => isActive ? 'active' : undefined

const fallbackHeader: NavItem[] = [
  { label: 'Beranda', url: '/' },
  { label: 'Tentang', url: '/profil', children: [
    { label: 'Profil', url: '/profil' },
    { label: 'Struktur Organisasi', url: '/struktur' },
    { label: 'Departemen', url: '/departemen' },
    { label: 'Badan Khusus', url: '/badan-khusus' },
    { label: 'Demisioner', url: '/demisioner' },
  ] },
  { label: 'Kegiatan', url: '/kegiatan', children: [
    { label: 'Agenda Kegiatan', url: '/kegiatan' },
    { label: 'Artikel', url: '/artikel' },
  ] },
  { label: 'Pengumuman', url: '/pengumuman' },
  { label: 'Galeri', url: '/galeri' },
  { label: 'Kontak', url: '/kontak' },
]

function HeaderNav({ items, closeMenu }: { items: NavItem[]; closeMenu: () => void }) {
  return <>{items.map((item) => item.children?.length
    ? <div className="nav-dropdown" key={item.label}>
        <NavLink to={item.url} end={item.url === '/'} className={navClass} onClick={closeMenu}>{item.label}</NavLink>
        <details className="desktop-about nav-caret">
          <summary aria-label={`Submenu ${item.label}`} />
          <div className="about-menu">
            {item.children.map((child) => <NavLink key={`${item.label}-${child.label}`} to={child.url} className={navClass} onClick={closeMenu}>{child.label}</NavLink>)}
          </div>
        </details>
      </div>
    : <NavLink key={item.label} to={item.url} end={item.url === '/'} className={navClass} onClick={closeMenu}>{item.label}</NavLink>)}</>
}

function FooterLink({ item }: { item: NavItem }) {
  const external = /^(https?:|mailto:|tel:)/i.test(item.url)
  if (external) return <a href={safeExternalUrl(item.url) ?? '#'} target={item.url.startsWith('http') ? '_blank' : undefined} rel={item.url.startsWith('http') ? 'noopener noreferrer' : undefined}>{item.label}</a>
  return <Link to={item.url}>{item.label}</Link>
}

export default function SiteLayout({ children, siteName = 'KMSGD Jabodetabek', description, email, whatsapp, socialLinks = [], navigation }: SiteLayoutProps) {
  const [menuOpen, setMenuOpen] = useState(false)
  const [scrolled, setScrolled] = useState(false)
  const progressRef = useRef<HTMLSpanElement>(null)
  const location = useLocation()
  const closeMenu = () => setMenuOpen(false)

  useEffect(() => {
    let frame = 0
    const update = () => {
      frame = 0
      const scrollTop = window.scrollY
      setScrolled(scrollTop > 24)
      const max = document.documentElement.scrollHeight - window.innerHeight
      const progress = max > 0 ? Math.min(1, scrollTop / max) : 0
      if (progressRef.current) {
        progressRef.current.style.transform = `scaleX(${progress})`
        progressRef.current.style.opacity = scrollTop > 4 ? '1' : '0'
      }
    }
    const onScroll = () => { if (!frame) frame = requestAnimationFrame(update) }
    update()
    window.addEventListener('scroll', onScroll, { passive: true })
    window.addEventListener('resize', onScroll)
    return () => {
      window.removeEventListener('scroll', onScroll)
      window.removeEventListener('resize', onScroll)
      if (frame) cancelAnimationFrame(frame)
    }
  }, [])

  useLayoutEffect(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    const selector = '.hero-copy, .hero-art, .metrics > div, .page-title, .section-head, .content-card, .profile-card, .founder-card, .gallery-album, .gallery-grid figure, .contact-grid > *, .empty-state, .cta, .prose > *, .split-section > *, .footer-grid > *'
    const roots = [document.querySelector('main'), document.querySelector('footer')].filter(Boolean) as HTMLElement[]
    if (!roots.length) return

    let order = 0
    const observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue
        entry.target.classList.add('in-view')
        observer.unobserve(entry.target)
      }
    }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' })

    const reveal = (element: HTMLElement) => {
      if (element.dataset.revealReady) return
      element.dataset.revealReady = 'true'
      element.classList.add('reveal')
      element.style.setProperty('--reveal-delay', `${Math.min(order++ % 6, 5) * 70}ms`)
      const rect = element.getBoundingClientRect()
      if (rect.bottom < 0 || (rect.top < window.innerHeight && rect.bottom > 0)) {
        element.classList.add('in-view')
      } else {
        observer.observe(element)
      }
    }

    const scan = (root: ParentNode) => {
      if (root instanceof HTMLElement && root.matches(selector)) reveal(root)
      root.querySelectorAll<HTMLElement>(selector).forEach(reveal)
    }

    roots.forEach(scan)
    const mutations = new MutationObserver((records) => {
      for (const record of records) {
        for (const node of record.addedNodes) {
          if (node instanceof HTMLElement) scan(node)
        }
      }
    })
    roots.forEach((root) => mutations.observe(root, { childList: true, subtree: true }))

    return () => { observer.disconnect(); mutations.disconnect() }
  }, [location.pathname])

  const digits = whatsapp?.replace(/\D/g, '') ?? ''
  const chatHref = digits ? `https://wa.me/${digits}` : '/kontak'
  const header = navigation?.header?.length ? navigation.header : fallbackHeader
  const footerOrganisasi = navigation?.['footer-organisasi'] ?? []

  const fallbackOrganisasi: NavItem[] = [
    { label: 'Sejarah', url: '/sejarah' },
    { label: 'Visi & Misi', url: '/visi-misi' },
    { label: 'Struktur Organisasi', url: '/struktur' },
    { label: 'Hymne & Mars', url: '/hymne' },
  ]
  const footerContact: NavItem[] = [
    ...(email ? [{ label: email, url: `mailto:${email}` }] : []),
    ...(digits ? [{ label: `+${digits.replace(/^62/, '62 ').replace(/(\d{3})(\d{4})(\d+)/, '$1-$2-$3')}`, url: `https://wa.me/${digits}` }] : []),
    ...socialLinks.map((social) => ({ label: social.label, url: social.url })),
  ]

  return <>
    <a className="skip" href="#content">Lewati ke konten</a>
    <header className={`site-header${scrolled ? ' scrolled' : ''}`}><div className="nav-wrap">
      <Link className="brand" to="/" aria-label={`${siteName}, beranda`} onClick={closeMenu}>
        <img src="/images/logo-kmsgd.webp" alt="" width={38} height={38} />
        <span>KMSGD <strong>JABODETABEK</strong></span>
      </Link>
      <nav className={`nav-links${menuOpen ? ' open' : ''}`} aria-label="Navigasi utama">
        <HeaderNav items={header} closeMenu={closeMenu} />
      </nav>
      <button className="nav-toggle" type="button" aria-label={menuOpen ? 'Tutup navigasi' : 'Buka navigasi'} aria-expanded={menuOpen} onClick={() => setMenuOpen((open) => !open)}>{menuOpen ? <X aria-hidden="true" /> : <Menu aria-hidden="true" />}</button>
      <span className="nav-progress" ref={progressRef} aria-hidden="true" />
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
        {(footerOrganisasi.length ? footerOrganisasi : fallbackOrganisasi).map((item) => <FooterLink key={item.label} item={item} />)}
      </div>
      <div>
        <h3>Terhubung</h3>
        {footerContact.map((item) => <FooterLink key={item.label} item={item} />)}
      </div>
    </div><div className="footer-bottom">© {new Date().getFullYear()} {siteName}</div></footer>
  </>
}
