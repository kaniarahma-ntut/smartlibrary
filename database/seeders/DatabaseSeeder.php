<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Peminjaman;
use App\Models\Denda;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create users safely (no duplicates)
        $admin = User::updateOrCreate(
            ['google_id' => 'admin_google_123'],
            [
                'email' => 'admin@library.com',
                'nama_lengkap' => 'Admin Utama',
                'role' => 'admin',
                'alamat' => 'Jl. Admin No.1',
                'kecamatan' => 'Admin',
                'no_hp' => '081234567890',
                'foto_profil' => null,
            ]
        );

        $pustakawan = User::updateOrCreate(
            ['google_id' => 'pustakawan_google_456'],
            [
                'email' => 'pustakawan@library.com',
                'nama_lengkap' => 'Pustakawan Budi',
                'role' => 'pustakawan',
                'alamat' => 'Jl. Pustaka No.2',
                'kecamatan' => 'Pustaka',
                'no_hp' => '081234567891',
                'foto_profil' => null,
            ]
        );

        $anggota1 = User::updateOrCreate(
            ['google_id' => 'anggota_google_789'],
            [
                'email' => 'anggota@example.com',
                'nama_lengkap' => 'Anggota Siti',
                'role' => 'anggota',
                'alamat' => 'Jl. Anggota No.3',
                'kecamatan' => 'Anggota',
                'no_hp' => '081234567892',
                'foto_profil' => null,
            ]
        );

        // Books
        $book1 = Book::updateOrCreate(
            ['ISBN' => '978-1234567890'],
            [
                'judul' => 'Laravel untuk Pemula',
                'penulis' => 'Taylor Otwell',
                'deskripsi' => 'Buku panduan Laravel',
                'kategori' => 'Programming',
                'cover' => null,
            ]
        );

        $book2 = Book::updateOrCreate(
            ['ISBN' => '978-0987654321'],
            [
                'judul' => 'Advanced Tailwind CSS',
                'penulis' => 'Adam Wathan',
                'deskripsi' => 'Mendalam tentang Tailwind',
                'kategori' => 'CSS',
                'cover' => null,
            ]
        );

        // BookItems
        $item1 = BookItem::updateOrCreate(
            ['kode_buku' => 'LAR-001'],
            [
                'book_id' => $book1->id,
                'kode_qr' => 'QR_LAR_001',
                'status_ketersediaan' => 'Dipinjam',
            ]
        );

        $item2 = BookItem::updateOrCreate(
            ['kode_buku' => 'LAR-002'],
            [
                'book_id' => $book1->id,
                'kode_qr' => 'QR_LAR_002',
                'status_ketersediaan' => 'Tersedia',
            ]
        );

        $item3 = BookItem::updateOrCreate(
            ['kode_buku' => 'TAIL-001'],
            [
                'book_id' => $book2->id,
                'kode_qr' => 'QR_TAIL_001',
                'status_ketersediaan' => 'Tersedia',
            ]
        );

        // Peminjamans (some overdue, some not)
        $loan1 = Peminjaman::updateOrCreate(
            ['user_id' => $anggota1->id, 'book_item_id' => $item1->id],
            [
                'status_peminjaman' => 'dipinjam',
                'tgl_pinjam' => Carbon::now()->subDays(20),
                'due_at' => Carbon::now()->subDays(5),
                'requested_return_at' => null,
                'returned_at' => null,
            ]
        );

        $loan2 = Peminjaman::updateOrCreate(
            ['user_id' => $anggota1->id, 'book_item_id' => $item3->id],
            [
                'status_peminjaman' => 'dipinjam',
                'tgl_pinjam' => Carbon::now()->subDays(5),
                'due_at' => Carbon::now()->addDays(2),
                'requested_return_at' => null,
                'returned_at' => null,
            ]
        );

        // Dendas (for overdue)
        Denda::updateOrCreate(
            ['peminjaman_id' => $loan1->id],
            [
                'status_pembayaran' => 'belum',
                'jumlah_denda' => 5000,
                'id_payment' => null,
                'paid_at' => null,
            ]
        );
    }
}
