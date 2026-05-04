<?php

namespace App\Services;

use App\Repositories\BorrowRepository;
use App\Repositories\BookRepository;

class BorrowService {
    protected $borrowRepo;
    protected $bookRepo;

    public function __construct(
        BorrowRepository $borrowRepo,
        BookRepository $bookRepo
    ){
        $this->borrowRepo = $borrowRepo;
        $this->bookRepo = $bookRepo;
    }

    public function borrowBook($data){
        $book = $this->bookRepo->find($data['book_id']);

        if ($book->stock <= 0) {
            throw new \Exception('Book out of stack');
        }

        $this->bookRepo->update($book->id, [
            'stock' => $book->stock - 1
        ]);

        return $this->borrowRepo->create([
            'book_id' => $book->id,
            'borrower_name' =>$data['borrower_name'],
            'borrow_date' => now(),
            'due_date' => now()->addDays(7)
        ]);
    }

    public function returnBook($id){
        $record = $this->borrowRepo->find($id);

        if($record->return_date) {
            throw new \Exception('Already returned');
        }

        $book = $this->bookRepo->find($record->book_id);

        $this->bookRepo->update($book->id,[
            'stock' => $book->stock + 1
        ]);

        return $this->borrowRepo->update($id, [
            'return_date' => now()
        ]);
    }
}