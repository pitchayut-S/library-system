<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    // ดึงข้อมูลสมาชิกทั้งหมด (Read)
    public function index()
    {
        return response()->json(Member::all());
    }

    // เพิ่มสมาชิกใหม่ (Create)
    public function store(Request $request)
    {
        $request->validate([
            'member_code' => 'required|string|unique:members',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
        ]);

        $member = Member::create($request->all());

        return response()->json([
            'message' => 'เพิ่มข้อมูลสมาชิกสำเร็จ',
            'member' => $member
        ]);
    }

    // แก้ไขข้อมูลสมาชิก (Update)
    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'ไม่พบข้อมูลสมาชิก'], 404);
        }

        $request->validate([
            'member_code' => 'required|string|unique:members,member_code,' . $id,
            'first_name' => 'required|string',
            'last_name' => 'required|string',
        ]);

        $member->update($request->all());

        return response()->json([
            'message' => 'อัปเดตข้อมูลสำเร็จ',
            'member' => $member
        ]);
    }

    // ลบข้อมูลสมาชิก (Delete)
    public function destroy($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'ไม่พบข้อมูลสมาชิก'], 404);
        }

        $member->delete();

        return response()->json(['message' => 'ลบข้อมูลสำเร็จ']);
    }
}