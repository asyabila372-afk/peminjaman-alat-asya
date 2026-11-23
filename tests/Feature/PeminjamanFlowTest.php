<?php

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->petugas = User::factory()->create(['role' => 'petugas']);
    $this->peminjam = User::factory()->create(['role' => 'peminjam']);

    $this->kategori = Kategori::factory()->create(['nama_kategori' => 'Alat Elektronik']);
    $this->alat = Alat::factory()->create([
        'kategori_id' => $this->kategori->id,
        'nama_alat' => 'Multimeter Digital',
        'stok' => 10,
        'kondisi' => 'baik',
    ]);
});

test('role middleware restricts unauthorized access', function () {
    // Peminjam tries to access admin dashboard
    $this->actingAs($this->peminjam)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    // Peminjam tries to access petugas dashboard
    $this->actingAs($this->peminjam)
        ->get(route('petugas.dashboard'))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->get(route('admin.dashboard'))
        ->assertOk();

    $this->actingAs($this->petugas)
        ->get(route('petugas.dashboard'))
        ->assertOk();
});

test('peminjam can create a multi-item borrowing request with database transaction', function () {
    $alat2 = Alat::factory()->create([
        'kategori_id' => $this->kategori->id,
        'nama_alat' => 'Obeng Set',
        'stok' => 5,
        'kondisi' => 'baik',
    ]);

    $response = $this->actingAs($this->peminjam)
        ->post(route('peminjam.peminjaman.store'), [
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali_rencana' => now()->addDays(3)->toDateString(),
            'items' => [
                ['alat_id' => $this->alat->id, 'jumlah' => 2],
                ['alat_id' => $alat2->id, 'jumlah' => 1],
            ],
        ]);

    $response->assertRedirect(route('peminjam.peminjaman.index'));

    $this->assertDatabaseHas('peminjaman', [
        'user_id' => $this->peminjam->id,
        'status' => 'menunggu',
    ]);

    $peminjaman = Peminjaman::where('user_id', $this->peminjam->id)->first();

    $this->assertDatabaseHas('detail_peminjaman', [
        'peminjaman_id' => $peminjaman->id,
        'alat_id' => $this->alat->id,
        'jumlah' => 2,
    ]);

    $this->assertDatabaseHas('detail_peminjaman', [
        'peminjaman_id' => $peminjaman->id,
        'alat_id' => $alat2->id,
        'jumlah' => 1,
    ]);
});

test('petugas can approve borrowing and tool stock is automatically deducted', function () {
    $peminjaman = Peminjaman::factory()->create([
        'user_id' => $this->peminjam->id,
        'status' => 'menunggu',
    ]);

    $peminjaman->detailPeminjaman()->create([
        'alat_id' => $this->alat->id,
        'jumlah' => 3,
    ]);

    $response = $this->actingAs($this->petugas)
        ->patch(route('petugas.peminjaman.approve', $peminjaman));

    $response->assertSessionHas('success');

    expect($peminjaman->fresh()->status)->toBe('disetujui')
        ->and($peminjaman->fresh()->petugas_id)->toBe($this->petugas->id)
        ->and($this->alat->fresh()->stok)->toBe(7); // 10 - 3 = 7

    $this->assertDatabaseHas('log_aktivitas', [
        'user_id' => $this->petugas->id,
    ]);
});

test('petugas cannot approve if requested quantity exceeds stock', function () {
    $peminjaman = Peminjaman::factory()->create([
        'user_id' => $this->peminjam->id,
        'status' => 'menunggu',
    ]);

    $peminjaman->detailPeminjaman()->create([
        'alat_id' => $this->alat->id,
        'jumlah' => 99, // Exceeds 10
    ]);

    $response = $this->actingAs($this->petugas)
        ->patch(route('petugas.peminjaman.approve', $peminjaman));

    $response->assertSessionHas('error');
    expect($peminjaman->fresh()->status)->toBe('menunggu')
        ->and($this->alat->fresh()->stok)->toBe(10);
});

test('peminjam can submit return and petugas can confirm with fine calculation and restore stock', function () {
    // 1. Initial state: approved loan of 2 units
    $this->alat->update(['stok' => 8]); // After deducted
    $peminjaman = Peminjaman::factory()->create([
        'user_id' => $this->peminjam->id,
        'status' => 'disetujui',
        'petugas_id' => $this->petugas->id,
        'tanggal_pinjam' => now()->subDays(5)->toDateString(),
        'tanggal_kembali_rencana' => now()->subDays(2)->toDateString(), // 2 days late
    ]);

    $peminjaman->detailPeminjaman()->create([
        'alat_id' => $this->alat->id,
        'jumlah' => 2,
    ]);

    // 2. Peminjam submits return
    $this->actingAs($this->peminjam)
        ->post(route('peminjam.peminjaman.ajukan-kembali', $peminjaman))
        ->assertSessionHas('success');

    $pengembalian = Pengembalian::where('peminjaman_id', $peminjaman->id)->first();
    expect($pengembalian)->not->toBeNull()
        ->and($pengembalian->status)->toBe('diajukan');

    // 3. Petugas confirms return with 2 days late (2 * 5000 = 10.000 denda)
    $this->actingAs($this->petugas)
        ->post(route('petugas.pengembalian.konfirmasi', $pengembalian), [
            'tanggal_dikembalikan' => now()->toDateString(),
            'denda' => null, // will auto calculate 2 days * 5000 = 10000
        ])
        ->assertSessionHas('success');

    $pengembalianFresh = $pengembalian->fresh();
    expect($pengembalianFresh->status)->toBe('dikonfirmasi')
        ->and((float) $pengembalianFresh->denda)->toBe(10000.0)
        ->and($peminjaman->fresh()->status)->toBe('dikembalikan')
        ->and($this->alat->fresh()->stok)->toBe(10); // 8 + 2 restored!
});

test('peminjam can upload payment proof and petugas can approve or reject it', function () {
    Storage::fake('public');

    $peminjaman = Peminjaman::factory()->create([
        'user_id' => $this->peminjam->id,
        'status' => 'dikembalikan',
        'petugas_id' => $this->petugas->id,
        'tanggal_pinjam' => now()->subDays(5)->toDateString(),
        'tanggal_kembali_rencana' => now()->subDays(2)->toDateString(),
    ]);

    $pengembalian = Pengembalian::factory()->create([
        'peminjaman_id' => $peminjaman->id,
        'tanggal_dikembalikan' => now()->toDateString(),
        'denda' => 10000,
        'status_pembayaran' => 'belum_dibayar',
        'status' => 'dikonfirmasi',
        'petugas_id' => $this->petugas->id,
    ]);

    expect($pengembalian->isBelumDibayar())->toBeTrue();

    // 1. Peminjam uploads payment proof
    $file = UploadedFile::fake()->image('bukti_transfer.jpg');
    $response = $this->actingAs($this->peminjam)
        ->post(route('peminjam.pengembalian.upload-bukti', $pengembalian), [
            'bukti_pembayaran' => $file,
        ]);

    $response->assertSessionHas('success');

    $pengembalianFresh = $pengembalian->fresh();
    expect($pengembalianFresh->isMenungguVerifikasi())->toBeTrue()
        ->and($pengembalianFresh->bukti_pembayaran)->not->toBeNull();

    Storage::disk('public')->assertExists($pengembalianFresh->bukti_pembayaran);

    // 2. Petugas can reject payment proof (e.g. invalid transfer slip)
    $this->actingAs($this->petugas)
        ->post(route('petugas.pengembalian.verifikasi-denda', $pengembalianFresh), [
            'aksi' => 'tolak',
        ])
        ->assertSessionHas('info');

    $pengembalianRejected = $pengembalian->fresh();
    expect($pengembalianRejected->isBelumDibayar())->toBeTrue()
        ->and($pengembalianRejected->bukti_pembayaran)->toBeNull();

    // 3. Peminjam re-uploads valid proof
    $newFile = UploadedFile::fake()->image('bukti_transfer_valid.jpg');
    $this->actingAs($this->peminjam)
        ->post(route('peminjam.pengembalian.upload-bukti', $pengembalian), [
            'bukti_pembayaran' => $newFile,
        ])
        ->assertSessionHas('success');

    expect($pengembalian->fresh()->isMenungguVerifikasi())->toBeTrue();

    // 4. Petugas approves payment proof (becomes Lunas)
    $this->actingAs($this->petugas)
        ->post(route('petugas.pengembalian.verifikasi-denda', $pengembalian), [
            'aksi' => 'setujui',
        ])
        ->assertSessionHas('success');

    expect($pengembalian->fresh()->isLunas())->toBeTrue();
});
