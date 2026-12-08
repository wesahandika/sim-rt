<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Kategori;
use App\Services\BarangExcelExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();
        $kondisi = $request->string('kondisi')->toString();

        $barangs = Barang::with(['pencatat', 'pengubah'])
            ->search($search)
            ->filterKategori($kategori)
            ->filterKondisi($kondisi)
            ->orderByDesc('tanggal_catat')
            ->orderByDesc('id')
            ->get();

        $totalHasil = $barangs->count();
        $kategoriList = Kategori::getAllNames();
        $kondisiList = Barang::KONDISI_LIST;

        return view('barang.index', compact(
            'barangs',
            'search',
            'kategori',
            'kondisi',
            'totalHasil',
            'kategoriList',
            'kondisiList'
        ));
    }

    public function create(): View
    {
        $barang = new Barang([
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
        ]);

        $lokasiSuggestions = Barang::query()
            ->select('lokasi_ruangan')
            ->distinct()
            ->orderBy('lokasi_ruangan')
            ->pluck('lokasi_ruangan');

        $suggestedKode = Barang::generateKodeBarang('Elektronik');

        return view('barang.form', [
            'barang' => $barang,
            'isEdit' => false,
            'kategoriList' => Kategori::getAllNames(),
            'kondisiList' => Barang::KONDISI_LIST,
            'satuanList' => Barang::SATUAN_LIST,
            'lokasiSuggestions' => $lokasiSuggestions,
            'suggestedKode' => $suggestedKode,
        ]);
    }

    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['kode_barang'] = filled($data['kode_barang'] ?? null)
            ? strtoupper(trim($data['kode_barang']))
            : Barang::generateKodeBarang($data['kategori']);

        if ($request->hasFile('foto_barang')) {
            $data['foto_barang'] = $this->storePhoto($request->file('foto_barang'));
        }

        $data['user_id'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;

        $barang = Barang::create($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang "'.$barang->nama_barang.'" ('.$barang->kode_barang.') berhasil dicatat.');
    }

    public function show(Request $request, Barang $barang): View|JsonResponse
    {
        $barang->load(['pencatat', 'pengubah']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'kategori' => $barang->kategori,
                'jumlah' => $barang->jumlah,
                'satuan' => $barang->satuan,
                'lokasi_ruangan' => $barang->lokasi_ruangan,
                'kondisi' => $barang->kondisi,
                'kondisi_badge_class' => $barang->kondisi_badge_class,
                'kondisi_icon' => $barang->kondisi_icon,
                'tanggal_catat' => $barang->tanggal_catat?->translatedFormat('d F Y') ?? '-',
                'catatan' => $barang->catatan ?: 'Tidak ada catatan tambahan.',
                'foto_url' => $barang->foto_url,
                'pencatat' => $barang->pencatat?->name ?? 'Sistem',
                'pencatat_jabatan' => $barang->pencatat?->jabatan ?? 'Bagian Rumah Tangga',
                'pengubah' => $barang->pengubah?->name ?? ($barang->pencatat?->name ?? 'Sistem'),
                'updated_at' => $barang->updated_at?->translatedFormat('d M Y, H:i').' WIB',
                'edit_url' => route('barang.edit', $barang),
                'can_edit' => $request->user()->canEditBarang($barang),
                'label_url' => route('barang.label', $barang),
                'delete_url' => route('barang.destroy', $barang),
            ]);
        }

        return view('barang.show', compact('barang'));
    }

    public function label(Barang $barang): View
    {
        $barang->load('pencatat');

        return view('barang.label', compact('barang'));
    }

    public function edit(Request $request, Barang $barang): View
    {
        abort_unless(
            $request->user()->canEditBarang($barang),
            403,
            'Petugas RT hanya dapat mengedit data barang yang dicatat oleh akun sendiri.'
        );

        $lokasiSuggestions = Barang::query()
            ->select('lokasi_ruangan')
            ->distinct()
            ->orderBy('lokasi_ruangan')
            ->pluck('lokasi_ruangan');

        return view('barang.form', [
            'barang' => $barang,
            'isEdit' => true,
            'kategoriList' => Kategori::getAllNames(),
            'kondisiList' => Barang::KONDISI_LIST,
            'satuanList' => Barang::SATUAN_LIST,
            'lokasiSuggestions' => $lokasiSuggestions,
            'suggestedKode' => $barang->kode_barang,
        ]);
    }

    public function update(UpdateBarangRequest $request, Barang $barang): RedirectResponse
    {
        abort_unless(
            $request->user()->canEditBarang($barang),
            403,
            'Petugas RT hanya dapat mengedit data barang yang dicatat oleh akun sendiri.'
        );

        $data = $request->validated();

        $data['kode_barang'] = filled($data['kode_barang'] ?? null)
            ? strtoupper(trim($data['kode_barang']))
            : $barang->kode_barang;

        $hapusFoto = $request->boolean('hapus_foto');

        if ($request->hasFile('foto_barang')) {
            $this->deletePhotoIfExists($barang->foto_barang);
            $data['foto_barang'] = $this->storePhoto($request->file('foto_barang'));
        } elseif ($hapusFoto) {
            $this->deletePhotoIfExists($barang->foto_barang);
            $data['foto_barang'] = null;
        } else {
            unset($data['foto_barang']);
        }

        unset($data['hapus_foto']);
        $data['updated_by'] = $request->user()->id;

        $barang->update($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang "'.$barang->nama_barang.'" berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $nama = $barang->nama_barang;
        $kode = $barang->kode_barang;

        $this->deletePhotoIfExists($barang->foto_barang);
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang "'.$nama.'" ('.$kode.') telah dihapus.');
    }

    public function printReport(Request $request): View
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();
        $kondisi = $request->string('kondisi')->toString();

        $barangs = Barang::with(['pencatat', 'pengubah'])
            ->search($search)
            ->filterKategori($kategori)
            ->filterKondisi($kondisi)
            ->orderByDesc('tanggal_catat')
            ->orderByDesc('id')
            ->get();

        $totalUnit = (int) $barangs->sum('jumlah');

        return view('barang.report-print', compact(
            'barangs',
            'search',
            'kategori',
            'kondisi',
            'totalUnit'
        ));
    }

    public function exportExcel(Request $request, BarangExcelExporter $exporter): BinaryFileResponse
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();
        $kondisi = $request->string('kondisi')->toString();

        $barangs = Barang::with(['pencatat', 'pengubah'])
            ->search($search)
            ->filterKategori($kategori)
            ->filterKondisi($kondisi)
            ->orderByDesc('tanggal_catat')
            ->orderByDesc('id')
            ->get();

        $tempFile = $exporter->generateTempFile($barangs, [
            'search' => $search,
            'kategori' => $kategori,
            'kondisi' => $kondisi,
        ]);

        $filename = 'Rekap-Barang-SIM-RT-'.now()->format('Ymd-His').'.xlsx';

        return response()
            ->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();
        $kondisi = $request->string('kondisi')->toString();

        $barangs = Barang::with(['pencatat', 'pengubah'])
            ->search($search)
            ->filterKategori($kategori)
            ->filterKondisi($kondisi)
            ->orderByDesc('tanggal_catat')
            ->orderByDesc('id')
            ->get();

        $filename = 'Rekap-Barang-SIM-RT-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($barangs): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM + pemisah titik koma (;) agar langsung terbagi rapi per kolom di Excel Indonesia
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Jumlah',
                'Satuan',
                'Lokasi / Ruangan',
                'Kondisi',
                'Tanggal Catat',
                'Catatan',
                'Dicatat Oleh',
                'Terakhir Diubah',
            ], ';');

            foreach ($barangs as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->kode_barang,
                    $item->nama_barang,
                    $item->kategori,
                    $item->jumlah,
                    $item->satuan,
                    $item->lokasi_ruangan,
                    $item->kondisi,
                    $item->tanggal_catat?->format('d/m/Y') ?? '',
                    $item->catatan ?? '',
                    $item->pencatat?->name ?? 'Sistem',
                    $item->updated_at?->format('d/m/Y H:i') ?? '',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function lookupByCode(Request $request): \Illuminate\Http\JsonResponse
    {
        $raw = trim((string) $request->query('kode', ''));
        if ($raw === '') {
            return response()->json([
                'found' => false,
                'message' => 'Kode barang tidak boleh kosong.',
            ], 422);
        }

        // Mendukung scan kode langsung (RT-ELK-0001) maupun URL detail (/barang/12)
        $barang = null;
        if (preg_match('~/barang/(\d+)(?:[/?#]|$)~', $raw, $matches)) {
            $barang = Barang::find((int) $matches[1]);
        }

        if (! $barang) {
            $barang = Barang::whereRaw('LOWER(kode_barang) = ?', [Str::lower($raw)])->first();
        }

        if (! $barang) {
            return response()->json([
                'found' => false,
                'message' => 'Barang dengan kode "'.$raw.'" tidak ditemukan di inventaris.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'id' => $barang->id,
            'kode' => $barang->kode_barang,
            'nama' => $barang->nama_barang,
            'lokasi' => $barang->lokasi_ruangan,
            'kondisi' => $barang->kondisi,
            'url' => route('barang.show', $barang),
        ]);
    }

    private function storePhoto(\Illuminate\Http\UploadedFile $file): string
    {
        $directory = 'barang/'.now()->format('Y/m');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = 'rt-'.now()->format('YmdHis').'-'.Str::lower(Str::random(6)).'.'.$extension;

        return $file->storeAs($directory, $filename, 'public');
    }

    private function deletePhotoIfExists(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
