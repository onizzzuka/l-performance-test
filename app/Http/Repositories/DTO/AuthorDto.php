<?php

namespace App\Http\Repositories\DTO;

class AuthorDto {



    public function __construct(public int $id, public string $name, public array $books) {
    }

    public function addBook(BookDto $book): void {
        $this->books[] = $book;
    }
}
