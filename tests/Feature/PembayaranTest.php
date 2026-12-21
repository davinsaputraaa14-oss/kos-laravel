<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\TipeKamar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function user(string $username, string $role = 'user', ?string $name = null): User
    {
        $user = User::create([
            'name' => $name ?? ucfirst($username),
            'username' => $username,
            'email' => $username . '@example.test',
            'password' => 'User123!',
        ]);

        $user->role = $role;
        $user->save();

        return $user->refresh();
    }

    private function pengajuan(User $user, string $nomorKamar = 'A1', string $status = 'disetujui'): Pengajuan
    {
        $tipe = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Standar'],
            ['deskripsi' => 'Kamar standar']
        );

        $kamar = Kamar::create([
            'tipe_kamar_id' => $tipe->id,
            'nomor_kamar' => $nomorKamar,
            'harga_bulanan' => 750000,
            'fasilitas' => 'Kasur, lemari',
            'status' => $status === 'disetujui' ? 'terisi' : 'tersedia',
        ]);

        return Pengajuan::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => '2026-01-15',
            'durasi_bulan' => 2,
            'status' => $status,
        ]);
    }

    private function pembayaran(Pengajuan $pengajuan, array $atribut = []): Pembayaran
    {
        return Pembayaran::create(array_merge([
            'pengajuan_id' => $pengajuan->id,
            'bulan_tagihan' => '2026-01-01',
            'jumlah' => 750000,
            'status' => 'belum_bayar',
        ], $atribut));
    }

    private function filePng(string $nama = 'bukti.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, base64_decode(self::PNG_1X1));
    }

    public function test_user_only_sees_own_bills(): void
    {
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $sari = $this->user('sari', 'user', 'Sari Indah');
        $pengajuanBudi = $this->pengajuan($budi, 'A1');
        $pengajuanSari = $this->pengajuan($sari, 'B2');

        $this->pembayaran($pengajuanBudi, ['bulan_tagihan' => '2026-01-01']);
        $this->pembayaran($pengajuanSari, ['bulan_tagihan' => '2026-02-01', 'jumlah' => 999000]);

        $this->actingAs($budi)
            ->get(route('user.pembayaran.index'))
            ->assertOk()
            ->assertSee('Kamar A1')
            ->assertSee('Januari 2026')
            ->assertDontSee('Kamar B2')
            ->assertDontSee('Rp 999.000')
            ->assertViewHas('pembayarans', fn ($pembayarans) => $pembayarans->total() === 1);
    }

    public function test_user_can_filter_own_bills_by_status(): void
    {
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);
        $this->pembayaran($pengajuan, ['bulan_tagihan' => '2026-01-01', 'status' => 'belum_bayar']);
        $this->pembayaran($pengajuan, ['bulan_tagihan' => '2026-02-01', 'status' => 'lunas', 'tgl_bayar' => '2026-02-05']);

        $this->actingAs($budi)
            ->get(route('user.pembayaran.index', ['status' => 'lunas']))
            ->assertOk()
            ->assertSee('Februari 2026')
            ->assertDontSee('Januari 2026');
    }

    public function test_user_cannot_view_or_upload_other_users_bill(): void
    {
        $budi = $this->user('budi');
        $sari = $this->user('sari');
        $pengajuanBudi = $this->pengajuan($budi);
        $pembayaran = $this->pembayaran($pengajuanBudi);

        $this->actingAs($sari)
            ->get(route('user.pembayaran.show', $pembayaran->id))
            ->assertNotFound();

        $this->actingAs($sari)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => $this->filePng(),
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaran->id,
            'status' => 'belum_bayar',
            'bukti_transfer' => null,
        ]);
    }

    public function test_user_can_upload_payment_proof(): void
    {
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi));

        $this->actingAs($budi)
            ->get(route('user.pembayaran.show', $pembayaran->id))
            ->assertOk()
            ->assertSee('Upload Bukti Pembayaran');

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => $this->filePng('transfer.png'),
            ])
            ->assertRedirect(route('user.pembayaran.show', $pembayaran->id))
            ->assertSessionHas('success');

        $pembayaran->refresh();

        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertSame(now()->toDateString(), Carbon::parse($pembayaran->tgl_bayar)->toDateString());
        $this->assertNotNull($pembayaran->bukti_transfer);
        $this->assertStringStartsWith('bukti-pembayaran/', $pembayaran->bukti_transfer);
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_user_can_upload_pdf_payment_proof(): void
    {
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi));

        $pdf = UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => $pdf,
            ])
            ->assertRedirect(route('user.pembayaran.show', $pembayaran->id))
            ->assertSessionHas('success');

        $pembayaran->refresh();
        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_upload_validates_file_type_and_size(): void
    {
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi));

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => UploadedFile::fake()->createWithContent('bukti.txt', 'bukan bukti transfer'),
            ])
            ->assertSessionHasErrors('bukti_transfer');

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => UploadedFile::fake()->create('bukti.png', 3000, 'image/png'),
            ])
            ->assertSessionHasErrors('bukti_transfer');

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [])
            ->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaran->id,
            'status' => 'belum_bayar',
            'bukti_transfer' => null,
        ]);
    }

    public function test_user_cannot_upload_while_waiting_verification_or_lunas(): void
    {
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);

        foreach (['menunggu_verifikasi', 'lunas'] as $status) {
            $pembayaran = $this->pembayaran($pengajuan, [
                'bulan_tagihan' => $status === 'lunas' ? '2026-02-01' : '2026-01-01',
                'status' => $status,
                'bukti_transfer' => 'bukti-pembayaran/lama.png',
            ]);

            $this->actingAs($budi)
                ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                    'bukti_transfer' => $this->filePng(),
                ])
                ->assertSessionHas('error');

            $this->assertDatabaseHas('pembayaran', [
                'id' => $pembayaran->id,
                'status' => $status,
                'bukti_transfer' => 'bukti-pembayaran/lama.png',
            ]);
        }
    }

    public function test_user_can_reupload_after_rejection_and_old_file_is_deleted(): void
    {
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi));

        $this->actingAs($budi)->post(route('user.pembayaran.bukti', $pembayaran->id), [
            'bukti_transfer' => $this->filePng('pertama.png'),
        ]);
        $pembayaran->refresh();
        $filePertama = $pembayaran->bukti_transfer;
        Storage::disk('public')->assertExists($filePertama);

        $pembayaran->update(['status' => 'ditolak']);

        $this->actingAs($budi)
            ->get(route('user.pembayaran.show', $pembayaran->id))
            ->assertOk()
            ->assertSee('Upload Ulang Bukti Pembayaran');

        $this->actingAs($budi)->post(route('user.pembayaran.bukti', $pembayaran->id), [
            'bukti_transfer' => $this->filePng('kedua.png'),
            'tgl_bayar' => now()->subDay()->toDateString(),
        ])->assertSessionHas('success');

        $pembayaran->refresh();

        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertNotSame($filePertama, $pembayaran->bukti_transfer);
        $this->assertSame(now()->toDateString(), Carbon::parse($pembayaran->tgl_bayar)->toDateString());
        Storage::disk('public')->assertMissing($filePertama);
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_admin_can_list_search_and_filter_payments(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $sari = $this->user('sari', 'user', 'Sari Indah');
        $pengajuanBudi = $this->pengajuan($budi, 'A1');
        $pengajuanSari = $this->pengajuan($sari, 'B2');

        $this->pembayaran($pengajuanBudi, ['bulan_tagihan' => '2026-01-01', 'status' => 'belum_bayar']);
        $this->pembayaran($pengajuanBudi, ['bulan_tagihan' => '2026-02-01', 'status' => 'lunas', 'tgl_bayar' => '2026-02-03']);
        $this->pembayaran($pengajuanSari, ['bulan_tagihan' => '2026-02-01', 'status' => 'menunggu_verifikasi', 'bukti_transfer' => 'bukti-pembayaran/sari.png']);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Sari Indah')
            ->assertSee('Lihat Bukti');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index', ['search' => 'sari']))
            ->assertOk()
            ->assertSee('Sari Indah')
            ->assertDontSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index', ['status' => 'lunas']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Sari Indah');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index', ['bulan' => '2026-02']))
            ->assertOk()
            ->assertSee('Februari 2026')
            ->assertDontSee('Januari 2026');
    }

    public function test_admin_can_view_payment_detail_with_proof(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $pembayaran = $this->pembayaran($this->pengajuan($budi, 'A1'), [
            'status' => 'menunggu_verifikasi',
            'bukti_transfer' => 'bukti-pembayaran/bukti.png',
            'tgl_bayar' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.show', $pembayaran->id))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('bukti-pembayaran/bukti.png')
            ->assertSee('Tandai Lunas')
            ->assertSee('Tolak');
    }

    public function test_admin_can_mark_waiting_payment_as_lunas(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi), [
            'status' => 'menunggu_verifikasi',
            'bukti_transfer' => 'bukti-pembayaran/bukti.png',
            'tgl_bayar' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.pembayaran.show', $pembayaran->id))
            ->post(route('admin.pembayaran.lunas', $pembayaran->id))
            ->assertRedirect(route('admin.pembayaran.show', $pembayaran->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaran->id,
            'status' => 'lunas',
            'tgl_bayar' => now()->toDateString(),
        ]);
    }

    public function test_admin_can_reject_waiting_payment_and_user_can_reupload(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi), [
            'status' => 'menunggu_verifikasi',
            'bukti_transfer' => 'bukti-pembayaran/bukti.png',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.tolak', $pembayaran->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaran->id, 'status' => 'ditolak']);

        $this->actingAs($budi)
            ->post(route('user.pembayaran.bukti', $pembayaran->id), [
                'bukti_transfer' => $this->filePng('ulang.png'),
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaran->id, 'status' => 'menunggu_verifikasi']);
    }

    public function test_verify_actions_are_only_for_waiting_payments(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);

        foreach (['belum_bayar', 'lunas', 'ditolak'] as $index => $status) {
            $pembayaran = $this->pembayaran($pengajuan, [
                'bulan_tagihan' => sprintf('2026-%02d-01', $index + 1),
                'status' => $status,
            ]);

            $this->actingAs($admin)
                ->post(route('admin.pembayaran.lunas', $pembayaran->id))
                ->assertSessionHas('error');

            $this->actingAs($admin)
                ->post(route('admin.pembayaran.tolak', $pembayaran->id))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('pembayaran', ['id' => $pembayaran->id, 'status' => $status]);
        }
    }

    public function test_admin_can_create_manual_payment_with_uploaded_proof(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.create'))
            ->assertOk()
            ->assertSee('Tambah Pembayaran Manual');

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.store'), [
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => '2026-04-18',
                'jumlah' => 800000,
                'tgl_bayar' => '2026-04-20',
                'status' => 'lunas',
                'bukti_transfer' => $this->filePng('manual.png'),
            ])
            ->assertRedirect(route('admin.pembayaran.index'))
            ->assertSessionHas('success');

        $pembayaran = Pembayaran::firstOrFail();

        $this->assertSame('2026-04-01', Carbon::parse($pembayaran->bulan_tagihan)->toDateString());
        $this->assertSame('800000.00', $pembayaran->jumlah);
        $this->assertSame('2026-04-20', Carbon::parse($pembayaran->tgl_bayar)->toDateString());
        $this->assertSame('lunas', $pembayaran->status);
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_admin_manual_create_fills_tgl_bayar_for_lunas_and_validates_input(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.store'), [
                'pengajuan_id' => 9999,
                'bulan_tagihan' => 'bukan-tanggal',
                'jumlah' => -5,
                'status' => 'status-asal',
                'bukti_transfer' => UploadedFile::fake()->createWithContent('bukti.txt', 'teks'),
            ])
            ->assertSessionHasErrors(['pengajuan_id', 'bulan_tagihan', 'jumlah', 'status', 'bukti_transfer']);

        $this->assertDatabaseCount('pembayaran', 0);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.store'), [
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => '2026-05-10',
                'jumlah' => 750000,
                'status' => 'lunas',
            ])
            ->assertRedirect(route('admin.pembayaran.index'));

        $pembayaran = Pembayaran::firstOrFail();
        $this->assertSame('2026-05-01', Carbon::parse($pembayaran->bulan_tagihan)->toDateString());
        $this->assertSame(now()->toDateString(), Carbon::parse($pembayaran->tgl_bayar)->toDateString());
    }

    public function test_admin_can_update_payment_and_replace_proof(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);
        $pembayaran = $this->pembayaran($pengajuan, [
            'status' => 'belum_bayar',
            'bukti_transfer' => 'bukti-pembayaran/lama.png',
        ]);
        Storage::disk('public')->put('bukti-pembayaran/lama.png', 'lama');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.edit', $pembayaran->id))
            ->assertOk()
            ->assertSee('Edit Pembayaran')
            ->assertSee('Lihat Bukti Saat Ini');

        $this->actingAs($admin)
            ->put(route('admin.pembayaran.update', $pembayaran->id), [
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => '2026-06-22',
                'jumlah' => 900000,
                'tgl_bayar' => '',
                'status' => 'lunas',
                'bukti_transfer' => $this->filePng('baru.png'),
            ])
            ->assertRedirect(route('admin.pembayaran.show', $pembayaran->id))
            ->assertSessionHas('success');

        $pembayaran->refresh();

        $this->assertSame('2026-06-01', Carbon::parse($pembayaran->bulan_tagihan)->toDateString());
        $this->assertSame('900000.00', $pembayaran->jumlah);
        $this->assertSame('lunas', $pembayaran->status);
        $this->assertNotNull($pembayaran->tgl_bayar);
        $this->assertNotSame('bukti-pembayaran/lama.png', $pembayaran->bukti_transfer);
        Storage::disk('public')->assertMissing('bukti-pembayaran/lama.png');
        Storage::disk('public')->assertExists($pembayaran->bukti_transfer);
    }

    public function test_admin_can_update_payment_without_replacing_proof(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);
        $pembayaran = $this->pembayaran($pengajuan, [
            'status' => 'belum_bayar',
            'bukti_transfer' => 'bukti-pembayaran/tetap.png',
        ]);
        Storage::disk('public')->put('bukti-pembayaran/tetap.png', 'bukti');

        $this->actingAs($admin)
            ->put(route('admin.pembayaran.update', $pembayaran->id), [
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => '2026-01-01',
                'jumlah' => 775000,
                'tgl_bayar' => '2026-01-05',
                'status' => 'menunggu_verifikasi',
            ])
            ->assertRedirect(route('admin.pembayaran.show', $pembayaran->id));

        $pembayaran->refresh();

        $this->assertSame('bukti-pembayaran/tetap.png', $pembayaran->bukti_transfer);
        $this->assertSame('775000.00', $pembayaran->jumlah);
        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        Storage::disk('public')->assertExists('bukti-pembayaran/tetap.png');
    }

    public function test_admin_can_delete_payment_and_its_proof(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi), [
            'bukti_transfer' => 'bukti-pembayaran/hapus.png',
        ]);
        Storage::disk('public')->put('bukti-pembayaran/hapus.png', 'bukti');

        $this->actingAs($admin)
            ->delete(route('admin.pembayaran.destroy', $pembayaran->id))
            ->assertRedirect(route('admin.pembayaran.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pembayaran', ['id' => $pembayaran->id]);
        Storage::disk('public')->assertMissing('bukti-pembayaran/hapus.png');
    }

    public function test_role_access_for_payment_routes(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $pembayaran = $this->pembayaran($this->pengajuan($budi));

        $this->get(route('user.pembayaran.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pembayaran.index'))->assertRedirect(route('login'));

        $this->actingAs($budi)->get(route('admin.pembayaran.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pembayaran.show', $pembayaran->id))->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pembayaran.create'))->assertForbidden();
        $this->actingAs($budi)->post(route('admin.pembayaran.lunas', $pembayaran->id))->assertForbidden();
        $this->actingAs($budi)->delete(route('admin.pembayaran.destroy', $pembayaran->id))->assertForbidden();

        $this->actingAs($admin)->get(route('user.pembayaran.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('user.pembayaran.show', $pembayaran->id))->assertForbidden();
        $this->actingAs($admin)->post(route('user.pembayaran.bukti', $pembayaran->id), [
            'bukti_transfer' => $this->filePng(),
        ])->assertForbidden();

        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaran->id, 'status' => 'belum_bayar']);
    }

    public function test_user_dashboard_shows_unpaid_bills(): void
    {
        $budi = $this->user('budi');
        $pengajuan = $this->pengajuan($budi);
        $this->pembayaran($pengajuan, ['bulan_tagihan' => '2026-01-01', 'status' => 'belum_bayar']);
        $this->pembayaran($pengajuan, ['bulan_tagihan' => '2026-02-01', 'status' => 'ditolak']);
        $this->pembayaran($pengajuan, ['bulan_tagihan' => '2026-03-01', 'status' => 'lunas', 'tgl_bayar' => '2026-03-05']);

        $this->actingAs($budi)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tagihan Belum Dibayar')
            ->assertSee('Januari 2026')
            ->assertSee('Februari 2026')
            ->assertSee('Bayar')
            ->assertViewHas('jumlahBelumDibayar', 2)
            ->assertViewHas('jumlahMenungguVerifikasi', 0);
    }
}
