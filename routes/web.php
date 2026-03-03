<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

// You can also add public auth pages here (register/login) if needed
// Example:
// Route::get('/login', [LoginController::class, 'show'])->name('login');
// Route::post('/login', [LoginController::class, 'login']);

/*
|--------------------------------------------------------------------------
| OTP Routes (AUTH ONLY — no otp middleware)
|--------------------------------------------------------------------------
*/
#Route::get('/verify-otp', [OTPController::class, 'show'])->name('otp.form');
#  Route::post('/verify-otp', [OTPController::class, 'verify'])->name('otp.verify');
# Route::post('/otp/resend', [OTPController::class, 'resend'])->name('otp.resend');

Route::middleware('auth')->group(function () {

});

Route::get('/verify-otp', [OTPController::class, 'show'])->name('otp.form');
Route::post('/verify-otp', [OTPController::class, 'verify'])->name('otp.verify');
Route::post('/otp/resend', [OTPController::class, 'resend'])->name('otp.resend');

/*
|--------------------------------------------------------------------------
| Protected App Routes (AUTH + OTP VERIFIED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'otp.verified'])->group(function () {

    // Dashboard
    # Route::get('/dashboard', function () {
    #    return view('dashboard');
    #})->name('dashboard');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if (!$user || !$user->is_verified) {
            return redirect()->route('otp.show'); // redirect to OTP verification
        }
        return view('dashboard');
    })->middleware('auth')->name('dashboard');
    ;



    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manager Users
    Route::get('/manager/users', [UserController::class, 'index'])->name('manager.users.index');
    Route::get('/manager/users/{id}/edit', [UserController::class, 'edit'])->name('manager.users.edit');
    Route::put('/manager/users/{id}', [UserController::class, 'update'])->name('manager.users.update');
    Route::delete('/manager/users/{id}', [UserController::class, 'destroy'])->name('manager.users.destroy');
    Route::patch('/manager/users/{user}/promote', [UserController::class, 'promote'])->name('manager.users.promote');
    Route::patch('/manager/users/{user}/demote', [UserController::class, 'demote'])->name('manager.users.demote');

    // Manager Tasks
    Route::get('/manager/tasks/create', [TaskController::class, 'create'])->name('manager.tasks.create');
    Route::post('/manager/tasks', [TaskController::class, 'store'])->name('manager.tasks.store');
    Route::get('/manager/completed-tasks', [TaskController::class, 'completedTasks'])->name('manager.tasks.completed');

    // Employee Tasks
    Route::get('/employee/tasks', [TaskController::class, 'employeeTasks'])->name('employee.tasks');
    Route::post('/employee/tasks/{id}/complete', [TaskController::class, 'completeTask'])->name('employee.tasks.complete');
    Route::get('/employee/tasks/{id}/single', [TaskController::class, 'viewsingletask'])->name('employee.tasks.single');



    // notification
// web.php
    Route::post('/custom-notifications/{id}/read', function ($id) {
        $notification = auth()->user()
            ->customNotifications()
            ->where('id', $id)
            ->where('read', false)
            ->firstOrFail();

        $notification->update(['read' => true]);

        return response()->json(['success' => true]);
    })->name('custom.notifications.read');


    //Client Routes

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::post('/clients/store', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])
        ->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])
        ->name('clients.update');


    //Project Routes
// Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
// Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::resource('projects', ProjectController::class);
});

require __DIR__ . '/auth.php';
