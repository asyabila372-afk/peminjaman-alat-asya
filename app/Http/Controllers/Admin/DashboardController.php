<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_user' => User::count(),
            'total_alat' => Alat::count(),
            'total_stok' => (int) Alat::sum('stok'),
            'pinjam_menunggu' => Peminjaman::where('status', 'menunggu')->count(),
            'pinjam_disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            'pinjam_dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
        ];

        $recentLogs = LogAktivitas::with('user')->latest('id')->take(6)->get();
        $recentPeminjaman = Peminjaman::with(['peminjam', 'detailPeminjaman.alat'])->latest('id')->take(5)->get();

        return view('admin.index', compact('stats', 'recentLogs', 'recentPeminjaman'));
    }
}
