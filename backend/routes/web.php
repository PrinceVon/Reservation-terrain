<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $query = http_build_query(request()->query());
    return redirect("http://localhost:5173/verify-email/$id/$hash?$query");
})->name('verification.verify');
