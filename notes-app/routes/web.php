<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotificationController;
use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/* Лекція 1. Статичні сторінки та макет */
Route::view('/', 'home')->name('home');
Route::view('/about', 'pages.about', ['version' => app()->version()])->name('about');
Route::view('/contacts', 'pages.contacts')->name('contacts');

/* Лекція 1. Форма з CSRF: чернетки зберігаються в сесії */
Route::get('/drafts', fn () => view('pages.drafts', [
    'drafts' => session()->get('drafts', []),
]))->name('drafts');

Route::post('/drafts', function () {
    $text = request()->validate(['text' => 'required|string|max:200'])['text'];
    session()->push('drafts', ['text' => $text, 'at' => now()->format('H:i')]);

    return back()->with('status', 'Чернетку додано в сесію.');
})->name('drafts.store');

Route::delete('/drafts', function () {
    session()->forget('drafts');

    return back();
})->name('drafts.clear');

/* Лекція 4. Гостьові маршрути */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});

/* Лекції 2, 4, 5. Захищена частина застосунку */
Route::middleware('auth')->group(function () {
    Route::resource('notes', NoteController::class);
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::delete('/logout', [SessionsController::class, 'destroy'])->name('logout');

    Route::get('/admin', fn () => view('admin', [
        'users' => User::withCount('notes')->get(),
        'stats' => Note::selectRaw('priority, count(*) as total')->groupBy('priority')->pluck('total', 'priority'),
    ]))->middleware('can:view-admin')->name('admin');
});
