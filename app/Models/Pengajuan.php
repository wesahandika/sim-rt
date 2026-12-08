<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_tiket',
    'user_id',
    'barang_id',
    'jenis_pengajuan',
    'nama_barang',
    'jumlah',
    'jumlah_disetujui',
    'satuan',
    'lokasi_ruangan',
    'tanggal_pengajuan',
    'keterangan',
    'foto_bukti',
    'status',
    'catatan_admin',
    'processed_by',
    'processed_at',
    'confirmed_at',
    'is_read_by_user',
])]
class Pengajuan extends Model
{
    use HasFactory;

    public const JENIS_PERMINTAAN = 'Permintaan Barang Baru';

    public const JENIS_ADUAN = 'Aduan Barang Rusak';

    public const JENIS_LIST = [
        self::JENIS_PERMINTAAN,
        self::JENIS_ADUAN,
    ];

    public const STATUS_MENUNGGU = 'Menunggu';

    public const STATUS_DISETUJUI = 'Disetujui';

    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_LIST = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_SELESAI,
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'jumlah_disetujui' => 'integer',
            'tanggal_pengajuan' => 'date',
            'processed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'is_read_by_user' => 'boolean',
        ];
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getFotoBuktiUrlAttribute(): ?string
    {
        if (! $this->foto_bukti) {
            return null;
        }

        return asset('storage/'.ltrim($this->foto_bukti, '/'));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_DISETUJUI => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::STATUS_DITOLAK => 'bg-danger-subtle text-danger border border-danger-subtle',
            self::STATUS_SELESAI => 'bg-success-subtle text-success border border-success-subtle',
            default => 'bg-secondary-subtle text-secondary',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bi-hourglass-split',
            self::STATUS_DISETUJUI => 'bi-check-circle-fill',
            self::STATUS_DITOLAK => 'bi-x-circle-fill',
            self::STATUS_SELESAI => 'bi-patch-check-fill',
            default => 'bi-info-circle-fill',
        };
    }

    public function getJenisBadgeClassAttribute(): string
    {
        return $this->jenis_pengajuan === self::JENIS_ADUAN
            ? 'bg-danger-subtle text-danger border border-danger-subtle'
            : 'bg-info-subtle text-info-emphasis border border-info-subtle';
    }

    public function isEditableByOwner(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function canBeConfirmedByOwner(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function canBeDeletedBy(User $user): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return in_array($this->status, [self::STATUS_MENUNGGU, self::STATUS_DITOLAK], true);
        }

        return (int) $this->user_id === (int) $user->id && $this->isEditableByOwner();
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (! filled($status) || ! in_array($status, self::STATUS_LIST, true)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeFilterJenis(Builder $query, ?string $jenis): Builder
    {
        if (! filled($jenis) || ! in_array($jenis, self::JENIS_LIST, true)) {
            return $query;
        }

        return $query->where('jenis_pengajuan', $jenis);
    }

    public static function generateKodeTiket(string $jenis): string
    {
        $prefix = $jenis === self::JENIS_ADUAN ? 'ADU' : 'REQ';
        $ym = now()->format('Ym');
        $base = $prefix.'-'.$ym.'-';

        $latest = static::query()
            ->where('kode_tiket', 'like', $base.'%')
            ->orderByDesc('kode_tiket')
            ->value('kode_tiket');

        $next = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        do {
            $candidate = $base.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $exists = static::query()->where('kode_tiket', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }
}
