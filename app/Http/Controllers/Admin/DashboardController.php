<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $kamarPerStatus = [
            'tersedia' => Kamar::where('status', 'tersedia')->count(),
            'terisi' => Kamar::where('status', 'terisi')->count(),
            'perbaikan' => Kamar::where('status', 'perbaikan')->count(),
        ];

        $totalKamar = array_sum($kamarPerStatus);

        $pengajuanPending = Pengajuan::where('status', 'pending')->count();

        $menungguVerifikasi = Pembayaran::where('status', 'menunggu_verifikasi')->count();

        $pemasukanLunasBulanIni = (float) Pembayaran::where('status', 'lunas')
            ->whereBetween('tgl_bayar', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ])
            ->sum('jumlah');

        $jumlahUser = User::count();
        $jumlahPenghuni = User::where('role', 'user')->count();

        $pengajuanPendingTerbaru = Pengajuan::where('status', 'pending')
            ->with(['user', 'kamar.tipeKamar'])
            ->latest()
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'kamarPerStatus',
            'totalKamar',
            'pengajuanPending',
            'menungguVerifikasi',
            'pemasukanLunasBulanIni',
            'jumlahUser',
            'jumlahPenghuni',
            'pengajuanPendingTerbaru'
        ));
    }
}
