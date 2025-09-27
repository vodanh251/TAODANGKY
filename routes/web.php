<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\PostController;
use App\Http\Requests\StorePostRequest;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('Layouts.main');
})->name('home');

// Posts routes//
Route::prefix('posts')->controller(PostController::class)->group(function () {
    Route::get('/', 'index')->name('post1.index');
    Route::get('/create', 'create')->name('post1.create');
    Route::post('/', 'store')->name('post1.store');
    Route::get('/{id}/edit', 'edit')->name('post1.edit');
    Route::put('/{id}', 'update')->name('post1.update');
    Route::delete('/{id}', 'destroy')->name('post1.destroy');
});

//Routes for authenticated users//
Route::get('register',[AuthController::class,'register'])->name('register');
Route::post('register',[AuthController::class,'postRegister'])->name('postRegister');
Route::get('login',[AuthController::class,'login'])->name('login');
Route::post('login',[AuthController::class,'postLogin'])->name('postLogin');
Route::post('logout',[AuthController::class,'logout'])->name('logout');  
Route::get('home',[AuthController::class,'home'])->name('home');


// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// Route::middleware(['auth'])->group(function () {
//     Route::redirect('settings', 'settings/profile');

//     Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
//     Volt::route('settings/password', 'settings.password')->name('password.edit');
//     Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
// });

// require __DIR__.'/auth.php';
