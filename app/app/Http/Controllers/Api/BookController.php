<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BookService;
use App\Models\Book; // นำเข้า Model เรียบร้อยแล้ว 

class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function index()
    {
        return response()->json($this->bookService->listBooks());
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'stock' => 'required|integer|min:0',
                'category' => 'nullable|string'
            ]);

            // บันทึกข้อมูลผ่าน Model Book [cite: 106, 107]
            $book = Book::create($request->all());

            return response()->json([
                'message' => 'เพิ่มหนังสือสำเร็จ',
                'book' => $book
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // เปลี่ยนมาใช้ Book:: แบบสั้น 
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'ไม่พบข้อมูลหนังสือ'], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
        ]);

        $book->title = $request->title;
        $book->stock = $request->stock;
        
        // 🟢 เปิดใช้งานการบันทึก category (หาก Database มีคอลัมน์นี้แล้ว) 
        $book->category = $request->category; 
        
        $book->save();

        return response()->json([
            'message' => 'อัปเดตข้อมูลสำเร็จ',
            'book' => $book
        ]);
    }

    public function destroy($id)
    {
        $book = Book::find($id); // เปลี่ยนเป็นแบบสั้น 

        if (!$book) {
            return response()->json(['message' => 'ไม่พบข้อมูลหนังสือ'], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'ลบข้อมูลสำเร็จ'
        ]);
    }
}