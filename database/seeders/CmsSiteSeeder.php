<?php

namespace Database\Seeders;

use App\Models\Founder;
use App\Models\NavigationItem;
use App\Models\Setting;
use App\Models\StaticPage;
use Illuminate\Database\Seeder;

class CmsSiteSeeder extends Seeder
{
    public function run(): void
    {
        $path = resource_path('js/content-fallback.json');
        if (! is_file($path)) {
            return;
        }

        $data = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $settings = $data['settings'] ?? [];
        $homepage = $data['homepage'] ?? [];
        $registration = $data['registration'] ?? [];
        $contact = $data['contact'] ?? [];

        $this->setting('site_name', $settings['siteName'] ?? null);
        $this->setting('site_description', $settings['description'] ?? null);
        $this->setting('contact_email', $contact['email'] ?? $settings['email'] ?? null);
        $this->setting('contact_whatsapp', $contact['whatsapp'] ?? $settings['whatsapp'] ?? null);
        $this->setting('contact_address', $contact['address'] ?? $settings['address'] ?? null);
        $this->setting('social_links', $contact['socialLinks'] ?? $settings['socialLinks'] ?? [], 'json');
        $this->setting('registration_url', $registration['url'] ?? $settings['registrationUrl'] ?? null);
        $this->setting('registration_title', $registration['title'] ?? 'Pendaftaran');
        $this->setting('registration_description', $registration['description'] ?? null);
        $this->setting('hero_title', $homepage['heroTitle'] ?? $settings['siteName'] ?? null);
        $this->setting('hero_description', $homepage['heroDescription'] ?? $settings['description'] ?? null);
        $this->setting('homepage_metrics', $homepage['metrics'] ?? [], 'json');
        $this->setting('homepage_quote', $homepage['quote'] ?? null);

        $now = now();
        foreach ($data['pages'] ?? [] as $page) {
            StaticPage::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'excerpt' => $page['excerpt'] ?? null,
                    'content' => $page['content'] ?? '',
                    'status' => 'published',
                    'published_at' => $now,
                    'seo_title' => $page['seoTitle'] ?? $page['title'],
                    'meta_description' => $page['metaDescription'] ?? ($page['excerpt'] ?? null),
                ],
            );
        }

        foreach (array_values($data['founders'] ?? []) as $index => $founder) {
            Founder::query()->updateOrCreate(
                ['name' => $founder['name']],
                [
                    'title' => $founder['bio'] ?? null,
                    'bio' => null,
                    'sort_order' => $index,
                ],
            );
        }

        if (! NavigationItem::query()->exists()) {
            $this->navigation($data['navigation'] ?? []);
        }
    }

    private function setting(string $key, mixed $value, string $type = 'string'): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value,
                'type' => $type,
                'is_public' => true,
            ],
        );
    }

    private function navigation(array $navigation): void
    {
        foreach ($navigation as $location => $items) {
            foreach (array_values($items) as $index => $item) {
                $parent = NavigationItem::query()->create([
                    'parent_id' => null,
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'location' => $location,
                    'sort_order' => $index,
                    'is_visible' => true,
                ]);

                foreach (array_values($item['children'] ?? []) as $childIndex => $child) {
                    NavigationItem::query()->create([
                        'parent_id' => $parent->id,
                        'label' => $child['label'],
                        'url' => $child['url'],
                        'location' => $location,
                        'sort_order' => $childIndex,
                        'is_visible' => true,
                    ]);
                }
            }
        }
    }
}
