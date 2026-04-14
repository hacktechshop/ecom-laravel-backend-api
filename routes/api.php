<?php

use App\Http\Controllers\Api\Admin\UserManagementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerController;
use Illuminate\Support\Facades\Route;


// API routes for authentication จุดแรกที่รับผิดชอบในการจัดการการลงทะเบียนผู้ใช้ การเข้าสู่ระบบ และการตรวจสอบสิทธิ์ของผู้ใช้  NUXT.JS จะเรียก API เหล่านี้เพื่อดำเนินการต่างๆ เช่น การสร้างบัญชีผู้ใช้ใหม่ การเข้าสู่ระบบ และการดึงข้อมูลผู้ใช้ที่เข้าสู่ระบบแล้ว

Route::get('/banners',[BannerController::class,'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);




Route::middleware('auth:sanctum')->group(function () {

    //Route สำหรับผู้ใช้ที่สมัครสมาชิกแล้ว
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    //Route สำหรับจัดการ User ของ Admin เท่านั้น
    Route::prefix('admin')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index']);
        Route::post('/users/{user}/suspend', [UserManagementController::class, 'suspend']);
        Route::post('/users/{user}/restore', [UserManagementController::class, 'restore']);
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy']);
    });



});
