<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\LendingDetailController;
use App\Exports\AdminExport;
use App\Exports\StaffExport;
use App\Exports\LendingExport;
use App\Exports\ItemExport;
use Maatwebsite\Excel\Facades\Excel;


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

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/admin', [AdminController::class, 'admin']);
    Route::get('/admin/staff', [AdminController::class, 'staff']);
    Route::get('/admin/export', function () {return Excel::download(new AdminExport, 'admin_users.xlsx');});
    Route::get('/admin/{id}/reset', [AdminController::class, 'resetPassword']);
    Route::resource('admin', AdminController::class);
    Route::get('/staff/export', function () {return Excel::download(new StaffExport, 'staff_users.xlsx');});

    Route::resource('categories', CategoryController::class);
    Route::get('/items/{id}/lending', [ItemController::class, 'lending']);
    Route::get('/items/export', function () {return Excel::download(new ItemExport, 'items.xlsx');});
    Route::resource('items', ItemController::class);
});

Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/staff/users', [StaffController::class, 'staff']);
    Route::resource('staff', StaffController::class);

    Route::post('/lendings/{id}/return', [LendingController::class, 'return']);
    Route::get('/lendings/items', [LendingController::class, 'items']);
    Route::get('/lendings/export', [LendingController::class, 'export']);
    Route::resource('lendings', LendingController::class);
});


