<?php

namespace Database\Factories;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    protected $model = Peminjaman::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $pinjam = fake()->dateTimeBetween('-1 month', 'now');
        $kembali = (clone $pinjam)->modify('+7 days');

        return [
            'user_id' => User::factory(),
            'petugas_id' => null,
            'tanggal_pinjam' => $pinjam->format('Y-m-d'),
            'tanggal_kembali_rencana' => $kembali->format('Y-m-d'),
            'status' => 'menunggu',
        ];
    }
}
