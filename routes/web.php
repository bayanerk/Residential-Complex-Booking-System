<?php

use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/',function(){

    return view(view:'welcome');
});


 
Route::get('/user/show/{id}', [UserController::class, 'show']);
Route::get('/user/all', [UserController::class, 'index']);

Route::get('/osama', function(){
    return 'bayan 2';
});