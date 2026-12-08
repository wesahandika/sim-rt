<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

#[Fillable(['slug', 'label', 'access_level', 'is_system'])]
class Role extends Model
{
    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    /**
     * Daftar semua role non-super_admin yang bisa dipilih pada form Pengguna.
     *
     * @return array<string, string>
     */
    public static function selectableOptions(): array
    {
        if (! Schema::hasTable('roles')) {
            return [
                User::ROLE_ADMIN => User::ROLES[User::ROLE_ADMIN],
                User::ROLE_PETUGAS => User::ROLES[User::ROLE_PETUGAS],
            ];
        }

        $options = static::query()
            ->orderByDesc('is_system')
            ->orderBy('label')
            ->pluck('label', 'slug')
            ->all();

        return ! empty($options) ? $options : [
            User::ROLE_ADMIN => User::ROLES[User::ROLE_ADMIN],
            User::ROLE_PETUGAS => User::ROLES[User::ROLE_PETUGAS],
        ];
    }

    public static function resolveAccessLevel(string $roleSlug): string
    {
        if ($roleSlug === User::ROLE_SUPER_ADMIN) {
            return User::ROLE_SUPER_ADMIN;
        }

        if ($roleSlug === User::ROLE_ADMIN) {
            return User::ROLE_ADMIN;
        }

        if ($roleSlug === User::ROLE_PETUGAS) {
            return User::ROLE_PETUGAS;
        }

        if (Schema::hasTable('roles')) {
            $level = static::query()->where('slug', $roleSlug)->value('access_level');
            if (in_array($level, [User::ROLE_ADMIN, User::ROLE_PETUGAS], true)) {
                return $level;
            }
        }

        return User::ROLE_PETUGAS;
    }

    public static function resolveLabel(string $roleSlug): string
    {
        if (isset(User::ROLES[$roleSlug])) {
            return User::ROLES[$roleSlug];
        }

        if (Schema::hasTable('roles')) {
            $label = static::query()->where('slug', $roleSlug)->value('label');
            if (filled($label)) {
                return $label;
            }
        }

        return Str::headline($roleSlug);
    }
}
