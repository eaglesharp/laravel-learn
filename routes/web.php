<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductAjaxController;

use App\Http\Controllers\QueueDemoController;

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
    return view('advanced');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth','can:isAdmin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');







});

require __DIR__.'/auth.php';


Route::get('/auth/google', [AuthController::class, 'redirectGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogle']);



// Route::get('/form', [EnquiryController::class, 'edit'])->name('profile.edit');

//Products Routes

Route::get('list',[ProductController::class, 'index']);
Route::get('form',[ProductController::class, 'create']);
Route::get('form-delete/{id}',[ProductController::class, 'delete']);
Route::get('edit/{id}',[ProductController::class, 'edit']);
Route::post('store',[ProductController::class, 'store'])->name('storeform');
Route::post('update',[ProductController::class, 'update'])->name('updateform');



Route::get('/products', [ProductController::class, 'indexpage']);
Route::post('/import-products', [ProductController::class, 'import']);
Route::get('/export-products', [ProductController::class, 'export']);

Route::get('/ajax-advanced', [ProductAjaxController::class, 'index']);
Route::post('/ajax/products', [ProductAjaxController::class, 'store']);
Route::delete('/ajax/products/{id}', [ProductAjaxController::class, 'destroy']);

Route::get('/queue-demo', [QueueDemoController::class, 'sendEmail']);


