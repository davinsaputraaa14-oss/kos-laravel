<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKamarRequest;
use App\Http\Requests\UpdateKamarRequest;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $tipeKamarId = $request->input('tipe_kamar_id');

        $kamars = Kamar::with('tipeKamar')
            ->when($search, function ($query, $search) {
                return $query->where('nomor_kamar', 'like', "%{$search}%")
                             ->orWhere('fasilitas', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($tipeKamarId, function ($query, $tipeKamarId) {
                return $query->where('tipe_kamar_id', $tipeKamarId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tipeKamars = TipeKamar::all();

        return view('admin.kamar.index', compact('kamars', 'tipeKamars', 'search', 'status', 'tipeKamarId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipeKamars = TipeKamar::all();
        return view('admin.kamar.create', compact('tipeKamars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKamarRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        Kamar::create($data);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kamar $kamar)
    {
        $kamar->load('tipeKamar', 'pengajuans.user');
        return view('admin.kamar.show', compact('kamar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kamar $kamar)
    {
        $tipeKamars = TipeKamar::all();
        return view('admin.kamar.edit', compact('kamar', 'tipeKamars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKamarRequest $request, Kamar $kamar)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($kamar->foto && Storage::disk('public')->exists($kamar->foto)) {
                Storage::disk('public')->delete($kamar->foto);
            }
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $kamar->update($data);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kamar $kamar)
    {
        $activePengajuansCount = $kamar->pengajuans()->whereIn('status', ['pending', 'disetujui'])->count();

        if ($activePengajuansCount > 0) {
            return back()->with('error', 'Kamar memiliki pengajuan aktif (pending atau disetujui) dan tidak dapat dihapus.');
        }

        if ($kamar->foto && Storage::disk('public')->exists($kamar->foto)) {
            Storage::disk('public')->delete($kamar->foto);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
