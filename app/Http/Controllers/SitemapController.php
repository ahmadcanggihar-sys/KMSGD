<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\StaticPage;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect();

        foreach ([
            '/' => ['priority' => '1.0', 'changefreq' => 'weekly'],
            '/tentang' => ['priority' => '0.9', 'changefreq' => 'monthly'],
            '/profil' => ['priority' => '0.9', 'changefreq' => 'monthly'],
            '/sejarah' => ['priority' => '0.7', 'changefreq' => 'yearly'],
            '/visi-misi' => ['priority' => '0.7', 'changefreq' => 'yearly'],
            '/hymne' => ['priority' => '0.5', 'changefreq' => 'yearly'],
            '/mars' => ['priority' => '0.5', 'changefreq' => 'yearly'],
            '/struktur' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            '/pendiri' => ['priority' => '0.7', 'changefreq' => 'yearly'],
            '/departemen' => ['priority' => '0.7', 'changefreq' => 'monthly'],
            '/badan-khusus' => ['priority' => '0.6', 'changefreq' => 'monthly'],
            '/demisioner' => ['priority' => '0.6', 'changefreq' => 'yearly'],
            '/kegiatan' => ['priority' => '0.8', 'changefreq' => 'weekly'],
            '/pengumuman' => ['priority' => '0.8', 'changefreq' => 'weekly'],
            '/artikel' => ['priority' => '0.8', 'changefreq' => 'weekly'],
            '/galeri' => ['priority' => '0.7', 'changefreq' => 'weekly'],
            '/kontak' => ['priority' => '0.8', 'changefreq' => 'yearly'],
            '/pendaftaran' => ['priority' => '0.7', 'changefreq' => 'yearly'],
        ] as $path => $meta) {
            $urls->put(url($path), [
                'loc' => url($path),
                'lastmod' => null,
                'priority' => $meta['priority'],
                'changefreq' => $meta['changefreq'],
            ]);
        }

        $dedicatedPages = [
            'tentang-kmsgd' => '/tentang',
            'profil' => '/profil',
            'sejarah' => '/sejarah',
            'visi-misi' => '/visi-misi',
            'hymne' => '/hymne',
            'mars' => '/mars',
        ];

        StaticPage::query()->published()->get(['slug', 'updated_at'])->each(function (StaticPage $page) use ($urls, $dedicatedPages): void {
            $path = $dedicatedPages[$page->slug] ?? '/halaman/'.$page->slug;
            $loc = url($path);

            $urls->put($loc, [
                'loc' => $loc,
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ]);
        });

        Article::query()->published()->get(['slug', 'updated_at'])->each(function (Article $article) use ($urls): void {
            $loc = url('/artikel/'.$article->slug);

            $urls->put($loc, [
                'loc' => $loc,
                'lastmod' => $article->updated_at?->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ]);
        });

        Activity::query()->published()->get(['slug', 'updated_at'])->each(function (Activity $activity) use ($urls): void {
            $loc = url('/kegiatan/'.$activity->slug);

            $urls->put($loc, [
                'loc' => $loc,
                'lastmod' => $activity->updated_at?->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ]);
        });

        Announcement::query()->published()->get(['slug', 'updated_at'])->each(function (Announcement $announcement) use ($urls): void {
            $loc = url('/pengumuman/'.$announcement->slug);

            $urls->put($loc, [
                'loc' => $loc,
                'lastmod' => $announcement->updated_at?->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ]);
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls->sortKeys() as $item) {
            $xml .= '<url><loc>'.htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            if ($item['lastmod']) {
                $xml .= '<lastmod>'.$item['lastmod'].'</lastmod>';
            }
            $xml .= '<changefreq>'.$item['changefreq'].'</changefreq><priority>'.$item['priority'].'</priority></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
