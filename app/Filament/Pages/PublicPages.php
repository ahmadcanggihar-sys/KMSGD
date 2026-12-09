<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\FooterLinks\FooterLinkResource;
use App\Filament\Resources\FormerLeaderships\FormerLeadershipResource;
use App\Filament\Resources\Founders\FounderResource;
use App\Filament\Resources\LeadershipMembers\LeadershipMemberResource;
use App\Filament\Resources\LeadershipPeriods\LeadershipPeriodResource;
use App\Filament\Resources\NavigationItems\NavigationItemResource;
use App\Filament\Resources\Settings\SettingResource;
use App\Filament\Resources\SpecialBodies\SpecialBodyResource;
use App\Filament\Resources\StaticPages\StaticPageResource;
use App\Models\StaticPage;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class PublicPages extends Page
{
    protected static ?string $navigationLabel = 'Semua Halaman';

    protected static string|\UnitEnum|null $navigationGroup = 'Halaman Publik';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected string $view = 'filament.pages.public-pages';

    public function getTitle(): string
    {
        return 'Kelola Halaman Publik';
    }

    protected function getViewData(): array
    {
        $pages = StaticPage::query()
            ->whereIn('slug', ['tentang-kmsgd', 'profil', 'sejarah', 'visi-misi', 'hymne', 'mars'])
            ->get()
            ->keyBy('slug');

        $pageLink = function (string $slug, string $label) use ($pages): array {
            $page = $pages->get($slug);

            return [
                'label' => $label,
                'url' => $page
                    ? StaticPageResource::getUrl('edit', ['record' => $page])
                    : StaticPageResource::getUrl('index'),
                'description' => $page ? 'Edit isi halaman' : 'Halaman belum ada',
            ];
        };

        return [
            'sections' => [
                [
                    'title' => 'Menu Dropdown Tentang',
                    'links' => [
                        $pageLink('tentang-kmsgd', 'Tentang KMSGD'),
                        $pageLink('profil', 'Profil'),
                        [
                            'label' => 'Struktur Organisasi',
                            'url' => LeadershipMemberResource::getUrl('index'),
                            'description' => 'Edit anggota, posisi, dan periode kepengurusan',
                        ],
                        [
                            'label' => 'Dewan Pembina',
                            'url' => SpecialBodyResource::getUrl('index'),
                            'description' => 'Mengisi halaman /badan-khusus yang tampil sebagai Dewan Pembina',
                        ],
                        [
                            'label' => 'Dewan Pendiri',
                            'url' => FounderResource::getUrl('index'),
                            'description' => 'Edit nama, jabatan, dan foto pendiri',
                        ],
                        [
                            'label' => 'Demisioner',
                            'url' => FormerLeadershipResource::getUrl('index'),
                            'description' => 'Edit data pengurus demisioner',
                        ],
                        [
                            'label' => 'Departemen',
                            'url' => DepartmentResource::getUrl('index'),
                            'description' => 'Edit departemen dan program kerja',
                        ],
                        [
                            'label' => 'Badan Khusus',
                            'url' => SpecialBodyResource::getUrl('index'),
                            'description' => 'Edit badan khusus organisasi',
                        ],
                    ],
                ],
                [
                    'title' => 'Halaman Lain',
                    'links' => [
                        $pageLink('sejarah', 'Sejarah'),
                        $pageLink('visi-misi', 'Visi & Misi'),
                        $pageLink('hymne', 'Hymne & Mars'),
                        [
                            'label' => 'Periode Kepengurusan',
                            'url' => LeadershipPeriodResource::getUrl('index'),
                            'description' => 'Atur periode aktif dan riwayat kepengurusan',
                        ],
                    ],
                ],
                [
                    'title' => 'Navigasi & Pengaturan',
                    'links' => [
                        [
                            'label' => 'Navigasi Header',
                            'url' => NavigationItemResource::getUrl('index'),
                            'description' => 'Ubah label dan urutan menu Beranda, Tentang, Kegiatan, dll.',
                        ],
                        [
                            'label' => 'Link Footer',
                            'url' => FooterLinkResource::getUrl('index'),
                            'description' => 'Edit kolom Organisasi di footer',
                        ],
                        [
                            'label' => 'Pengaturan Website',
                            'url' => SettingResource::getUrl('index'),
                            'description' => 'Email, WhatsApp, alamat, sosial media, hero beranda',
                        ],
                    ],
                ],
            ],
        ];
    }
}
