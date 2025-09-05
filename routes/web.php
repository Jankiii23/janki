<?php

use App\Http\Controllers\StudentController;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Route;

Route::get('home',[StudentController::class,'show'])->name('home');
Route::post('savedata',[StudentController::class,'saveData'])->name('saveData');
Route::get('/',[StudentController::class,'list'])->name('/');
Route::get('edit/{id}',[StudentController::class,'edit'])->name('edit');
Route::post('edit',[StudentController::class,'update'])->name('update');
Route::get('delete/{id}',[StudentController::class,'delete'])->name('delete');
