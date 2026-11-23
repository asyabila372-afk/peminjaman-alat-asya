<?php

namespace Database\Factories;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alat>
 */
class AlatFactory extends Factory
{
    protected $model = Alat::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'nama_alat' => fake()->words(2, true),
            'stok' => fake()->numberBetween(1, 20),
            'kondisi' => fake()->randomElement(['baik', 'rusak', 'perbaikan']),
        ];
    }
}
