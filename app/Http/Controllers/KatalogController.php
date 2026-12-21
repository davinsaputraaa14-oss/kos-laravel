<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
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
            ->paginate(9)
            ->withQueryString();

        $tipeKamars = TipeKamar::all();

        return view('katalog.index', compact('kamars', 'tipeKamars', 'search', 'status', 'tipeKamarId'));
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('tipeKamar');
        return view('katalog.show', compact('kamar'));
    }
}
