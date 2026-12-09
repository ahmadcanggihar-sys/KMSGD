import { BrowserRouter, Navigate, Route, Routes, useParams } from 'react-router-dom'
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
import Structure from './Pages/Public/Structure'
import { createRoot } from 'react-dom/client'
import '../css/app.css'

const content = generatedContent as SiteContent
const settings = content.settings
const siteProps = { siteName: settings.siteName, description: settings.description, email: settings.email, whatsapp: settings.whatsapp, socialLinks: settings.socialLinks }

function CmsPage({ slug }: { slug: string }) {
  const page = pageFor(content, slug)
  return <ContentPage title={page?.title ?? slug.replaceAll('-', ' ')} eyebrow={page?.eyebrow ?? 'KMSGD JABODETABEK'} description={page?.excerpt ?? 'Konten ini dikelola melalui Sanity Studio.'} content={page?.content} seoTitle={page?.seoTitle} metaDescription={page?.metaDescription} siteProps={siteProps} />
}

function ArticleRoute() {
  const { slug } = useParams()
  const article = content.articles.find((item) => item.slug === slug)
  return <ArticleDetail article={article} siteProps={siteProps} />
}

function App() {
  return <BrowserRouter><Routes>
    <Route path="/" element={<Home content={content} />} />
    <Route path="/artikel" element={<ListingPage title="Berita dan Artikel" eyebrow="WAWASAN" description="Tulisan dan kabar yang diterbitkan melalui CMS." items={content.articles} emptyTitle="Belum ada artikel" siteProps={siteProps} />} />
    <Route path="/artikel/:slug" element={<ArticleRoute />} />
    <Route path="/kegiatan" element={<ListingPage title="Kegiatan Kami" eyebrow="AGENDA" description="Agenda kegiatan yang diterbitkan melalui CMS." items={content.activities} emptyTitle="Belum ada kegiatan" siteProps={siteProps} />} />
    <Route path="/pengumuman" element={<ListingPage title="Pengumuman" eyebrow="INFORMASI RESMI" description="Informasi resmi yang diterbitkan melalui CMS." items={content.announcements} emptyTitle="Belum ada pengumuman" siteProps={siteProps} />} />
    <Route path="/profil" element={<CmsPage slug="profil" />} />
    <Route path="/sejarah" element={<CmsPage slug="sejarah" />} />
    <Route path="/visi-misi" element={<CmsPage slug="visi-misi" />} />
    <Route path="/hymne" element={<CmsPage slug="hymne" />} />
    <Route path="/mars" element={<CmsPage slug="mars" />} />
    <Route path="/pendaftaran" element={<ContentPage title={content.registration.title ?? 'Pendaftaran'} eyebrow="BERGABUNG" description={content.registration.description ?? 'Tautan pendaftaran dikelola melalui CMS.'} content={content.registration.url ? `Tautan pendaftaran tersedia melalui tombol di bawah.` : undefined} externalUrl={content.registration.url} siteProps={siteProps} />} />
    <Route path="/struktur" element={<Structure data={content.structure} siteProps={siteProps} />} />
    <Route path="/departemen" element={<Departments items={content.departments} siteProps={siteProps} />} />
    <Route path="/pendiri" element={<Founders items={content.founders} siteProps={siteProps} />} />
    <Route path="/galeri" element={<Gallery albums={content.gallery} siteProps={siteProps} />} />
    <Route path="/badan-khusus" element={<Structure data={{ period: null, members: [], formerLeadership: [], specialBodies: content.structure.specialBodies }} siteProps={siteProps} onlySpecialBodies />} />
    <Route path="/demisioner" element={<Structure data={{ period: null, members: [], formerLeadership: content.structure.formerLeadership, specialBodies: [] }} siteProps={siteProps} onlyFormerLeadership />} />
    <Route path="/kontak" element={<Contact contact={content.contact} siteProps={siteProps} />} />
    <Route path="/tentang" element={<Navigate to="/profil" replace />} />
    <Route path="*" element={<NotFound siteProps={siteProps} />} />
  </Routes></BrowserRouter>
}

createRoot(document.getElementById('root')!).render(<App />)
