<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. ตรวจสอบเงื่อนไขข้อมูล
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|string|min:10',         
        ]);

        // 2. บันทึกข้อมูลลงฐานข้อมูล
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 🟢 3. สร้าง Token ยืนยันตัวตนให้ทันที (เหมือนตอน Login)
        $token = $user->createToken('auth_token')->plainTextToken;

        // 🟢 4. ส่ง Token กลับไปให้ Vue.js ด้วย
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function login(Request $request)
    {
        // 1. ตรวจสอบว่ากรอกข้อมูลมาไหม
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. ค้นหาผู้ใช้จากอีเมล
        $user = User::where('email', $request->email)->first();

        // 🟢 ถ้าไม่มีอีเมลนี้ในฐานข้อมูล ส่ง HTTP 404
        if (!$user) {
            return response()->json(['message' => 'ไม่พบอีเมลนี้ในระบบ'], 404);
        }

        // 3. ตรวจสอบรหัสผ่าน
        // 🟢 ถ้ารหัสผ่านไม่ตรง ส่ง HTTP 401 (Unauthorized)
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'รหัสผ่านไม่ถูกต้อง'], 401);
        }

        // 4. สร้าง Token หากข้อมูลถูกต้องทั้งหมด
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token, 
            'user' => $user
        ]);
    }

    
}