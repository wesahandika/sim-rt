<?php

namespace App\Http\Requests;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Barang|null $barang */
        $barang = $this->route('barang');

        return [
            'kode_barang' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('barangs', 'kode_barang')->ignore($barang?->id),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Kategori::getAllNames())],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'satuan' => ['required', 'string', 'max:30'],
            'lokasi_ruangan' => ['required', 'string', 'max:150'],
            'kondisi' => ['required', Rule::in(Barang::KONDISI_LIST)],
            'tanggal_catat' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'foto_barang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_barang.unique' => 'Kode barang sudah digunakan oleh barang lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required' => 'Kategori barang wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'jumlah.required' => 'Jumlah barang wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'lokasi_ruangan.required' => 'Lokasi / ruangan wajib diisi.',
            'kondisi.required' => 'Kondisi barang wajib dipilih.',
            'kondisi.in' => 'Kondisi yang dipilih tidak valid.',
            'tanggal_catat.required' => 'Tanggal pencatatan wajib diisi.',
            'tanggal_catat.date' => 'Format tanggal pencatatan tidak valid.',
            'foto_barang.image' => 'File yang diunggah harus berupa gambar.',
            'foto_barang.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_barang.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
