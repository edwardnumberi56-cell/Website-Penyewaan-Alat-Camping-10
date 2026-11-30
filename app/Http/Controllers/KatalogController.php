<?php

namespace App\Http\Controllers;

use App\Models\AlatCamping;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = AlatCamping::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('nama_alat', 'like', '%' . $request->search . '%');
        }

        $alats = $query->latest()->get();
        return view('katalog.index', compact('alats'));
    }

    public function show(AlatCamping $alat)
    {
        return view('katalog.show', compact('alat'));
    }
}