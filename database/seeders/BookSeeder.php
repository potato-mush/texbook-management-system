<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'published_year' => 1960,
                'category' => 'Fiction',
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
                'status' => 'available',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'published_year' => 1949,
                'category' => 'Fiction',
                'description' => 'A dystopian social science fiction novel and cautionary tale.',
                'status' => 'available',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'published_year' => 1925,
                'category' => 'Fiction',
                'description' => 'A classic American novel set in the Jazz Age.',
                'status' => 'available',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '9780141439518',
                'published_year' => 1813,
                'category' => 'Romance',
                'description' => 'A romantic novel of manners.',
                'status' => 'available',
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'isbn' => '9780316769174',
                'published_year' => 1951,
                'category' => 'Fiction',
                'description' => 'A story about teenage rebellion and angst.',
                'status' => 'borrowed',
            ],
        ];

        foreach ($books as $bookData) {
            Book::firstOrCreate(
                ['isbn' => $bookData['isbn']],
                $bookData
            );
        }
    }
}
