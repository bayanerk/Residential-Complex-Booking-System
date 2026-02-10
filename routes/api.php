<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\passportAuthController;
use Laravel\Passport\Passport;




/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
    
});
//Route::middleware('auth:api')->post('/service/orderServiceT&C', [ServiceController::class, 'ordertenesandclub']);


Route::post('/register', [passportAuthController::class, 'register']); 
Route::post('/login', [passportAuthController::class, 'login']);

Route::get('/user/all', [UserController::class, 'index']);
Route::get('/reservation/all', [ServiceController::class, 'reservation']);
Route::get('/service/all', [ServiceController::class, 'index']);



//Route::get('/user/show/{id}', [UserController::class, 'show']);
Route::post('/service/orderServiceT&C', [ServiceController::class, 'ordertenesandclub']);

Route::post('/service/orderService-PARTY', [ServiceController::class, 'OrderPartyOrg']);

Route::post('/service/comment', [ServiceController::class, 'addReview']);