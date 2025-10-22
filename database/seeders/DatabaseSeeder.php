<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder aplikasi.
     */
    public function run(): void
    {
        // Contoh data user dummy
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Jalankan seeder Author dan Book
        $this->call([
            AuthorSeeder::class,
            BookSeeder::class,
            GenreSeeder::class,
            UserSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
