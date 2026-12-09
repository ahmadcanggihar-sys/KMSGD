import Seo from './Seo'
import SiteLayout from './SiteLayout'
import type { GalleryAlbum } from '../../lib/content'
import { imageUrl } from '../../lib/content'

export default function Gallery({ albums, siteProps }: { albums: GalleryAlbum[]; siteProps: { siteName: string; description?: string | null } }) {
  return <SiteLayout {...siteProps}><Seo title="Galeri" description="Galeri KMSGD Jabodetabek yang diterbitkan melalui CMS." /><header className="page-title"><span className="eyebrow">DOKUMENTASI</span><h1>Galeri</h1><p>Dokumentasi kegiatan yang dikelola melalui CMS.</p></header><section className="section">{albums.length ? albums.map((album) => <section className="gallery-album" key={album.title}><h2>{album.title}</h2>{album.description && <p>{album.description}</p>}{album.images?.length ? <div className="gallery-grid">{album.images.map((media, index) => <figure key={`${album.title}-${media.asset?.url ?? index}`}>{imageUrl(media) ? <img src={imageUrl(media) ?? undefined} alt={media.alt ?? album.title} loading="lazy" /> : null}{media.caption && <figcaption>{media.caption}{media.photographer ? ` · ${media.photographer}` : ''}</figcaption>}</figure>)}</div> : <p>Album belum memiliki gambar.</p>}</section>) : <div className="empty-state"><span className="empty-mark" aria-hidden="true">—</span><h3>Belum ada galeri</h3><p>Album dan gambar akan tampil setelah dipublikasikan melalui CMS.</p></div>}</section></SiteLayout>
}
