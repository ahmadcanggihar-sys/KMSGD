<?php

namespace App\Console\Commands;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\StaticPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PublishScheduledContent extends Command
{
    protected $signature = 'content:publish-scheduled';
    protected $description = 'Publish content whose scheduled publication time has arrived.';

    public function handle(): int
    {
        $publishedAt = now();
        $counts = DB::transaction(fn (): array => [
            'articles' => Article::query()->where('status', 'scheduled')->whereNotNull('published_at')->where('published_at', '<=', $publishedAt)->update(['status' => 'published']),
            'announcements' => Announcement::query()->where('status', 'scheduled')->whereNotNull('published_at')->where('published_at', '<=', $publishedAt)->update(['status' => 'published']),
            'pages' => StaticPage::query()->where('status', 'scheduled')->whereNotNull('published_at')->where('published_at', '<=', $publishedAt)->update(['status' => 'published']),
        ]);

        $this->info(sprintf('Published %d articles, %d announcements, %d pages.', $counts['articles'], $counts['announcements'], $counts['pages']));
        return self::SUCCESS;
    }
}
