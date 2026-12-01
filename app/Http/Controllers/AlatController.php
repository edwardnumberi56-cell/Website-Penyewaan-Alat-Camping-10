<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::latest()->get();
        return view('admin.alat.index', compact('alats'));
    }

    public function create()
    {
        return view('admin.alat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'harga_per_hari' => 'nullable|numeric|min:0',
            'stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadKeSupabase($request->file('gambar'));
        }

        Alat::create($data);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil disimpan.');
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.edit', compact('alat'));
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'harga_per_hari' => 'nullable|numeric|min:0',
            'stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadKeSupabase($request->file('gambar'));
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil dihapus.');
    }

    private function uploadKeSupabase($file): string
    {
        $supabaseUrl = rtrim((string) (config('services.supabase.url') ?: env('SUPABASE_URL')), '/');
        $supabaseKey = (string) (config('services.supabase.key') ?: env('SUPABASE_KEY'));
        $bucket = (string) (config('services.supabase.bucket') ?: env('SUPABASE_BUCKET', 'alat'));

        $ext = $file->getClientOriginalExtension() ?: ($file->extension() ?: 'bin');
        $path = 'alat/' . Str::uuid() . '.' . $ext;
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        $response = Http::withHeaders([
            'apikey' => $supabaseKey,
            'Authorization' => 'Bearer ' . $supabaseKey,
            'Content-Type' => $mimeType,
        ])->withBody(file_get_contents($file->getRealPath()), $mimeType)
          ->put("{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}");

        if (! $response->successful()) {
            throw new \RuntimeException('Gagal upload ke Supabase Storage: ' . $response->body());
        }

        return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$path}";
    }
}