<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicContentController;
use App\Http\Controllers\PublicDetailController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicListingController;
use App\Http\Controllers\PublicOrganizationController;
use App\Models\Article;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('home');

Route::get('/kegiatan', [PublicListingController::class, 'activities'])->name('activities.index');
Route::get('/kegiatan/{activity:slug}', [PublicDetailController::class, 'activity'])->name('activities.show');
Route::get('/pengumuman', [PublicListingController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [PublicDetailController::class, 'announcement'])->name('announcements.show');
Route::get('/artikel', [PublicListingController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{article:slug}', [PublicDetailController::class, 'article'])->name('articles.show');

Route::get('/kontak', [ContactMessageController::class, 'create'])->name('contact');
Route::post('/kontak', [ContactMessageController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

Route::get('/profil', fn () => app(PublicContentController::class)->page('profil'))->name('profile');
Route::get('/tentang', fn () => app(PublicContentController::class)->page('tentang'))->name('about');
Route::get('/sejarah', fn () => app(PublicContentController::class)->page('sejarah'))->name('history');
Route::get('/visi-misi', fn () => app(PublicContentController::class)->page('visi-misi'))->name('vision');
Route::get('/pendiri', [PublicOrganizationController::class, 'founders'])->name('founders');
Route::get('/hymne', fn () => app(PublicContentController::class)->page('hymne'))->name('hymn');
Route::get('/mars', fn () => app(PublicContentController::class)->page('mars'))->name('march');
Route::get('/pendaftaran', [PublicContentController::class, 'registration'])->name('registration');
Route::get('/struktur', [PublicOrganizationController::class, 'structure'])->name('structure');
Route::get('/departemen', [PublicOrganizationController::class, 'departments'])->name('departments');
Route::get('/badan-khusus', fn () => app(PublicContentController::class)->page('badan-khusus'))->name('special-bodies');
Route::get('/demisioner', fn () => app(PublicContentController::class)->page('demisioner'))->name('former-leadership');
Route::get('/galeri', PublicGalleryController::class)->name('gallery');
Route::get('/halaman/{staticPage:slug}', [PublicContentController::class, 'show'])->name('pages.show');

Route::get('/robots.txt', fn () => response("User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /api/\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']));

Route::get('/sitemap.xml', function () {
    $urls = collect([['loc' => url('/'), 'lastmod' => now()]])
        ->merge(Article::query()->published()->get(['slug', 'updated_at'])->map(fn (Article $article): array => ['loc' => route('articles.show', $article), 'lastmod' => $article->updated_at]))
        ->merge(StaticPage::query()->published()->get(['slug', 'updated_at'])->map(fn (StaticPage $page): array => ['loc' => route('pages.show', $page), 'lastmod' => $page->updated_at]));

    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $item) {
        $xml .= '<url><loc>'.e($item['loc']).'</loc><lastmod>'.$item['lastmod']->toAtomString().'</lastmod></url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});
