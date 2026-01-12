<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
use App\Http\Controllers\MergeController;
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




Route::get('/', [ContactController::class, 'index']);

Route::prefix('contacts')->name('contacts.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/store', [ContactController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ContactController::class, 'edit'])->name('edit');
    Route::post('/update/{id}', [ContactController::class, 'update'])->name('update'); 
    Route::delete('/delete/{id}', [ContactController::class, 'destroy'])->name('destroy'); 
    Route::get('/history/{id}', [ContactController::class, 'history'])->name('history');
});

// Custom fields
Route::resource('custom-fields', CustomFieldController::class);

// Merge
Route::post('/contacts/merge/select', [MergeController::class, 'selectMaster']);
Route::post('/contacts/merge/confirm', [MergeController::class, 'merge']);
