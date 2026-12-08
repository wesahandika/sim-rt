<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['nama_kategori', 'kode_prefix', 'keterangan'])]
class Kategori extends Model
{
    public static function makePrefix(string $nama): string
    {
        $clean = preg_replace('/[^A-Za-z]/', '', $nama) ?? '';
        $prefix = strtoupper(substr($clean, 0, 3));

        return strlen($prefix) >= 2 ? $prefix : 'RTG';
    }

    public static function getAllNames(): array
    {
        $names = static::query()->orderBy('nama_kategori')->pluck('nama_kategori')->all();

        return ! empty($names) ? $names : Barang::KATEGORI_LIST;
    }

    public static function getPrefixFor(?string $namaKategori): string
    {
        if (! filled($namaKategori)) {
            return 'RTG';
        }

        $prefix = static::query()
            ->where('nama_kategori', $namaKategori)
            ->value('kode_prefix');

        if (filled($prefix)) {
            return Str::upper(trim($prefix));
        }

        return Barang::KATEGORI_PREFIX[$namaKategori] ?? self::makePrefix($namaKategori);
    }
}
