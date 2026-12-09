<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Department;
use App\Models\FormerLeadership;
use App\Models\Founder;
use App\Models\GalleryAlbum;
use App\Models\LeadershipMember;
use App\Models\LeadershipPeriod;
use App\Models\Media;
use App\Models\NavigationItem;
use App\Models\Setting;
use App\Models\SpecialBody;
use App\Models\StaticPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class SiteController
{
    public function __invoke(): JsonResponse
    {
        $fallback = $this->fallback();
        $values = $this->settingValues();
        $email = $values['contact_email'] ?? data_get($fallback, 'settings.email');
        $whatsapp = $values['contact_whatsapp'] ?? data_get($fallback, 'settings.whatsapp');
        $address = $values['contact_address'] ?? data_get($fallback, 'settings.address');
        $socials = $values['social_links'] ?? data_get($fallback, 'settings.socialLinks', []);
        $registrationUrl = $values['registration_url'] ?? data_get($fallback, 'settings.registrationUrl');
        $siteName = $values['site_name'] ?? data_get($fallback, 'settings.siteName', 'KMSGD Jabodetabek');
        $description = $values['site_description'] ?? data_get($fallback, 'settings.description');

        $period = LeadershipPeriod::query()->where('is_current', true)->orderByDesc('starts_on')->first()
            ?? LeadershipPeriod::query()->orderByDesc('starts_on')->first();

        $members = LeadershipMember::query()
            ->with(['position', 'department', 'image'])
            ->where('is_active', true)
            ->when($period, fn ($query) => $query->where('period_id', $period->id))
            ->orderBy('sort_order')
            ->get();

        $formerLeadership = FormerLeadership::query()->with(['position', 'period', 'image'])->orderBy('sort_order')->get();
        $specialBodies = SpecialBody::query()->where('is_active', true)->orderBy('sort_order')->get();
        $departments = Department::query()->with(['leadershipMembers', 'image'])->where('is_active', true)->orderBy('sort_order')->get();

        $founders = Founder::query()->with('image')->orderBy('sort_order')->get();
        $fallbackFounders = collect($fallback['founders'] ?? []);

        $pages = StaticPage::query()->published()->orderBy('title')->get();
        $fallbackPages = collect($fallback['pages'] ?? []);

        $articles = Article::query()->published()->with('featuredMedia')->latest('published_at')->limit(24)->get();
        $announcements = Announcement::query()->published()->with('featuredMedia')->latest('published_at')->limit(24)->get();
        $activities = Activity::query()->published()->with('featuredMedia')->orderByDesc('starts_at')->limit(24)->get();

        $gallery = GalleryAlbum::query()->with(['media' => fn ($query) => $query->where('kind', 'image')->orderBy('id')])->orderBy('title')->get();

        return response()->json([
            'settings' => [
                'siteName' => $siteName,
                'description' => $description,
                'email' => $email,
                'whatsapp' => $whatsapp,
                'address' => $address,
                'registrationUrl' => $registrationUrl,
                'socialLinks' => $socials,
            ],
            'homepage' => [
                'heroTitle' => $values['hero_title'] ?? data_get($fallback, 'homepage.heroTitle'),
                'heroDescription' => $values['hero_description'] ?? data_get($fallback, 'homepage.heroDescription'),
                'metrics' => $values['homepage_metrics'] ?? data_get($fallback, 'homepage.metrics', []),
                'quote' => $values['homepage_quote'] ?? data_get($fallback, 'homepage.quote'),
            ],
            'pages' => $pages->isNotEmpty()
                ? $pages->map(fn (StaticPage $page): array => [
                    'title' => $page->title,
                    'slug' => $page->slug,
                    'eyebrow' => $page->eyebrow ?? 'KMSGD JABODETABEK',
                    'excerpt' => $this->text($page->excerpt),
                    'content' => $this->text($page->content),
                    'seoTitle' => $page->seo_title,
                    'metaDescription' => $page->meta_description,
                ])->values()->all()
                : $fallbackPages->all(),
            'articles' => $articles->map(fn (Article $article): array => [
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $this->text($article->excerpt),
                'content' => $this->text($article->content),
                'publishedAt' => $article->published_at?->toIso8601String(),
                'image' => $this->media($article->featuredMedia),
                'mediaKind' => $article->featuredMedia?->kind,
            ])->values()->all(),
            'announcements' => $announcements->map(fn (Announcement $announcement): array => [
                'title' => $announcement->title,
                'slug' => $announcement->slug,
                'excerpt' => $this->text($announcement->excerpt),
                'content' => $this->text($announcement->content),
                'publishedAt' => $announcement->published_at?->toIso8601String(),
                'image' => $this->media($announcement->featuredMedia),
                'mediaKind' => $announcement->featuredMedia?->kind,
            ])->values()->all(),
            'activities' => $activities->map(fn (Activity $activity): array => [
                'title' => $activity->title,
                'slug' => $activity->slug,
                'description' => $this->text($activity->excerpt ?? $activity->content),
                'content' => $this->text($activity->content),
                'publishedAt' => $activity->starts_at?->toIso8601String(),
                'image' => $this->media($activity->featuredMedia),
                'mediaKind' => $activity->featuredMedia?->kind,
            ])->values()->all(),
            'structure' => [
                'period' => $period?->name,
                'members' => $members->map(fn (LeadershipMember $member): array => [
                    'name' => $member->name,
                    'bio' => $this->text($member->bio),
                    'position' => $member->position?->title,
                    'department' => $member->department?->name,
                    'period' => $period?->name,
                    'image' => $this->media($member->image),
                ])->values()->all(),
                'formerLeadership' => $formerLeadership->map(fn (FormerLeadership $member): array => [
                    'name' => $member->name,
                    'bio' => $this->text($member->bio),
                    'position' => $member->position?->title,
                    'period' => $member->period?->name,
                    'image' => $this->media($member->image),
                ])->values()->all(),
                'specialBodies' => $specialBodies->map(fn (SpecialBody $body): array => [
                    'name' => $body->name,
                    'description' => $this->text($body->description),
                    'programs' => $this->text($body->programs),
                ])->values()->all(),
            ],
            'departments' => $departments->map(fn (Department $department): array => [
                'name' => $department->name,
                'description' => $this->text($department->description),
                'programs' => $this->text($department->programs),
                'members' => $department->leadershipMembers->pluck('name')->values()->all(),
            ])->values()->all(),
            'founders' => $founders->isNotEmpty()
                ? $founders->map(function (Founder $founder) use ($fallbackFounders): array {
                    $fallbackFounder = $fallbackFounders->firstWhere('name', $founder->name);

                    return [
                        'name' => $founder->name,
                        'bio' => $founder->title ?: $this->text($founder->bio),
                        'image' => $this->media($founder->image) ?? ($fallbackFounder['image'] ?? null),
                    ];
                })->values()->all()
                : $fallbackFounders->all(),
            'gallery' => $gallery->map(fn (GalleryAlbum $album): array => [
                'title' => $album->title,
                'description' => $this->text($album->description),
                'coverImage' => $this->media($album->media->first()),
                'images' => $album->media->map(fn (Media $media): ?array => $this->media($media))->filter()->values()->all(),
            ])->values()->all(),
            'registration' => [
                'title' => $values['registration_title'] ?? data_get($fallback, 'registration.title'),
                'description' => $values['registration_description'] ?? data_get($fallback, 'registration.description'),
                'url' => $registrationUrl,
            ],
            'contact' => [
                'email' => $email,
                'whatsapp' => $whatsapp,
                'address' => $address,
                'socialLinks' => $socials,
            ],
            'navigation' => $this->navigation($fallback),
        ])->header('Cache-Control', 'no-store, max-age=0');
    }

    private function fallback(): array
    {
        $path = resource_path('js/content-fallback.json');

        return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    }

    private function settingValues(): array
    {
        return Setting::query()
            ->where('is_public', true)
            ->get()
            ->mapWithKeys(function (Setting $setting): array {
                $value = match ($setting->type) {
                    'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                    'integer' => (int) $setting->value,
                    'json' => json_decode($setting->value ?? 'null', true),
                    default => $setting->value,
                };

                return [$setting->key => $value];
            })
            ->all();
    }

    private function navigation(array $fallback): array
    {
        $items = NavigationItem::query()->where('is_visible', true)->orderBy('sort_order')->get();

        if ($items->isEmpty()) {
            return $fallback['navigation'] ?? ['header' => [], 'footer-organisasi' => [], 'footer-terhubung' => []];
        }

        $tree = function (string $location) use ($items): array {
            return $items->where('location', $location)->whereNull('parent_id')->map(function (NavigationItem $item) use ($items): array {
                return [
                    'label' => $item->label,
                    'url' => $item->url,
                    'children' => $items->where('parent_id', $item->id)->map(fn (NavigationItem $child): array => [
                        'label' => $child->label,
                        'url' => $child->url,
                        'children' => [],
                    ])->values()->all(),
                ];
            })->values()->all();
        };

        return [
            'header' => $tree('header'),
            'footer-organisasi' => $tree('footer-organisasi'),
            'footer-terhubung' => $tree('footer-terhubung'),
        ];
    }

    private function media(?Media $media): ?array
    {
        if (! $media) {
            return null;
        }

        return [
            'asset' => ['url' => Storage::disk($media->disk)->url($media->path)],
            'alt' => $media->alt_text,
            'caption' => $media->caption,
            'photographer' => $media->credit,
        ];
    }

    private function text(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = preg_replace('/<h([1-6])[^>]*>/i', '## ', $value) ?? $value;
        $value = preg_replace('/<li[^>]*>/i', '- ', $value) ?? $value;
        $value = preg_replace('/<\/(p|h[1-6]|li|ul|ol|div)>/i', "\n", $value) ?? $value;
        $value = strip_tags($value);
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? $value;

        return trim($value) ?: null;
    }
}
