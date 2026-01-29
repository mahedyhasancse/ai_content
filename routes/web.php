<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PostGenerationController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SubscriptionRequestController;
use Illuminate\Support\Facades\Route;

// Language switching
Route::post('/language', [DashboardController::class, 'changeLanguage'])->middleware('auth')->name('language.change');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Post generation routes
    Route::prefix('posts')->name('posts.')->middleware('check.subscription')->group(function () {
        Route::get('/', [PostGenerationController::class, 'index'])->name('index');
        Route::get('/create', [PostGenerationController::class, 'create'])->name('create');
        Route::post('/', [PostGenerationController::class, 'store'])->name('store');
        Route::get('/{post}', [PostGenerationController::class, 'show'])->name('show');
    });
    
    // Super Admin routes
    Route::prefix('super-admin')->name('super-admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
        Route::get('/users/{user}/posts', [SuperAdminController::class, 'userPosts'])->name('user-posts');
        Route::get('/users/{user}/change-plan', [SuperAdminController::class, 'showChangePlan'])->name('change-plan');
        Route::post('/users/{user}/change-plan', [SuperAdminController::class, 'updatePlan'])->name('update-plan');
        Route::get('/users/{user}/change-password', [SuperAdminController::class, 'showChangePassword'])->name('change-password');
        Route::post('/users/{user}/change-password', [SuperAdminController::class, 'updatePassword'])->name('update-password');
    });
});

// Subscription Request routes (public)
Route::get('/request-subscription', [SubscriptionRequestController::class, 'create'])->name('subscription-requests.create');
Route::post('/request-subscription', [SubscriptionRequestController::class, 'store'])->name('subscription-requests.store');
Route::get('/subscription-request/thank-you', [SubscriptionRequestController::class, 'thankYou'])->name('subscription-requests.thank-you');

// Admin subscription request routes
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('subscription-requests.')->group(function () {
    Route::get('/subscription-requests', [SubscriptionRequestController::class, 'index'])->name('index');
    Route::get('/subscription-requests/{subscriptionRequest}', [SubscriptionRequestController::class, 'show'])->name('show');
    Route::post('/subscription-requests/{subscriptionRequest}/approve', [SubscriptionRequestController::class, 'approve'])->name('approve');
    Route::post('/subscription-requests/{subscriptionRequest}/reject', [SubscriptionRequestController::class, 'reject'])->name('reject');
    Route::post('/subscription-requests/{subscriptionRequest}/update-account', [SubscriptionRequestController::class, 'updateAccount'])->name('update-account');
});

// Landing page
Route::get('/', [LandingController::class, 'index'])->name('home');
