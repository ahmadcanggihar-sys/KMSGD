<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Setting;
use Inertia\Inertia;
use Inertia\Response;

class PublicHomeController extends Controller
{
    public function __invoke(): Response
    {
        $settings = Setting::query()
            ->where('is_public', true)
            ->whereIn('key', ['site_name', 'hero_title', 'hero_description', 'registration_url', 'stat_members', 'stat_years', 'stat_regions'])
            ->get()
            ->mapWithKeys(fn (Setting $setting): array => [$setting->key => $this->value($setting)])
            ->all();

        return Inertia::render('Public/Home', [
            'siteName' => $settings['site_name'] ?? 'KMSGD Jabodetabek',
            'heroTitle' => $settings['hero_title'] ?? 'Bersama Bertumbuh, Bersama Berdampak.',
            'heroDescription' => $settings['hero_description'] ?? 'Wadah kekeluargaan, kolaborasi, dan pengabdian mahasiswa Sunan Gunung Djati di wilayah Jabodetabek.',
            'registrationUrl' => $settings['registration_url'] ?? null,
            'metrics' => $this->metrics($settings),
            'articles' => Article::query()->published()->latest('published_at')->limit(3)->get()->map(fn (Article $article): array => [
                'title' => $article->title,
                'excerpt' => $article->excerpt ?? '',
                'href' => route('articles.show', $article->slug),
            ])->values(),
            'announcements' => Announcement::query()->published()->latest('published_at')->limit(3)->get()->map(fn (Announcement $announcement): array => [
                'title' => $announcement->title,
                'excerpt' => $announcement->excerpt ?? '',
                'href' => route('announcements.show', $announcement->slug),
            ])->values(),
            'activities' => Activity::query()->published()->where('starts_at', '>=', now())->orderBy('starts_at')->limit(3)->get()->map(fn (Activity $activity): array => [
                'title' => $activity->title,
                'excerpt' => $activity->excerpt ?? '',
                'href' => route('activities.show', $activity->slug),
            ])->values(),
        ]);
    }

    private function value(Setting $setting): mixed
    {
        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'json' => json_decode($setting->value ?? 'null', true),
            default => $setting->value,
        };
    }

    private function metrics(array $settings): array
    {
        $metrics = [];

        foreach (['stat_members' => 'Anggota', 'stat_years' => 'Tahun Berdiri', 'stat_regions' => 'Wilayah Jabodetabek'] as $key => $label) {
            if (isset($settings[$key])) {
                $metrics[] = ['label' => $label, 'value' => (string) $settings[$key]];
            }
        }

        return $metrics;
    }
}
