<?php

namespace App\Services;

use App\Repositories\BookRepository;

class BookService
{
    protected $bookRepo;

    public function __construct(BookRepository $bookRepo)
    {
        $this->bookRepo = $bookRepo;
    }

    public function listBooks()
    {
        return $this->bookRepo->getAll();
    }

    public function createBook($date)
    {
        return $this->bookRepo->create($date);
    }
}