<?php

namespace Tests\Feature;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Settings\SettingResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\SpecialBody;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class PublicPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_api_health_are_available(): void
    {
        $this->getJson('/api/v1/health')->assertOk()->assertJsonPath('data.status', 'ok');
        $this->getJson('/api/v1/organization')->assertOk();
        $this->get('/robots.txt')->assertOk()->assertSee('/sitemap.xml');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->assertSee('<urlset', false);
        $this->get('/')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        foreach (['/artikel', '/struktur', '/departemen', '/galeri', '/pendaftaran'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_contact_form_validates_and_stores_message(): void
    {
        $this->post('/kontak', [
            'name' => 'Pengunjung',
            'email' => 'visitor@example.test',
            'subject' => 'Pertanyaan',
            'message' => 'Mohon informasi kegiatan.',
            'website' => '',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'visitor@example.test', 'status' => 'unread']);
        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_unpublished_articles_are_not_public(): void
    {
        $article = Article::query()->create(['title' => 'Draft', 'slug' => 'draft', 'content' => 'Internal', 'status' => 'draft']);
        $this->getJson('/api/v1/articles/'.$article->slug)->assertNotFound();
    }

    public function test_filament_access_requires_an_allowed_role(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();
        $panel = Filament::getPanel('admin');

        $this->assertFalse($user->canAccessPanel($panel));
        $user->assignRole('department_admin');
        $this->assertTrue($user->canAccessPanel($panel));
    }

    public function test_department_admin_is_limited_to_assigned_resources(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('department_admin');
        $this->actingAs($user);

        $this->assertTrue(ActivityResource::canViewAny());
        $this->assertFalse(ArticleResource::canViewAny());
        $this->assertFalse(SettingResource::canViewAny());
    }

    public function test_cms_article_crud_and_admin_route_protection(): void
    {
        $category = Category::query()->create(['name' => 'Kegiatan', 'slug' => 'kegiatan']);
        $article = Article::query()->create(['category_id' => $category->id, 'title' => 'Artikel', 'slug' => 'artikel', 'content' => 'Konten', 'status' => 'draft']);
        $specialBody = SpecialBody::query()->create(['name' => 'Badan Khusus', 'slug' => 'badan-khusus']);
        $this->assertDatabaseHas('special_bodies', ['slug' => $specialBody->slug]);
        $article->update(['title' => 'Artikel diperbarui']);

        $this->assertDatabaseHas('articles', ['slug' => 'artikel', 'title' => 'Artikel diperbarui']);
        $article->delete();
        $this->assertSoftDeleted('articles', ['slug' => 'artikel']);
        $this->get('/admin/articles')->assertRedirect('/admin/login');
    }
}
