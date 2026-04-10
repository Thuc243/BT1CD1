<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LopHocController;

// Trang chủ
Route::get('/', function () {
    return redirect('/lophoc');
});

// CRUD lớp học
Route::resource('lophoc', LopHocController::class);