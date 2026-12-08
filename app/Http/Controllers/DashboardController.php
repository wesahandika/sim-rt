<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const PERIODE_OPTIONS = [
        'setahun' => 'Setahun Penuh / Semua',
        'q1' => 'Triwulan I (Jan–Mar)',
        'q2' => 'Triwulan II (Apr–Jun)',
        'q3' => 'Triwulan III (Jul–Sep)',
        'q4' => 'Triwulan IV (Okt–Des)',
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember',
    ];

    public function index(Request $request): View
    {
        $currentUser = $request->user();
        $hour = now()->hour;
        $sapaan = match (true) {
            $hour < 11 => 'Selamat Pagi',
            $hour < 15 => 'Selamat Siang',
            $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        // Dashboard Petugas Ruangan: fokus penuh pada pengajuan barang & aduan kerusakan milik sendiri
        if (! $currentUser->isAdmin()) {
            $pengajuanSaya = Pengajuan::with(['barang', 'pemroses'])
                ->where('user_id', $currentUser->id)
                ->latest('tanggal_pengajuan')
                ->latest('id')
                ->get();

            $stats = [
                'total' => $pengajuanSaya->count(),
                'menunggu' => $pengajuanSaya->where('status', Pengajuan::STATUS_MENUNGGU)->count(),
                'disetujui' => $pengajuanSaya->where('status', Pengajuan::STATUS_DISETUJUI)->count(),
                'ditolak' => $pengajuanSaya->where('status', Pengajuan::STATUS_DITOLAK)->count(),
                'selesai' => $pengajuanSaya->where('status', Pengajuan::STATUS_SELESAI)->count(),
            ];

            $unreadUpdates = $pengajuanSaya
                ->where('is_read_by_user', false)
                ->where('status', '!=', Pengajuan::STATUS_MENUNGGU)
                ->values();

            return view('dashboard-petugas', compact(
                'sapaan',
                'pengajuanSaya',
                'stats',
                'unreadUpdates'
            ));
        }

        // Dashboard Eksekutif (Khusus Super Admin & Admin / Kepala RT)
        $currentYear = now()->year;
        // Tahun otomatis: dari tahun data pertama sampai tahun berjalan (tahun baru muncul sendiri).
        $firstDate = Barang::query()->min('tanggal_catat');
        $firstYear = $firstDate ? min((int) substr((string) $firstDate, 0, 4), $currentYear) : $currentYear;
        $tahunOptions = range($currentYear, $firstYear);

        $filterTahun = $request->string('tahun', 'semua')->toString();
        $filterPeriode = $request->string('periode', 'setahun')->toString();
        $filterKategori = $request->string('kategori')->toString();
        $filterKondisi = $request->string('kondisi')->toString();

        $baseQuery = Barang::query()
            ->filterKategori($filterKategori)
            ->filterKondisi($filterKondisi);

        if ($filterTahun !== 'semua' && ctype_digit($filterTahun)) {
            $baseQuery->whereYear('tanggal_catat', (int) $filterTahun);
        }

        if (in_array($filterPeriode, ['q1', 'q2', 'q3', 'q4'], true)) {
            $months = match ($filterPeriode) {
                'q1' => [1, 2, 3],
                'q2' => [4, 5, 6],
                'q3' => [7, 8, 9],
                'q4' => [10, 11, 12],
            };
            $baseQuery->whereIn(DB::raw('MONTH(tanggal_catat)'), $months);
        } elseif (preg_match('/^(0[1-9]|1[0-2])$/', $filterPeriode)) {
            $baseQuery->whereMonth('tanggal_catat', (int) $filterPeriode);
        }

        // Fallback portabel untuk driver SQLite di unit test (karena SQLite tidak punya fungsi MONTH())
        if (DB::getDriverName() === 'sqlite' && in_array($filterPeriode, ['q1', 'q2', 'q3', 'q4'], true)) {
            $baseQuery = Barang::query()
                ->filterKategori($filterKategori)
                ->filterKondisi($filterKondisi);
            if ($filterTahun !== 'semua' && ctype_digit($filterTahun)) {
                $baseQuery->whereYear('tanggal_catat', (int) $filterTahun);
            }
            $monthStrings = match ($filterPeriode) {
                'q1' => ['01', '02', '03'],
                'q2' => ['04', '05', '06'],
                'q3' => ['07', '08', '09'],
                'q4' => ['10', '11', '12'],
            };
            $baseQuery->whereIn(DB::raw("strftime('%m', tanggal_catat)"), $monthStrings);
        }

        $totalBarang = (clone $baseQuery)->count();
        $totalUnit = (int) (clone $baseQuery)->sum('jumlah');
        $totalRuangan = (clone $baseQuery)->distinct('lokasi_ruangan')->count('lokasi_ruangan');

        $kondisiCounts = (clone $baseQuery)
            ->select('kondisi', DB::raw('COUNT(*) as total_item'), DB::raw('SUM(jumlah) as total_unit'))
            ->groupBy('kondisi')
            ->get()
            ->keyBy('kondisi');

        $ringkasanKondisi = [];
        foreach (Barang::KONDISI_LIST as $knd) {
            $item = (int) ($kondisiCounts->get($knd)?->total_item ?? 0);
            $unit = (int) ($kondisiCounts->get($knd)?->total_unit ?? 0);
            $ringkasanKondisi[$knd] = [
                'item' => $item,
                'unit' => $unit,
                'persen' => $totalBarang > 0 ? round(($item / $totalBarang) * 100, 1) : 0,
            ];
        }

        $persenLayak = $ringkasanKondisi['Baik']['persen'];
        $totalPerhatian = $ringkasanKondisi['Perlu Perbaikan']['item'] + $ringkasanKondisi['Rusak']['item'];

        $kategoriList = Kategori::getAllNames();
        $kategoriRaw = (clone $baseQuery)
            ->select('kategori', DB::raw('COUNT(*) as total_item'), DB::raw('SUM(jumlah) as total_unit'))
            ->groupBy('kategori')
            ->get()
            ->keyBy('kategori');

        $ringkasanKategori = collect($kategoriList)->map(function (string $kategori) use ($kategoriRaw, $totalBarang): array {
            $item = (int) ($kategoriRaw->get($kategori)?->total_item ?? 0);
            $unit = (int) ($kategoriRaw->get($kategori)?->total_unit ?? 0);
            $persen = $totalBarang > 0 ? round(($item / $totalBarang) * 100, 1) : 0;

            return [
                'nama' => $kategori,
                'item' => $item,
                'unit' => $unit,
                'persen' => $persen,
            ];
        });

        $allFiltered = (clone $baseQuery)->get([
            'lokasi_ruangan',
            'kondisi',
            'jumlah',
            'tanggal_catat',
            'kategori',
        ]);

        $ringkasanRuangan = $allFiltered
            ->groupBy('lokasi_ruangan')
            ->map(function ($group, string $lokasi): array {
                $itemCount = $group->count();
                $unitCount = (int) $group->sum('jumlah');
                $baikCount = $group->where('kondisi', 'Baik')->count();
                $perbaikanCount = $group->where('kondisi', 'Perlu Perbaikan')->count();
                $rusakCount = $group->where('kondisi', 'Rusak')->count();
                $persenBaik = $itemCount > 0 ? round(($baikCount / $itemCount) * 100, 1) : 0;

                $statusTone = match (true) {
                    $rusakCount > 0 => 'danger',
                    $perbaikanCount > 0 => 'warning',
                    default => 'success',
                };

                $statusLabel = match ($statusTone) {
                    'danger' => 'Ada Rusak',
                    'warning' => 'Perlu Servis',
                    default => 'Layak Pakai',
                };

                return [
                    'lokasi' => $lokasi,
                    'item' => $itemCount,
                    'unit' => $unitCount,
                    'baik' => $baikCount,
                    'perbaikan' => $perbaikanCount,
                    'rusak' => $rusakCount,
                    'persen_baik' => $persenBaik,
                    'tone' => $statusTone,
                    'label' => $statusLabel,
                ];
            })
            ->sortByDesc(fn (array $r) => ($r['rusak'] * 1000) + ($r['perbaikan'] * 100) + $r['unit'])
            ->values();

        // Tren Pencatatan 6 Bulan Terakhir
        $trendLabels = [];
        $trendItems = [];
        $trendUnits = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->startOfMonth()->subMonths($i);
            $ym = $monthDate->format('Y-m');
            $monthItems = $allFiltered->filter(fn ($b) => $b->tanggal_catat?->format('Y-m') === $ym);
            $trendLabels[] = $monthDate->translatedFormat('M Y');
            $trendItems[] = $monthItems->count();
            $trendUnits[] = (int) $monthItems->sum('jumlah');
        }

        $bulanIniCount = $allFiltered->filter(
            fn ($b) => $b->tanggal_catat?->format('Y-m') === now()->format('Y-m')
        )->count();

        $kategoriTerbanyak = $ringkasanKategori->sortByDesc('unit')->first();

        $barangTerbaru = (clone $baseQuery)
            ->with('pencatat')
            ->latest('tanggal_catat')
            ->latest('id')
            ->limit(6)
            ->get();

        $totalPetugasAktif = User::where('is_active', true)
            ->when(! $currentUser->isSuperAdmin(), fn ($q) => $q->where('role', '!=', User::ROLE_SUPER_ADMIN))
            ->count();

        // Statistik Command Center Tiket Pengajuan untuk Admin RT
        $tiketMenunggu = Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)->count();
        $tiketDisetujui = Pengajuan::where('status', Pengajuan::STATUS_DISETUJUI)->count();
        $tiketSelesai = Pengajuan::where('status', Pengajuan::STATUS_SELESAI)->count();
        $tiketDiproses = $tiketDisetujui + $tiketSelesai;

        $pengajuanMenungguTerbaru = Pengajuan::with(['pemohon', 'barang'])
            ->where('status', Pengajuan::STATUS_MENUNGGU)
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->limit(5)
            ->get();

        $periodeOptions = self::PERIODE_OPTIONS;

        return view('dashboard', compact(
            'totalBarang',
            'totalUnit',
            'totalRuangan',
            'totalPerhatian',
            'persenLayak',
            'bulanIniCount',
            'kategoriTerbanyak',
            'ringkasanKondisi',
            'ringkasanKategori',
            'ringkasanRuangan',
            'trendLabels',
            'trendItems',
            'trendUnits',
            'barangTerbaru',
            'totalPetugasAktif',
            'tiketMenunggu',
            'tiketDisetujui',
            'tiketSelesai',
            'tiketDiproses',
            'pengajuanMenungguTerbaru',
            'kategoriList',
            'tahunOptions',
            'periodeOptions',
            'filterTahun',
            'filterPeriode',
            'filterKategori',
            'filterKondisi',
            'sapaan'
        ));
    }
}
