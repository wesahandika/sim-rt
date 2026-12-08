<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Barang;
use App\Models\Jabatan;
use App\Models\Kategori;
use App\Models\Pengajuan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultKategoris = [
            ['nama_kategori' => 'Elektronik', 'kode_prefix' => 'ELK', 'keterangan' => 'AC, TV display, kipas angin, perangkat elektronik operasional'],
            ['nama_kategori' => 'Furnitur', 'kode_prefix' => 'FRN', 'keterangan' => 'Kursi tunggu, lemari arsip, meja kerja, rak ruangan'],
            ['nama_kategori' => 'Alat Kebersihan', 'kode_prefix' => 'KBR', 'keterangan' => 'Floor polisher, troli janitor, vacuum cleaner, alat pel'],
            ['nama_kategori' => 'Perlengkapan Umum', 'kode_prefix' => 'UMM', 'keterangan' => 'Dispenser, tempat sampah medis/non-medis, perlengkapan harian'],
            ['nama_kategori' => 'Lainnya', 'kode_prefix' => 'LNY', 'keterangan' => 'Perlengkapan operasional umum lainnya di luar kategori utama'],
        ];

        foreach ($defaultKategoris as $kat) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $kat['nama_kategori']],
                $kat
            );
        }

        Role::updateOrCreate(
            ['slug' => User::ROLE_ADMIN],
            ['label' => 'Admin / Kepala RT', 'access_level' => User::ROLE_ADMIN, 'is_system' => true]
        );
        Role::updateOrCreate(
            ['slug' => User::ROLE_PETUGAS],
            ['label' => 'Petugas RT', 'access_level' => User::ROLE_PETUGAS, 'is_system' => true]
        );

        foreach (Jabatan::DEFAULT_LIST as $namaJabatan) {
            Jabatan::firstOrCreate(['nama_jabatan' => $namaJabatan]);
        }

        AppSetting::firstOrCreate(['key' => 'institution_name'], ['value' => 'BAGIAN RUMAH TANGGA']);
        AppSetting::firstOrCreate(['key' => 'institution_subtitle'], ['value' => 'SIM-RT Inventaris RS']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@simrt.rsud.id'],
            [
                'name' => 'Hendra Kusuma, S.E.',
                'password' => 'password123',
                'role' => User::ROLE_SUPER_ADMIN,
                'jabatan' => 'Super Administrator (Owner)',
                'no_hp' => '0812-8800-1001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $petugas1 = User::updateOrCreate(
            ['email' => 'petugas@simrt.rsud.id'],
            [
                'name' => 'Rina Wulandari',
                'password' => 'password123',
                'role' => User::ROLE_PETUGAS,
                'jabatan' => 'Petugas Inventaris RT',
                'no_hp' => '0813-8800-1002',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $petugas2 = User::updateOrCreate(
            ['email' => 'budi.rt@simrt.rsud.id'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
                'jabatan' => 'Admin / Kepala Bagian RT',
                'no_hp' => '0856-8800-1003',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $items = [
            [
                'kode_barang' => 'RT-ELK-0001',
                'nama_barang' => 'AC Split Daikin 2 PK',
                'kategori' => 'Elektronik',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Poli Penyakit Dalam Lt. 2',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(14)->toDateString(),
                'catatan' => 'Servis cuci AC rutin terjadwal setiap 3 bulan. Remote lengkap di meja perawat.',
                'user_id' => $petugas1->id,
                'accent' => [13, 148, 136],
            ],
            [
                'kode_barang' => 'RT-FRN-0001',
                'nama_barang' => 'Kursi Tunggu Pasien Stainless 4 Dudukan',
                'kategori' => 'Furnitur',
                'jumlah' => 6,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Ruang Tunggu Pendaftaran Rawat Jalan',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(12)->toDateString(),
                'catatan' => 'Rangka stainless kokoh, karet kaki lengkap dan tidak goyang.',
                'user_id' => $petugas1->id,
                'accent' => [37, 99, 235],
            ],
            [
                'kode_barang' => 'RT-KBR-0001',
                'nama_barang' => 'Mesin Floor Polisher Krisbow 17 Inch',
                'kategori' => 'Alat Kebersihan',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Gudang Bagian Rumah Tangga Lt. 1',
                'kondisi' => 'Perlu Perbaikan',
                'tanggal_catat' => now()->subDays(10)->toDateString(),
                'catatan' => 'Kabel power mulai terkelupas di pangkal steker, perlu penggantian kabel sebelum dipakai lagi.',
                'user_id' => $petugas2->id,
                'accent' => [217, 119, 6],
            ],
            [
                'kode_barang' => 'RT-ELK-0002',
                'nama_barang' => 'TV LED LG 43 Inch Display Antrean',
                'kategori' => 'Elektronik',
                'jumlah' => 3,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Loket Farmasi & Pendaftaran IGD',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(9)->toDateString(),
                'catatan' => 'Terpasang pada bracket dinding, terhubung ke PC antrean SIMRS.',
                'user_id' => $admin->id,
                'accent' => [13, 148, 136],
            ],
            [
                'kode_barang' => 'RT-UMM-0001',
                'nama_barang' => 'Dispenser Air Galon Bawah Sharp',
                'kategori' => 'Perlengkapan Umum',
                'jumlah' => 4,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Nurse Station Rawat Inap Melati Lt. 3',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(7)->toDateString(),
                'catatan' => 'Pemanas dan pendingin berfungsi normal. Galon diganti rutin oleh tim RT.',
                'user_id' => $petugas1->id,
                'accent' => [14, 116, 144],
            ],
            [
                'kode_barang' => 'RT-FRN-0002',
                'nama_barang' => 'Lemari Arsip Besi Pintu Kaca Sliding',
                'kategori' => 'Furnitur',
                'jumlah' => 5,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Ruang Tata Usaha & Rekam Medis',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(6)->toDateString(),
                'catatan' => 'Kunci cadangan disimpan di laci kepala ruangan. Kapasitas 4 rak per lemari.',
                'user_id' => $admin->id,
                'accent' => [37, 99, 235],
            ],
            [
                'kode_barang' => 'RT-KBR-0002',
                'nama_barang' => 'Troli Janitor Kebersihan 3 Susun',
                'kategori' => 'Alat Kebersihan',
                'jumlah' => 4,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Koridor Rawat Inap Anggrek Lt. 4',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(5)->toDateString(),
                'catatan' => 'Dilengkapi kantong linen kuning, ember peras pel, dan penjepit sapu.',
                'user_id' => $petugas2->id,
                'accent' => [5, 150, 105],
            ],
            [
                'kode_barang' => 'RT-ELK-0003',
                'nama_barang' => 'Kipas Angin Dinding Panasonic 16 Inch',
                'kategori' => 'Elektronik',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Ruang Tunggu Laboratorium',
                'kondisi' => 'Rusak',
                'tanggal_catat' => now()->subDays(4)->toDateString(),
                'catatan' => 'Motor penggerak mati total setelah pemakaian jangka panjang. Diajukan penghapusan / pengadaan baru.',
                'user_id' => $petugas2->id,
                'accent' => [220, 38, 38],
            ],
            [
                'kode_barang' => 'RT-UMM-0002',
                'nama_barang' => 'Tempat Sampah Medis & Non-Medis Injak 50L',
                'kategori' => 'Perlengkapan Umum',
                'jumlah' => 12,
                'satuan' => 'Set',
                'lokasi_ruangan' => 'IGD & Selasar Poli Umum',
                'kondisi' => 'Baik',
                'tanggal_catat' => now()->subDays(2)->toDateString(),
                'catatan' => '1 set terdiri dari tong kuning (infeksius) dan hitam (domestik). Pedal injak lancar.',
                'user_id' => $petugas1->id,
                'accent' => [14, 116, 144],
            ],
            [
                'kode_barang' => 'RT-LNY-0001',
                'nama_barang' => 'Tenda Lipat Operasional 3x3 Meter',
                'kategori' => 'Lainnya',
                'jumlah' => 2,
                'satuan' => 'Set',
                'lokasi_ruangan' => 'Area Parkir Belakang / Gudang Logistik RT',
                'kondisi' => 'Perlu Perbaikan',
                'tanggal_catat' => now()->subDays(1)->toDateString(),
                'catatan' => 'Salah satu engsel rangka besi sedikit bengkok dan terpal sudut kanan robek 10 cm.',
                'user_id' => $admin->id,
                'accent' => [124, 58, 237],
            ],
        ];

        foreach ($items as $item) {
            $accent = $item['accent'];
            unset($item['accent']);

            $photoPath = 'barang/seed/'.strtolower($item['kode_barang']).'.png';
            $this->generateSeedImage(
                $photoPath,
                $item['kode_barang'],
                $item['nama_barang'],
                $item['kategori'],
                $item['lokasi_ruangan'],
                $item['kondisi'],
                $accent
            );

            $item['foto_barang'] = $photoPath;
            $item['updated_by'] = $item['user_id'];

            Barang::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );
        }

        // Seed 5 contoh tiket pengajuan barang & aduan kerusakan siap demo
        $acBarang = Barang::where('kode_barang', 'RT-ELK-0001')->first();
        $kursiBarang = Barang::where('kode_barang', 'RT-FRN-0001')->first();
        $dispenserBarang = Barang::where('kode_barang', 'RT-UMM-0001')->first();
        $sampahBarang = Barang::where('kode_barang', 'RT-UMM-0002')->first();

        $samplePengajuans = [
            [
                'kode_tiket' => 'REQ-202612-0001',
                'user_id' => $petugas1->id,
                'barang_id' => $sampahBarang?->id,
                'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
                'nama_barang' => $sampahBarang?->nama_barang ?? 'Tempat Sampah Medis & Non-Medis Injak 50L',
                'jumlah' => 2,
                'satuan' => 'Set',
                'lokasi_ruangan' => 'Poli Anak Lt. 2',
                'tanggal_pengajuan' => now()->subDays(1)->toDateString(),
                'keterangan' => 'Dibutuhkan tambahan 2 set tempat sampah injak untuk ruang tunggu dan ruang tindakan Poli Anak.',
                'foto_bukti' => $sampahBarang?->foto_barang,
                'status' => Pengajuan::STATUS_MENUNGGU,
                'is_read_by_user' => true,
            ],
            [
                'kode_tiket' => 'ADU-202612-0001',
                'user_id' => $petugas1->id,
                'barang_id' => $acBarang?->id,
                'jenis_pengajuan' => Pengajuan::JENIS_ADUAN,
                'nama_barang' => $acBarang?->nama_barang ?? 'AC Split Daikin 2 PK',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Poli Penyakit Dalam Lt. 2',
                'tanggal_pengajuan' => now()->toDateString(),
                'keterangan' => 'AC kurang dingin dan menetes air dari unit indoor sejak pagi. Mohon pengecekan teknisi RT.',
                'foto_bukti' => $acBarang?->foto_barang,
                'status' => Pengajuan::STATUS_MENUNGGU,
                'is_read_by_user' => true,
            ],
            [
                'kode_tiket' => 'REQ-202612-0002',
                'user_id' => $petugas1->id,
                'barang_id' => $dispenserBarang?->id,
                'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
                'nama_barang' => $dispenserBarang?->nama_barang ?? 'Dispenser Air Galon Bawah Sharp',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Nurse Station Rawat Inap Melati Lt. 3',
                'tanggal_pengajuan' => now()->subDays(3)->toDateString(),
                'keterangan' => 'Permintaan 1 unit dispenser cadangan untuk ruang jaga perawat shift malam.',
                'foto_bukti' => $dispenserBarang?->foto_barang,
                'status' => Pengajuan::STATUS_DISETUJUI,
                'jumlah_disetujui' => 1,
                'catatan_admin' => 'Disetujui 1 unit. Barang sudah siap di Gudang RT Lt. 1, silakan diambil atau tunggu antar tim RT sore ini.',
                'processed_by' => $petugas2->id,
                'processed_at' => now()->subDays(2),
                'is_read_by_user' => false,
            ],
            [
                'kode_tiket' => 'REQ-202612-0003',
                'user_id' => $petugas1->id,
                'barang_id' => null,
                'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
                'nama_barang' => 'Sofa Tamu Kulit 3 Dudukan',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Ruang Istirahat Poli Umum',
                'tanggal_pengajuan' => now()->subDays(5)->toDateString(),
                'keterangan' => 'Permintaan penggantian kursi dengan sofa tamu.',
                'foto_bukti' => null,
                'status' => Pengajuan::STATUS_DITOLAK,
                'catatan_admin' => 'Anggaran pengadaan furnitur baru triwulan ini sudah dialokasikan untuk ruang tunggu pasien. Dapat diajukan ulang pada periode berikutnya.',
                'processed_by' => $petugas2->id,
                'processed_at' => now()->subDays(4),
                'is_read_by_user' => true,
            ],
            [
                'kode_tiket' => 'REQ-202612-0004',
                'user_id' => $petugas1->id,
                'barang_id' => $kursiBarang?->id,
                'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
                'nama_barang' => $kursiBarang?->nama_barang ?? 'Kursi Tunggu Pasien Stainless 4 Dudukan',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'lokasi_ruangan' => 'Ruang Tunggu Pendaftaran Rawat Jalan',
                'tanggal_pengajuan' => now()->subDays(8)->toDateString(),
                'keterangan' => 'Tambahan kursi tunggu karena antrean pagi meningkat.',
                'foto_bukti' => $kursiBarang?->foto_barang,
                'status' => Pengajuan::STATUS_SELESAI,
                'jumlah_disetujui' => 2,
                'catatan_admin' => 'Sudah dikirim dan terpasang oleh tim RT.',
                'processed_by' => $petugas2->id,
                'processed_at' => now()->subDays(7),
                'confirmed_at' => now()->subDays(6),
                'is_read_by_user' => true,
            ],
        ];

        foreach ($samplePengajuans as $p) {
            Pengajuan::updateOrCreate(
                ['kode_tiket' => $p['kode_tiket']],
                $p
            );
        }
    }

    /**
     * Membuat gambar PNG valid yang rapi di public storage agar siap didemo tanpa broken image.
     *
     * @param  array{0:int,1:int,2:int}  $accent
     */
    private function generateSeedImage(
        string $relativePath,
        string $kode,
        string $nama,
        string $kategori,
        string $lokasi,
        string $kondisi,
        array $accent
    ): void {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 800;
        $height = 560;
        $img = imagecreatetruecolor($width, $height);
        imagealphablending($img, true);

        $bgLight = imagecolorallocate($img, 244, 248, 250);
        $white = imagecolorallocate($img, 255, 255, 255);
        $border = imagecolorallocate($img, 214, 228, 235);
        $primary = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
        $primarySoft = imagecolorallocate(
            $img,
            min(255, $accent[0] + 185),
            min(255, $accent[1] + 185),
            min(255, $accent[2] + 185)
        );
        $dark = imagecolorallocate($img, 15, 23, 42);
        $muted = imagecolorallocate($img, 100, 116, 139);

        $kondisiColor = match ($kondisi) {
            'Baik' => imagecolorallocate($img, 22, 163, 74),
            'Perlu Perbaikan' => imagecolorallocate($img, 217, 119, 6),
            default => imagecolorallocate($img, 220, 38, 38),
        };

        // Latar belakang lembut
        imagefilledrectangle($img, 0, 0, $width, $height, $bgLight);

        // Kartu utama putih
        imagefilledrectangle($img, 36, 36, $width - 36, $height - 36, $white);
        imagerectangle($img, 36, 36, $width - 36, $height - 36, $border);

        // Header strip warna kategori
        imagefilledrectangle($img, 36, 36, $width - 36, 128, $primary);

        // Area ilustrasi simbolik di tengah
        imagefilledrectangle($img, 70, 158, 260, 348, $primarySoft);
        imagerectangle($img, 70, 158, 260, 348, $border);

        // Bentuk ikon minimalis kotak aset / palang rumah sakit
        imagefilledrectangle($img, 132, 200, 198, 306, $primary);
        imagefilledrectangle($img, 112, 228, 218, 278, $primary);
        imagefilledrectangle($img, 156, 214, 174, 292, $white);
        imagefilledrectangle($img, 126, 244, 204, 262, $white);

        // Badge kondisi di kanan bawah kartu
        imagefilledrectangle($img, 70, 448, 310, 494, $kondisiColor);

        $fontBold = $this->findSystemFont(true);
        $fontRegular = $this->findSystemFont(false);

        if ($fontBold && $fontRegular) {
            imagettftext($img, 15, 0, 66, 76, $white, $fontBold, 'SIM-RT  |  DOKUMENTASI BARANG RUMAH TANGGA');
            imagettftext($img, 12, 0, 66, 106, $white, $fontRegular, 'RSUD Cengkareng - Inventaris Operasional');

            imagettftext($img, 13, 0, 292, 186, $primary, $fontBold, strtoupper($kategori).'   •   '.$kode);

            $wrappedNama = wordwrap($nama, 28, "\n");
            $lines = explode("\n", $wrappedNama);
            $y = 228;
            foreach (array_slice($lines, 0, 3) as $line) {
                imagettftext($img, 21, 0, 292, $y, $dark, $fontBold, $line);
                $y += 34;
            }

            imagettftext($img, 13, 0, 292, 344, $muted, $fontRegular, 'Lokasi: '.$lokasi);
            imagettftext($img, 13, 0, 88, 477, $white, $fontBold, 'KONDISI: '.strtoupper($kondisi));
            imagettftext($img, 11, 0, 490, 477, $muted, $fontRegular, 'Foto Contoh Siap Demo');
        } else {
            imagestring($img, 5, 66, 60, 'SIM-RT | DOKUMENTASI BARANG RUMAH TANGGA', $white);
            imagestring($img, 3, 66, 92, 'Inventaris Operasional Rumah Sakit', $white);
            imagestring($img, 4, 292, 172, strtoupper($kategori).' - '.$kode, $primary);
            imagestring($img, 5, 292, 214, substr($nama, 0, 40), $dark);
            imagestring($img, 3, 292, 260, 'Lokasi: '.substr($lokasi, 0, 46), $muted);
            imagestring($img, 4, 86, 462, 'KONDISI: '.strtoupper($kondisi), $white);
        }

        ob_start();
        imagepng($img, null, 6);
        $pngBinary = ob_get_clean();
        imagedestroy($img);

        if ($pngBinary !== false) {
            Storage::disk('public')->put($relativePath, $pngBinary);
        }
    }

    private function findSystemFont(bool $bold): ?string
    {
        $candidates = $bold
            ? [
                'C:\\Windows\\Fonts\\segoeuib.ttf',
                'C:\\Windows\\Fonts\\arialbd.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            ]
            : [
                'C:\\Windows\\Fonts\\segoeui.ttf',
                'C:\\Windows\\Fonts\\arial.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}
