<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pengajuan;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $username = 'budi', string $role = 'user'): User
    {
        $user = User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@example.test',
            'password' => 'User123!',
        ]);

        // role sengaja tidak ada di $fillable, jadi diset langsung lalu disimpan.
        $user->role = $role;
        $user->save();

        return $user->refresh();
    }

    private function kamar(string $status = 'tersedia'): Kamar
    {
        $tipe = TipeKamar::create(['nama_tipe' => 'Standar', 'deskripsi' => 'Kamar standar']);

        return Kamar::create([
            'tipe_kamar_id' => $tipe->id,
            'nomor_kamar' => 'A1',
            'harga_bulanan' => 750000,
            'fasilitas' => 'Kasur, lemari',
            'status' => $status,
        ]);
    }

    public function test_user_can_submit_pengajuan_for_available_room(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        $response = $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), [
            'tgl_mulai' => now()->addDay()->toDateString(),
            'durasi_bulan' => 3,
            'catatan' => 'Minta kamar lantai bawah',
        ]);

        $response->assertRedirect(route('user.pengajuan.index'));
        $this->assertDatabaseHas('pengajuan', [
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'durasi_bulan' => 3,
            'status' => 'pending',
        ]);
    }

    public function test_tgl_mulai_yesterday_is_rejected(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), [
            'tgl_mulai' => now()->subDay()->toDateString(),
            'durasi_bulan' => 1,
        ])->assertSessionHasErrors('tgl_mulai');

        $this->assertDatabaseCount('pengajuan', 0);
    }

    public function test_durasi_out_of_range_is_rejected(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        foreach ([0, 13] as $durasi) {
            $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), [
                'tgl_mulai' => now()->toDateString(),
                'durasi_bulan' => $durasi,
            ])->assertSessionHasErrors('durasi_bulan');
        }

        $this->assertDatabaseCount('pengajuan', 0);
    }

    public function test_duplicate_pending_for_same_room_is_rejected(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        $payload = [
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
        ];

        $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), $payload)
            ->assertRedirect(route('user.pengajuan.index'));

        $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), $payload)
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pengajuan', 1);
    }

    public function test_room_not_available_is_rejected(): void
    {
        $user = $this->user();
        $kamar = $this->kamar('terisi');

        $this->actingAs($user)->post(route('user.pengajuan.store', $kamar->id), [
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('pengajuan', 0);
    }

    public function test_user_cannot_view_other_users_pengajuan(): void
    {
        $budi = $this->user('budi');
        $sari = $this->user('sari');
        $kamar = $this->kamar();

        $pengajuan = Pengajuan::create([
            'user_id' => $budi->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
            'status' => 'pending',
        ]);

        $this->actingAs($sari)
            ->get(route('user.pengajuan.show', $pengajuan->id))
            ->assertNotFound();
    }

    public function test_user_can_cancel_pending_pengajuan(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->post(route('user.pengajuan.cancel', $pengajuan->id))
            ->assertRedirect(route('user.pengajuan.index'));

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuan->id,
            'status' => 'dibatalkan',
        ]);
    }

    public function test_approved_pengajuan_cannot_be_cancelled(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
            'status' => 'disetujui',
        ]);

        $this->actingAs($user)
            ->post(route('user.pengajuan.cancel', $pengajuan->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuan', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
        ]);
    }

    public function test_admin_cannot_access_pengajuan_form(): void
    {
        $admin = $this->user('admin', 'admin');
        $kamar = $this->kamar();

        $this->actingAs($admin)
            ->get(route('user.pengajuan.create', $kamar->id))
            ->assertForbidden();
    }

    public function test_dashboard_counts_pengajuan_per_status(): void
    {
        $user = $this->user();
        $kamar = $this->kamar();

        Pengajuan::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tgl_mulai' => now()->toDateString(),
            'durasi_bulan' => 1,
            'status' => 'pending',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pending');
    }
}
