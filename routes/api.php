<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\Api\\AuthController;
use App\\Http\\Controllers\\Api\\DashboardController;
use App\\Http\\Controllers\\Api\\PartyController;
use App\\Http\\Controllers\\Api\\ProductController;
use App\\Http\\Controllers\\Api\\InvoiceController;
use App\\Http\\Controllers\\Api\\JournalController;

Route::post('/login',[AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',[AuthController::class,'me']);
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/dashboard',DashboardController::class);
    Route::apiResource('parties',PartyController::class)->only(['index','store','show','update']);
    Route::apiResource('products',ProductController::class)->only(['index','store','update']);
    Route::apiResource('invoices',InvoiceController::class)->only(['index','store','show']);
    Route::get('/journals',[JournalController::class,'index']);
    Route::post('/journals',[JournalController::class,'store']);
});
