<?php

namespace App\Models;

use Database\Factories\KategoriFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    /** @use HasFactory<KategoriFactory> */
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'kode_kategori',
    ];

    protected static function booted(): void
    {
        static::saving(function (Kategori $kategori) {
            if (empty($kategori->kode_kategori) && ! empty($kategori->nama_kategori)) {
                $clean = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kategori->nama_kategori), 0, 3));
                $kategori->kode_kategori = $clean ?: 'KAT';
            } else {
                $kategori->kode_kategori = strtoupper(trim($kategori->kode_kategori));
            }
        });
    }

    /**
     * @return HasMany<Alat, $this>
     */
    public function alat(): HasMany
    {
        return $this->hasMany(Alat::class, 'kategori_id');
    }
}
