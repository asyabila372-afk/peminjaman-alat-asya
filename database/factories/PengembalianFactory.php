<?php

namespace Database\Factories;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengembalian>
 */
class PengembalianFactory extends Factory
{
    protected $model = Pengembalian::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'peminjaman_id' => Peminjaman::factory(),
            'tanggal_dikembalikan' => now()->toDateString(),
            'denda' => 0,
            'petugas_id' => User::factory()->state(['role' => 'petugas']),
            'status' => 'dikonfirmasi',
        ];
    }
}
