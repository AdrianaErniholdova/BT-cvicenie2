<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExampleController;

Route::redirect('/profile', '/profile/create');

Route::get('/profile/create', [ProfileController::class, 'showForm']);
Route::post('/profile/result', [ProfileController::class, 'processForm']);

//Controller route riesenie
Route::redirect('/', '/example/create');

Route::get('/example/create', [ExampleController::class, 'showFibonacci']);
Route::post('/example/result', [ExampleController::class, 'processFibonacci']);

//Closure route riesenie
/*
Route::get('/example/create', function () {
    return view('example.create');
});

Route::post('/example/result', function (Request $request) {

    $n = (int) $request->input('number');
    $sequence = [];
    for ($i = 1; $i <= 10; $i++) {
        $sequence[] = $n * $i;
    }
    return view('example.result', ['sequence' => $sequence, 'n' => $n]);
});
*/
