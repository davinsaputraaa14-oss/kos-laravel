<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPengajuanTest extends TestCase
{
    use RefreshDatabase;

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

    private function kamar(string $nomor = 'A1', string $status = 'tersedia', int $harga = 750000): Kamar
    {
        $tipe = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Standar'],
            ['deskripsi' => 'Kamar standar']
        );

        return Kamar::create([
            'tipe_kamar_id' => $tipe->id,
            'nomor_kamar' => $nomor,
            'harga_bulanan' => $harga,
            'fasilitas' => 'Kasur, lemari',
            'status' => $status,
        ]);
    }

    private function pengajuan(User $user, Kamar $kamar, array $atribut = []): Pengajuan
    {
        return Pengajuan::create(array_merge([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => '2026-01-15',
            'durasi_bulan' => 3,
            'status' => 'pending',
            'catatan' => 'Catatan uji',
        ], $atribut));
    }

    public function test_admin_can_view_pengajuan_list_with_pending_first(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Pending');
        $sari = $this->user('sari', 'user', 'Sari Disetujui');
        $kamarA = $this->kamar('A1');
        $kamarB = $this->kamar('A2');

        $this->pengajuan($budi, $kamarA, ['status' => 'pending']);
        $this->pengajuan($sari, $kamarB, ['status' => 'disetujui']);

        $this->actingAs($admin)
            ->get(route('admin.pengajuan.index'))
            ->assertOk()
            ->assertSeeInOrder(['Budi Pending', 'Sari Disetujui'])
            ->assertSee('Kamar A1')
            ->assertSee('Rp 2.250.000');
    }

    public function test_admin_can_search_and_filter_pengajuan(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $sari = $this->user('sari', 'user', 'Sari Indah');
        $kamarA = $this->kamar('A1');
        $kamarB = $this->kamar('B2');

        $this->pengajuan($budi, $kamarA, ['status' => 'pending']);
        $this->pengajuan($sari, $kamarB, ['status' => 'ditolak']);

        $this->actingAs($admin)
            ->get(route('admin.pengajuan.index', ['search' => 'sari']))
            ->assertOk()
            ->assertSee('Sari Indah')
            ->assertDontSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('admin.pengajuan.index', ['search' => 'B2']))
            ->assertOk()
            ->assertSee('Sari Indah')
            ->assertDontSee('Budi Santoso');

        $this->actingAs($admin)
            ->get(route('admin.pengajuan.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Sari Indah');
    }

    public function test_admin_can_view_pengajuan_detail(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $kamar = $this->kamar('A1');
        $pengajuan = $this->pengajuan($budi, $kamar);

        $this->actingAs($admin)
            ->get(route('admin.pengajuan.show', $pengajuan->id))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Kamar A1')
            ->assertSee('Setujui')
            ->assertSee('Tolak')
            ->assertSee('Belum ada tagihan');
    }

    public function test_approving_pengajuan_creates_bills_and_marks_room_occupied(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $kamar = $this->kamar('A1', 'tersedia', 750000);
        $pengajuan = $this->pengajuan($budi, $kamar, [
            'tgl_mulai' => '2026-01-15',
            'durasi_bulan' => 3,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.approve', $pengajuan->id))
            ->assertRedirect(route('admin.pengajuan.show', $pengajuan->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id' => $kamar->id,
            'status' => 'terisi',
        ]);
        $this->assertDatabaseCount('pembayaran', 3);

        foreach (['2026-01-01', '2026-02-01', '2026-03-01'] as $bulan) {
            $this->assertDatabaseHas('pembayaran', [
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => $bulan,
                'jumlah' => 750000,
                'status' => 'belum_bayar',
                'bukti_transfer' => null,
                'tgl_bayar' => null,
            ]);
        }
    }

    public function test_approving_rolls_back_when_room_is_no_longer_available(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $sari = $this->user('sari');
        $kamar = $this->kamar('A1', 'terisi');
        $pengajuan = $this->pengajuan($budi, $kamar, ['status' => 'pending']);
        $pengajuanLain = $this->pengajuan($sari, $kamar, ['status' => 'pending']);

        $this->actingAs($admin)
            ->from(route('admin.pengajuan.show', $pengajuan->id))
            ->post(route('admin.pengajuan.approve', $pengajuan->id))
            ->assertRedirect(route('admin.pengajuan.show', $pengajuan->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuan->id, 'status' => 'pending']);
        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuanLain->id, 'status' => 'pending']);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_approving_rolls_back_when_room_already_has_approved_pengajuan(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $sari = $this->user('sari');
        $kamar = $this->kamar('A1', 'tersedia');
        $pengajuanSari = $this->pengajuan($sari, $kamar, ['status' => 'disetujui']);
        $pengajuanBudi = $this->pengajuan($budi, $kamar, ['status' => 'pending']);

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.approve', $pengajuanBudi->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuanBudi->id, 'status' => 'pending']);
        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuanSari->id, 'status' => 'disetujui']);
        $this->assertDatabaseHas('kamar', ['id' => $kamar->id, 'status' => 'tersedia']);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_only_pending_pengajuan_can_be_approved_or_rejected(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $kamar = $this->kamar('A1');
        $pengajuan = $this->pengajuan($budi, $kamar, ['status' => 'ditolak']);

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.approve', $pengajuan->id))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.reject', $pengajuan->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuan->id, 'status' => 'ditolak']);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_admin_can_reject_pending_pengajuan_and_room_stays_available(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $kamar = $this->kamar('A1', 'tersedia');
        $pengajuan = $this->pengajuan($budi, $kamar);

        $this->actingAs($admin)
            ->post(route('admin.pengajuan.reject', $pengajuan->id))
            ->assertRedirect(route('admin.pengajuan.show', $pengajuan->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuan->id, 'status' => 'ditolak']);
        $this->assertDatabaseHas('kamar', ['id' => $kamar->id, 'status' => 'tersedia']);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_non_admin_cannot_access_admin_pengajuan_routes(): void
    {
        $budi = $this->user('budi');
        $kamar = $this->kamar('A1');
        $pengajuan = $this->pengajuan($budi, $kamar);

        $this->actingAs($budi)->get(route('admin.pengajuan.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pengajuan.show', $pengajuan->id))->assertForbidden();
        $this->actingAs($budi)->post(route('admin.pengajuan.approve', $pengajuan->id))->assertForbidden();
        $this->actingAs($budi)->post(route('admin.pengajuan.reject', $pengajuan->id))->assertForbidden();

        $this->assertDatabaseHas('pengajuan', ['id' => $pengajuan->id, 'status' => 'pending']);
    }

    public function test_guest_is_redirected_to_login_from_admin_pengajuan_routes(): void
    {
        $this->get(route('admin.pengajuan.index'))->assertRedirect(route('login'));
    }

    public function test_admin_dashboard_shows_verification_count_and_monthly_income(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi');
        $kamar = $this->kamar('A1');
        $pengajuan = $this->pengajuan($budi, $kamar, ['status' => 'disetujui']);

        Pembayaran::create([
            'pengajuan_id' => $pengajuan->id,
            'bulan_tagihan' => now()->startOfMonth()->toDateString(),
            'jumlah' => 750000,
            'tgl_bayar' => now()->toDateString(),
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'pengajuan_id' => $pengajuan->id,
            'bulan_tagihan' => now()->addMonth()->startOfMonth()->toDateString(),
            'jumlah' => 750000,
            'tgl_bayar' => now()->subMonth()->toDateString(),
            'status' => 'lunas',
        ]);

        foreach ([1, 2] as $i) {
            Pembayaran::create([
                'pengajuan_id' => $pengajuan->id,
                'bulan_tagihan' => now()->addMonths($i)->startOfMonth()->toDateString(),
                'jumlah' => 750000,
                'tgl_bayar' => now()->toDateString(),
                'status' => 'menunggu_verifikasi',
                'bukti_transfer' => 'bukti-pembayaran/contoh-' . $i . '.png',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pembayaran Menunggu Verifikasi')
            ->assertSee('Pemasukan Lunas Bulan Ini')
            ->assertSee('Rp 750.000')
            ->assertViewHas('menungguVerifikasi', 2)
            ->assertViewHas('pemasukanLunasBulanIni', 750000.0);
    }
}
