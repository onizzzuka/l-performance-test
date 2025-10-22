<?php

namespace App\Http\Repositories\DTO;

class BookDto {
    public function __construct(public int $id, public string $title) {
    }
}
