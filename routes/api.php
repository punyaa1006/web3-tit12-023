<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//ดึงนักเรียนทั้งหมด
Route::get('/students',[StudentController::class,'index']);

//ดึงนักเรียนคนเดียวที่เราเลือก
Route::get('/students/{id}',[StudentController::class,'show']);

//เพิ่มข้อมูลนักเรียนใหม่
Route::post('/students',[StudentController::class,'store']);

//แก้ไขข้อมูลนักเรียน
Route::put('/students/{student}',[StudentController::class,'update']);

//ลบข้อมูลนักเรียน
Route::delete('/students/{student}',[StudentController::class,'delete']);

