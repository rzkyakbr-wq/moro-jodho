<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_page_renders_encyclopedia_pagination_qris_and_eceran(): void
    {
        $response = $this->get('/kasir');

        $response->assertStatus(200);
        $response->assertSee('Moro Jodho Tobacco');
        $response->assertSee('Menyediakan tembakau racik, original, flavor, racik rokok, alat linting, dll.');
        $response->assertSee('Tembakau Original');
        $response->assertSee('Tembakau Flavor');
        $response->assertSee('Tembakau Racik Rokok');
        $response->assertSee('Alat Linting');
        $response->assertSee('Filter');
        $response->assertSee('Papir');
        $response->assertSee('Cengkeh');
        $response->assertSee('Aksesoris');
        $response->assertSee('Dll');
        $response->assertSee('Riwayat Penjualan Hari Ini');
        $response->assertSee('Buka - Tutup');
        $response->assertSee('Sabang sampai Merauke');
        $response->assertSee('Tembakau Gayo');
        $response->assertSee('Tembakau Lembah Baliem');
        $response->assertSee('QRIS');
        $response->assertSee('Beli Bebas');
    }

    public function test_owner_page_hides_password_and_separates_kulakan_and_absensi(): void
    {
        $this->seed();

        $page = $this->get('/owner');
        $page->assertStatus(200)
            ->assertSee('Moro Jodho Tobacco')
            ->assertSee('Email Gmail Pemilik')
            ->assertSee('Riwayat Kulakan')
            ->assertSee('Diagram Dari Tanggal')
            ->assertSee('Jadwal Dari Tanggal')
            ->assertSee('Pilih Jenis Laporan Unduhan')
            ->assertSee('Unduh File Laporan')
            ->assertSee('Tembakau Original')
            ->assertSee('Tembakau Flavor')
            ->assertSee('Tembakau Racik Rokok')
            ->assertSee('Alat Linting')
            ->assertSee('Cengkeh')
            ->assertSee('bungkus')
            ->assertDontSee('MoroJodho#2026!');
    }

    public function test_kasir_login_auto_records_attendance(): void
    {
        $this->seed();

        $this->postJson('/pos-api/login', [
            'username' => 'Kasir Budi',
            'password' => 'MJ-KASIR-2026',
            'role' => 'kasir',
            'latitude' => -7.0051453,
            'longitude' => 110.4381254,
            'akurasi' => 10,
        ])->assertStatus(200);

        $absen = Absensi::where('karyawan', 'Kasir Budi')->first();
        $this->assertNotNull($absen);
        $this->assertEquals('Hadir', $absen->status);
        $this->assertEquals('masuk', $absen->tipe);
        $this->assertNotEmpty($absen->waktu);
        $this->assertNotNull($absen->tanggal_kerja);
        $this->assertEquals(10, $absen->akurasi);
    }

    public function test_kasir_can_submit_manual_absensi_without_qr(): void
    {
        $this->seed();

        $this->postJson('/pos-api/login', [
            'username' => 'Kasir Siti',
            'password' => 'MJ-KASIR-2026',
            'role' => 'kasir',
        ])->assertStatus(200);

        $this->postJson('/pos-api/absensi', [
            'shift' => 'Full Day / Lembur (09:00 - 21:00)',
            'status' => 'Hadir',
            'catatan' => 'Lembur sampai malam',
            'latitude' => -7.0051453,
            'longitude' => 110.4381254,
            'akurasi' => 12,
        ])->assertStatus(201)
            ->assertJsonPath('absensi.status', 'Hadir')
            ->assertJsonPath('absensi.is_lembur', true);
    }

    public function test_qris_custom_eceran_and_out_of_stock_detection(): void
    {
        $this->seed();

        $this->postJson('/pos-api/login', [
            'username' => 'morojodho.owner@gmail.com',
            'password' => 'MoroJodho#2026!',
            'role' => 'owner',
        ])->assertStatus(200);

        $createRes = $this->postJson('/pos-api/produk', [
            'nama' => 'Tembakau Uji Eceran',
            'kategori' => 'tembako olahan',
            'satuan' => 'gram',
            'stok' => 125,
            'harga_beli' => 40000,
            'harga_jual' => 70000,
            'harga_setengah_ons' => 36000,
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('produk.harga_setengah_ons', 36000);

        $produkId = $createRes->json('produk.id');

        $trxRes = $this->postJson('/pos-api/penjualan', [
            'items' => [
                ['id' => $produkId, 'qty' => 1, 'takaran' => '1_ons'],
                ['id' => $produkId, 'qty' => 1, 'takaran' => 'custom', 'custom_gram' => 25, 'custom_harga' => 18000],
            ],
            'metode_pembayaran' => 'QRIS',
            'bayar' => 0,
        ]);

        $trxRes->assertStatus(201)
            ->assertJsonPath('transaksi.total', 88000)
            ->assertJsonPath('transaksi.bayar', 88000)
            ->assertJsonPath('transaksi.kembali', 0)
            ->assertJsonPath('transaksi.metode_pembayaran', 'QRIS')
            ->assertJsonPath('stok_habis.0', 'Tembakau Uji Eceran');

        $this->assertEquals(0, Produk::findOrFail($produkId)->stok);

        $exportRes = $this->get('/owner/export?section=absensi&start_date=2026-01-01&end_date=2026-12-31');
        $exportRes->assertStatus(200)
            ->assertSee('Laporan Moro Jodho Tobacco')
            ->assertSee('Laporan Jadwal &amp; Absensi Kasir', false);
    }

    public function test_owner_can_edit_absensi_and_kasir_or_owner_can_edit_penjualan(): void
    {
        $this->seed();

        $this->postJson('/pos-api/login', [
            'username' => 'Kasir Andi',
            'password' => 'MJ-KASIR-2026',
            'role' => 'kasir',
        ])->assertStatus(200);

        $absen = Absensi::where('karyawan', 'Kasir Andi')->firstOrFail();

        $produk = Produk::create([
            'nama' => 'Papir Test Edit',
            'kategori' => 'papir',
            'satuan' => 'pack',
            'stok' => 10,
            'harga_beli' => 2000,
            'harga_jual' => 5000,
        ]);

        $trx = $this->postJson('/pos-api/penjualan', [
            'items' => [['id' => $produk->id, 'qty' => 2, 'takaran' => 'satuan']],
            'metode_pembayaran' => 'Cash',
            'bayar' => 15000,
        ])->assertStatus(201);

        $penjualanId = Penjualan::latest()->firstOrFail()->id;

        // Kasir edits penjualan (change qty 2 -> 3 and metode Cash -> QRIS)
        $this->postJson("/pos-api/penjualan/{$penjualanId}", [
            'metode_pembayaran' => 'QRIS',
            'bayar' => 0,
            'items' => [['qty' => 3, 'harga_jual' => 5000]],
        ])->assertStatus(200)
            ->assertJsonPath('penjualan.total', 15000)
            ->assertJsonPath('penjualan.metode_pembayaran', 'QRIS');

        $this->assertEquals(7, $produk->fresh()->stok);

        // Kasir cannot edit or delete absensi, and cannot delete penjualan
        $this->postJson("/pos-api/absensi/{$absen->id}", [
            'karyawan' => 'Kasir Andi',
            'shift' => 'Shift 1 (09:00 - 12:00)',
            'status' => 'Izin',
        ])->assertStatus(403);
        $this->deleteJson("/pos-api/absensi/{$absen->id}")->assertStatus(403);
        $this->deleteJson("/pos-api/penjualan/{$penjualanId}")->assertStatus(403);

        // Owner edits absensi status to Izin
        $this->postJson('/pos-api/login', [
            'username' => 'morojodho.owner@gmail.com',
            'password' => 'MoroJodho#2026!',
            'role' => 'owner',
        ])->assertStatus(200);

        $this->postJson("/pos-api/absensi/{$absen->id}", [
            'karyawan' => 'Kasir Andi',
            'shift' => 'Full Day / Lembur (09:00 - 21:00)',
            'status' => 'Izin',
            'catatan' => 'Diubah owner',
        ])->assertStatus(200)
            ->assertJsonPath('absensi.status', 'Izin')
            ->assertJsonPath('absensi.is_lembur', true);

        // Owner deletes penjualan (restores stock back to 10) and deletes absensi
        $this->deleteJson("/pos-api/penjualan/{$penjualanId}")->assertStatus(200);
        $this->assertEquals(10, $produk->fresh()->stok);
        $this->assertNull(Penjualan::find($penjualanId));

        $this->deleteJson("/pos-api/absensi/{$absen->id}")->assertStatus(200);
        $this->assertNull(Absensi::find($absen->id));

        // Owner edits and deletes kulakan
        $restockRes = $this->postJson("/pos-api/produk/{$produk->id}/restock", [
            'jumlah' => 5,
            'harga_beli' => 2500,
            'catatan' => 'Kulakan uji',
        ])->assertStatus(200);
        $this->assertEquals(15, $produk->fresh()->stok);

        $kulakanId = Pembelian::latest('id')->firstOrFail()->id;
        $this->postJson("/pos-api/kulakan/{$kulakanId}", [
            'jumlah' => 8,
            'harga_beli' => 3000,
            'catatan' => 'Koreksi kulakan',
        ])->assertStatus(200)
            ->assertJsonPath('pembelian.total_harga', 24000);
        $this->assertEquals(18, $produk->fresh()->stok);

        $this->deleteJson("/pos-api/kulakan/{$kulakanId}")->assertStatus(200);
        $this->assertEquals(10, $produk->fresh()->stok);
        $this->assertNull(Pembelian::find($kulakanId));
    }
}
