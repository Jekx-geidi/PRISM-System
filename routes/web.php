<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\CertificateDownloadController;
use App\Http\Controllers\CertificateRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\Staff\CertificateReviewController;
use App\Http\Controllers\Staff\HouseholdController;
use App\Http\Controllers\Staff\ResidencyDecisionController;
use App\Http\Controllers\Staff\ResidentController;
use App\Http\Controllers\Staff\WorkController;
use App\Http\Controllers\VerifyCertificateController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

// PRD R11: public certificate verification. Token is 32 random bytes, base64url (43 chars).
Route::get('verify/{token}', [VerifyCertificateController::class, 'show'])
    ->where('token', '[A-Za-z0-9_-]{43}')
    ->middleware('throttle:verify')
    ->name('verify.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('home', [HomeController::class, 'show'])->name('home.show');
    Route::redirect('dashboard', '/home');
    Route::inertia('more', 'more')->name('more');

    Route::get('profile', [MyProfileController::class, 'show'])->name('profile.show');

    Route::inertia('notifications', 'notifications')->name('notifications.index');

    // JSON endpoints (decision 2): session auth and CSRF, error contract from bootstrap/app.php.
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/{notification}/read', [NotificationController::class, 'read'])->whereUuid('notification')->name('notifications.read');
    });

    Route::get('services', [ServicesController::class, 'index'])->name('services.index');

    // Resident certificate requests (own only; policy returns 404 for others).
    Route::get('certificates', [CertificateRequestController::class, 'index'])->name('certificates.index');
    Route::get('certificates/create', [CertificateRequestController::class, 'create'])->name('certificates.create');
    Route::post('certificates', [CertificateRequestController::class, 'store'])->name('certificates.store');
    Route::get('certificates/{certificateRequest}', [CertificateRequestController::class, 'show'])->name('certificates.show');
    Route::post('certificates/{certificateRequest}/resubmit', [CertificateRequestController::class, 'resubmit'])->name('certificates.resubmit');
    Route::get('certificates/{certificateRequest}/download', [CertificateDownloadController::class, 'show'])->middleware('staff.mfa')->name('certificates.download');

    // Staff registry. List/create pages are role-gated (403); object routes use policies (404).
    Route::prefix('staff')->name('staff.')->middleware('staff.mfa')->group(function () {
        Route::get('/', [WorkController::class, 'show'])->middleware('role:secretary,captain')->name('work');

        Route::middleware('role:secretary')->group(function () {
            Route::get('residents', [ResidentController::class, 'index'])->name('residents.index');
            Route::get('residents/create', [ResidentController::class, 'create'])->name('residents.create');
            Route::post('residents', [ResidentController::class, 'store'])->name('residents.store');
            Route::get('households', [HouseholdController::class, 'index'])->name('households.index');
            Route::post('households', [HouseholdController::class, 'store'])->name('households.store');
        });

        Route::get('residents/{resident}', [ResidentController::class, 'show'])->name('residents.show');
        Route::patch('residents/{resident}', [ResidentController::class, 'update'])->name('residents.update');
        Route::post('residents/{resident}/verify', [ResidencyDecisionController::class, 'verify'])->name('residents.verify');
        Route::post('residents/{resident}/reject', [ResidencyDecisionController::class, 'reject'])->name('residents.reject');
        Route::post('residents/{resident}/link', [ResidencyDecisionController::class, 'link'])->name('residents.link');

        // Certificate review queue (UF.md): secretary reviews and issues, captain approves and revokes.
        Route::get('certificates', [CertificateReviewController::class, 'index'])->middleware('role:secretary,captain')->name('certificates.index');
        Route::get('certificates/{certificateRequest}', [CertificateReviewController::class, 'show'])->name('certificates.show');
        Route::post('certificates/{certificateRequest}/transition', [CertificateReviewController::class, 'transition'])->name('certificates.transition');
    });

    Route::prefix('admin')->name('admin.')->middleware(['role:admin', 'staff.mfa'])->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
    });
});

require __DIR__.'/settings.php';
