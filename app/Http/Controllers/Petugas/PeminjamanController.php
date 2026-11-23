<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $peminjamans = Peminjaman::with(['peminjam', 'petugas', 'detailPeminjaman.alat', 'pengembalian'])
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('peminjam', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.peminjaman.index', compact('peminjamans', 'status', 'search'));
    }

    public function approve(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Status peminjaman ini sudah tidak valid untuk disetujui.');
        }

        // Check stock availability
        $peminjaman->load('detailPeminjaman.alat');
        foreach ($peminjaman->detailPeminjaman as $detail) {
            if ($detail->alat->stok < $detail->jumlah) {
                return back()->with('error', "Stok alat '{$detail->alat->nama_alat}' tidak mencukupi (Tersedia: {$detail->alat->stok}, Diminta: {$detail->jumlah}).");
            }
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'disetujui',
                'petugas_id' => auth()->id(),
            ]);

            // Deduct stock
            foreach ($peminjaman->detailPeminjaman as $detail) {
                $detail->alat->decrement('stok', $detail->jumlah);
            }

            ActivityLogger::log("Menyetujui peminjaman ID #{$peminjaman->id} oleh {$peminjaman->peminjam->name}");
        });

        return back()->with('success', 'Peminjaman berhasil disetujui dan stok alat otomatis dikurangi.');
    }

    public function reject(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman ini sudah tidak dalam status menunggu.');
        }

        $peminjaman->update([
            'status' => 'ditolak',
            'petugas_id' => auth()->id(),
        ]);

        ActivityLogger::log("Menolak peminjaman ID #{$peminjaman->id} oleh {$peminjaman->peminjam->name}");

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }
}
