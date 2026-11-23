<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $pengembalians = Pengembalian::with([
            'peminjaman.peminjam',
            'peminjaman.detailPeminjaman.alat',
            'petugas',
        ])
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('peminjaman.peminjam', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pengembalian.index', compact('pengembalians', 'status', 'search'));
    }

    public function konfirmasi(Request $request, Pengembalian $pengembalian): RedirectResponse
    {
        if ($pengembalian->status === 'dikonfirmasi') {
            return back()->with('error', 'Pengembalian ini sudah dikonfirmasi sebelumnya.');
        }

        $validated = $request->validate([
            'tanggal_dikembalikan' => ['required', 'date'],
            'denda' => ['nullable', 'numeric', 'min:0'],
        ]);

        $tanggalDikembalikan = Carbon::parse($validated['tanggal_dikembalikan'])->startOfDay();
        $tanggalRencana = Carbon::parse($pengembalian->peminjaman->tanggal_kembali_rencana)->startOfDay();

        // Calculate automatic fine if not manually provided or default 5.000 / day
        $denda = $validated['denda'];
        if ($denda === null) {
            if ($tanggalDikembalikan->greaterThan($tanggalRencana)) {
                $selisihHari = $tanggalRencana->diffInDays($tanggalDikembalikan);
                $denda = $selisihHari * 5000;
            } else {
                $denda = 0;
            }
        }

        $statusPembayaran = $denda > 0 ? 'belum_dibayar' : 'lunas';

        DB::transaction(function () use ($pengembalian, $tanggalDikembalikan, $denda, $statusPembayaran) {
            $pengembalian->update([
                'tanggal_dikembalikan' => $tanggalDikembalikan->toDateString(),
                'denda' => $denda,
                'status_pembayaran' => $statusPembayaran,
                'petugas_id' => auth()->id(),
                'status' => 'dikonfirmasi',
            ]);

            // Update peminjaman status
            $peminjaman = $pengembalian->peminjaman;
            $peminjaman->update([
                'status' => 'dikembalikan',
            ]);

            // Return stock to inventory
            $peminjaman->load('detailPeminjaman.alat');
            foreach ($peminjaman->detailPeminjaman as $detail) {
                $detail->alat->increment('stok', $detail->jumlah);
            }

            $infoStatusBayar = $denda > 0 ? ' [Status Denda: BELUM DIBAYAR]' : '';
            ActivityLogger::log("Mengonfirmasi pengembalian alat ID #{$peminjaman->id} (Denda: Rp ".number_format($denda, 0, ',', '.')."{$infoStatusBayar})");
        });

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi dan stok alat telah dikembalikan.');
    }

    public function verifikasiDenda(Request $request, Pengembalian $pengembalian): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
        ]);

        if ($pengembalian->denda <= 0) {
            return back()->with('info', 'Transaksi ini tidak memiliki tagihan denda.');
        }

        if ($validated['aksi'] === 'setujui') {
            $pengembalian->update([
                'status_pembayaran' => 'lunas',
            ]);

            ActivityLogger::log("Menyetujui pembayaran denda peminjaman ID #{$pengembalian->peminjaman_id} sebesar Rp ".number_format($pengembalian->denda, 0, ',', '.').' (LUNAS)');

            return back()->with('success', 'Pembayaran denda sebesar Rp '.number_format($pengembalian->denda, 0, ',', '.').' berhasil disetujui (LUNAS).');
        }

        // Tolak bukti pembayaran
        if ($pengembalian->bukti_pembayaran) {
            Storage::disk('public')->delete($pengembalian->bukti_pembayaran);
        }

        $pengembalian->update([
            'status_pembayaran' => 'belum_dibayar',
            'bukti_pembayaran' => null,
        ]);

        ActivityLogger::log("Menolak bukti pembayaran denda peminjaman ID #{$pengembalian->peminjaman_id} (Bukti tidak valid)");

        return back()->with('info', 'Bukti pembayaran ditolak. Status denda dikembalikan ke Belum Dibayar agar siswa dapat mengunggah bukti yang valid.');
    }
}
