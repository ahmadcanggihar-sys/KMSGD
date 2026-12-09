import { Mail, MapPin, MessageCircle } from 'lucide-react'
import { useState, type FormEvent } from 'react'
import { safeExternalUrl } from '../../lib/content'
import Seo from './Seo'
import SiteLayout from './SiteLayout'

type ContactInfo = { email?: string | null; whatsapp?: string | null; address?: string | null; socialLinks?: { label: string; url: string }[] }
type Props = { contact: ContactInfo; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[] } }

export default function Contact({ contact, siteProps }: Props) {
  const [status, setStatus] = useState('')
  const digits = contact.whatsapp?.replace(/\D/g, '') ?? ''
  const whatsapp = digits ? `https://wa.me/${digits}` : safeExternalUrl(contact.whatsapp)
  const email = contact.email?.trim() || null

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = new FormData(event.currentTarget)
    const name = String(form.get('name') ?? '').trim()
    const sender = String(form.get('email') ?? '').trim()
    const subject = String(form.get('subject') ?? '').trim()
    const message = String(form.get('message') ?? '').trim()
    const body = `Nama: ${name}\nEmail: ${sender}\n\n${message}`
    if (email) {
      window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject || 'Pesan dari website KMSGD')}&body=${encodeURIComponent(body)}`
      setStatus('Aplikasi email Anda akan terbuka untuk mengirim pesan ini.')
      return
    }
    if (digits) {
      window.open(`https://wa.me/${digits}?text=${encodeURIComponent(`${subject}\n\n${body}`)}`, '_blank', 'noopener,noreferrer')
      setStatus('WhatsApp akan terbuka untuk mengirim pesan ini.')
      return
    }
    setStatus('Kanal kontak belum tersedia.')
  }

  return <SiteLayout {...siteProps}><Seo title="Hubungi Kami" description="Informasi kontak resmi KMSGD Jabodetabek." />
    <header className="page-title"><span className="eyebrow">TERHUBUNG</span><h1>Hubungi Kami</h1><p>Kami selalu terbuka untuk berdiskusi, berkolaborasi, dan menjawab pertanyaan Anda seputar Keluarga Mahasiswa Sunan Gunung Djati wilayah Jabodetabek.</p></header>
    <section className="contact-grid">
      <div className="contact-info">
        <h2>Mari Terhubung</h2>
        <div className="contact-list">
          <span><MapPin size={18} aria-hidden="true" /> {contact.address ?? 'Alamat belum dikonfigurasi'}</span>
          {email ? <a href={`mailto:${email}`}><Mail size={18} aria-hidden="true" /> {email}</a> : null}
          {whatsapp ? <a href={whatsapp} target="_blank" rel="noreferrer"><MessageCircle size={18} aria-hidden="true" /> +{digits.replace(/^62/, "62 ").replace(/(\d{3})(\d{4})(\d+)/, "$1-$2-$3")}</a> : null}
        </div>
        {contact.socialLinks?.length ? <div className="social-links">{contact.socialLinks.map((social) => <a key={social.label} href={safeExternalUrl(social.url) ?? '#'} target="_blank" rel="noreferrer">{social.label}</a>)}</div> : null}
        <div className="map-note">Informasi peta tidak tersedia pada sumber.</div>
      </div>
      <form className="contact-form" onSubmit={submit}>
        <label>Nama Lengkap<input name="name" placeholder="Masukkan nama Anda" autoComplete="name" required /></label>
        <label>Alamat Email<input name="email" type="email" placeholder="contoh@email.com" autoComplete="email" required /></label>
        <label>Subjek<input name="subject" placeholder="Tujuan pesan" required /></label>
        <label>Pesan<textarea name="message" placeholder="Tuliskan pesan Anda di sini..." rows={5} required /></label>
        <button className="button dark" type="submit">Kirim Pesan</button>
        <p className="form-status" aria-live="polite">{status}</p>
      </form>
    </section>
  </SiteLayout>
}
