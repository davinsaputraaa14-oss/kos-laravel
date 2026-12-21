<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $pembayarans = Pembayaran::query()
            ->whereHas('pengajuan', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['pengajuan.kamar.tipeKamar'])
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('bulan_tagihan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('user.pembayaran.index', compact('pembayarans', 'status'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $this->pastikanMilikUser($pembayaran);
        $pembayaran->load(['pengajuan.kamar.tipeKamar']);

        return view('user.pembayaran.show', compact('pembayaran'));
    }

    public function uploadBukti(Request $request, Pembayaran $pembayaran)
    {
        $this->pastikanMilikUser($pembayaran);

        if (!in_array($pembayaran->status, ['belum_bayar', 'ditolak'], true)) {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah untuk tagihan yang belum dibayar atau ditolak.');
        }

        $request->validate([
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $buktiLama = $pembayaran->bukti_transfer;
        $buktiBaru = $request->file('bukti_transfer')->store('bukti-pembayaran', 'public');

        $pembayaran->update([
            'bukti_transfer' => $buktiBaru,
            'tgl_bayar' => now()->toDateString(),
            'status' => 'menunggu_verifikasi',
        ]);

        if ($buktiLama && $buktiLama !== $buktiBaru && Storage::disk('public')->exists($buktiLama)) {
            Storage::disk('public')->delete($buktiLama);
        }

        return redirect()->route('user.pembayaran.show', $pembayaran->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }

    private function pastikanMilikUser(Pembayaran $pembayaran): void
    {
        $pembayaran->loadMissing('pengajuan');

        if (!$pembayaran->pengajuan || (int) $pembayaran->pengajuan->user_id !== (int) Auth::id()) {
            abort(404);
        }
    }
}
