<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TransaksiController extends Controller
{
    // --- BAGIAN PENYEWA (USER) ---

    public function store(Request $request, Alat $alat)
    {
        $request->validate([
            'tanggal_sewa'    => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'jumlah'          => 'required|integer|min:1|max:' . $alat->stok,
        ]);

        $tglSewa    = Carbon::parse($request->tanggal_sewa);
        $tglKembali = Carbon::parse($request->tanggal_kembali);
        $durasiHari = $tglSewa->diffInDays($tglKembali);
        $totalHarga = $durasiHari * $alat->harga_per_hari * $request->jumlah;

        DB::transaction(function () use ($request, $alat, $totalHarga) {
            Transaksi::create([
                'user_id'         => Auth::id(),
                'alat_camping_id' => $alat->id,
                'tanggal_sewa'    => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'jumlah'          => $request->jumlah,
                'total_harga'     => $totalHarga,
                'status'          => 'Menunggu Pembayaran',
            ]);

            // Kurangi stok sementara saat booking dibuat
            $alat->decrement('stok', $request->jumlah);
        });

        return redirect()->route('transaksi.riwayat')->with('success', 'Booking berhasil! Silakan unggah bukti pembayaran.');
    }

    public function riwayat()
    {
        $transaksis = Transaksi::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transaksi.riwayat', compact('transaksis'));
    }

    public function uploadBukti(Request $request, Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id(), 403);

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file        = $request->file('bukti_bayar');
        $fileName    = 'bukti_' . $transaksi->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $bucket      = env('SUPABASE_BUCKET', 'bukti-bayar');
        $supabaseUrl = rtrim((string) env('SUPABASE_URL'), '/');
        $supabaseKey = (string) env('SUPABASE_KEY');

        if ($supabaseUrl === '' || $supabaseKey === '') {
            return back()->withErrors(['bukti_bayar' => 'Konfigurasi Supabase Storage belum lengkap.']);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $supabaseKey,
            'apikey'        => $supabaseKey,
            'Content-Type'  => $file->getMimeType(),
        ])->withBody(file_get_contents($file->getRealPath()), $file->getMimeType())
          ->put("{$supabaseUrl}/storage/v1/object/{$bucket}/{$fileName}");

        if ($response->failed()) {
            return back()->withErrors(['bukti_bayar' => 'Gagal mengunggah bukti pembayaran ke storage.']);
        }

        $publicUrl = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$fileName}";

        $transaksi->update([
            'bukti_bayar' => $publicUrl,
            'status'      => 'Menunggu Verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }

    // --- BAGIAN ADMIN ---

    public function adminIndex()
    {
        $transaksis = Transaksi::with(['user', 'alat'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:Sedang Disewa,Selesai,Dibatalkan',
            'denda'  => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $transaksi) {
            $statusLama = $transaksi->status;
            $statusBaru = $request->status;

            // Kembalikan stok jika transaksi dibatalkan atau alat sudah dikembalikan (Selesai)
            if (in_array($statusBaru, ['Selesai', 'Dibatalkan']) && !in_array($statusLama, ['Selesai', 'Dibatalkan'])) {
                $transaksi->alat->increment('stok', $transaksi->jumlah);
            }

            $transaksi->update([
                'status' => $statusBaru,
                'denda'  => $request->denda ?? $transaksi->denda,
            ]);
        });

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function nota(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $transaksi->load(['user', 'alat']);

        return view('transaksi.nota', compact('transaksi'));
    }
}