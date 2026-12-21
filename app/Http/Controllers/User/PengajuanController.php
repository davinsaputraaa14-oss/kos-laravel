<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pengajuan::where('user_id', Auth::id())->with(['kamar.tipeKamar']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->latest()->paginate(10)->withQueryString();

        return view('user.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($kamar)
    {
        $kamar = Kamar::with('tipeKamar')->findOrFail($kamar);

        if ($kamar->status !== 'tersedia') {
            return redirect()->route('katalog.show', $kamar->id)->with('error', 'Kamar ini tidak tersedia untuk diajukan.');
        }

        return view('user.pengajuan.create', compact('kamar'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $kamar)
    {
        $kamar = Kamar::findOrFail($kamar);

        $request->validate([
            'tgl_mulai' => 'required|date|after_or_equal:today',
            'durasi_bulan' => 'required|integer|between:1,12',
            'catatan' => 'nullable|string',
        ]);

        if ($kamar->status !== 'tersedia') {
            return back()->withInput()->with('error', 'Kamar ini sudah tidak tersedia.');
        }

        // Cek apakah user sudah punya pengajuan pending untuk kamar yang sama
        $existingPending = Pengajuan::where('user_id', Auth::id())
            ->where('kamar_id', $kamar->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return back()->withInput()->with('error', 'Anda sudah memiliki pengajuan dengan status pending untuk kamar ini.');
        }

        Pengajuan::create([
            'user_id' => Auth::id(),
            'kamar_id' => $kamar->id,
            'tgl_mulai' => $request->tgl_mulai,
            'durasi_bulan' => $request->durasi_bulan,
            'status' => 'pending',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('user.pengajuan.index')->with('success', 'Pengajuan sewa berhasil dikirim dan menunggu persetujuan admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())
            ->with(['kamar.tipeKamar', 'pembayarans'])
            ->findOrFail($id);

        return view('user.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Cancel the specified resource.
     */
    public function cancel($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat dibatalkan.');
        }

        $pengajuan->update([
            'status' => 'dibatalkan',
        ]);

        return redirect()->route('user.pengajuan.index')->with('success', 'Pengajuan sewa berhasil dibatalkan.');
    }
}
