<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use Inertia\Inertia;
use Inertia\Response;

class PublicDetailController extends Controller
{
    public function article(Article $article): Response
    {
        abort_unless($article->status === 'published' && $article->published_at?->isPast(), 404);

        return $this->render($article->title, 'ARTIKEL', $article->excerpt, $article->content, $article->seo_title, $article->meta_description);
    }

    public function announcement(Announcement $announcement): Response
    {
        abort_unless($announcement->status === 'published' && $announcement->published_at?->isPast() && (!$announcement->expires_at || $announcement->expires_at->isFuture()), 404);

        return $this->render($announcement->title, 'PENGUMUMAN', $announcement->excerpt, $announcement->content);
    }

    public function activity(Activity $activity): Response
    {
        abort_unless($activity->status === 'published', 404);

        return $this->render($activity->title, 'KEGIATAN', $activity->excerpt, $activity->content);
    }

    private function render(string $title, string $eyebrow, ?string $description, ?string $content, ?string $seoTitle = null, ?string $metaDescription = null): Response
    {
        return Inertia::render('Public/ContentPage', compact('title', 'eyebrow', 'description', 'content', 'seoTitle', 'metaDescription'));
    }
}
