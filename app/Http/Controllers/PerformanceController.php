<?php

namespace App\Http\Controllers;

use App\Attributes\Benchmark;
use App\Http\Repositories\AuthorsWithBooksRepository;
use Illuminate\View\View;

class PerformanceController extends Controller {

    private readonly AuthorsWithBooksRepository $authorsWithBooksRepository;

    public function __construct() {
        $this->authorsWithBooksRepository = new AuthorsWithBooksRepository();
    }

    public function index(): View {
        $authorsWithBooks = $this->authorsWithBooksRepository->getAuthorsWithBooks();

        return view('performance-test', ['authorsWithBooks' => $authorsWithBooks]);
    }
}
