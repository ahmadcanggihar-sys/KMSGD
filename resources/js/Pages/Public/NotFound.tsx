import { Link } from 'react-router-dom'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

export default function NotFound({ siteProps }: { siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[] } }) {
  return <SiteLayout {...siteProps}><Seo title="Halaman tidak ditemukan" />
    <section className="section source-404">
      <h1>404</h1>
      <span className="rule" aria-hidden="true" />
      <h2>Halaman Tidak Ditemukan</h2>
      <p>Halaman yang Anda cari tidak tersedia atau telah dipindahkan. Silakan kembali ke beranda.</p>
      <Link className="button gold" to="/">Kembali ke Beranda</Link>
    </section>
  </SiteLayout>
}
