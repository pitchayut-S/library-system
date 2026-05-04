<?php

namespace App\Repositories;

use App\Models\Book;

class BookRepository {
    public function getAll()
    {
        return Book::all();
    }

    public function find($id)
    {
        return Book::findOrFail($id);
    }

    public function create(array $data)
    {
        return Book::create($data);
    }

    public function update($id, array $data)
    {
        $book = $this->find($id);
        $book->update($data);
        return $book;
    }

    public function delete($id)
    {
        return Book::destroy($id);
    }
}