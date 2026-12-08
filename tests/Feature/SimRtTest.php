<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimRtTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Hendra Kusuma, S.E.',
            'email' => 'superadmin@test.local',
            'password' => 'password123',
            'role' => User::ROLE_SUPER_ADMIN,
            'jabatan' => 'Super Administrator (Owner)',
            'is_active' => true,
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'admin@test.local',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'jabatan' => 'Admin / Kepala RT',
            'is_active' => true,
        ]);
    }

    private function createPetugas(string $email = 'petugas@test.local', string $name = 'Rina Wulandari'): User
    {
        return User::factory()->create([
            'name' => $name,
            'email' => $email,
            'password' => 'password123',
            'role' => User::ROLE_PETUGAS,
            'jabatan' => 'Perawat',
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/pengajuan')->assertRedirect(route('login'));
        $this->get('/barang')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('SIM-RT');
    }

    public function test_multi_user_login_and_inactive_user_blocked(): void
    {
        $petugas = $this->createPetugas();

        $this->post('/login', [
            'email' => $petugas->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $petugas->email,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($petugas);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $inactive = User::factory()->create([
            'email' => 'nonaktif@test.local',
            'password' => 'password123',
            'role' => User::ROLE_PETUGAS,
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_command_center_for_admin_vs_personal_home_for_petugas(): void
    {
        $admin = $this->createAdmin();
        $petugas = $this->createPetugas();

        $barang = Barang::create([
            'kode_barang' => 'RT-ELK-0001',
            'nama_barang' => 'AC Split IGD',
            'kategori' => 'Elektronik',
            'jumlah' => 2,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'IGD',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        Pengajuan::create([
            'kode_tiket' => 'REQ-202612-0001',
            'user_id' => $petugas->id,
            'barang_id' => $barang->id,
            'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
            'nama_barang' => 'AC Split IGD',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Poli Anak',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Kebutuhan poli anak',
            'status' => Pengajuan::STATUS_MENUNGGU,
        ]);

        // Petugas hanya melihat Beranda Petugas Ruangan & pengajuannya sendiri
        $this->actingAs($petugas)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Beranda Petugas Ruangan')
            ->assertSee('Buat Pengajuan')
            ->assertSee('REQ-202612-0001')
            ->assertDontSee('btnModeTv')
            ->assertDontSee('Master Kategori')
            ->assertDontSee('Kelola Pengguna');

        // Admin melihat Dashboard Command Center lengkap dengan 5 pengajuan terbaru & filter periode
        $this->actingAs($admin)
            ->get(route('dashboard', ['tahun' => (string) now()->year, 'periode' => 'q4']))
            ->assertOk()
            ->assertSee('5 Pengajuan Terbaru Menunggu Tindakan')
            ->assertSee('REQ-202612-0001')
            ->assertSee('Mode TV')
            ->assertSee('Triwulan I');
    }

    public function test_admin_can_crud_barang_with_auto_kode_photo_search_and_label(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $photo = UploadedFile::fake()->image('ac-ruangan.jpg', 640, 480);

        $this->actingAs($admin)->post(route('barang.store'), [
            'kode_barang' => '',
            'nama_barang' => 'AC Split Poli Anak',
            'kategori' => 'Elektronik',
            'jumlah' => 5,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Poli Anak Lt. 2',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'catatan' => 'Baru dipasang dan dingin normal.',
            'foto_barang' => $photo,
        ])->assertRedirect(route('barang.index'));

        $barang = Barang::firstOrFail();
        $oldPhoto = $barang->foto_barang;
        $this->assertStringStartsWith('RT-ELK-', $barang->kode_barang);
        Storage::disk('public')->assertExists($oldPhoto);

        // Search, Detail JSON, Label
        $this->actingAs($admin)
            ->get(route('barang.index', ['search' => 'Poli Anak']))
            ->assertOk()
            ->assertSee('AC Split Poli Anak');

        $this->actingAs($admin)
            ->getJson(route('barang.show', $barang))
            ->assertOk()
            ->assertJsonPath('nama_barang', 'AC Split Poli Anak');

        $this->actingAs($admin)
            ->get(route('barang.label', $barang))
            ->assertOk()
            ->assertSee($barang->kode_barang);

        // Update & replace photo
        $newPhoto = UploadedFile::fake()->image('baru.png');
        $this->actingAs($admin)->put(route('barang.update', $barang), [
            'kode_barang' => $barang->kode_barang,
            'nama_barang' => 'AC Split Poli Anak 2PK',
            'kategori' => 'Elektronik',
            'jumlah' => 6,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Poli Anak Lt. 2',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'foto_barang' => $newPhoto,
        ])->assertRedirect(route('barang.index'));

        $barang->refresh();
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($barang->foto_barang);

        // Delete & cleanup photo
        $currentPhoto = $barang->foto_barang;
        $this->actingAs($admin)->delete(route('barang.destroy', $barang))->assertRedirect(route('barang.index'));
        $this->assertDatabaseMissing('barangs', ['id' => $barang->id]);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_petugas_is_strictly_blocked_from_master_inventory_and_admin_menus(): void
    {
        $admin = $this->createAdmin();
        $petugas = $this->createPetugas();

        $barang = Barang::create([
            'kode_barang' => 'RT-UMM-0099',
            'nama_barang' => 'Dispenser',
            'kategori' => 'Perlengkapan Umum',
            'jumlah' => 3,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Gudang RT',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        // Petugas TIDAK boleh akses Master Inventaris maupun menu Admin sama sekali
        $this->actingAs($petugas)->get(route('barang.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('barang.create'))->assertForbidden();
        $this->actingAs($petugas)->post(route('barang.store'), ['nama_barang' => 'Hack'])->assertForbidden();
        $this->actingAs($petugas)->get(route('barang.edit', $barang))->assertForbidden();
        $this->actingAs($petugas)->delete(route('barang.destroy', $barang))->assertForbidden();
        $this->actingAs($petugas)->get(route('kategori.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('pengajuan.admin.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('users.index'))->assertForbidden();
    }

    public function test_pengajuan_full_lifecycle_stock_deduction_damage_sync_and_anti_idor(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $petugas1 = $this->createPetugas('rina@test.local', 'Rina Wulandari');
        $petugas2 = $this->createPetugas('siti@test.local', 'Siti Rahma');

        $barangStok = Barang::create([
            'kode_barang' => 'RT-UMM-0100',
            'nama_barang' => 'Tempat Sampah Medis 50L',
            'kategori' => 'Perlengkapan Umum',
            'jumlah' => 5,
            'satuan' => 'Set',
            'lokasi_ruangan' => 'Gudang RT',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        $barangAc = Barang::create([
            'kode_barang' => 'RT-ELK-0100',
            'nama_barang' => 'AC Split Poli Dalam',
            'kategori' => 'Elektronik',
            'jumlah' => 2,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Poli Dalam',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        // 1. Petugas 1 membuat Pengajuan Permintaan Barang (dengan foto bukti)
        $this->actingAs($petugas1)->post(route('pengajuan.store'), [
            'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
            'barang_id' => $barangStok->id,
            'nama_barang' => $barangStok->nama_barang,
            'jumlah' => 3,
            'satuan' => 'Set',
            'lokasi_ruangan' => 'Poli Anak Lt. 2',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Butuh 3 set untuk ruang tunggu anak.',
            'foto_bukti' => UploadedFile::fake()->image('bukti1.jpg'),
        ])->assertRedirect(route('pengajuan.index'));

        $reqPermintaan = Pengajuan::where('jenis_pengajuan', Pengajuan::JENIS_PERMINTAAN)->firstOrFail();
        $this->assertSame(Pengajuan::STATUS_MENUNGGU, $reqPermintaan->status);
        Storage::disk('public')->assertExists($reqPermintaan->foto_bukti);

        // 2. Anti-IDOR: Petugas 2 TIDAK boleh melihat, edit, hapus, atau konfirmasi pengajuan Petugas 1
        $this->actingAs($petugas2)->get(route('pengajuan.show', $reqPermintaan))->assertForbidden();
        $this->actingAs($petugas2)->get(route('pengajuan.edit', $reqPermintaan))->assertForbidden();
        $this->actingAs($petugas2)->delete(route('pengajuan.destroy', $reqPermintaan))->assertForbidden();

        // 3. Petugas 1 boleh mengedit pengajuannya selama masih Menunggu
        $this->actingAs($petugas1)->put(route('pengajuan.update', $reqPermintaan), [
            'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
            'barang_id' => $barangStok->id,
            'nama_barang' => $barangStok->nama_barang,
            'jumlah' => 2,
            'satuan' => 'Set',
            'lokasi_ruangan' => 'Poli Anak Lt. 2',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Revisi jumlah menjadi 2 set saja.',
        ])->assertRedirect(route('pengajuan.index'));

        $this->assertSame(2, $reqPermintaan->fresh()->jumlah);

        // 4. Validasi anti stok minus: Admin mencoba menyetujui 10 padahal stok hanya 5 -> ditolak!
        $this->actingAs($admin)->post(route('pengajuan.approve', $reqPermintaan), [
            'jumlah_disetujui' => 10,
            'catatan_admin' => 'Coba melebihi stok',
        ])->assertSessionHasErrors('jumlah_disetujui');
        $this->assertSame(5, $barangStok->fresh()->jumlah);

        // 5. Admin menyetujui 2 set -> stok otomatis berkurang dari 5 menjadi 3 + flag notifikasi menyala
        $this->actingAs($admin)->post(route('pengajuan.approve', $reqPermintaan), [
            'jumlah_disetujui' => 2,
            'catatan_admin' => 'Silakan ambil di Gudang RT.',
        ])->assertRedirect(route('pengajuan.show', $reqPermintaan));

        $reqPermintaan->refresh();
        $this->assertSame(Pengajuan::STATUS_DISETUJUI, $reqPermintaan->status);
        $this->assertSame(2, $reqPermintaan->jumlah_disetujui);
        $this->assertFalse($reqPermintaan->is_read_by_user);
        $this->assertSame(3, $barangStok->fresh()->jumlah);

        // Setelah Disetujui, Petugas 1 tidak boleh edit/hapus lagi
        $this->actingAs($petugas1)->get(route('pengajuan.edit', $reqPermintaan))->assertForbidden();
        $this->actingAs($petugas1)->delete(route('pengajuan.destroy', $reqPermintaan))->assertForbidden();

        // 6. Petugas 1 melihat notifikasi di dashboard lalu klik Konfirmasi Diterima -> status Selesai
        $this->actingAs($petugas1)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pembaruan Status Pengajuan');

        $this->actingAs($petugas1)
            ->post(route('pengajuan.confirm', $reqPermintaan))
            ->assertRedirect();

        $reqPermintaan->refresh();
        $this->assertSame(Pengajuan::STATUS_SELESAI, $reqPermintaan->status);
        $this->assertNotNull($reqPermintaan->confirmed_at);

        // 7. Aduan Barang Rusak disetujui Admin -> kondisi barang otomatis berubah jadi Perlu Perbaikan!
        $aduan = Pengajuan::create([
            'kode_tiket' => 'ADU-202612-0099',
            'user_id' => $petugas1->id,
            'barang_id' => $barangAc->id,
            'jenis_pengajuan' => Pengajuan::JENIS_ADUAN,
            'nama_barang' => $barangAc->nama_barang,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Poli Dalam',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'AC bocor air dan tidak dingin',
            'status' => Pengajuan::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)->post(route('pengajuan.approve', $aduan), [
            'jumlah_disetujui' => 1,
            'catatan_admin' => 'Teknisi segera cek hari ini.',
        ])->assertRedirect(route('pengajuan.show', $aduan));

        $this->assertSame('Perlu Perbaikan', $barangAc->fresh()->kondisi);

        // Saat Admin menandai Aduan Rusak Selesai -> kondisi barang otomatis kembali Baik!
        $this->actingAs($admin)->post(route('pengajuan.complete', $aduan), [
            'kondisi_barang_akhir' => 'Baik',
            'catatan_admin' => 'AC sudah dicuci & freon ditambah, dingin normal.',
        ])->assertRedirect(route('pengajuan.show', $aduan));

        $this->assertSame(Pengajuan::STATUS_SELESAI, $aduan->fresh()->status);
        $this->assertSame('Baik', $barangAc->fresh()->kondisi);

        // Proteksi arsip: Admin biasa TIDAK boleh menghapus tiket yang sudah Selesai/Disetujui
        $this->actingAs($admin)->delete(route('pengajuan.destroy', $aduan))->assertForbidden();
        $this->assertDatabaseHas('pengajuans', ['id' => $aduan->id]);

        // Banner filter aktif muncul jelas di Pengajuan Masuk
        $this->actingAs($admin)
            ->get(route('pengajuan.admin.index', ['status' => 'Selesai']))
            ->assertOk()
            ->assertSee('Filter Aktif')
            ->assertSee('Tampilkan Semua');

        // 8. Tolak Pengajuan wajib mengisi Catatan Admin
        $pengajuanTolak = Pengajuan::create([
            'kode_tiket' => 'REQ-202612-0098',
            'user_id' => $petugas1->id,
            'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
            'nama_barang' => 'Sofa Mewah',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Ruang Tunggu',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Permintaan sofa',
            'status' => Pengajuan::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)->post(route('pengajuan.reject', $pengajuanTolak), [
            'catatan_admin' => '',
        ])->assertSessionHasErrors('catatan_admin');

        $this->actingAs($admin)->post(route('pengajuan.reject', $pengajuanTolak), [
            'catatan_admin' => 'Anggaran belum tersedia pada triwulan ini.',
        ])->assertRedirect(route('pengajuan.show', $pengajuanTolak));

        $this->assertSame(Pengajuan::STATUS_DITOLAK, $pengajuanTolak->fresh()->status);

        // 9. Ekspor CSV & Excel Pengajuan terfilter
        $csvRes = $this->actingAs($admin)->get(route('pengajuan.export.csv', ['status' => 'Ditolak']));
        $csvRes->assertOk();
        $csvBody = $csvRes->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvBody);
        $this->assertStringContainsString('Sofa Mewah', $csvBody);
        $this->assertStringNotContainsString('AC Split Poli Dalam', $csvBody);

        $xlsxRes = $this->actingAs($admin)->get(route('pengajuan.export.excel'));
        $xlsxRes->assertOk();
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($xlsxRes->baseResponse->getFile()->getPathname()) === true);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        $this->assertStringContainsString('fitToPage="1"', $sheetXml);
        $this->assertStringContainsString('Sofa Mewah', $sheetXml);
    }

    public function test_stealth_super_admin_and_admin_user_management(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $admin = $this->createAdmin();
        $petugas = $this->createPetugas();

        // Admin tidak boleh melihat, mengedit, mereset, atau menghapus Super Admin
        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Rina Wulandari')
            ->assertDontSee('Hendra Kusuma, S.E.')
            ->assertDontSee('superadmin@test.local');

        $this->actingAs($admin)->get(route('users.edit', $superAdmin))->assertNotFound();
        $this->actingAs($admin)->post(route('users.reset-password', $superAdmin))->assertNotFound();
        $this->actingAs($admin)->delete(route('users.destroy', $superAdmin))->assertNotFound();

        // Admin reset password petugas ke 12345
        $this->actingAs($admin)->post(route('users.reset-password', $petugas))->assertRedirect();
        $this->post('/logout');
        $this->post('/login', ['email' => $petugas->email, 'password' => '12345'])->assertRedirect(route('dashboard'));
        $this->post('/logout');

        // Super Admin melihat semua akun termasuk Logo & Wallpaper
        $this->actingAs($superAdmin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Hendra Kusuma, S.E.')
            ->assertSee('Logo Resmi Fasilitas Kesehatan')
            ->assertSee('Wallpaper Halaman Login');
    }

    public function test_admin_csv_and_excel_export_inventory_work_cleanly(): void
    {
        $admin = $this->createAdmin();

        Barang::create([
            'kode_barang' => 'RT-ELK-0500',
            'nama_barang' => 'Kipas Angin IGD',
            'kategori' => 'Elektronik',
            'jumlah' => 2,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'IGD',
            'kondisi' => 'Rusak',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        $csvRes = $this->actingAs($admin)->get(route('barang.export.csv', ['kondisi' => 'Rusak']));
        $csvRes->assertOk();
        $this->assertStringContainsString('Kipas Angin IGD', $csvRes->streamedContent());

        $xlsxRes = $this->actingAs($admin)->get(route('barang.export.excel'));
        $xlsxRes->assertOk();
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($xlsxRes->baseResponse->getFile()->getPathname()) === true);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        $this->assertStringContainsString('fitToPage="1"', $sheetXml);
        $this->assertStringContainsString('Kipas Angin IGD', $sheetXml);
    }

    public function test_master_kategori_jabatan_role_and_branding_work(): void
    {
        Storage::fake('public');
        $superAdmin = $this->createSuperAdmin();
        $admin = $this->createAdmin();

        // Kategori CRUD
        $this->actingAs($admin)
            ->postJson(route('kategori.store'), ['nama_kategori' => 'Linen & Kasur', 'kode_prefix' => 'LIN 01'])
            ->assertCreated()
            ->assertJsonPath('kategori.kode_prefix', 'LIN01');

        // Jabatan CRUD
        $jabId = $this->actingAs($admin)
            ->postJson(route('jabatan.store'), ['nama_jabatan' => 'Perawat IGD'])
            ->assertCreated()
            ->json('jabatan.id');
        $this->actingAs($admin)->deleteJson(route('jabatan.destroy', $jabId))->assertOk();

        // Role CRUD
        $roleId = $this->actingAs($admin)
            ->postJson(route('roles.store'), ['label' => 'Kepala Ruangan', 'access_level' => User::ROLE_PETUGAS])
            ->assertCreated()
            ->json('role.id');
        $this->actingAs($admin)->deleteJson(route('roles.destroy', $roleId))->assertOk();

        // Logo & Wallpaper eksklusif Super Admin
        $this->actingAs($admin)->post(route('settings.logo.update'), ['institution_name' => 'Test'])->assertForbidden();
        $this->actingAs($admin)->post(route('settings.wallpaper.update'), ['wallpaper' => UploadedFile::fake()->image('w.jpg')])->assertForbidden();

        $this->actingAs($superAdmin)->post(route('settings.logo.update'), [
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'institution_name' => 'RSUD CENGKARENG',
        ])->assertRedirect(route('users.index'));
        $this->assertSame('RSUD CENGKARENG', AppSetting::institutionName());

        $this->actingAs($superAdmin)->post(route('settings.wallpaper.update'), [
            'wallpaper' => UploadedFile::fake()->image('wp.jpg', 1280, 720),
        ])->assertRedirect(route('users.index'));
        $this->assertNotNull(AppSetting::getValue('login_wallpaper'));
    }

    public function test_security_timeout_fallback_throttle_and_self_password_change(): void
    {
        $admin = $this->createAdmin();
        $petugas = $this->createPetugas();

        // Security headers & login bersih tanpa kotak demo
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Akun Demo Siap Uji')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // Background asset Chrome TIDAK boleh logout user
        $this->actingAs($admin)->get('/.well-known/appspecific/com.chrome.devtools.json')->assertNotFound();
        $this->assertAuthenticatedAs($admin);

        // URL halaman asing (/admin) langsung tendang keluar & logout
        $this->actingAs($admin)->withHeader('Accept', 'text/html')->get('/admin')->assertRedirect(route('login'));
        $this->assertGuest();

        // Auto-logout setelah 30 menit tidak aktif
        $this->actingAs($admin)
            ->withSession(['last_activity_timestamp' => now()->subSeconds(1805)->timestamp])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        // Petugas bisa ganti password sendiri
        $this->actingAs($petugas)
            ->post(route('profile.password.update'), [
                'current_password' => 'password123',
                'new_password' => 'rahasia99',
                'new_password_confirmation' => 'rahasia99',
            ])
            ->assertSessionHas('success');

        $this->post('/logout');
        $this->post('/login', ['email' => $petugas->email, 'password' => 'rahasia99'])->assertRedirect(route('dashboard'));
    }

    public function test_user_can_update_own_profile_photo_name_and_cannot_change_role(): void
    {
        Storage::fake('public');
        $petugas = $this->createPetugas();

        // Upload foto profil + ubah nama & no HP. Upaya menyelundupkan role/email lewat form harus diabaikan.
        $this->actingAs($petugas)
            ->post(route('profile.update'), [
                'name' => 'Rina Wulandari, A.Md.Kep',
                'no_hp' => '0812-1111-2222',
                'foto_profil' => UploadedFile::fake()->image('rina.jpg', 400, 400),
                'role' => User::ROLE_SUPER_ADMIN,
                'email' => 'hacker@test.local',
            ])
            ->assertSessionHas('success');

        $petugas->refresh();
        $this->assertSame('Rina Wulandari, A.Md.Kep', $petugas->name);
        $this->assertSame(User::ROLE_PETUGAS, $petugas->role);
        $this->assertSame('petugas@test.local', $petugas->email);
        $this->assertNotNull($petugas->foto_profil);
        Storage::disk('public')->assertExists($petugas->foto_profil);

        $oldPhoto = $petugas->foto_profil;

        // Ganti foto -> foto lama otomatis terhapus
        $this->actingAs($petugas)
            ->post(route('profile.update'), [
                'name' => $petugas->name,
                'foto_profil' => UploadedFile::fake()->image('baru.png', 300, 300),
            ])
            ->assertSessionHas('success');

        $petugas->refresh();
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($petugas->foto_profil);

        // Foto non-gambar ditolak
        $this->actingAs($petugas)
            ->post(route('profile.update'), [
                'name' => $petugas->name,
                'foto_profil' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('foto_profil', null, 'profile');

        // Hapus foto profil
        $currentPhoto = $petugas->foto_profil;
        $this->actingAs($petugas)
            ->post(route('profile.update'), [
                'name' => $petugas->name,
                'hapus_foto' => 1,
            ])
            ->assertSessionHas('success');

        $this->assertNull($petugas->fresh()->foto_profil);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_pengajuan_form_prefills_last_used_room_not_job_title(): void
    {
        $petugas = $this->createPetugas();

        // Belum pernah mengajukan -> ruangan kosong (bukan diisi jabatan 'Perawat')
        $this->actingAs($petugas)
            ->get(route('pengajuan.create'))
            ->assertOk()
            ->assertDontSee('value="Perawat"', false);

        Pengajuan::create([
            'kode_tiket' => 'REQ-202612-0777',
            'user_id' => $petugas->id,
            'jenis_pengajuan' => Pengajuan::JENIS_PERMINTAAN,
            'nama_barang' => 'Kursi',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'Ruang Melati Lt. 3',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Tes',
            'status' => Pengajuan::STATUS_MENUNGGU,
        ]);

        // Setelah pernah mengajukan -> otomatis terisi ruangan terakhir
        $this->actingAs($petugas)
            ->get(route('pengajuan.create'))
            ->assertOk()
            ->assertSee('value="Ruang Melati Lt. 3"', false);
    }

    public function test_qr_lookup_and_label_work_with_rbac(): void
    {
        $admin = $this->createAdmin();
        $petugas = $this->createPetugas();

        $barang = Barang::create([
            'kode_barang' => 'RT-ELK-0999',
            'nama_barang' => 'AC IGD Utama',
            'kategori' => 'Elektronik',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'lokasi_ruangan' => 'IGD Lt. 1',
            'kondisi' => 'Baik',
            'tanggal_catat' => now()->toDateString(),
            'user_id' => $admin->id,
        ]);

        // Petugas tidak boleh akses endpoint lookup QR master inventaris
        $this->actingAs($petugas)
            ->getJson(route('barang.lookup', ['kode' => 'RT-ELK-0999']))
            ->assertForbidden();

        // Admin bisa lookup dengan kode huruf besar/kecil maupun URL
        $this->actingAs($admin)
            ->getJson(route('barang.lookup', ['kode' => 'rt-elk-0999']))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('kode', 'RT-ELK-0999')
            ->assertJsonPath('url', route('barang.show', $barang));

        // Kode tidak ada -> 404 JSON bersih
        $this->actingAs($admin)
            ->getJson(route('barang.lookup', ['kode' => 'TIDAK-ADA']))
            ->assertNotFound()
            ->assertJsonPath('found', false);

        // Label cetak menampilkan wadah QR Code
        $this->actingAs($admin)
            ->get(route('barang.label', $barang))
            ->assertOk()
            ->assertSee('assetQrCode', false);
    }
}
