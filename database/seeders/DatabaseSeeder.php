<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PreviewContentSeeder::class);
        $this->call(CmsSiteSeeder::class);
        $permissions = [
            'manage users',
            'manage articles',
            'publish articles',
            'manage announcements',
            'manage activities',
            'manage gallery',
            'manage organization',
            'manage settings',
            'manage API credentials',
            'view audit logs',
            'manage contact messages',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $all = Role::findOrCreate('super_admin', 'web');
        $all->syncPermissions($permissions);

        $administrator = Role::findOrCreate('administrator', 'web');
        $administrator->syncPermissions(array_diff($permissions, ['manage API credentials']));

        $editor = Role::findOrCreate('editor', 'web');
        $editor->syncPermissions(['manage articles', 'publish articles', 'manage announcements', 'manage activities', 'manage gallery']);

        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions(['manage articles']);

        $departmentAdmin = Role::findOrCreate('department_admin', 'web');
        $departmentAdmin->syncPermissions(['manage organization', 'manage activities', 'manage gallery']);
    }
}
