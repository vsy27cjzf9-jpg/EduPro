<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\Auth\PasswordResetController;

// Homepage
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Guest authentication routes
Route::middleware('guest')->group(function () {

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    
    // Forgot password
Route::get('/forgot-password', 
    [PasswordResetController::class, 'showForgotPassword'])
    ->name('password.request');

// Send password reset link
Route::post('/forgot-password', 
    [PasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:3,1')
    ->name('password.email');

// Display password reset form
Route::get('/reset-password/{token}', 
    [PasswordResetController::class, 'showResetPassword'])
    ->name('password.reset');

// Update password
Route::post('/reset-password', 
    [PasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// Student protected route
Route::get('/student/dashboard', function () {
    return 'Student dashboard - Access granted';
})->middleware(['auth', 'verified', 'role:student'])
  ->name('student.dashboard');

// Instructor protected route
Route::get('/instructor/dashboard', function () {
    return 'Instructor dashboard - Access granted';
})->middleware(['auth', 'verified', 'role:instructor'])
  ->name('instructor.dashboard');

// Admin protected route
Route::get('/admin/dashboard', function () {
    return 'Admin dashboard - Access granted';
})->middleware(['auth', 'verified', 'role:admin'])
  ->name('admin.dashboard');


// Email verification
Route::middleware('auth')->group(function () {

    // Display verification notice
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    // Verify email address
    Route::get('/email/verify/{id}/{hash}',
        function (EmailVerificationRequest $request) {

            $request->fulfill();

            return redirect()->route('home')
                ->with('success', 'Email verified successfully.');

        }
    )->middleware('signed')
     ->name('verification.verify');

    // Resend verification email
    Route::post('/email/verification-notification',
        function (Request $request) {

            if ($request->user()->hasVerifiedEmail()) {
                return redirect()->route('home');
            }

            $request->user()->sendEmailVerificationNotification();

            return back()->with('status', 'verification-link-sent');

        }
    )->middleware('throttle:3,1')
     ->name('verification.send');

});