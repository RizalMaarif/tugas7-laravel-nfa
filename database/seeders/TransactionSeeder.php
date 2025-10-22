<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Book;

class TransactionSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // Ambil semua user dan book yang sudah ada
        $users = User::all();
        $books = Book::all();

        // Jika kosong, hentikan agar tidak error
        if ($users->isEmpty() || $books->isEmpty()) {
            $this->command->warn('⚠️ Harap seed User dan Book terlebih dahulu!');
            return;
        }

        // Buat 5 transaksi dummy
        foreach (range(1, 5) as $i) {
            Transaction::create([
                'user_id' => $users->random()->id,
                'book_id' => $books->random()->id,
                'transaction_date' => now()->subDays(rand(0, 10)),
                'status' => ['borrowed', 'returned'][rand(0, 1)],
            ]);
        }

        $this->command->info(' 5 data transaksi berhasil dibuat.');
    }
}
