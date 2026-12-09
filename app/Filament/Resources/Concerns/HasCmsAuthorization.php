<?php

namespace App\Filament\Resources\Concerns;

trait HasCmsAuthorization
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->can(static::cmsPermission()) ?? false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can(static::cmsPermission()) ?? false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can(static::cmsPermission()) ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return static::canViewAny();
    }

    public static function canForceDelete($record): bool
    {
        return auth()->user()?->can(static::cmsPermission()) ?? false;
    }

    public static function canRestore($record): bool
    {
        return auth()->user()?->can(static::cmsPermission()) ?? false;
    }

    public static function canForceDeleteAny(): bool
    {
        return static::canViewAny();
    }

    public static function canRestoreAny(): bool
    {
        return static::canViewAny();
    }

    protected static function cmsPermission(): string
    {
        return match (class_basename(static::getModel())) {
            'Article', 'Category', 'Tag' => 'manage articles',
            'Announcement', 'AnnouncementCategory' => 'manage announcements',
            'Activity', 'ActivityCategory' => 'manage activities',
            'Department', 'LeadershipMember', 'LeadershipPeriod', 'OrganizationalPosition', 'Founder', 'SpecialBody', 'FormerLeadership' => 'manage organization',
            'GalleryAlbum', 'Media' => 'manage gallery',
            'Setting', 'StaticPage', 'HomepageSection', 'NavigationItem' => 'manage settings',
            'ContactMessage' => 'manage contact messages',
            'AuditLog' => 'view audit logs',
            default => 'manage organization',
        };
    }
}
