<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatCamping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatCampingController extends Controller
{
    public function index()
    {
        $alats = AlatCamping::latest()->get();
        return view('admin.alat.index', compact('alats'));
    }

    public function create()
    {
        return view('admin.alat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat'      => 'required|string|max:100',
            'kategori'       => 'required|in:Tenda,Tas & Carrier,Alat Masak,Penerangan,Sleeping Gear',
            'deskripsi'      => 'nullable|string',
            'harga_per_hari' => 'required|integer|min:1000',
            'stok'           => 'required|integer|min:0',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        AlatCamping::create($data);

        return redirect()->route('admin.alat.index')->with('success', 'Alat camping berhasil ditambahkan.');
    }

    public function edit(AlatCamping $alat)
    {
        return view('admin.alat.edit', compact('alat'));
    }

    public function update(Request $request, AlatCamping $alat)
    {
        $data = $request->validate([
            'nama_alat'      => 'required|string|max:100',
            'kategori'       => 'required|in:Tenda,Tas & Carrier,Alat Masak,Penerangan,Sleeping Gear',
            'deskripsi'      => 'nullable|string',
            'harga_per_hari' => 'required|integer|min:1000',
            'stok'           => 'required|integer|min:0',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(AlatCamping $alat)
    {
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }
        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil dihapus.');
    }
}