<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporan = $this->laporanBulanan($request);

        return view('admin.laporan.index', $laporan);
    }

    public function pdf(Request $request)
    {
        $laporan = $this->laporanBulanan($request);
        $namaFile = 'laporan-sewa-'.$laporan['bulan'].'.pdf';

        return Pdf::loadView('admin.laporan.pdf', $laporan)
            ->setPaper('a4', 'landscape')
            ->download($namaFile);
    }

    public function word(Request $request): Response
    {
        $laporan = $this->laporanBulanan($request);
        $namaFile = 'laporan-sewa-'.$laporan['bulan'].'.doc';
        $konten = view('admin.laporan.word', $laporan)->render();

        return response($konten, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$namaFile.'"',
        ]);
    }

    /**
     * @return array{
     *     bulan: string,
     *     bulanLabel: string,
     *     transaksis: Collection<int, Transaksi>,
     *     jumlahTransaksi: int,
     *     totalPendapatan: int,
     *     totalDenda: int
     * }
     */
    private function laporanBulanan(Request $request): array
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ]);

        $bulan = $validated['bulan'] ?? now()->format('Y-m');
        $tanggalMulai = Carbon::createFromFormat('!Y-m', $bulan)->startOfMonth();
        $tanggalAkhir = $tanggalMulai->copy()->endOfMonth();

        $transaksis = Transaksi::with(['user', 'alat'])
            ->whereBetween('tanggal_sewa', [
                $tanggalMulai->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->orderBy('tanggal_sewa')
            ->orderBy('id')
            ->get();

        $transaksiBerpendapatan = $transaksis->whereIn('status', ['Sedang Disewa', 'Selesai']);

        return [
            'bulan' => $bulan,
            'bulanLabel' => $tanggalMulai->locale('id')->translatedFormat('F Y'),
            'transaksis' => $transaksis,
            'jumlahTransaksi' => $transaksis->count(),
            'totalPendapatan' => $transaksiBerpendapatan->sum(fn (Transaksi $transaksi) => $transaksi->total_harga + $transaksi->denda),
            'totalDenda' => $transaksis->sum('denda'),
        ];
    }
}
