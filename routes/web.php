<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\RegisterGymController;
use App\Http\Controllers\Admin\PushNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorLoginController;
use App\Http\Controllers\TwoFactorSetupController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth/login');
});

/*
|--------------------------------------------------------------------------
| Two-Factor Authentication Routes
|--------------------------------------------------------------------------
*/

// 2FA Challenge — shown after password login when 2FA is enabled
// No auth middleware here — user is in "pending" state
Route::prefix('two-factor')->name('two-factor.')->group(function () {

    // Challenge (verify OTP during login)
    Route::get('challenge', [TwoFactorLoginController::class, 'show'])->name('challenge');
    Route::post('challenge', [TwoFactorLoginController::class, 'verify']);

    // Setup / Management (requires full auth)
    Route::middleware(['auth', '2fa'])->group(function () {
        Route::get('setup', [TwoFactorSetupController::class, 'show'])->name('setup');
        Route::post('enable', [TwoFactorSetupController::class, 'enable'])->name('enable');
        Route::post('confirm', [TwoFactorSetupController::class, 'confirm'])->name('confirm');
        Route::post('disable', [TwoFactorSetupController::class, 'disable'])->name('disable');

        // Recovery codes
        Route::get('recovery-codes', [TwoFactorSetupController::class, 'showRecoveryCodes'])->name('recovery-codes');
        Route::post('recovery-codes/regenerate', [TwoFactorSetupController::class, 'regenerateRecoveryCodes'])->name('recovery-codes.regenerate');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (Guest only)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Guest-only routes (redirect to dashboard if already logged in)
    Route::middleware('guest')->group(function () {

        // Login
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login']);

        // Forgot Password
        Route::get('forgot-password', [PasswordResetController::class, 'showForgotForm'])
            ->name('password.request');
        Route::post('forgot-password', [PasswordResetController::class, 'sendResetLink'])
            ->name('password.email');

        // Reset Password (via email link)
        Route::get('reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('reset-password', [PasswordResetController::class, 'resetPassword'])
            ->name('password.update');

        // Gym Registration
        Route::get('register-gym', [RegisterGymController::class, 'create'])->name('register.gym');
        Route::post('register-gym', [RegisterGymController::class, 'store']);
    });

    // Logout (auth required)
    Route::post('logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Admin Protected Routes (auth required)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth', 'subscription'])->group(function () {

        // Main Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ---------------------------------------------------------------
        // Gym Management CRUDs
        // ---------------------------------------------------------------
        Route::resource('plans', PlanController::class);
        Route::post('members/{member}/enable-app-access', [MemberController::class, 'enableAppAccess'])->name('members.enable-app-access');
        Route::resource('members', MemberController::class);
        Route::resource('payments', PaymentController::class);
        Route::resource('attendances', AttendanceController::class);

        // Push Notifications
        Route::prefix('push-notifications')->name('push-notification.')->group(function () {
            Route::post('{pushNotification}/resend', [PushNotificationController::class, 'resend'])->name('resend');
        });
        Route::resource('push-notifications', PushNotificationController::class);

        // ---------------------------------------------------------------
        // Billing & Subscriptions
        // ---------------------------------------------------------------
        Route::get('billing', [BillingController::class, 'index'])->name('billing.index');
        Route::post('billing/order', [BillingController::class, 'createOrder'])->name('billing.order');
        Route::post('billing/verify', [BillingController::class, 'verifyPayment'])->name('billing.verify');

        // ---------------------------------------------------------------
        Route::middleware('permission:view roles')->group(function () {
            Route::resource('roles', RoleController::class);
        });

        Route::middleware('permission:view permissions')->group(function () {
            Route::resource('permissions', PermissionController::class);
        });

        // Users CRUD
        Route::middleware('permission:view users')->group(function () {
            Route::resource('users', UserController::class);
        });
    });
});

/*
|--------------------------------------------------------------------------
| Breeze User Routes (front-end users — separate from admin)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
