<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $barangCounts = Barang::query()
            ->select('kategori', DB::raw('COUNT(*) as total_barang'), DB::raw('SUM(jumlah) as total_unit'))
            ->groupBy('kategori')
            ->get()
            ->keyBy('kategori');

        $kategoris = Kategori::query()
            ->orderBy('nama_kategori')
            ->get()
            ->map(function (Kategori $kat) use ($barangCounts): Kategori {
                $kat->setAttribute('total_barang', (int) ($barangCounts->get($kat->nama_kategori)?->total_barang ?? 0));
                $kat->setAttribute('total_unit', (int) ($barangCounts->get($kat->nama_kategori)?->total_unit ?? 0));

                return $kat;
            });

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:80', 'unique:kategoris,nama_kategori'],
            'kode_prefix' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        $nama = trim($validated['nama_kategori']);
        $prefix = $this->normalizePrefix($validated['kode_prefix'] ?? null, $nama);

        $kategori = Kategori::create([
            'nama_kategori' => $nama,
            'kode_prefix' => $prefix,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Kategori "'.$kategori->nama_kategori.'" berhasil ditambahkan.',
                'kategori' => $kategori,
            ], 201);
        }

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "'.$kategori->nama_kategori.'" berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:80', Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id)],
            'kode_prefix' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah dipakai kategori lain.',
        ]);

        $oldName = $kategori->nama_kategori;
        $newName = trim($validated['nama_kategori']);
        $prefix = $this->normalizePrefix($validated['kode_prefix'] ?? null, $newName);

        DB::transaction(function () use ($kategori, $oldName, $newName, $prefix, $validated): void {
            $kategori->update([
                'nama_kategori' => $newName,
                'kode_prefix' => $prefix,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if ($oldName !== $newName) {
                Barang::where('kategori', $oldName)->update(['kategori' => $newName]);
            }
        });

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "'.$newName.'" berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $dipakai = Barang::where('kategori', $kategori->nama_kategori)->count();
        if ($dipakai > 0) {
            return back()->with('error', 'Kategori "'.$kategori->nama_kategori.'" tidak bisa dihapus karena masih digunakan oleh '.$dipakai.' barang. Pindahkan atau edit kategori barang tersebut terlebih dahulu.');
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "'.$nama.'" berhasil dihapus.');
    }

    private function normalizePrefix(?string $rawPrefix, string $fallbackName): string
    {
        if (filled($rawPrefix)) {
            $cleaned = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $rawPrefix) ?? '');
            if ($cleaned !== '') {
                return substr($cleaned, 0, 10);
            }
        }

        return Kategori::makePrefix($fallbackName);
    }
}
