<?php
use App\Http\Controllers\{HomeController, CardController, StoreController, ProfileController};
use App\Http\Controllers\Admin;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');

// Breeze redirect setelah login -> arahkan sesuai role
Route::get('/dashboard', fn() => auth()->user()->isAdmin()
    ? redirect()->route('admin.cards.index')
    : redirect()->route('home'))->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/account', [ProfileController::class, 'account'])->name('profile.account');
    Route::patch('/profile/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');
    Route::get('/profile/tos', [ProfileController::class, 'tos'])->name('profile.tos');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', fn() => redirect()->route('admin.cards.index'));
    Route::resource('cards', Admin\CardController::class)->except('show');
    Route::resource('stores', Admin\StoreController::class)->except('show');
});

require __DIR__ . '/auth.php';
