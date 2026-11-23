<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('dari_tanggal');
        $endDate = $request->query('sampai_tanggal');
        $status = $request->query('status');

        $peminjamans = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.alat', 'pengembalian'])
            ->when($startDate, function ($query, $startDate) {
                $query->whereDate('tanggal_pinjam', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereDate('tanggal_pinjam', '<=', $endDate);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('tanggal_pinjam')
            ->paginate(15)
            ->withQueryString();

        return view('petugas.laporan.index', compact('peminjamans', 'startDate', 'endDate', 'status'));
    }

    public function cetak(Request $request): View
    {
        $startDate = $request->query('dari_tanggal');
        $endDate = $request->query('sampai_tanggal');
        $status = $request->query('status');

        $peminjamans = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.alat', 'pengembalian.petugas'])
            ->when($startDate, function ($query, $startDate) {
                $query->whereDate('tanggal_pinjam', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                $query->whereDate('tanggal_pinjam', '<=', $endDate);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('tanggal_pinjam')
            ->get();

        $totalDenda = $peminjamans->sum(fn ($p) => $p->pengembalian?->denda ?? 0);

        return view('petugas.laporan.cetak', compact('peminjamans', 'startDate', 'endDate', 'status', 'totalDenda'));
    }
}
