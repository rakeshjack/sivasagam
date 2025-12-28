<?php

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

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\CategoryController;
            

Route::get('/', function () {return redirect('sign-in');})->middleware('guest');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('sign-up', [RegisterController::class, 'create'])->middleware('guest')->name('register');
Route::post('sign-up', [RegisterController::class, 'store'])->middleware('guest');
Route::get('sign-in', [SessionsController::class, 'create'])->middleware('guest')->name('login');
Route::post('sign-in', [SessionsController::class, 'store'])->middleware('guest');
Route::post('verify', [SessionsController::class, 'show'])->middleware('guest');
Route::post('reset-password', [SessionsController::class, 'update'])->middleware('guest')->name('password.update');
Route::get('verify', function () {
	return view('sessions.password.verify');
})->middleware('guest')->name('verify'); 
Route::get('/reset-password/{token}', function ($token) {
	return view('sessions.password.reset', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('sign-out', [SessionsController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('profile', [ProfileController::class, 'create'])->middleware('auth')->name('profile');
Route::post('user-profile', [ProfileController::class, 'update'])->middleware('auth');
Route::post('save-temple', [ProfileController::class, 'saveTemple'])->middleware('auth')->name('save-temple');
Route::group(['middleware' => 'auth'], function () {
	Route::get('billing', function () {
		return view('pages.billing');
	})->name('billing');
	Route::get('tables', function () {
		return view('pages.tables');
	})->name('tables');
	Route::get('rtl', function () {
		return view('pages.rtl');
	})->name('rtl');
	Route::get('virtual-reality', function () {
		return view('pages.virtual-reality');
	})->name('virtual-reality');
	Route::get('notifications', function () {
		return view('pages.notifications');
	})->name('notifications');
	Route::get('static-sign-in', function () {
		return view('pages.static-sign-in');
	})->name('static-sign-in');
	Route::get('static-sign-up', function () {
		return view('pages.static-sign-up');
	})->name('static-sign-up');
	Route::get('category-management', [CategoryController::class,'createCategory'])->name('category-management');
	Route::get('add-category', [CategoryController::class, 'category'])->name('add-category');
	Route::get('update-category/{id}', [CategoryController::class,'updateCategory'])->name('update-category.view');
	Route::get('delete-category/{id}', [CategoryController::class,'destroy'])->name('delete-category.destroy');
	Route::post('save-categories', [CategoryController::class, 'saveCategories'])->middleware('auth')->name('save-categories');
	Route::get('view-category-image/{id}/{catImageId?}', [CategoryController::class,'viewCategoryImage'])->name('view-category-image.view');
	Route::get('delete-category-image/{id}/{catImageId?}', [CategoryController::class,'destroyCategoryImage'])->name('delete-category-image.delete');

	Route::get('add-category-children/{catImageId?}/{catChildId?}', [CategoryController::class,'addCategoryChildren'])->name('add-category-children.add');
	Route::get('delete-category-children/{catImageId?}/{catChildId?}', [CategoryController::class,'deleteCategoryChildren'])->name('delete-category-children.delete');
	Route::post('save-image-children', [CategoryController::class, 'saveImageChildren'])->name('save-image-children');


	Route::post('save-temple', [CategoryController::class, 'saveTemple'])->name('save-temple');
	Route::post('save-image-description', [CategoryController::class, 'saveImageDescription'])->name('save-image-description');
	Route::get('user-profile', function () {
		return view('pages.laravel-examples.user-profile');
	})->name('user-profile');
});