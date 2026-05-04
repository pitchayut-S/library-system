<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\MemberController; // 🟢 เพิ่ม Import ให้ MemberController
 use Illuminate\Support\Facades\Hash; // 🟢 วางไว้บนสุดของไฟล์ api.php ก็ได้

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (ใครก็เข้าถึงได้ ไม่ต้องล็อกอิน)
|--------------------------------------------------------------------------
*/

// ระบบเข้าสู่ระบบ/สมัครสมาชิก
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🟢 ดูรายชื่อหนังสือทั้งหมด (ใช้ในหน้าห้องสมุด, หน้า Explore และ Book Detail)
Route::get('/books', [BookController::class, 'index']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (ต้องล็อกอินก่อนถึงจะเข้าถึง API เหล่านี้ได้)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ข้อมูลผู้ใช้
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD & REPORT
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return [
            'total_books' => \App\Models\Book::count(),
            'total_stock' => \App\Models\Book::sum('stock'),
            'borrowed' => \App\Models\BorrowRecord::whereNull('return_date')->count(),
        ];
    });

    Route::get('/chart/books', function () {
        return \App\Models\Book::select('title', 'stock')->get();
    });

    Route::get('/notifications', function () {
        return \App\Models\BorrowRecord::whereNull('return_date')
            ->latest()
            ->take(7)
            ->get();
    });

    Route::get('/export/xml', [ReportController::class, 'export']);

    /*
    |--------------------------------------------------------------------------
    | MANAGE BOOKS (จัดการหนังสือ)
    |--------------------------------------------------------------------------
    */
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | MANAGE MEMBERS (จัดการสมาชิก)
    |--------------------------------------------------------------------------
    */
    Route::get('/members', [MemberController::class, 'index']);
    Route::post('/members', [MemberController::class, 'store']);
    Route::put('/members/{id}', [MemberController::class, 'update']);
    Route::delete('/members/{id}', [MemberController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | BORROW & RETURN SYSTEM (ระบบยืม-คืน)
    |--------------------------------------------------------------------------
    */
    // ยืมหนังสือ
    Route::post('/borrow', [BorrowController::class, 'borrow']);

    // คืนหนังสือ
    Route::post('/return/{id}', [BorrowController::class, 'returnBook']);

    // รายการหนังสือที่ยืมอยู่ (หน้า Return)
    Route::get('/borrow-records', [BorrowController::class, 'list']);

    // ประวัติทั้งหมด (หน้า Transaction History)
    Route::get('/borrow-records/all', [BorrowController::class, 'history']);


    /*
    |--------------------------------------------------------------------------
    | ACCOUNT SETTINGS (จัดการบัญชี)
    |--------------------------------------------------------------------------
    */
    // อัปเดตข้อมูลส่วนตัว (ชื่อ)
    Route::put('/user/profile', function (Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        $user = $request->user();
        $user->name = $request->name;
        $user->save();
        return response()->json(['message' => 'Profile updated']);
    });

    // เปลี่ยนรหัสผ่าน
    Route::put('/user/password', function (Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = $request->user();

        // เช็คว่ารหัสผ่านเก่าตรงไหม
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง'], 400);
        }

        // เซฟรหัสผ่านใหม่
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Password updated']);
    });
});