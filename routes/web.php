<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;

Route::get('/contacts', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacts/store', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');



Route::resource('profiles', ProfileController::class);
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

Route::resource('galeries', GaleryController::class);
Route::resource('pengumuman', PengumumanController::class);
Route::resource('beritas', BeritaController::class);

// Ensure the correct route for the berita view
Route::get('/berita', [BeritaController::class, 'showAll'])->name('berita.showAll');

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [UserController::class, 'log'])->name('login');
    Route::post('/login', [UserController::class, 'login']);
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/home', function () {
    return view('home');
});

Route::get('/profile', [ProfileController::class, 'showAll'])->name('profile.showAll');

Route::get('/pengumuman', [PengumumanController::class, 'showAll'])->name('pengumuman');

Route::get('/galery', [GaleryController::class, 'showAll'])->name('galery.showAll');

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/profile.index', [ProfileController::class, 'index'])->name('profile.index');

Route::get('/pengumuman.index', [PengumumanController::class, 'index'])->name('pengumuman.index');

Route::get('/galery.index', [GaleryController::class, 'index'])->name('galery.index');

Route::get('/contact.index', function () {
    return view('contact.index');
});

Route::get('/berita.index', [BeritaController::class, 'index'])->name('berita.index');

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('berita', BeritaController::class);
});

Route::get('/admin', [AdminController::class, 'index']);
