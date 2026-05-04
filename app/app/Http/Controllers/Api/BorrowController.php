<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\BorrowRecord;

class BorrowController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Borrow Book
    |--------------------------------------------------------------------------
    */

    public function borrow(Request $request)
    {
        $request->validate([
            'book_id'        => 'required|exists:books,id',
            'borrower_name'  => 'required|string|max:255',
            'borrow_date'    => 'required|date',
            'due_date'       => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= 0) {
            return response()->json([
                'message' => 'Book out of stock'
            ], 400);
        }

        // ลด stock
        $book->decrement('stock');

        // สร้าง record
        $record = BorrowRecord::create([
            'book_id'        => $request->book_id,
            'borrower_name'  => $request->borrower_name,
            'borrow_date'    => $request->borrow_date,
            'due_date'       => $request->due_date,
        ]);

        return response()->json([
            'message' => 'Borrow successful',
            'data'    => $record
        ]);
    }



    /*
    |--------------------------------------------------------------------------
    | Return Book
    |--------------------------------------------------------------------------
    */

    public function returnBook($id)
    {
        $record = BorrowRecord::findOrFail($id);

        if ($record->return_date) {
            return response()->json([
                'message' => 'Book already returned'
            ], 400);
        }

        // เพิ่ม stock
        Book::where('id', $record->book_id)->increment('stock');

        // update return date
        $record->update([
            'return_date' => now()
        ]);

        return response()->json([
            'message' => 'Return successful'
        ]);
    }



    /*
    |--------------------------------------------------------------------------
    | Borrowing List
    |--------------------------------------------------------------------------
    */

    public function list()
    {
        return BorrowRecord::with('book')
            ->whereNull('return_date')
            ->latest()
            ->get()
            ->map(function ($item) {

                $item->is_overdue =
                    now()->gt($item->due_date);

                $item->days_left =
                    now()->diffInDays($item->due_date, false);

                return $item;
            });
    }

    // สำหรับดึงประวัติการยืม-คืนทั้งหมด (หน้า Transaction History)
    public function history()
    {
        try {
            // ดึงข้อมูลการทำรายการทั้งหมด เรียงจากล่าสุดไปเก่าสุด
            // พร้อมดึงข้อมูลหนังสือ (relation 'book') มาด้วย
            $history = \App\Models\BorrowRecord::with('book')
                        ->orderBy('id', 'desc')
                        ->get();

            return response()->json($history);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูล',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}