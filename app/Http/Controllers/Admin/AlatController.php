<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $kategoriId = $request->query('kategori_id');
        $kondisi = $request->query('kondisi');

        $alats = Alat::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_alat', 'like', "%{$search}%")
                        ->orWhere('kode_alat', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, function ($query, $kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($kondisi, function ($query, $kondisi) {
                $query->where('kondisi', $kondisi);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.alat.index', compact('alats', 'kategoris', 'search', 'kategoriId', 'kondisi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_alat' => ['nullable', 'string', 'max:30', 'unique:alat,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak', 'perbaikan'])],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('alat', 'public');
        }

        // Jika kode_alat kosong, buat kode sederhana otomatis dari prefix kategori + nomor urut
        if (empty($validated['kode_alat'])) {
            $kategori = Kategori::find($validated['kategori_id']);
            $prefix = $kategori->kode_kategori ?: strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kategori->nama_kategori), 0, 3));
            $count = Alat::where('kategori_id', $validated['kategori_id'])->count() + 1;
            $validated['kode_alat'] = sprintf('%s-%03d', $prefix ?: 'ALT', $count);
        } else {
            $validated['kode_alat'] = strtoupper(trim($validated['kode_alat']));
        }

        $alat = Alat::create($validated);

        ActivityLogger::log("Menambahkan data alat: [{$alat->kode_alat}] {$alat->nama_alat} (stok: {$alat->stok})");

        return back()->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function update(Request $request, Alat $alat): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_alat' => ['required', 'string', 'max:30', "unique:alat,kode_alat,{$alat->id}"],
            'nama_alat' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak', 'perbaikan'])],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('alat', 'public');
        }

        $validated['kode_alat'] = strtoupper(trim($validated['kode_alat']));
        $alat->update($validated);

        ActivityLogger::log("Memperbarui data alat: [{$alat->kode_alat}] {$alat->nama_alat}");

        return back()->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat): RedirectResponse
    {
        $nama = $alat->nama_alat;
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }
        $alat->delete();

        ActivityLogger::log("Menghapus data alat: {$nama}");

        return back()->with('success', 'Data alat berhasil dihapus.');
    }
}
