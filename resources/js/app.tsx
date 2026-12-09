import { useEffect, useState } from 'react'
import { BrowserRouter, Route, Routes, useParams } from 'react-router-dom'
import { createRoot } from 'react-dom/client'
import generatedContent from './generated-content.json'
import type { SiteContent } from './lib/content'
import { pageFor } from './lib/content'
import ArticleDetail from './Pages/Public/ArticleDetail'
import Contact from './Pages/Public/Contact'
import ContentPage from './Pages/Public/ContentPage'
import Departments from './Pages/Public/Departments'
import Founders from './Pages/Public/Founders'
import Gallery from './Pages/Public/Gallery'
import Home from './Pages/Public/Home'
import ListingPage from './Pages/Public/ListingPage'
import NotFound from './Pages/Public/NotFound'
import Seo from './Pages/Public/Seo'
import SiteLayout from './Pages/Public/SiteLayout'
import PostDetail from './Pages/Public/PostDetail'
import Structure from './Pages/Public/Structure'
import '../css/app.css'

const initialContent = generatedContent as SiteContent

function CmsPage({ slug, content, siteProps, loading = false }: { slug: string; content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }; loading?: boolean }) {
  const page = pageFor(content, slug)
  if (!page && loading) return <SiteLayout {...siteProps}><Seo title="Memuat..." /><section className="section empty-state"><h3>Memuat konten...</h3></section></SiteLayout>
  return <ContentPage title={page?.title ?? slug.replaceAll('-', ' ')} eyebrow={page?.eyebrow ?? 'KMSGD JABODETABEK'} description={page?.excerpt ?? 'Konten ini dikelola melalui CMS.'} content={page?.content} seoTitle={page?.seoTitle} metaDescription={page?.metaDescription} siteProps={siteProps} />
}

function DynamicCmsPage({ content, siteProps, loading }: { content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }; loading: boolean }) {
  const { slug } = useParams()
  return <CmsPage slug={slug ?? ''} content={content} siteProps={siteProps} loading={loading} />
}

function ActivityRoute({ content, siteProps, loading }: { content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }; loading: boolean }) {
  const { slug } = useParams()
  return <PostDetail item={content.activities.find((item) => item.slug === slug)} kind="kegiatan" siteProps={siteProps} loading={loading} />
}

function AnnouncementRoute({ content, siteProps, loading }: { content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }; loading: boolean }) {
  const { slug } = useParams()
  return <PostDetail item={content.announcements.find((item) => item.slug === slug)} kind="pengumuman" siteProps={siteProps} loading={loading} />
}

function TentangPage({ content, siteProps }: { content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] } }) {
  return <CmsPage slug="tentang-kmsgd" content={content} siteProps={siteProps} />
}

function ArticleRoute({ content, siteProps, loading }: { content: SiteContent; siteProps: { siteName: string; description?: string | null; email?: string | null; whatsapp?: string | null; socialLinks?: { label: string; url: string }[]; navigation?: SiteContent['navigation'] }; loading: boolean }) {
  const { slug } = useParams()
  const article = content.articles.find((item) => item.slug === slug)
  return <ArticleDetail article={article} siteProps={siteProps} loading={loading} />
}

function App() {
  const [content, setContent] = useState<SiteContent>(initialContent)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    fetch('/api/v1/site', { signal: controller.signal, headers: { Accept: 'application/json' }, cache: 'no-store' })
      .then((response) => response.ok ? response.json() : Promise.reject(new Error(`HTTP ${response.status}`)))
      .then((data: SiteContent) => { if (data?.settings) setContent(data) })
      .catch(() => undefined)
      .finally(() => { if (!controller.signal.aborted) setLoading(false) })

    return () => controller.abort()
  }, [])

  const settings = content.settings
  const siteProps = {
    siteName: settings.siteName,
    description: settings.description,
    email: settings.email,
    whatsapp: settings.whatsapp,
    socialLinks: settings.socialLinks,
    navigation: content.navigation,
  }

  return <BrowserRouter><Routes>
    <Route path="/" element={<Home content={content} />} />
    <Route path="/artikel" element={<ListingPage title="Berita dan Artikel" eyebrow="WAWASAN" description="Tulisan dan kabar yang diterbitkan melalui CMS." items={content.articles} emptyTitle="Belum ada artikel" kind="artikel" siteProps={siteProps} />} />
    <Route path="/artikel/:slug" element={<ArticleRoute content={content} siteProps={siteProps} loading={loading} />} />
    <Route path="/kegiatan" element={<ListingPage title="Kegiatan Kami" eyebrow="AGENDA" description="Agenda kegiatan yang diterbitkan melalui CMS." items={content.activities} emptyTitle="Belum ada kegiatan" kind="kegiatan" siteProps={siteProps} />} />
    <Route path="/kegiatan/:slug" element={<ActivityRoute content={content} siteProps={siteProps} loading={loading} />} />
    <Route path="/pengumuman/:slug" element={<AnnouncementRoute content={content} siteProps={siteProps} loading={loading} />} />
    <Route path="/pengumuman" element={<ListingPage title="Pengumuman" eyebrow="INFORMASI RESMI" description="Informasi resmi yang diterbitkan melalui CMS." items={content.announcements} emptyTitle="Belum ada pengumuman" kind="pengumuman" siteProps={siteProps} />} />
    <Route path="/profil" element={<CmsPage slug="profil" content={content} siteProps={siteProps} />} />
    <Route path="/sejarah" element={<CmsPage slug="sejarah" content={content} siteProps={siteProps} />} />
    <Route path="/visi-misi" element={<CmsPage slug="visi-misi" content={content} siteProps={siteProps} />} />
    <Route path="/hymne" element={<CmsPage slug="hymne" content={content} siteProps={siteProps} />} />
    <Route path="/mars" element={<CmsPage slug="mars" content={content} siteProps={siteProps} />} />
    <Route path="/pendaftaran" element={<ContentPage title={content.registration.title ?? 'Pendaftaran'} eyebrow="BERGABUNG" description={content.registration.description ?? 'Tautan pendaftaran dikelola melalui CMS.'} content={content.registration.url ? 'Tautan pendaftaran tersedia melalui tombol di bawah.' : undefined} externalUrl={content.registration.url} siteProps={siteProps} />} />
    <Route path="/struktur" element={<Structure data={content.structure} siteProps={siteProps} />} />
    <Route path="/departemen" element={<Departments items={content.departments} siteProps={siteProps} />} />
    <Route path="/pendiri" element={<Founders items={content.founders} siteProps={siteProps} />} />
    <Route path="/galeri" element={<Gallery albums={content.gallery} siteProps={siteProps} />} />
    <Route path="/badan-khusus" element={<Structure data={{ period: null, members: [], formerLeadership: [], specialBodies: content.structure.specialBodies }} siteProps={siteProps} onlySpecialBodies />} />
    <Route path="/demisioner" element={<Structure data={{ period: null, members: [], formerLeadership: content.structure.formerLeadership, specialBodies: [] }} siteProps={siteProps} onlyFormerLeadership />} />
    <Route path="/halaman/:slug" element={<DynamicCmsPage content={content} siteProps={siteProps} loading={loading} />} />
    <Route path="/kontak" element={<Contact contact={content.contact} siteProps={siteProps} />} />
    <Route path="/tentang" element={<TentangPage content={content} siteProps={siteProps} />} />
    <Route path="*" element={<NotFound siteProps={siteProps} />} />
  </Routes></BrowserRouter>
}

createRoot(document.getElementById('root')!).render(<App />)
