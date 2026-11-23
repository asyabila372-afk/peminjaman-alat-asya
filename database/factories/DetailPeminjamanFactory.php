<?php

namespace Database\Factories;

use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailPeminjaman>
 */
class DetailPeminjamanFactory extends Factory
{
    protected $model = DetailPeminjaman::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'peminjaman_id' => Peminjaman::factory(),
            'alat_id' => Alat::factory(),
            'jumlah' => fake()->numberBetween(1, 3),
        ];
    }
}
