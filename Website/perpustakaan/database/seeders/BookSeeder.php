<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laravel Dasar',
                'author' => 'Andi',
                'publisher' => 'Informatika',
                'year' => 2025,
                'isbn' => '978000000001',
                'description' => 'Buku dasar untuk mempelajari Laravel.',
                'category' => 'Pemrograman',
            ],
            [
                'title' => 'Pemrograman PHP',
                'author' => 'Budi',
                'publisher' => 'Elex Media',
                'year' => 2024,
                'isbn' => '978000000002',
                'description' => 'Buku untuk mempelajari pemrograman PHP.',
                'category' => 'Pemrograman',
            ],
            [
                'title' => 'Belajar MySQL',
                'author' => 'Citra',
                'publisher' => 'Gramedia',
                'year' => 2023,
                'isbn' => '978000000003',
                'description' => 'Buku dasar untuk mempelajari database MySQL.',
                'category' => 'Database',
            ],
        ];

        foreach ($books as $data) {
            $categoryId = Category::where('name', $data['category'])->value('id');
            unset($data['category']);

            Book::firstOrCreate(
                ['isbn' => $data['isbn']],
                [...$data, 'category_id' => $categoryId]
            );
        }
    }
}
