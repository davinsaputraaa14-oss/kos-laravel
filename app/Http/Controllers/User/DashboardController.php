<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total' => Pengajuan::where('user_id', $userId)->count(),
            'pending' => Pengajuan::where('user_id', $userId)->where('status', 'pending')->count(),
            'disetujui' => Pengajuan::where('user_id', $userId)->where('status', 'disetujui')->count(),
            'ditolak' => Pengajuan::where('user_id', $userId)->where('status', 'ditolak')->count(),
            'dibatalkan' => Pengajuan::where('user_id', $userId)->where('status', 'dibatalkan')->count(),
        ];

        $recentPengajuans = Pengajuan::where('user_id', $userId)
            ->with(['kamar.tipeKamar'])
            ->latest()
            ->take(3)
            ->get();

        $tagihanQuery = Pembayaran::whereHas('pengajuan', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });

        $jumlahBelumDibayar = (clone $tagihanQuery)
            ->whereIn('status', ['belum_bayar', 'ditolak'])
            ->count();

        $jumlahMenungguVerifikasi = (clone $tagihanQuery)
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $tagihanBelumDibayar = (clone $tagihanQuery)
            ->whereIn('status', ['belum_bayar', 'ditolak'])
            ->with(['pengajuan.kamar.tipeKamar'])
            ->orderBy('bulan_tagihan')
            ->orderBy('id')
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'stats',
            'recentPengajuans',
            'jumlahBelumDibayar',
            'jumlahMenungguVerifikasi',
            'tagihanBelumDibayar'
        ));
    }
}
