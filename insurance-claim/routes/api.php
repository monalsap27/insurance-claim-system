<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClaimController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/login', [AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',[AuthController::class,'logout']);

});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/claims',[ClaimController::class,'store']);

    Route::get('/claims',[ClaimController::class,'index']);

    Route::get('/claims/{id}',[ClaimController::class,'show']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/claims/{id}/upload',[ClaimController::class,'uploadFile']);

});

Route::middleware(['auth:sanctum','role:verifier'])->group(function () {

    Route::post('/claims/{id}/verify',[ClaimController::class,'verify']);

    Route::post('/claims/{id}/reject-verification',[ClaimController::class,'rejectVerification']);

    //  Route::post('/claims/{id}/approve', [ClaimController::class, 'approve']);

});

Route::middleware(['auth:sanctum','role:approver'])
    ->post('/claims/{id}/approve',[ClaimController::class,'approve']);

Route::middleware(['auth:sanctum','role:approver'])
    ->post('/claims/{id}/reject',[ClaimController::class,'reject']);


    //FrontEnd

    Route::middleware('auth:sanctum')->group(function () {

    Route::get('/claims', [ClaimController::class,'index']);

    Route::get('/claims/{id}', [ClaimController::class,'show']);
    Route::get('/claims-verif/{id}', [ClaimController::class,'show']);

});

Route::get('/claims/{id}/activities',[ClaimController::class,'activities']);
