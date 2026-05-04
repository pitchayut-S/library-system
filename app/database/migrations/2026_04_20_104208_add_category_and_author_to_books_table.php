<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('books', function (Blueprint $table) {
        // เช็คก่อนว่ามีคอลัมน์ author หรือยัง ถ้าไม่มีค่อยเพิ่ม
        if (!Schema::hasColumn('books', 'author')) {
            $table->string('author')->nullable()->after('title');
        }

        // เช็คก่อนว่ามีคอลัมน์ category หรือยัง ถ้าไม่มีค่อยเพิ่ม
        if (!Schema::hasColumn('books', 'category')) {
            // เช็คว่าถ้ามี author ให้วางหลัง author ถ้าไม่มีให้วางหลัง title
            $afterColumn = Schema::hasColumn('books', 'author') ? 'author' : 'title';
            $table->string('category')->nullable()->after($afterColumn);
        }
    });
}

public function down()
{
    Schema::table('books', function (Blueprint $table) {
        // ตอนลบออกก็ต้องเช็คก่อนว่ามีให้ลบไหม
        if (Schema::hasColumn('books', 'author')) {
            $table->dropColumn('author');
        }
        if (Schema::hasColumn('books', 'category')) {
            $table->dropColumn('category');
        }
    });
}
};
