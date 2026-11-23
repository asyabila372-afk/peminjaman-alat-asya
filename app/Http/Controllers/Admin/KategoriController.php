<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $kategoris = Kategori::withCount('alat')
            ->when($search, function ($query, $search) {
                $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategori,nama_kategori'],
            'kode_kategori' => ['nullable', 'string', 'max:10', 'alpha_num', 'unique:kategori,kode_kategori'],
        ]);

        $kategori = Kategori::create($validated);

        ActivityLogger::log("Menambahkan kategori alat: {$kategori->nama_kategori} ({$kategori->kode_kategori})");

        return back()->with('success', 'Kategori alat berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', "unique:kategori,nama_kategori,{$kategori->id}"],
            'kode_kategori' => ['nullable', 'string', 'max:10', 'alpha_num', "unique:kategori,kode_kategori,{$kategori->id}"],
        ]);

        $kategori->update($validated);

        ActivityLogger::log("Memperbarui kategori alat: {$kategori->nama_kategori} ({$kategori->kode_kategori})");

        return back()->with('success', 'Kategori alat berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $nama = $kategori->nama_kategori;
        $kategori->delete();

        ActivityLogger::log("Menghapus kategori alat: {$nama}");

        return back()->with('success', 'Kategori alat berhasil dihapus.');
    }
}
