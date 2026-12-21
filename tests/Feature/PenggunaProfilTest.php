<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenggunaProfilTest extends TestCase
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
            'durasi_bulan' => 2,
            'status' => 'pending',
        ], $atribut));
    }

    public function test_admin_can_view_pengguna_list_search_and_filter_role(): void
    {
        $admin = $this->user('admin', 'admin', 'Administrator');
        $this->user('budi', 'user', 'Budi Santoso');
        $this->user('sari', 'user', 'Sari Indah');

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Sari Indah')
            ->assertSee('Administrator');

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['search' => 'budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Sari Indah')
            ->assertViewHas('penggunas', fn ($penggunas) => $penggunas->total() === 1);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['role' => 'user']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Sari Indah')
            ->assertDontSee('admin@example.test')
            ->assertViewHas('penggunas', fn ($penggunas) => $penggunas->total() === 2);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('admin@example.test')
            ->assertDontSee('budi@example.test')
            ->assertDontSee('sari@example.test')
            ->assertViewHas('penggunas', fn ($penggunas) => $penggunas->total() === 1);
    }

    public function test_admin_can_create_pengguna_with_hashed_password_and_role(): void
    {
        $admin = $this->user('admin', 'admin');

        $response = $this->actingAs($admin)->post(route('admin.pengguna.store'), [
            'name' => 'Rina Wijaya',
            'username' => 'rina',
            'email' => 'rina@example.test',
            'role' => 'admin',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Kenanga No. 3',
        ]);

        $response->assertRedirect(route('admin.pengguna.index'))->assertSessionHas('success');

        $rina = User::where('username', 'rina')->firstOrFail();

        $this->assertSame('admin', $rina->role);
        $this->assertSame('Rina Wijaya', $rina->name);
        $this->assertSame('08123456789', $rina->no_hp);
        $this->assertNotSame('Rahasia123!', $rina->password);
        $this->assertStringStartsWith('$2y$', $rina->password);
        $this->assertTrue(Hash::check('Rahasia123!', $rina->password));
    }

    public function test_create_pengguna_validation_rejects_duplicates_bad_role_and_short_password(): void
    {
        $admin = $this->user('admin', 'admin');
        $this->user('budi', 'user');

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => 'Duplikat',
                'username' => 'budi',
                'email' => 'budi@example.test',
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
            ])
            ->assertRedirect(route('admin.pengguna.create'))
            ->assertSessionHasErrors(['username', 'email', 'role', 'password']);

        $this->assertDatabaseMissing('users', ['username' => 'duplikat']);
    }

    public function test_admin_can_update_pengguna_without_changing_password(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Lama');
        $hashLama = $budi->password;

        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $budi->id), [
                'name' => 'Budi Baru',
                'username' => 'budi',
                'email' => 'budi@example.test',
                'role' => 'user',
                'password' => '',
                'password_confirmation' => '',
                'no_hp' => '0899999999',
                'alamat' => 'Jl. Baru No. 9',
            ])
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success');

        $budi->refresh();

        $this->assertSame('Budi Baru', $budi->name);
        $this->assertSame('0899999999', $budi->no_hp);
        $this->assertSame($hashLama, $budi->password);
        $this->assertTrue(Hash::check('User123!', $budi->password));

        // Update password baru: harus di-hash sekali (cast hashed), bukan hash ganda.
        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $budi->id), [
                'name' => 'Budi Baru',
                'username' => 'budi',
                'email' => 'budi@example.test',
                'role' => 'admin',
                'password' => 'PasswordBaru1!',
                'password_confirmation' => 'PasswordBaru1!',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $budi->refresh();

        $this->assertSame('admin', $budi->role);
        $this->assertStringStartsWith('$2y$', $budi->password);
        $this->assertTrue(Hash::check('PasswordBaru1!', $budi->password));
        $this->assertFalse(Hash::check('User123!', $budi->password));
    }

    public function test_update_pengguna_ignores_own_unique_fields_but_rejects_other_users_email(): void
    {
        $admin = $this->user('admin', 'admin', 'Administrator');
        $this->user('sari', 'user', 'Sari Indah');

        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $admin->id), [
                'name' => 'Administrator Utama',
                'username' => 'admin',
                'email' => 'admin@example.test',
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success');

        $this->assertSame('Administrator Utama', $admin->fresh()->name);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.edit', $admin->id))
            ->put(route('admin.pengguna.update', $admin->id), [
                'name' => 'Administrator Utama',
                'username' => 'admin',
                'email' => 'sari@example.test',
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.pengguna.edit', $admin->id))
            ->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_demote_or_delete_own_account(): void
    {
        $admin = $this->user('admin', 'admin');

        $this->actingAs($admin)
            ->from(route('admin.pengguna.edit', $admin->id))
            ->put(route('admin.pengguna.update', $admin->id), [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@example.test',
                'role' => 'user',
            ])
            ->assertRedirect(route('admin.pengguna.edit', $admin->id))
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->fresh()->role);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.index'))
            ->delete(route('admin.pengguna.destroy', $admin->id))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_cannot_delete_pengguna_with_pengajuan_but_can_delete_without(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user');
        $sari = $this->user('sari', 'user');
        $kamar = $this->kamar('A1');
        $this->pengajuan($budi, $kamar);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.index'))
            ->delete(route('admin.pengguna.destroy', $budi->id))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $budi->id]);

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $sari->id))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $sari->id]);
    }

    public function test_admin_can_view_pengguna_detail_with_their_pengajuan(): void
    {
        $admin = $this->user('admin', 'admin');
        $budi = $this->user('budi', 'user', 'Budi Santoso');
        $kamar = $this->kamar('A1');
        $this->pengajuan($budi, $kamar);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.show', $budi->id))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('budi@example.test')
            ->assertSee('Kamar A1')
            ->assertDontSee($budi->password);
    }

    public function test_non_admin_cannot_access_admin_pengguna_routes_and_guest_is_redirected(): void
    {
        $budi = $this->user('budi', 'user');
        $sari = $this->user('sari', 'user');

        $this->actingAs($budi)->get(route('admin.pengguna.index'))->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pengguna.create'))->assertForbidden();
        $this->actingAs($budi)->post(route('admin.pengguna.store'), [])->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pengguna.show', $sari->id))->assertForbidden();
        $this->actingAs($budi)->get(route('admin.pengguna.edit', $sari->id))->assertForbidden();
        $this->actingAs($budi)->put(route('admin.pengguna.update', $sari->id), [])->assertForbidden();
        $this->actingAs($budi)->delete(route('admin.pengguna.destroy', $sari->id))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $sari->id]);

        auth()->logout();

        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
        $this->get(route('profil.edit'))->assertRedirect(route('login'));
    }

    public function test_user_can_update_own_profile_and_cannot_change_username_or_role(): void
    {
        $budi = $this->user('budi', 'user', 'Budi Lama');
        $this->user('sari', 'user');

        $this->actingAs($budi)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('budi')
            ->assertSee('Budi Lama');

        $this->actingAs($budi)
            ->put(route('profil.update'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.test',
                'username' => 'budi-baru',
                'role' => 'admin',
                'no_hp' => '08111222333',
                'alamat' => 'Jl. Melati No. 7',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success');

        $budi->refresh();

        $this->assertSame('Budi Santoso', $budi->name);
        $this->assertSame('budi', $budi->username);
        $this->assertSame('user', $budi->role);
        $this->assertSame('budi@example.test', $budi->email);
        $this->assertSame('08111222333', $budi->no_hp);
        $this->assertSame('Jl. Melati No. 7', $budi->alamat);

        $this->actingAs($budi)
            ->from(route('profil.edit'))
            ->put(route('profil.update'), [
                'name' => 'Budi Santoso',
                'email' => 'sari@example.test',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHasErrors('email');

        $this->assertSame('budi@example.test', $budi->fresh()->email);
    }

    public function test_admin_can_access_profile_page(): void
    {
        $admin = $this->user('admin', 'admin', 'Administrator');

        $this->actingAs($admin)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Administrator')
            ->assertSee('admin');
    }

    public function test_user_can_change_password_with_correct_old_password(): void
    {
        $budi = $this->user('budi', 'user');

        $this->actingAs($budi)
            ->from(route('profil.edit'))
            ->put(route('profil.password'), [
                'password_lama' => 'PasswordSalah!',
                'password' => 'PasswordBaru1!',
                'password_confirmation' => 'PasswordBaru1!',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHasErrors('password_lama');

        $this->assertTrue(Hash::check('User123!', $budi->fresh()->password));

        $this->actingAs($budi)
            ->from(route('profil.edit'))
            ->put(route('profil.password'), [
                'password_lama' => 'User123!',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHasErrors('password');

        $this->actingAs($budi)
            ->put(route('profil.password'), [
                'password_lama' => 'User123!',
                'password' => 'PasswordBaru1!',
                'password_confirmation' => 'PasswordBaru1!',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('success');

        $budi->refresh();

        $this->assertStringStartsWith('$2y$', $budi->password);
        $this->assertTrue(Hash::check('PasswordBaru1!', $budi->password));
        $this->assertFalse(Hash::check('User123!', $budi->password));
    }

    public function test_admin_dashboard_does_not_error_when_data_is_empty(): void
    {
        $admin = $this->user('admin', 'admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('kamarPerStatus', [
                'tersedia' => 0,
                'terisi' => 0,
                'perbaikan' => 0,
            ])
            ->assertViewHas('totalKamar', 0)
            ->assertViewHas('pengajuanPending', 0)
            ->assertViewHas('menungguVerifikasi', 0)
            ->assertViewHas('pemasukanLunasBulanIni', 0.0)
            ->assertViewHas('jumlahUser', 1)
            ->assertViewHas('pengajuanPendingTerbaru', fn ($items) => $items->isEmpty())
            ->assertSee('Tidak ada pengajuan pending saat ini.');
    }

    public function test_admin_dashboard_shows_all_statistics_and_latest_five_pending(): void
    {
        $admin = $this->user('admin', 'admin', 'Administrator');

        $kamarTersedia = $this->kamar('A1', 'tersedia');
        $this->kamar('A2', 'tersedia');
        $this->kamar('B1', 'terisi');
        $this->kamar('B2', 'terisi');
        $this->kamar('C1', 'perbaikan');

        $namaPending = ['Pending Satu', 'Pending Dua', 'Pending Tiga', 'Pending Empat', 'Pending Lima', 'Pending Enam'];

        foreach ($namaPending as $i => $nama) {
            $user = $this->user('pending' . ($i + 1), 'user', $nama);
            $this->pengajuan($user, $kamarTersedia, ['status' => 'pending']);
        }

        // Pengajuan bukan pending tidak boleh ikut dihitung/daftar.
        $userLain = $this->user('lain', 'user', 'Bukan Pending');
        $this->pengajuan($userLain, $kamarTersedia, ['status' => 'ditolak']);

        // Pembayaran: 1 menunggu verifikasi, 1 lunas bulan ini, 1 lunas bulan lalu.
        $adaPembayaran = $this->pengajuan($this->user('bayar', 'user', 'User Bayar'), $kamarTersedia, ['status' => 'disetujui']);

        Pembayaran::create([
            'pengajuan_id' => $adaPembayaran->id,
            'bulan_tagihan' => now()->startOfMonth()->toDateString(),
            'jumlah' => 750000,
            'tgl_bayar' => now()->toDateString(),
            'status' => 'lunas',
        ]);
        Pembayaran::create([
            'pengajuan_id' => $adaPembayaran->id,
            'bulan_tagihan' => now()->subMonth()->startOfMonth()->toDateString(),
            'jumlah' => 900000,
            'tgl_bayar' => now()->subMonth()->toDateString(),
            'status' => 'lunas',
        ]);
        Pembayaran::create([
            'pengajuan_id' => $adaPembayaran->id,
            'bulan_tagihan' => now()->addMonth()->startOfMonth()->toDateString(),
            'jumlah' => 750000,
            'status' => 'menunggu_verifikasi',
            'bukti_transfer' => 'bukti-pembayaran/contoh.png',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $response->assertViewHas('kamarPerStatus', [
            'tersedia' => 2,
            'terisi' => 2,
            'perbaikan' => 1,
        ]);
        $response->assertViewHas('totalKamar', 5);
        $response->assertViewHas('pengajuanPending', 6);
        $response->assertViewHas('menungguVerifikasi', 1);
        $response->assertViewHas('pemasukanLunasBulanIni', 750000.0);
        $response->assertViewHas('pengajuanPendingTerbaru', function ($items) {
            return $items->count() === 5
                && $items->first()->user->name === 'Pending Enam'
                && $items->last()->user->name === 'Pending Dua';
        });

        $response->assertSee('Kamar Tersedia');
        $response->assertSee('Kamar Terisi');
        $response->assertSee('Kamar Perbaikan');
        $response->assertSee('Pengajuan Pending');
        $response->assertSee('Pembayaran Menunggu Verifikasi');
        $response->assertSee('Pemasukan Lunas Bulan Ini');
        $response->assertSee('Rp 750.000');
        $response->assertSee('Jumlah Pengguna');
        $response->assertSeeInOrder(['Pending Enam', 'Pending Lima', 'Pending Empat', 'Pending Tiga', 'Pending Dua']);
        $response->assertDontSee('Pending Satu');
        $response->assertDontSee('Bukan Pending');
    }
}
