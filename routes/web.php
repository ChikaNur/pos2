<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('admin/kelas', KelasController::class)->names([
    'index' => 'admin.kelas.index',
    'create' => 'admin.kelas.create',
    'store' => 'admin.kelas.store',
    'show' => 'admin.kelas.show',
    'edit' => 'admin.kelas.edit',
    'update' => 'admin.kelas.update',
    'destroy' => 'admin.kelas.destroy',
]);
