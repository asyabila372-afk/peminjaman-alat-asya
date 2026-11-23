<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'menunggu_approval' => Peminjaman::where('status', 'menunggu')->count(),
            'menunggu_kembali' => Pengembalian::where('status', 'diajukan')->count(),
            'sedang_dipinjam' => Peminjaman::where('status', 'disetujui')->count(),
            'total_alat' => Alat::count(),
        ];

        $pendingPeminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.alat'])
            ->where('status', 'menunggu')
            ->latest('id')
            ->take(5)
            ->get();

        $pendingPengembalian = Pengembalian::with(['peminjaman.peminjam', 'peminjaman.detailPeminjaman.alat'])
            ->where('status', 'diajukan')
            ->latest('id')
            ->take(5)
            ->get();

        return view('petugas.index', compact('stats', 'pendingPeminjaman', 'pendingPengembalian'));
    }
}
