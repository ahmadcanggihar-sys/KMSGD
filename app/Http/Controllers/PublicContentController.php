<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\StaticPage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PublicContentController extends Controller
{
    public function page(string $slug): Response
    {
        $page = StaticPage::query()->published()->where('slug', $slug)->first();

        return Inertia::render('Public/ContentPage', [
            'title' => $page?->title ?? ucwords(str_replace('-', ' ', $slug)),
            'eyebrow' => 'KMSGD JABODETABEK',
            'description' => $page?->excerpt ?? 'Halaman ini dikelola melalui CMS KMSGD Jabodetabek.',
            'content' => $page?->content,
            'seoTitle' => $page?->seo_title,
            'metaDescription' => $page?->meta_description,
        ]);
    }

    public function show(StaticPage $staticPage): Response
    {
        abort_unless($staticPage->status === 'published' && $staticPage->published_at?->isPast(), 404);

        return $this->page($staticPage->slug);
    }

    public function registration(): Response|RedirectResponse
    {
        $url = Setting::query()->where('key', 'registration_url')->where('is_public', true)->value('value');
        if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
            return redirect()->away($url);
        }

        return $this->page('pendaftaran');
    }
}
