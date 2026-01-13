<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\TableController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Middleware auth:sanctum cho các route cần xác thực
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
/*
|--------------------------------------------------------------------------
| MENU ITEMS (Public)
|--------------------------------------------------------------------------
*/
Route::get('/menu-items', [MenuItemController::class, 'index']);
Route::get('/menu-items/{id}', [MenuItemController::class, 'show']);
Route::get('/menu-items/search', [MenuItemController::class, 'search']);

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */
    Route::get('/auth/me', [AuthController::class, 'me']);

    /*
    |--------------------------------------------------------------------------
    | CUSTOMERS
    |--------------------------------------------------------------------------
    */
    Route::get('/customers', [CustomerController::class, 'index']); // admin
    Route::get('/customers/{id}', [CustomerController::class, 'show']);
    Route::put('/customers/{id}', [CustomerController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | RESERVATIONS (PHẦN 5)
    |--------------------------------------------------------------------------
    */

    // 5.1 Đặt bàn
    Route::post('/reservations', [ReservationController::class, 'store']);

    // 5.2 Thêm món vào đơn
    Route::post('/reservations/{id}/items', [ReservationController::class, 'addItem']);

    // 5.4 Lấy reservation theo ID
    Route::get('/reservations/{id}', [ReservationController::class, 'show']);

    // 5.5 Lấy reservation của customer
    Route::get('/customers/{id}/reservations', [ReservationController::class, 'customerReservations']);

    // 5.6 Thanh toán
    Route::post('/reservations/{id}/pay', [ReservationController::class, 'pay']);

    // 5.7 Hủy đặt bàn
    Route::delete('/reservations/{id}', [ReservationController::class, 'cancel']);

    /*
    |--------------------------------------------------------------------------
    | TABLES
    |--------------------------------------------------------------------------
    */
    Route::get('/tables', [TableController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | ADMIN (tạm thời chưa check role)
    |--------------------------------------------------------------------------
    */

    // Menu Items
    Route::post('/menu-items', [MenuItemController::class, 'store']);
    Route::put('/menu-items/{id}', [MenuItemController::class, 'update']);
    Route::delete('/menu-items/{id}', [MenuItemController::class, 'destroy']);

    // Tables
    Route::post('/tables', [TableController::class, 'store']);
    Route::put('/tables/{id}', [TableController::class, 'update']);
    Route::delete('/tables/{id}', [TableController::class, 'destroy']);

    // 5.3 Xác nhận đặt bàn
    Route::put('/reservations/{id}/confirm', [ReservationController::class, 'confirm']);
});
