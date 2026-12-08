<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengajuan;
use App\Services\PengajuanExcelExporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanController extends Controller
{
    /**
     * Halaman Riwayat & Status Pengajuan Saya (untuk Petugas Ruangan / user login).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis')->toString();

        $pengajuans = Pengajuan::with(['barang', 'pemroses'])
            ->where('user_id', $user->id)
            ->filterStatus($status)
            ->filterJenis($jenis)
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->get();

        // Tandai notifikasi pembaruan status milik user sebagai sudah dibaca saat membuka riwayat
        Pengajuan::where('user_id', $user->id)
            ->where('is_read_by_user', false)
            ->update(['is_read_by_user' => true]);

        return view('pengajuan.index', compact('pengajuans', 'status', 'jenis'));
    }

    /**
     * Form Buat Pengajuan (Permintaan Barang Baru / Aduan Barang Rusak).
     */
    public function create(Request $request): View
    {
        $barangs = Barang::orderBy('nama_barang')
            ->get(['id', 'kode_barang', 'nama_barang', 'jumlah', 'satuan', 'lokasi_ruangan', 'kondisi']);

        $lokasiSuggestions = Barang::query()
            ->select('lokasi_ruangan')
            ->distinct()
            ->orderBy('lokasi_ruangan')
            ->pluck('lokasi_ruangan');

        $pengajuan = new Pengajuan([
            'jenis_pengajuan' => $request->string('jenis', Pengajuan::JENIS_PERMINTAAN)->toString(),
            'jumlah' => 1,
            'satuan' => 'Unit',
            // Prefill dengan ruangan terakhir yang dipakai petugas (bukan jabatan), kosong jika belum pernah mengajukan
            'lokasi_ruangan' => (string) Pengajuan::where('user_id', $request->user()->id)->latest('id')->value('lokasi_ruangan'),
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        return view('pengajuan.form', [
            'pengajuan' => $pengajuan,
            'isEdit' => false,
            'barangs' => $barangs,
            'lokasiSuggestions' => $lokasiSuggestions,
            'satuanList' => Barang::SATUAN_LIST,
        ]);
    }

    /**
     * Simpan pengajuan baru dari Petugas Ruangan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePengajuan($request);

        $namaBarang = trim((string) ($validated['nama_barang'] ?? ''));
        $satuan = trim((string) ($validated['satuan'] ?? 'Unit'));
        $barangId = $validated['barang_id'] ?? null;

        if ($barangId) {
            $barang = Barang::find($barangId);
            if ($barang) {
                if ($namaBarang === '') {
                    $namaBarang = $barang->nama_barang;
                }
                if ($satuan === '') {
                    $satuan = $barang->satuan;
                }
            }
        }

        if ($namaBarang === '') {
            throw ValidationException::withMessages([
                'nama_barang' => 'Pilih barang dari daftar inventaris atau ketik nama barang secara manual.',
            ]);
        }

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $this->storePhoto($request->file('foto_bukti'));
        }

        $pengajuan = Pengajuan::create([
            'kode_tiket' => Pengajuan::generateKodeTiket($validated['jenis_pengajuan']),
            'user_id' => $request->user()->id,
            'barang_id' => $barangId,
            'jenis_pengajuan' => $validated['jenis_pengajuan'],
            'nama_barang' => $namaBarang,
            'jumlah' => (int) $validated['jumlah'],
            'satuan' => $satuan ?: 'Unit',
            'lokasi_ruangan' => trim($validated['lokasi_ruangan']),
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'keterangan' => trim($validated['keterangan']),
            'foto_bukti' => $fotoPath,
            'status' => Pengajuan::STATUS_MENUNGGU,
            'is_read_by_user' => true,
        ]);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan '.$pengajuan->kode_tiket.' berhasil dikirim dan menunggu peninjauan Admin RT.');
    }

    /**
     * Detail pengajuan (Pemohon hanya boleh lihat miliknya; Admin/Super Admin boleh lihat semua & meninjau).
     */
    public function show(Request $request, Pengajuan $pengajuan): View
    {
        $user = $request->user();
        if (! $user->isAdmin() && (int) $pengajuan->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat pengajuan milik petugas lain.');
        }

        $pengajuan->load(['pemohon', 'barang', 'pemroses']);

        if ((int) $pengajuan->user_id === (int) $user->id && ! $pengajuan->is_read_by_user) {
            $pengajuan->update(['is_read_by_user' => true]);
        }

        return view('pengajuan.show', compact('pengajuan'));
    }

    /**
     * Edit pengajuan milik sendiri (hanya selama status masih Menunggu).
     */
    public function edit(Request $request, Pengajuan $pengajuan): View
    {
        $this->authorizeOwnerEditable($request->user(), $pengajuan);

        $barangs = Barang::orderBy('nama_barang')
            ->get(['id', 'kode_barang', 'nama_barang', 'jumlah', 'satuan', 'lokasi_ruangan', 'kondisi']);

        $lokasiSuggestions = Barang::query()
            ->select('lokasi_ruangan')
            ->distinct()
            ->orderBy('lokasi_ruangan')
            ->pluck('lokasi_ruangan');

        return view('pengajuan.form', [
            'pengajuan' => $pengajuan,
            'isEdit' => true,
            'barangs' => $barangs,
            'lokasiSuggestions' => $lokasiSuggestions,
            'satuanList' => Barang::SATUAN_LIST,
        ]);
    }

    /**
     * Update pengajuan milik sendiri (hanya selama status masih Menunggu).
     */
    public function update(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $this->authorizeOwnerEditable($request->user(), $pengajuan);

        $validated = $this->validatePengajuan($request);

        $namaBarang = trim((string) ($validated['nama_barang'] ?? ''));
        $satuan = trim((string) ($validated['satuan'] ?? 'Unit'));
        $barangId = $validated['barang_id'] ?? null;

        if ($barangId) {
            $barang = Barang::find($barangId);
            if ($barang && $namaBarang === '') {
                $namaBarang = $barang->nama_barang;
            }
        }

        if ($namaBarang === '') {
            throw ValidationException::withMessages([
                'nama_barang' => 'Pilih barang dari daftar inventaris atau ketik nama barang secara manual.',
            ]);
        }

        $updateData = [
            'barang_id' => $barangId,
            'jenis_pengajuan' => $validated['jenis_pengajuan'],
            'nama_barang' => $namaBarang,
            'jumlah' => (int) $validated['jumlah'],
            'satuan' => $satuan ?: 'Unit',
            'lokasi_ruangan' => trim($validated['lokasi_ruangan']),
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'keterangan' => trim($validated['keterangan']),
        ];

        if ($request->hasFile('foto_bukti')) {
            $this->deletePhotoIfExists($pengajuan->foto_bukti);
            $updateData['foto_bukti'] = $this->storePhoto($request->file('foto_bukti'));
        } elseif ($request->boolean('hapus_foto')) {
            $this->deletePhotoIfExists($pengajuan->foto_bukti);
            $updateData['foto_bukti'] = null;
        }

        $pengajuan->update($updateData);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan '.$pengajuan->kode_tiket.' berhasil diperbarui.');
    }

    /**
     * Hapus / batalkan pengajuan:
     * - Petugas pemohon: hanya miliknya saat masih Menunggu
     * - Admin RT: hanya tiket Menunggu atau Ditolak (arsip Disetujui/Selesai dilindungi)
     * - Super Admin: kendali penuh
     */
    public function destroy(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin()) {
            $this->authorizeOwnerEditable($user, $pengajuan);
        } elseif (! $pengajuan->canBeDeletedBy($user)) {
            abort(403, 'Tiket yang sudah Disetujui atau Selesai tersimpan sebagai arsip laporan dan tidak dapat dihapus.');
        }

        $kode = $pengajuan->kode_tiket;
        $this->deletePhotoIfExists($pengajuan->foto_bukti);
        $pengajuan->delete();

        $redirectRoute = $user->isAdmin() ? 'pengajuan.admin.index' : 'pengajuan.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Pengajuan '.$kode.' berhasil dihapus.');
    }

    /**
     * Konfirmasi barang diterima / perbaikan selesai oleh Petugas (saat status Disetujui).
     */
    public function confirmReceived(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $user = $request->user();

        if ((int) $pengajuan->user_id !== (int) $user->id) {
            abort(403, 'Anda hanya dapat mengonfirmasi pengajuan milik Anda sendiri.');
        }

        if (! $pengajuan->canBeConfirmedByOwner()) {
            return back()->with('error', 'Hanya pengajuan berstatus Disetujui yang dapat dikonfirmasi diterima.');
        }

        $extraMessage = '';

        DB::transaction(function () use ($pengajuan, &$extraMessage): void {
            $pengajuan->update([
                'status' => Pengajuan::STATUS_SELESAI,
                'confirmed_at' => now(),
                'is_read_by_user' => true,
            ]);

            if ($pengajuan->jenis_pengajuan === Pengajuan::JENIS_ADUAN && $pengajuan->barang_id) {
                $barang = Barang::lockForUpdate()->find($pengajuan->barang_id);
                if ($barang && $barang->kondisi === 'Perlu Perbaikan') {
                    $barang->update(['kondisi' => 'Baik']);
                    $extraMessage = ' Kondisi barang di inventaris otomatis diperbarui kembali menjadi Baik.';
                }
            }
        });

        return back()->with('success', 'Terima kasih! Pengajuan '.$pengajuan->kode_tiket.' telah dikonfirmasi diterima dan berstatus Selesai.'.$extraMessage);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        Pengajuan::where('user_id', $request->user()->id)
            ->where('is_read_by_user', false)
            ->update(['is_read_by_user' => true]);

        return back();
    }

    /**
     * Halaman Pengajuan Masuk (Khusus Admin RT & Super Admin).
     */
    public function adminIndex(Request $request): View
    {
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $pengajuans = $this->buildAdminFilterQuery($status, $jenis, $dari, $sampai)->get();

        $ringkasan = [
            'menunggu' => Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)->count(),
            'disetujui' => Pengajuan::where('status', Pengajuan::STATUS_DISETUJUI)->count(),
            'ditolak' => Pengajuan::where('status', Pengajuan::STATUS_DITOLAK)->count(),
            'selesai' => Pengajuan::where('status', Pengajuan::STATUS_SELESAI)->count(),
        ];

        return view('pengajuan.admin-index', compact(
            'pengajuans',
            'ringkasan',
            'status',
            'jenis',
            'dari',
            'sampai'
        ));
    }

    /**
     * Aksi Admin RT: SETUJUI pengajuan + otomatisasi stok/kondisi inventaris dalam transaksi atomik.
     */
    public function approve(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah_disetujui' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'jumlah_disetujui.required' => 'Jumlah yang disetujui wajib diisi.',
            'jumlah_disetujui.min' => 'Jumlah disetujui minimal 1.',
        ]);

        $jumlahDisetujui = (int) $validated['jumlah_disetujui'];
        $catatan = filled($validated['catatan_admin'] ?? null) ? trim($validated['catatan_admin']) : null;
        $admin = $request->user();

        $extraMessage = '';

        DB::transaction(function () use ($pengajuan, $jumlahDisetujui, $catatan, $admin, &$extraMessage): void {
            /** @var Pengajuan $locked */
            $locked = Pengajuan::lockForUpdate()->findOrFail($pengajuan->id);

            if ($locked->status !== Pengajuan::STATUS_MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses sebelumnya (status: '.$locked->status.').',
                ]);
            }

            if ($locked->barang_id) {
                $barang = Barang::lockForUpdate()->find($locked->barang_id);

                if ($barang) {
                    if ($locked->jenis_pengajuan === Pengajuan::JENIS_PERMINTAAN) {
                        if ($barang->jumlah < $jumlahDisetujui) {
                            throw ValidationException::withMessages([
                                'jumlah_disetujui' => 'Stok inventaris "'.$barang->nama_barang.'" tidak mencukupi (tersedia '.$barang->jumlah.' '.$barang->satuan.'). Jumlah disetujui tidak boleh melebihi stok agar stok tidak minus.',
                            ]);
                        }

                        $barang->update([
                            'jumlah' => $barang->jumlah - $jumlahDisetujui,
                            'updated_by' => $admin->id,
                        ]);
                        $extraMessage = ' Stok inventaris otomatis dikurangi '.$jumlahDisetujui.' '.$barang->satuan.' (sisa '.$barang->jumlah.').';
                    } elseif ($locked->jenis_pengajuan === Pengajuan::JENIS_ADUAN) {
                        $barang->update([
                            'kondisi' => 'Perlu Perbaikan',
                            'updated_by' => $admin->id,
                        ]);
                        $extraMessage = ' Kondisi barang di inventaris otomatis diperbarui menjadi Perlu Perbaikan.';
                    }
                }
            }

            $locked->update([
                'status' => Pengajuan::STATUS_DISETUJUI,
                'jumlah_disetujui' => $jumlahDisetujui,
                'catatan_admin' => $catatan,
                'processed_by' => $admin->id,
                'processed_at' => now(),
                'is_read_by_user' => false,
            ]);
        });

        return redirect()
            ->route('pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan '.$pengajuan->kode_tiket.' berhasil disetujui!'.$extraMessage);
    }

    /**
     * Aksi Admin RT: TOLAK pengajuan (wajib isi alasan penolakan).
     */
    public function reject(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi pada kolom Catatan Admin.',
            'catatan_admin.min' => 'Alasan penolakan minimal 3 karakter.',
        ]);

        if ($pengajuan->status !== Pengajuan::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya pengajuan berstatus Menunggu yang dapat ditolak.');
        }

        $pengajuan->update([
            'status' => Pengajuan::STATUS_DITOLAK,
            'catatan_admin' => trim($validated['catatan_admin']),
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
            'is_read_by_user' => false,
        ]);

        return redirect()
            ->route('pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan '.$pengajuan->kode_tiket.' telah ditolak dengan catatan alasan.');
    }

    /**
     * Aksi Admin RT: TANDAI SELESAI serah terima barang atau perbaikan tuntas.
     */
    public function complete(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'kondisi_barang_akhir' => ['nullable', Rule::in(Barang::KONDISI_LIST)],
        ]);

        if (! in_array($pengajuan->status, [Pengajuan::STATUS_DISETUJUI, Pengajuan::STATUS_MENUNGGU], true)) {
            return back()->with('error', 'Pengajuan dengan status '.$pengajuan->status.' tidak dapat ditandai selesai.');
        }

        $admin = $request->user();
        $extraMessage = '';

        DB::transaction(function () use ($pengajuan, $validated, $admin, &$extraMessage): void {
            $updateData = [
                'status' => Pengajuan::STATUS_SELESAI,
                'processed_by' => $admin->id,
                'processed_at' => $pengajuan->processed_at ?? now(),
                'confirmed_at' => now(),
                'is_read_by_user' => false,
            ];

            if (filled($validated['catatan_admin'] ?? null)) {
                $updateData['catatan_admin'] = trim($validated['catatan_admin']);
            }

            $pengajuan->update($updateData);

            if ($pengajuan->jenis_pengajuan === Pengajuan::JENIS_ADUAN && $pengajuan->barang_id) {
                $barang = Barang::lockForUpdate()->find($pengajuan->barang_id);
                if ($barang) {
                    $kondisiAkhir = $validated['kondisi_barang_akhir'] ?? 'Baik';
                    $barang->update([
                        'kondisi' => $kondisiAkhir,
                        'updated_by' => $admin->id,
                    ]);
                    $extraMessage = ' Kondisi barang di inventaris otomatis diperbarui menjadi '.$kondisiAkhir.'.';
                }
            }
        });

        return redirect()
            ->route('pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan '.$pengajuan->kode_tiket.' telah ditandai Selesai.'.$extraMessage);
    }

    /**
     * Ekspor Rekap Pengajuan ke Excel (.xlsx) terfilter.
     */
    public function exportExcel(Request $request, PengajuanExcelExporter $exporter): BinaryFileResponse
    {
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $pengajuans = $this->buildAdminFilterQuery($status, $jenis, $dari, $sampai)->get();
        $tempFile = $exporter->generateTempFile($pengajuans, compact('status', 'jenis', 'dari', 'sampai'));

        return response()
            ->download($tempFile, 'Rekap-Pengajuan-SIM-RT-'.now()->format('Ymd-His').'.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Ekspor Rekap Pengajuan ke CSV (UTF-8 BOM + titik koma untuk Excel Indonesia) terfilter.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $pengajuans = $this->buildAdminFilterQuery($status, $jenis, $dari, $sampai)->get();
        $filename = 'Rekap-Pengajuan-SIM-RT-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($pengajuans): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Tiket',
                'Tanggal Pengajuan',
                'Jenis Pengajuan',
                'Pemohon',
                'Ruangan / Unit',
                'Nama Barang',
                'Jumlah Diajukan',
                'Jumlah Disetujui',
                'Satuan',
                'Status',
                'Keterangan Pemohon',
                'Catatan Admin RT',
                'Diproses Oleh',
            ], ';');

            foreach ($pengajuans as $idx => $item) {
                fputcsv($handle, [
                    $idx + 1,
                    $item->kode_tiket,
                    $item->tanggal_pengajuan?->format('d/m/Y') ?? '',
                    $item->jenis_pengajuan,
                    $item->pemohon?->name ?? '-',
                    $item->lokasi_ruangan,
                    $item->nama_barang,
                    $item->jumlah,
                    $item->jumlah_disetujui ?? '-',
                    $item->satuan,
                    $item->status,
                    $item->keterangan,
                    $item->catatan_admin ?? '',
                    $item->pemroses?->name ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildAdminFilterQuery(string $status, string $jenis, string $dari, string $sampai)
    {
        return Pengajuan::with(['pemohon', 'barang', 'pemroses'])
            ->filterStatus($status)
            ->filterJenis($jenis)
            ->when(filled($dari), fn ($q) => $q->whereDate('tanggal_pengajuan', '>=', $dari))
            ->when(filled($sampai), fn ($q) => $q->whereDate('tanggal_pengajuan', '<=', $sampai))
            ->orderByRaw("CASE WHEN status = 'Menunggu' THEN 0 WHEN status = 'Disetujui' THEN 1 ELSE 2 END")
            ->latest('tanggal_pengajuan')
            ->latest('id');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePengajuan(Request $request): array
    {
        return $request->validate([
            'jenis_pengajuan' => ['required', Rule::in(Pengajuan::JENIS_LIST)],
            'barang_id' => ['nullable', 'integer', 'exists:barangs,id'],
            'nama_barang' => ['nullable', 'string', 'max:150'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'satuan' => ['required', 'string', 'max:30'],
            'lokasi_ruangan' => ['required', 'string', 'max:150'],
            'tanggal_pengajuan' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:1000'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'jenis_pengajuan.required' => 'Jenis pengajuan wajib dipilih.',
            'jenis_pengajuan.in' => 'Jenis pengajuan tidak valid.',
            'barang_id.exists' => 'Barang inventaris yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'satuan.required' => 'Satuan wajib diisi.',
            'lokasi_ruangan.required' => 'Ruangan / unit pemohon wajib diisi.',
            'tanggal_pengajuan.required' => 'Tanggal pengajuan wajib diisi.',
            'keterangan.required' => 'Keterangan kebutuhan atau kerusakan wajib diisi.',
            'foto_bukti.image' => 'Foto bukti harus berupa gambar.',
            'foto_bukti.mimes' => 'Format foto bukti harus JPG, JPEG, PNG, atau WEBP.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal 5 MB.',
        ]);
    }

    private function authorizeOwnerEditable(\App\Models\User $user, Pengajuan $pengajuan): void
    {
        if ((int) $pengajuan->user_id !== (int) $user->id) {
            abort(403, 'Anda hanya dapat mengubah atau menghapus pengajuan milik Anda sendiri.');
        }

        if (! $pengajuan->isEditableByOwner()) {
            abort(403, 'Pengajuan yang sudah diproses Admin RT tidak dapat diubah atau dihapus lagi.');
        }
    }

    private function storePhoto(\Illuminate\Http\UploadedFile $file): string
    {
        $directory = 'pengajuan/'.now()->format('Y/m');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = 'req-'.now()->format('YmdHis').'-'.Str::lower(Str::random(6)).'.'.$ext;

        return $file->storeAs($directory, $filename, 'public');
    }

    private function deletePhotoIfExists(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
