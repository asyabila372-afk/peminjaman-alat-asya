<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $peminjamans = Peminjaman::with(['detailPeminjaman.alat', 'pengembalian', 'petugas'])
            ->where('user_id', auth()->id())
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('peminjam.peminjaman.index', compact('peminjamans', 'status'));
    }

    public function create(): View
    {
        $alats = Alat::with('kategori')
            ->where('kondisi', 'baik')
            ->where('stok', '>', 0)
            ->orderBy('nama_alat')
            ->get();

        return view('peminjam.peminjaman.create', compact('alats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.alat_id' => ['required', 'exists:alat,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        // Validate stock availability
        foreach ($validated['items'] as $item) {
            $alat = Alat::findOrFail($item['alat_id']);
            if ($alat->stok < $item['jumlah']) {
                return back()
                    ->withInput()
                    ->with('error', "Stok untuk '{$alat->nama_alat}' tidak mencukupi (Tersedia: {$alat->stok}).");
            }
        }

        DB::transaction(function () use ($validated) {
            $peminjaman = Peminjaman::create([
                'user_id' => auth()->id(),
                'petugas_id' => null,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'status' => 'menunggu',
            ]);

            foreach ($validated['items'] as $item) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'alat_id' => $item['alat_id'],
                    'jumlah' => $item['jumlah'],
                ]);
            }

            ActivityLogger::log("Mengajukan peminjaman alat ID #{$peminjaman->id}");
        });

        return redirect()
            ->route('peminjam.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dibuat dan menunggu persetujuan petugas.');
    }

    public function ajukanKembali(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403, 'Anda bukan pemilik pengajuan peminjaman ini.');
        }

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Hanya peminjaman dengan status disetujui yang dapat diajukan pengembalian.');
        }

        if ($peminjaman->pengembalian) {
            return back()->with('info', 'Pengembalian untuk peminjaman ini sudah pernah diajukan sebelumnya.');
        }

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_dikembalikan' => now()->toDateString(),
            'denda' => 0,
            'petugas_id' => null,
            'status' => 'diajukan',
        ]);

        ActivityLogger::log("Mengajukan pengembalian alat untuk peminjaman ID #{$peminjaman->id}");

        return back()->with('success', 'Pengajuan pengembalian berhasil diajukan. Menunggu konfirmasi petugas lab.');
    }

    public function uploadBukti(Request $request, Pengembalian $pengembalian): RedirectResponse
    {
        if ($pengembalian->peminjaman->user_id !== auth()->id()) {
            abort(403, 'Anda bukan pemilik transaksi peminjaman ini.');
        }

        if ($pengembalian->denda <= 0) {
            return back()->with('info', 'Transaksi ini tidak memiliki denda.');
        }

        if ($pengembalian->isLunas()) {
            return back()->with('info', 'Denda untuk transaksi ini sudah berstatus lunas.');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($pengembalian->bukti_pembayaran) {
            Storage::disk('public')->delete($pengembalian->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        $pengembalian->update([
            'bukti_pembayaran' => $path,
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);

        ActivityLogger::log("Mengunggah bukti transfer denda untuk peminjaman ID #{$pengembalian->peminjaman_id}");

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi petugas lab.');
    }
}
