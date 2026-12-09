<?php

namespace Tests\Feature;

use App\Models\Backup;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('arsip.storage_disk', 'local'));
        $this->seed(KategoriSeeder::class);
        $this->seed(PengaturanSeeder::class);
    }

    public function test_registration_forces_user_role_and_pending_status_and_blocks_login_until_approved(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pegawai Baru',
            'username' => 'pegawaibaru',
            'email' => 'pegawai@instansi.test',
            'jabatan' => 'Staf Umum',
            'password' => 'Rahasia2026',
            'password_confirmation' => 'Rahasia2026',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('username', 'pegawaibaru')->firstOrFail();
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertSame(User::STATUS_PENDING, $user->status);

        $loginResponse = $this->post(route('login.attempt'), [
            'login' => 'pegawaibaru',
            'password' => 'Rahasia2026',
        ]);
        $loginResponse->assertSessionHasErrors('login');
        $this->assertGuest();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->post(route('users.approve', $user->id))
            ->assertRedirect();

        $user->refresh();
        $this->assertSame(User::STATUS_ACTIVE, $user->status);

        $this->post('/logout');
        $this->post(route('login.attempt'), [
            'login' => 'pegawaibaru',
            'password' => 'Rahasia2026',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rate_limiting_blocks_after_too_many_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'ratelimituser',
            'password' => Hash::make('CorrectPass123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))->post(route('login.attempt'), [
                'login' => 'ratelimituser',
                'password' => 'WrongPass123',
            ])->assertSessionHasErrors('login');
        }

        $blocked = $this->from(route('login'))->post(route('login.attempt'), [
            'login' => 'ratelimituser',
            'password' => 'CorrectPass123',
        ]);
        $blocked->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_suspended_user_is_logged_out_immediately_by_active_user_middleware(): void
    {
        $user = User::factory()->create(['status' => User::STATUS_ACTIVE]);
        $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $user->status = User::STATUS_SUSPENDED;
        $user->save();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_rbac_blocks_normal_user_from_admin_menus_and_force_delete(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user);
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('surat-masuk.index'))->assertOk();
        $this->get(route('surat-keluar.index'))->assertOk();
        $this->get(route('arsip.index'))->assertOk();

        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('kategori.index'))->assertForbidden();
        $this->get(route('aktivitas.index'))->assertForbidden();
        $this->get(route('backups.index'))->assertForbidden();
        $this->get(route('pengaturan.index'))->assertForbidden();
        $this->post(route('backups.store'))->assertForbidden();
    }

    public function test_surat_masuk_and_surat_keluar_crud_download_soft_delete_restore_and_force_delete(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $kategori = Kategori::firstOrFail();

        $pdfFile = $this->fakeValidPdf('undangan_resmi.pdf');

        $this->actingAs($user)
            ->post(route('surat-masuk.store'), [
                'nama_file' => 'Undangan Rapat <script>alert(1)</script>',
                'nomor_surat' => '001/UND/XII/2026',
                'tmt' => '2026-12-10',
                'tanggal_surat' => '2026-12-08',
                'tanggal_masuk' => '2026-12-09',
                'bulan_masuk' => 12,
                'tahun_masuk' => 2026,
                'penanggung_jawab' => 'Budi Santoso',
                'kategori_id' => $kategori->id,
                'keterangan' => 'Mohon hadir tepat waktu',
                'dokumen' => $pdfFile,
            ])
            ->assertRedirect(route('surat-masuk.index'));

        $masuk = SuratMasuk::firstOrFail();
        $this->assertTrue(Storage::disk(config('arsip.storage_disk', 'local'))->exists($masuk->file_path));
        $this->assertSame(0, SuratKeluar::count());

        $showResp = $this->get(route('surat-masuk.show', $masuk->id));
        $showResp->assertOk();
        $showResp->assertDontSee('<script>alert(1)</script>', false);
        $showResp->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $showResp->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $showResp->assertHeader('X-Content-Type-Options', 'nosniff');

        $dlResp = $this->get(route('surat-masuk.download', $masuk->id));
        $dlResp->assertOk();
        $dlResp->assertHeader('X-Content-Type-Options', 'nosniff');

        $prevResp = $this->get(route('surat-masuk.preview', $masuk->id));
        $prevResp->assertOk();

        $this->put(route('surat-masuk.update', $masuk->id), [
            'nama_file' => 'Undangan Rapat Revisi',
            'nomor_surat' => '001/UND/XII/2026',
            'tmt' => '2026-12-11',
            'tanggal_surat' => '2026-12-08',
            'tanggal_masuk' => '2026-12-09',
            'bulan_masuk' => 12,
            'tahun_masuk' => 2026,
            'penanggung_jawab' => 'Budi Santoso',
            'kategori_id' => $kategori->id,
            'keterangan' => 'Revisi jam rapat',
        ])->assertRedirect(route('surat-masuk.show', $masuk->id));

        $this->delete(route('surat-masuk.destroy', $masuk->id))->assertRedirect();
        $this->assertSoftDeleted('surat_masuk', ['id' => $masuk->id]);

        $this->delete(route('surat-masuk.force-delete', $masuk->id))->assertForbidden();

        $this->post(route('surat-masuk.restore', $masuk->id))->assertRedirect();
        $this->assertDatabaseHas('surat_masuk', ['id' => $masuk->id, 'deleted_at' => null]);

        $this->post(route('surat-keluar.store'), [
            'nama_file' => 'Surat Tugas Lapangan',
            'nomor_surat' => '099/ST/XII/2026',
            'tmt' => '2026-12-15',
            'tanggal_surat' => '2026-12-09',
            'tanggal_keluar' => '2026-12-09',
            'bulan_keluar' => 12,
            'tahun_keluar' => 2026,
            'penanggung_jawab' => 'Siti Aminah',
            'kategori_id' => $kategori->id,
            'dokumen' => $this->fakeValidPdf('surat_tugas.pdf'),
        ])->assertRedirect(route('surat-keluar.index'));

        $this->assertSame(1, SuratKeluar::count());

        $this->get(route('arsip.index', ['q' => 'Revisi']))
            ->assertOk()
            ->assertSee('Undangan Rapat Revisi')
            ->assertDontSee('Surat Tugas Lapangan');

        $storedPath = $masuk->file_path;
        $this->actingAs($admin)->delete(route('surat-masuk.destroy', $masuk->id));
        $this->actingAs($admin)->delete(route('surat-masuk.force-delete', $masuk->id));
        $this->assertDatabaseMissing('surat_masuk', ['id' => $masuk->id]);
        $this->assertFalse(Storage::disk(config('arsip.storage_disk', 'local'))->exists($storedPath));
    }

    public function test_upload_rejects_disguised_non_pdf_payload(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $kategori = Kategori::firstOrFail();

        $disguised = UploadedFile::fake()->createWithContent(
            'palsu.pdf',
            '<!DOCTYPE html><html><body>bukan dokumen pdf</body></html>'
        );

        $response = $this->actingAs($user)
            ->from(route('surat-masuk.create'))
            ->post(route('surat-masuk.store'), [
                'nama_file' => 'Dokumen Palsu',
                'nomor_surat' => '999/FAKE/2026',
                'tmt' => '2026-12-09',
                'tanggal_surat' => '2026-12-09',
                'tanggal_masuk' => '2026-12-09',
                'penanggung_jawab' => 'Tester',
                'kategori_id' => $kategori->id,
                'dokumen' => $disguised,
            ]);

        $response->assertSessionHasErrors('dokumen');
        $this->assertSame(0, SuratMasuk::count());
    }

    public function test_admin_can_manage_categories_settings_and_database_backup(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('kategori.store'), [
            'nama_kategori' => 'Surat Rahasia',
            'kode' => 'SR',
            'warna' => 'danger',
            'deskripsi' => 'Dokumen rahasia instansi',
        ])->assertRedirect();

        $kat = Kategori::where('nama_kategori', 'Surat Rahasia')->firstOrFail();

        $this->put(route('pengaturan.update'), [
            'nama_aplikasi' => 'Arsip Digital Pro',
            'nama_instansi' => 'Dinas Kearsipan',
            'subjudul_instansi' => 'Pengarsipan Terpadu',
            'alamat_instansi' => 'Jl. Sudirman No. 1',
            'maksimal_upload_mb' => 15,
            'registrasi_terbuka' => '1',
            'wajib_persetujuan_admin' => '1',
        ])->assertRedirect();

        $this->assertSame('Arsip Digital Pro', Pengaturan::getValue('nama_aplikasi'));

        $this->post(route('backups.store'), ['keterangan' => 'Backup uji coba'])
            ->assertRedirect();

        $backup = Backup::firstOrFail();
        $this->assertTrue(Storage::disk(config('arsip.storage_disk', 'local'))->exists($backup->file_path));

        $this->get(route('backups.download', $backup->id))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->delete(route('backups.destroy', $backup->id))->assertRedirect();
        $this->assertDatabaseMissing('backup', ['id' => $backup->id]);
        $this->assertNotNull($kat->id);
    }

    public function test_category_cannot_be_deleted_when_used_by_archives_and_user_management_works(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $kategori = Kategori::firstOrFail();

        $this->actingAs($user)->post(route('surat-masuk.store'), [
            'nama_file' => 'Arsip Pengujian Kategori',
            'nomor_surat' => '010/TEST/XII/2026',
            'tmt' => '2026-12-09',
            'tanggal_surat' => '2026-12-09',
            'tanggal_masuk' => '2026-12-09',
            'penanggung_jawab' => 'Petugas Uji',
            'kategori_id' => $kategori->id,
            'dokumen' => $this->fakeValidPdf('uji.pdf'),
        ])->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('kategori.destroy', $kategori->id))
            ->assertSessionHasErrors('kategori');
        $this->assertDatabaseHas('kategori', ['id' => $kategori->id]);

        // Admin cannot delete themselves
        $this->delete(route('users.destroy', $admin->id))->assertSessionHasErrors('user');

        // Admin views user activity page & entry-surat & aktivitas
        $this->get(route('users.show', $user->id))->assertOk();
        $this->get(route('arsip.entry'))->assertOk();
        $this->get(route('aktivitas.index'))->assertOk();
    }

    public function test_profile_and_password_update_requires_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPass123'),
        ]);

        $this->actingAs($user)
            ->put(route('profil.password'), [
                'current_password' => 'WrongPass123',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHasErrors('current_password');

        $this->put(route('profil.password'), [
            'current_password' => 'OldPass123',
            'password' => 'NewPass1234',
            'password_confirmation' => 'NewPass1234',
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass1234', $user->password));
    }

    public function test_dashboard_shows_friendly_greeting_quick_search_and_indonesian_dates(): void
    {
        $user = User::factory()->create(['name' => 'Ani Arsiparis', 'role' => User::ROLE_USER]);
        $kategori = Kategori::firstOrFail();

        $masuk = SuratMasuk::create([
            'nama_file' => 'Surat Pengujian Bahasa',
            'nomor_surat' => '012/ID/XII/2026',
            'tmt' => '2026-12-09',
            'tanggal_surat' => '2026-12-08',
            'tanggal_masuk' => '2026-12-09',
            'bulan_masuk' => 12,
            'tahun_masuk' => 2026,
            'penanggung_jawab' => 'Ani Arsiparis',
            'kategori_id' => $kategori->id,
            'file_path' => 'arsip/surat-masuk/2026/12/test.pdf',
            'file_original_name' => 'test.pdf',
            'file_mime' => 'application/pdf',
            'file_size' => 128,
            'file_hash' => str_repeat('a', 64),
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ani Arsiparis')
            ->assertSee('Cari cepat nomor surat');

        $this->get(route('surat-masuk.show', $masuk->id))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('Cetak Info');
    }

    public function test_https_reverse_proxy_headers_generate_https_urls(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'demo-arsip.example.com',
            'X-Forwarded-Port' => '443',
        ])->get('/login');

        $response->assertOk();
        $response->assertSee('https://demo-arsip.example.com/login', false);
    }

    private function fakeValidPdf(string $filename): UploadedFile
    {
        $content = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($filename, $content);
    }
}
