<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class BookSeeder extends Seeder
{
    public function run()
    {
        $authors = Author::all();
        $genres = Genre::all();

        // Pastikan ada genre sebelum membuat book
        if ($genres->count() === 0) {
            $this->command->info('Tidak ada genre ditemukan, membuat 5 genre dummy...');
            Genre::factory()->count(5)->create();
            $genres = Genre::all();
        }

        foreach ($authors as $author) {
            Book::factory()->count(1)->create([
                'author_id' => $author->id,
                'genre_id' => $genres->random()->id, // ambil genre acak
            ]);
        }
    }
}
