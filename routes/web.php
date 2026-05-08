<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/users', [UserAdminController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/users/create', [UserAdminController::class, 'create'])
    ->name('admin.users.create');

Route::post('/admin/users', [UserAdminController::class, 'store'])
    ->name('admin.users.store');

Route::get('/admin/users/{user}/edit', [UserAdminController::class, 'edit'])
    ->name('admin.users.edit');

Route::put('/admin/users/{user}', [UserAdminController::class, 'update'])
    ->name('admin.users.update');

Route::delete('/admin/users/{user}', [UserAdminController::class, 'destroy'])
    ->name('admin.users.destroy');

