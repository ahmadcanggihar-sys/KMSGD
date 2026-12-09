<?php

namespace Database\Seeders;

use App\Models\Founder;
use App\Models\HomepageSection;
use App\Models\Setting;
use App\Models\StaticPage;
use DOMDocument;
use DOMXPath;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PreviewContentSeeder extends Seeder
{
    public function run(): void
    {
        $fixturePath = database_path('seeders/data/preview-content.json');

        if (! is_file($fixturePath)) {
            throw new RuntimeException('Preview content fixture not found: '.$fixturePath);
        }

        $fixture = json_decode(
            file_get_contents($fixturePath),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $now = now();
        $home = $this->document($fixture['home']['html'] ?? '');
        $contact = $this->document($fixture['kontak']['html'] ?? '');
        $homeTitle = $this->text($home, '(//section[contains(@class, "hero")]//h1)[1]') ?? 'KMSGD Jabodetabek';
        $homeDescription = $this->text($home, '(//section[contains(@class, "hero")]//p)[1]') ?? '';
        $registrationUrl = $this->attribute($home, '(//section[contains(@class, "hero")]//a[contains(@class, "button")])[1]', 'href');
        $email = $this->attribute($contact, '(//a[starts-with(@href, "mailto:")])[1]', 'href');
        $phone = $this->attribute($contact, '(//a[starts-with(@href, "tel:")])[1]', 'href');
        $address = $this->text($contact, '(//*[contains(concat(" ", normalize-space(@class), " "), " contact-info ")]//p)[1]');

        DB::transaction(function () use ($fixture, $home, $homeTitle, $homeDescription, $registrationUrl, $email, $phone, $address, $now): void {
            $settings = [
                'site_name' => [$homeTitle, 'string'],
                'site_description' => [$homeDescription, 'string'],
                'hero_title' => [$homeTitle, 'string'],
                'hero_description' => [$homeDescription, 'string'],
                'registration_url' => [$registrationUrl, 'string'],
                'contact_email' => [$email ? preg_replace('/^mailto:/', '', $email) : null, 'string'],
                'contact_whatsapp' => [$phone ? preg_replace('/^tel:/', '', $phone) : null, 'string'],
                'contact_address' => [$address, 'string'],
            ];

            foreach ($settings as $key => [$value, $type]) {
                Setting::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $value, 'type' => $type, 'is_public' => true],
                );
            }

            HomepageSection::query()->updateOrCreate(
                ['key' => 'preview-home'],
                [
                    'type' => 'html',
                    'payload' => [
                        'heroTitle' => $homeTitle,
                        'heroDescription' => $homeDescription,
                        'registrationUrl' => $registrationUrl,
                        'html' => $fixture['home']['html'] ?? '',
                    ],
                    'sort_order' => 0,
                    'is_enabled' => true,
                ],
            );

            foreach (['profil', 'kegiatan', 'pengumuman', 'galeri', 'kontak', 'struktur', 'departemen', 'badan-khusus', 'demisioner'] as $slug) {
                $html = $fixture[$slug]['html'] ?? '';
                $document = $this->document($html);
                $title = $this->text($document, '(//*[contains(concat(" ", normalize-space(@class), " "), " page-title ")]//h1)[1]') ?? ucwords(str_replace('-', ' ', $slug));
                $excerpt = $this->text($document, '(//*[contains(concat(" ", normalize-space(@class), " "), " page-title ")]//p)[1]');

                StaticPage::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'title' => $title,
                        'excerpt' => $excerpt,
                        'content' => $html,
                        'status' => 'published',
                        'published_at' => $now,
                        'seo_title' => $title,
                        'meta_description' => $excerpt,
                    ],
                );
            }

            $founders = $this->founders($home);
            foreach ($founders as $sortOrder => $founder) {
                Founder::query()->updateOrCreate(
                    ['name' => $founder['name']],
                    [
                        'title' => $founder['title'],
                        'bio' => $founder['bio'],
                        'sort_order' => $sortOrder,
                    ],
                );
            }
        });

        $this->command?->info('Imported preview content into settings, homepage, static pages and founders.');
    }

    private function document(string $html): DOMXPath
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOWARNING | LIBXML_NOERROR);

        return new DOMXPath($document);
    }

    private function text(DOMXPath $document, string $query): ?string
    {
        $value = trim(preg_replace('/\s+/u', ' ', $document->evaluate('string('.$query.')')));

        return $value !== '' ? $value : null;
    }

    private function attribute(DOMXPath $document, string $query, string $attribute): ?string
    {
        $node = $document->query($query)?->item(0);
        $value = $node?->attributes?->getNamedItem($attribute)?->nodeValue;

        return is_string($value) && $value !== '' ? $value : null;
    }

    /** @return array<int, array{name: string, title: ?string, bio: ?string}> */
    private function founders(DOMXPath $document): array
    {
        $founders = [];

        foreach ($document->query('//article[contains(concat(" ", normalize-space(@class), " "), " founder ")]') as $article) {
            $name = trim(preg_replace('/\s+/u', ' ', $document->evaluate('string(.//h3)', $article)));
            $title = trim(preg_replace('/\s+/u', ' ', $document->evaluate('string(.//p)', $article)));

            if ($name !== '') {
                $founders[] = ['name' => $name, 'title' => $title !== '' ? $title : null, 'bio' => null];
            }
        }

        return $founders;
    }
}
