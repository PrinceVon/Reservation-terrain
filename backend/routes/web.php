<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $query = http_build_query(request()->query());
    return redirect("http://localhost:5173/verify-email/$id/$hash?$query");
})->name('verification.verify');

// Route pour l'authentification des canaux de broadcasting
Broadcast::routes(['middleware' => ['auth:sanctum']]);
