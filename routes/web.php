<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PayController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/pay',[PayController::class,'stk']);