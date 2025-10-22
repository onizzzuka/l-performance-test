<?php

namespace App\Http\Repositories;

use App\Http\Repositories\DTO\AuthorDto;
use App\Http\Repositories\DTO\BookDto;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use UnexpectedValueException;

class AuthorsWithBooksRepository {

    public function getAuthorsWithBooks(): Collection {
        $authorsAndBooks = DB::table("authors")
            ->join("books", "authors.id", "=", "books.author_id")
            ->select(
                "authors.id as author_id",
                "authors.name as author_name",
                "books.id as book_id",
                "books.title as book_title"
            )
            ->get();

        return $this->mapAuthorsWithBooks($authorsAndBooks);
    }

    private function mapAuthorsWithBooks(Collection $authorsAndBooks): Collection {
        return $authorsAndBooks
            ->groupBy("author_id")
            ->map(function ($group) {
                $authorGroup = $group->first();

                if ($authorGroup === NULL) {
                    throw new UnexpectedValueException("Group not should be empty");
                }

                $author = new AuthorDto(
                    id: $authorGroup->author_id,
                    name: $authorGroup->author_name,
                    books: []
                );

                $this->mapBooks($group, $author);

                return $author;
            });
    }

    private function mapBooks(Collection $groupedBooks, AuthorDto $author): void {
        foreach ($groupedBooks as $bookData) {
            $book = new BookDto(
                id: $bookData->book_id,
                title: $bookData->book_title,
            );
            $author->addBook($book);
        }
    }
}
