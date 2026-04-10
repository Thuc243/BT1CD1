<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LopHoc extends Model
{
    protected $fillable = [
        'ten_lop',
        'ma_lop',
        'giao_vien',
    ];
}