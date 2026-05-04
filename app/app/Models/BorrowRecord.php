<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowRecord extends Model
{
    protected $fillable = [
        'book_id',
        'borrower_name',
        'borrow_date',
        'due_date',
        'return_date',
        'created_at'
    ];

// เพิ่มฟังก์ชันนี้ในโมเดล BorrowRecord
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
