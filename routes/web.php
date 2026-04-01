<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class);

Route::get("/", function () {
    return view("welcome");
});

