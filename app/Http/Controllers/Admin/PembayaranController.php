<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembayaranRequest;
use App\Http\Requests\UpdatePembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');
        $bulan = $request->input('bulan');

        $pembayarans = Pembayaran::query()
            ->with(['pengajuan.user', 'pengajuan.kamar.tipeKamar'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('pengajuan.user', function ($user) use ($search) {
                    $user->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($bulan, function ($query) use ($bulan) {
                if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
                    $awalBulan = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
                    $query->whereBetween('bulan_tagihan', [
                        $awalBulan->toDateString(),
                        $awalBulan->copy()->endOfMonth()->toDateString(),
                    ]);
                }
            })
            ->orderByDesc('bulan_tagihan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayarans', 'search', 'status', 'bulan'));
    }

    public function create()
    {
        $pengajuans = $this->daftarPengajuan();

        return view('admin.pembayaran.create', compact('pengajuans'));
    }

    public function store(StorePembayaranRequest $request)
    {
        $data = $request->validated();

        $data['bulan_tagihan'] = Carbon::parse($data['bulan_tagihan'])->startOfMonth()->toDateString();

        if ($request->hasFile('bukti_transfer')) {
            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti-pembayaran', 'public');
        }

        if ($data['status'] === 'lunas' && empty($data['tgl_bayar'])) {
            $data['tgl_bayar'] = now()->toDateString();
        }

        Pembayaran::create($data);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['pengajuan.user', 'pengajuan.kamar.tipeKamar']);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function edit(Pembayaran $pembayaran)
    {
        $pengajuans = $this->daftarPengajuan();

        return view('admin.pembayaran.edit', compact('pembayaran', 'pengajuans'));
    }

    public function update(UpdatePembayaranRequest $request, Pembayaran $pembayaran)
    {
        $data = $request->validated();

        unset($data['bukti_transfer']);

        $data['bulan_tagihan'] = Carbon::parse($data['bulan_tagihan'])->startOfMonth()->toDateString();

        $buktiLama = $pembayaran->bukti_transfer;

        if ($request->hasFile('bukti_transfer')) {
            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('bukti-pembayaran', 'public');
        }

        if ($data['status'] === 'lunas' && empty($data['tgl_bayar'])) {
            $data['tgl_bayar'] = $pembayaran->tgl_bayar ?: now()->toDateString();
        }

        $pembayaran->update($data);

        if ($request->hasFile('bukti_transfer') && $buktiLama && Storage::disk('public')->exists($buktiLama)) {
            Storage::disk('public')->delete($buktiLama);
        }

        return redirect()->route('admin.pembayaran.show', $pembayaran->id)->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $bukti = $pembayaran->bukti_transfer;

        $pembayaran->delete();

        if ($bukti && Storage::disk('public')->exists($bukti)) {
            Storage::disk('public')->delete($bukti);
        }

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }

    public function markLunas(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Hanya pembayaran yang menunggu verifikasi yang dapat ditandai lunas.');
        }

        $pembayaran->update([
            'status' => 'lunas',
            'tgl_bayar' => $pembayaran->tgl_bayar ?: now()->toDateString(),
        ]);

        return back()->with('success', 'Pembayaran ditandai lunas.');
    }

    public function reject(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Hanya pembayaran yang menunggu verifikasi yang dapat ditolak.');
        }

        $pembayaran->update(['status' => 'ditolak']);

        return back()->with('success', 'Pembayaran ditolak. User dapat mengunggah ulang bukti pembayaran.');
    }

    private function daftarPengajuan()
    {
        return Pengajuan::with(['user', 'kamar.tipeKamar'])
            ->latest()
            ->get();
    }
}
