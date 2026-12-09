<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use Inertia\Inertia;
use Inertia\Response;

class PublicListingController extends Controller
{
    public function activities(): Response
    {
        return Inertia::render('Public/ListingPage', [
            'eyebrow' => 'AGENDA',
            'title' => 'Kegiatan Kami',
            'description' => 'Jelajahi agenda, seminar, kompetisi, dan kegiatan sosial KMSGD Jabodetabek.',
            'emptyTitle' => 'Belum ada kegiatan',
            'items' => Activity::query()->published()->orderByDesc('starts_at')->paginate(12)->through(fn (Activity $activity): array => ['title' => $activity->title, 'excerpt' => $activity->excerpt, 'href' => route('activities.show', $activity->slug), 'date' => $activity->starts_at?->toDateString()]),
        ]);
    }

    public function announcements(): Response
    {
        return Inertia::render('Public/ListingPage', [
            'eyebrow' => 'INFORMASI',
            'title' => 'Pengumuman',
            'description' => 'Informasi terbaru, edaran resmi, dan kabar penting seputar KMSGD Jabodetabek.',
            'emptyTitle' => 'Belum ada pengumuman',
            'items' => Announcement::query()->published()->latest('published_at')->paginate(12)->through(fn (Announcement $announcement): array => ['title' => $announcement->title, 'excerpt' => $announcement->excerpt, 'href' => route('announcements.show', $announcement->slug), 'date' => $announcement->published_at?->toDateString()]),
        ]);
    }

    public function articles(): Response
    {
        return Inertia::render('Public/ListingPage', [
            'eyebrow' => 'KABAR TERKINI',
            'title' => 'Berita dan Artikel',
            'description' => 'Gagasan, cerita, dan kabar terbaru KMSGD Jabodetabek.',
            'emptyTitle' => 'Belum ada artikel',
            'items' => Article::query()->published()->latest('published_at')->paginate(12)->through(fn (Article $article): array => ['title' => $article->title, 'excerpt' => $article->excerpt, 'href' => route('articles.show', $article->slug), 'date' => $article->published_at?->toDateString()]),
        ]);
    }
}
