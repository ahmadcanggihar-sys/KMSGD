<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\FormerLeadership;
use App\Models\GalleryAlbum;
use App\Models\HomepageSection;
use App\Models\LeadershipMember;
use App\Models\LeadershipPeriod;
use App\Models\Media;
use App\Models\NavigationItem;
use App\Models\Setting;
use App\Models\SpecialBody;
use App\Models\StaticPage;
use App\Models\Tag;
use App\Observers\AuditableObserver;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        foreach ([
            Activity::class, Announcement::class, Article::class, Category::class, ContactMessage::class, Department::class,
            FormerLeadership::class, GalleryAlbum::class, HomepageSection::class, LeadershipMember::class, LeadershipPeriod::class,
            Media::class, NavigationItem::class, Setting::class, SpecialBody::class, StaticPage::class, Tag::class,
        ] as $model) {
            $model::observe(AuditableObserver::class);
        }

        Event::listen(Login::class, static function (Login $event): void {
            AuditLog::create([
                'user_id' => $event->user->getAuthIdentifier(),
                'action' => 'login',
                'metadata' => [],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });
    }
}
