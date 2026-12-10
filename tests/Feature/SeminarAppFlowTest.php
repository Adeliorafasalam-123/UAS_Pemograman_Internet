<?php

namespace Tests\Feature;

use App\Models\kategoriModel;
use App\Models\seminarModel;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SeminarAppFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login_on_all_pages(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/keranjang')->assertRedirect(route('login'));
        $this->get('/admin/event')->assertRedirect(route('login'));
        $this->get('/admin/kategori')->assertRedirect(route('login'));
        $this->get('/admin/transaksi')->assertRedirect(route('login'));
    }

    public function test_user_can_buy_multiple_tickets_and_stock_decreases(): void
    {
        $kategori = kategoriModel::create([
            'nama_kategori' => 'Test Kategori',
            'deskripsi_kategori' => 'Deskripsi test',
        ]);

        $seminar = seminarModel::create([
            'judul_seminar' => 'Workshop Testing Laravel',
            'tema_seminar' => 'Automated Testing',
            'kategori_id' => $kategori->id,
            'deskripsi_seminar' => 'Belajar automated testing.',
            'pembicara_seminar' => 'Tester',
            'benefit_seminar' => 'Sertifikat',
            'penyelenggara' => 'Lab Dev',
            'format_acara' => 'Online',
            'lokasi_pelaksanaan' => 'Zoom',
            'terakhir_daftar' => '2026-12-20',
            'waktu_pelaksanaan' => '2026-12-25',
            'jam_pelaksanaan' => '10:00:00',
            'harga_tiket' => 50000,
            'sisa_tiket' => 10,
        ]);

        // Register & Login User
        $this->post('/register', [
            'name' => 'Test Pembeli',
            'email' => 'pembeli.test@example.com',
            'role' => 'user',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'pembeli.test@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('user.home'));

        // User tidak boleh akses halaman Admin
        $this->get('/admin/event')->assertRedirect(route('user.home'));

        // User beli langsung 3 tiket, lalu ubah jadi 4 tiket di keranjang
        $this->post("/keranjang/tambah/{$seminar->id}", ['qty' => 3]);
        $this->patch("/keranjang/update/{$seminar->id}", ['qty' => 4]);

        // Checkout -> stok berkurang dari 10 ke 6
        $this->post('/checkout')->assertRedirect(route('user.home'));

        $seminar->refresh();
        $this->assertEquals(6, $seminar->sisa_tiket);
        $this->assertDatabaseHas('tb_transaksi', [
            'seminar_id' => $seminar->id,
            'jumlah_tiket' => 4,
            'total_harga' => 200000,
        ]);
    }

    public function test_admin_can_access_admin_and_client_pages(): void
    {
        // Register & Login Admin
        $this->post('/register', [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@example.com',
            'role' => 'admin',
            'password' => 'admin123',
            'password_confirmation' => 'admin123',
        ])->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'admin.baru@example.com',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.seminar.index'));

        // Admin bisa akses halaman Admin
        $this->get('/admin/event')->assertStatus(200);
        $this->get('/admin/kategori')->assertStatus(200);
        $this->get('/admin/transaksi')->assertStatus(200);

        // Admin juga bisa melihat halaman sisi Client / User
        $this->get('/')->assertStatus(200)->assertSee('Panel Admin');
        $this->get('/keranjang')->assertStatus(200);
    }
}
