<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTipeKamarRequest;
use App\Http\Requests\UpdateTipeKamarRequest;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class TipeKamarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tipeKamars = TipeKamar::when($search, function ($query, $search) {
                return $query->where('nama_tipe', 'like', "%{$search}%")
                             ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tipe_kamar.index', compact('tipeKamars', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tipe_kamar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTipeKamarRequest $request)
    {
        TipeKamar::create($request->validated());

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipeKamar $tipeKamar)
    {
        return view('admin.tipe_kamar.show', compact('tipeKamar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TipeKamar $tipeKamar)
    {
        return view('admin.tipe_kamar.edit', compact('tipeKamar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTipeKamarRequest $request, TipeKamar $tipeKamar)
    {
        $tipeKamar->update($request->validated());

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipeKamar $tipeKamar)
    {
        if ($tipeKamar->kamars()->count() > 0) {
            return back()->with('error', 'Tipe kamar masih dipakai oleh kamar dan tidak dapat dihapus.');
        }

        $tipeKamar->delete();

        return redirect()->route('admin.tipe-kamar.index')->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
