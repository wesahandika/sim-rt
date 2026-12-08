<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

#[Fillable(['key', 'value'])]
class AppSetting extends Model
{
    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('app_settings')) {
            return $default;
        }

        $value = static::query()->where('key', $key)->value('value');

        return $value !== null && $value !== '' ? $value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public static function logoUrl(): ?string
    {
        $path = static::getValue('app_logo');

        if ($path) {
            return asset('storage/'.ltrim($path, '/'));
        }

        return is_file(public_path('images/logo-simrt.png'))
            ? asset('images/logo-simrt.png')
            : null;
    }

    public static function loginWallpaperUrl(): ?string
    {
        $path = static::getValue('login_wallpaper');

        return $path ? asset('storage/'.ltrim($path, '/')) : null;
    }

    public static function institutionName(): string
    {
        return static::getValue('institution_name', 'BAGIAN RUMAH TANGGA') ?? 'BAGIAN RUMAH TANGGA';
    }

    public static function institutionSubtitle(): string
    {
        return static::getValue('institution_subtitle', 'SIM-RT Inventaris RS') ?? 'SIM-RT Inventaris RS';
    }
}
