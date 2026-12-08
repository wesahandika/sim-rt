<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'jabatan', 'no_hp', 'foto_profil', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PETUGAS = 'petugas';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN => 'Admin / Kepala RT',
        self::ROLE_PETUGAS => 'Petugas RT',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function effectiveAccessLevel(): string
    {
        return Role::resolveAccessLevel($this->role);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Bernilai true untuk Super Admin, Admin, atau role kustom dengan level akses Admin.
     */
    public function isAdmin(): bool
    {
        return in_array($this->effectiveAccessLevel(), [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN], true);
    }

    public function isPetugas(): bool
    {
        return $this->effectiveAccessLevel() === self::ROLE_PETUGAS;
    }

    public function canEditBarang(Barang $barang): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return (int) $barang->user_id === (int) $this->id;
    }

    public function getRoleLabelAttribute(): string
    {
        return Role::resolveLabel($this->role);
    }

    public function getRoleBadgeClassAttribute(): string
    {
        return match ($this->effectiveAccessLevel()) {
            self::ROLE_SUPER_ADMIN => 'badge-role-superadmin',
            self::ROLE_ADMIN => 'badge-role-admin',
            default => 'badge-role-petugas',
        };
    }

    public function getFotoProfilUrlAttribute(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        return asset('storage/'.ltrim($this->foto_profil, '/'));
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class, 'user_id');
    }
}
