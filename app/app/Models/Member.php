<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // เพิ่มบรรทัดนี้
    protected $fillable = [
        'member_code', 
        'first_name', 
        'last_name', 
        'phone'
    ];
}