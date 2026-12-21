<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');

        $pengajuans = Pengajuan::query()
            ->with(['user', 'kamar.tipeKamar'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })->orWhereHas('kamar', function ($k) use ($search) {
                        $k->where('nomor_kamar', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan.index', compact('pengajuans', 'search', 'status'));
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(['user', 'kamar.tipeKamar', 'pembayarans']);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function approve(Pengajuan $pengajuan)
    {
        if ($pengajuan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat disetujui.');
        }

        try {
            DB::transaction(function () use ($pengajuan) {
                $freshPengajuan = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();

                if ($freshPengajuan->status !== 'pending') {
                    throw new RuntimeException('Pengajuan ini sudah diproses.');
                }

                $kamar = Kamar::whereKey($freshPengajuan->kamar_id)->lockForUpdate()->firstOrFail();

                if ($kamar->status !== 'tersedia') {
                    throw new RuntimeException('Kamar ' . $kamar->nomor_kamar . ' sudah tidak tersedia sehingga pengajuan tidak dapat disetujui.');
                }

                $sudahDisetujui = Pengajuan::where('kamar_id', $kamar->id)
                    ->where('status', 'disetujui')
                    ->where('id', '!=', $freshPengajuan->id)
                    ->exists();

                if ($sudahDisetujui) {
                    throw new RuntimeException('Kamar ' . $kamar->nomor_kamar . ' sudah memiliki pengajuan lain yang disetujui.');
                }

                $freshPengajuan->update(['status' => 'disetujui']);
                $kamar->update(['status' => 'terisi']);

                $mulai = Carbon::parse($freshPengajuan->tgl_mulai)->startOfMonth();

                for ($i = 0; $i < $freshPengajuan->durasi_bulan; $i++) {
                    Pembayaran::create([
                        'pengajuan_id' => $freshPengajuan->id,
                        'bulan_tagihan' => $mulai->copy()->addMonths($i)->toDateString(),
                        'jumlah' => $kamar->harga_bulanan,
                        'status' => 'belum_bayar',
                    ]);
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Pengajuan disetujui. Kamar ditandai terisi dan ' . $pengajuan->durasi_bulan . ' tagihan bulanan telah dibuat.');
    }

    public function reject(Pengajuan $pengajuan)
    {
        if ($pengajuan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat ditolak.');
        }

        $pengajuan->update(['status' => 'ditolak']);

        return redirect()->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Pengajuan telah ditolak.');
    }
}
