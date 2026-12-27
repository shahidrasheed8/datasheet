<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\ProfileController;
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

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/main', function () {
//     return view('layouts.main');
// });





Route::controller(BaseController::class)->group(function () {
    Route::get('/add_post', 'add_post')->name('add_post');
    Route::get('/datasheet', 'datasheet')->middleware(['auth', 'verified'])->name('datasheet');
    Route::get('/pdf', 'pdf')->middleware(['auth', 'verified'])->name('pdf');
    Route::post('/storeDatasheet', 'storeDatasheet')->middleware(['auth', 'verified'])->name('storeDatasheet');
    Route::get('/insertRecord', 'insertRecord')->name('insertRecord');
    Route::get('/deleteDatasheet', 'deleteDatasheet')->middleware(['auth', 'verified'])->name('deleteDatasheet');
    Route::get('/allpdf', 'allpdf')->middleware(['auth', 'verified'])->name('allpdf');
    Route::get('/cad/download/{id}', 'cadDownload')->name('cad.download')->middleware(['auth', 'verified']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

require __DIR__ . '/auth.php';
