<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_jabatan'])]
class Jabatan extends Model
{
    public const DEFAULT_LIST = [
        'Kepala Bagian Rumah Tangga',
        'Petugas Inventaris RT',
        'Staf Pemeliharaan & Umum RT',
        'Perawat',
        'Asisten Perawat / POS',
        'Admin Ruangan / Tata Usaha',
        'Teknisi IPSRS / Sarpras',
        'Petugas Kebersihan / CS',
        'Logistik / Gudang Umum',
    ];

    /**
     * @return array<int, string>
     */
    public static function getAllNames(): array
    {
        $names = static::query()->orderBy('nama_jabatan')->pluck('nama_jabatan')->all();

        return ! empty($names) ? $names : self::DEFAULT_LIST;
    }
}
