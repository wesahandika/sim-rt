<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_barang',
    'nama_barang',
    'kategori',
    'jumlah',
    'satuan',
    'lokasi_ruangan',
    'kondisi',
    'tanggal_catat',
    'catatan',
    'foto_barang',
    'user_id',
    'updated_by',
])]
class Barang extends Model
{
    use HasFactory;

    public const KATEGORI_LIST = [
        'Elektronik',
        'Furnitur',
        'Alat Kebersihan',
        'Perlengkapan Umum',
        'Lainnya',
    ];

    public const KONDISI_LIST = [
        'Baik',
        'Perlu Perbaikan',
        'Rusak',
    ];

    public const SATUAN_LIST = [
        'Unit',
        'Buah',
        'Set',
        'Pak',
        'Dus',
        'Lusin',
        'Roll',
        'Meter',
    ];

    public const KATEGORI_PREFIX = [
        'Elektronik' => 'ELK',
        'Furnitur' => 'FRN',
        'Alat Kebersihan' => 'KBR',
        'Perlengkapan Umum' => 'UMM',
        'Lainnya' => 'LNY',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tanggal_catat' => 'date',
        ];
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto_barang) {
            return null;
        }

        return asset('storage/'.ltrim($this->foto_barang, '/'));
    }

    public function getKondisiBadgeClassAttribute(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'bg-success-subtle text-success border border-success-subtle',
            'Perlu Perbaikan' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            'Rusak' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary',
        };
    }

    public function getKondisiIconAttribute(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'bi-check-circle-fill',
            'Perlu Perbaikan' => 'bi-wrench-adjustable-circle-fill',
            'Rusak' => 'bi-x-octagon-fill',
            default => 'bi-info-circle-fill',
        };
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (! filled($keyword)) {
            return $query;
        }

        $term = '%'.trim($keyword).'%';

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('nama_barang', 'like', $term)
                ->orWhere('kode_barang', 'like', $term)
                ->orWhere('lokasi_ruangan', 'like', $term)
                ->orWhere('catatan', 'like', $term);
        });
    }

    public function scopeFilterKategori(Builder $query, ?string $kategori): Builder
    {
        if (! filled($kategori)) {
            return $query;
        }

        return $query->where('kategori', $kategori);
    }

    public function scopeFilterKondisi(Builder $query, ?string $kondisi): Builder
    {
        if (! filled($kondisi) || ! in_array($kondisi, self::KONDISI_LIST, true)) {
            return $query;
        }

        return $query->where('kondisi', $kondisi);
    }

    public static function generateKodeBarang(?string $kategori = null): string
    {
        $prefix = Kategori::getPrefixFor($kategori);
        $base = 'RT-'.$prefix.'-';

        $latest = static::query()
            ->where('kode_barang', 'like', $base.'%')
            ->orderByDesc('kode_barang')
            ->value('kode_barang');

        $nextNumber = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $candidate = $base.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::query()->where('kode_barang', $candidate)->exists();
            $nextNumber++;
        } while ($exists);

        return $candidate;
    }
}
