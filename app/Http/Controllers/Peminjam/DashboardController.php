<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        $stats = [
            'aktif' => Peminjaman::where('user_id', $userId)->where('status', 'disetujui')->count(),
            'menunggu' => Peminjaman::where('user_id', $userId)->where('status', 'menunggu')->count(),
            'selesai' => Peminjaman::where('user_id', $userId)->where('status', 'dikembalikan')->count(),
            'total_alat_tersedia' => Alat::where('stok', '>', 0)->where('kondisi', 'baik')->count(),
        ];

        $pinjamanAktif = Peminjaman::with(['detailPeminjaman.alat', 'pengembalian'])
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->latest('id')
            ->get();

        $katalogPopuler = Alat::with('kategori')
            ->where('kondisi', 'baik')
            ->orderByDesc('stok')
            ->take(4)
            ->get();

        return view('peminjam.index', compact('stats', 'pinjamanAktif', 'katalogPopuler'));
    }
}
