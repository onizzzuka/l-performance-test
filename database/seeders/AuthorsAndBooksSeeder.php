<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class AuthorsAndBooksSeeder extends Seeder {

    public function run(): void {
        Author::factory(1000)
            ->create()
            ->each(function (Author $author) {
                Book::factory(10)
                    ->create(['author_id' => $author->id]);
        });
    }
}
