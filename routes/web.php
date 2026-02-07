<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\Backend\User\UserController;
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['web']]);


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class,'index'])->name('chat.index'); // main page
    Route::get('/chat/{groupId}', [ChatController::class,'chatView'])->name('chat.view');
    Route::post('/chat/send', [ChatController::class,'send'])->name('chat.send');

    Route::get('/chat/user/{userId}', [ChatController::class, 'chatWithUser'])
    ->name('chat.with');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route for Users Page
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::patch('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/user/role/{id}', [UserController::class, 'role'])->name('user.role');
    Route::get('/user/status/{id}', [UserController::class, 'status'])->name('user.status');
    Route::delete('/user/destroy/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});


require __DIR__.'/auth.php';