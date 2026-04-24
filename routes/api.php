<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Auth\RegisterGymController as ApiRegisterGymController;
use App\Http\Controllers\Api\Admin\BillingController as AdminBillingController;
use App\Http\Controllers\Api\DeviceTokenController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\Gym\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Api\Admin\Gym\MemberController as AdminMemberController;
use App\Http\Controllers\Api\Admin\Gym\PaymentController as AdminPaymentController;
use App\Http\Controllers\Api\Admin\Gym\PlanController as AdminPlanController;
use App\Http\Controllers\Api\Member\MemberController as GymMemberController;
use App\Http\Controllers\Api\Member\PlanController as GymPlanController;
use App\Http\Controllers\Api\Member\MemberDashboardController;
use App\Http\Controllers\Api\Member\PushNotificationController as MemberNotificationController;
use App\Http\Controllers\Api\Public\GymController as PublicGymController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — v1
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api/v1/{locale}
| The SetLocale middleware sets the app locale from the route parameter.
|
| Public routes  : No auth required
| Protected routes: Require valid JWT via auth:api middleware
|
*/

Route::prefix('v1/{locale}')
    ->middleware([SetLocale::class])
    ->group(function () {

        // ------------------------------------------------------------------
        // Public — Generic Branding & Info
        // ------------------------------------------------------------------
        Route::get('gym-info', [PublicGymController::class, 'info'])->name('api.v1.gym-info');

        // ------------------------------------------------------------------
        // Auth — Public Routes
        // ------------------------------------------------------------------
        Route::prefix('auth')->name('api.v1.auth.')->group(function () {

            // Register
            Route::post('register', [AuthController::class, 'register'])
                ->name('register');

            // Register Gym (SaaS)
            Route::post('register-gym', [ApiRegisterGymController::class, 'register'])
                ->name('register-gym');

            // Login
            Route::post('login', [AuthController::class, 'login'])
                ->name('login');

            // OTP — Request new OTP (for email verification)
            Route::post('request-otp', [AuthController::class, 'requestOtp'])
                ->name('request-otp');

            // OTP — Confirm OTP
            Route::post('confirm-otp', [AuthController::class, 'confirmOtp'])
                ->name('confirm-otp');

            // Forgot Password — Step 1: Send OTP
            Route::post('forgot-password', [AuthController::class, 'forgotPassword'])
                ->name('forgot-password');

            // Forgot Password — Step 2: Verify OTP
            Route::post('verify-reset-otp', [AuthController::class, 'verifyResetOtp'])
                ->name('verify-reset-otp');

            // Forgot Password — Step 3: Reset Password
            Route::post('reset-password', [AuthController::class, 'resetPassword'])
                ->name('reset-password');
        });

        // ------------------------------------------------------------------
        // Auth — Protected Routes (JWT required)
        // ------------------------------------------------------------------
        Route::prefix('auth')->name('api.v1.auth.')->middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me'])->name('me');
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
        });

        // ------------------------------------------------------------------
        // PROTECTED MODULES (Auth + Role Required)
        // ------------------------------------------------------------------
        Route::middleware(['auth:api'])->group(function () {

            // MEMBER MODULE
            Route::middleware(['role:member'])->group(function () {
                // Aggregated Dashboard (Recommended for App Home)
                Route::get('my-dashboard', [MemberDashboardController::class, 'index'])->name('api.v1.member.dashboard');

                // Detailed History
                Route::get('my-profile', [GymMemberController::class, 'profile'])->name('api.v1.member.profile');
                Route::get('my-payments', [GymMemberController::class, 'payments'])->name('api.v1.member.payments');
                Route::get('my-attendances', [GymMemberController::class, 'attendances'])->name('api.v1.member.attendances');
                Route::get('my-notifications', [MemberNotificationController::class, 'index'])->name('api.v1.member.notifications');
                Route::get('plans', [GymPlanController::class, 'index'])->name('api.v1.plans.index');
            });

            // ADMIN MODULE (Permission-based access)
            Route::middleware(['permission:view dashboard'])->prefix('admin')->group(function () {
                Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('api.v1.admin.dashboard');
                
                // Admin Billing (Subscriptions)
                Route::get('billing', [AdminBillingController::class, 'index'])->name('api.v1.admin.billing.index');
                Route::post('billing/order', [AdminBillingController::class, 'createOrder'])->name('api.v1.admin.billing.order');
                Route::post('billing/verify', [AdminBillingController::class, 'verifyPayment'])->name('api.v1.admin.billing.verify');

                Route::apiResource('plans', AdminPlanController::class)->names('api.v1.admin.plans');
                Route::apiResource('members', AdminMemberController::class)->names('api.v1.admin.members');
                Route::apiResource('payments', AdminPaymentController::class)->names('api.v1.admin.payments');
                Route::apiResource('attendances', AdminAttendanceController::class)->names('api.v1.admin.attendances');

                // Access Control Management
                Route::apiResource('roles', \App\Http\Controllers\Api\Admin\RoleController::class)->names('api.v1.admin.roles');
                Route::apiResource('permissions', \App\Http\Controllers\Api\Admin\PermissionController::class)->names('api.v1.admin.permissions');
            });

            // COMMON PROTECTED ACTIONS
            Route::post('device-tokens', [DeviceTokenController::class, 'store'])->name('api.v1.device-tokens.store');
            Route::delete('device-tokens', [DeviceTokenController::class, 'destroy'])->name('api.v1.device-tokens.destroy');
        });
    });
