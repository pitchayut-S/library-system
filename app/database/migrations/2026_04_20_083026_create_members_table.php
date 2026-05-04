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
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('member_code')->unique(); // รหัสสมาชิก/รหัสนักเรียน
        $table->string('first_name'); // ชื่อ
        $table->string('last_name'); // นามสกุล
        $table->string('phone')->nullable(); // เบอร์โทรศัพท์ (อนุญาตให้ว่างได้)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
