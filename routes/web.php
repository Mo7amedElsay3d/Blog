<?php

use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PostsController::class,'index'])->name(name:'posts.index');


// Route::get('posts',[PostsController::class,'index'])->name(name:'posts.index');
Route::get('posts/create',[PostsController::class,'create'])->name(name:'posts.create');
Route::post('/posts',[PostsController::class,'store'])->name(name:'posts.store');
Route::get('posts/{post}',[PostsController::class,'show'])->name(name:'posts.show');
Route::get('/posts/{post}/edit',[PostsController::class,'edit'])->name(name:'posts.edit');
Route::put('/posts/{post}',[PostsController::class,'update'])->name(name:'posts.update');
Route::delete('/posts/{post}',[PostsController::class,'destroy'])->name(name:'posts.destroy');