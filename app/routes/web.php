<?php

use Illuminate\Support\Facades\Route;

// โค้ดเดิมที่มีอยู่แล้ว...

// 🟢 เพิ่มโค้ดส่วนนี้เพื่อรองรับ Vue Router (SPA Fallback)
Route::get('/{any}', function () {
    return view('welcome'); // ถ้าไฟล์หน้าแรกสุดของคุณชื่อ welcome.blade.php
})->where('any', '.*');