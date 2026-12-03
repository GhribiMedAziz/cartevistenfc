<?php

use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeImportController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Employee\MyProfileController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\SuperAdmin\CompanyAdminController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/mentions-legales', [LegalController::class, 'mentions'])->name('legal.mentions');
Route::get('/confidentialite', [LegalController::class, 'privacy'])->name('legal.privacy');

// Pages profil publiques (NFC / QR)
Route::middleware('throttle:public-profile')->group(function () {
    Route::get('/c/{slug}', [PublicProfileController::class, 'show'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('public.profile');

    Route::get('/c/{slug}/vcard', [PublicProfileController::class, 'vcard'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('public.profile.vcard');
});

Route::post('/c/{slug}/track', [PublicProfileController::class, 'track'])
    ->middleware('throttle:public-track')
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('public.profile.track');

// Diffusion des médias publics (logos, photos) indépendante des liens symboliques OS
Route::get('/media/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');

    if ($cleanPath === '' || ! Storage::disk('public')->exists($cleanPath)) {
        abort(404);
    }

    return Storage::disk('public')->response($cleanPath, null, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('media.show');

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:login')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Espace Super Admin
Route::prefix('super-admin')
    ->name('super-admin.')
    ->middleware(['auth', 'active', 'role:super_admin'])
    ->group(function () {
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::patch('/companies/{company}/toggle-active', [CompanyController::class, 'toggleActive'])->name('companies.toggle-active');

        Route::get('/companies/{company}/admins', [CompanyAdminController::class, 'index'])->name('companies.admins.index');
        Route::post('/companies/{company}/admins', [CompanyAdminController::class, 'store'])->name('companies.admins.store');
        Route::patch('/companies/{company}/admins/{user}/toggle-active', [CompanyAdminController::class, 'toggleActive'])->name('companies.admins.toggle-active');
    });

// Espace Entreprise (verrouillé par rôle company_admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:company_admin'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // Import CSV (placé avant {profile} pour éviter tout conflit de route)
        Route::get('/employees/import', [EmployeeImportController::class, 'showForm'])->name('employees.import.form');
        Route::post('/employees/import', [EmployeeImportController::class, 'import'])->name('employees.import.store');
        Route::get('/employees/import/template', [EmployeeImportController::class, 'downloadTemplate'])->name('employees.import.template');

        // CRUD Employés & statut carte
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{profile}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{profile}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/employees/{profile}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::patch('/employees/{profile}/card-status', [EmployeeController::class, 'updateCardStatus'])->name('employees.card-status');

        // Branding & aperçu live
        Route::get('/branding', [BrandingController::class, 'edit'])->name('branding.edit');
        Route::put('/branding', [BrandingController::class, 'update'])->name('branding.update');

        // Statistiques & export CSV
        Route::get('/stats', [StatsController::class, 'index'])->name('stats.index');
        Route::get('/stats/export-csv', [StatsController::class, 'exportCsv'])->name('stats.export-csv');

        // Exports QR & NFC
        Route::get('/qr-codes/{profile}/svg', [QrCodeController::class, 'downloadSvg'])->name('qr.svg');
        Route::get('/qr-codes/{profile}/png', [QrCodeController::class, 'downloadPng'])->name('qr.png');
        Route::get('/qr-codes/export-zip', [QrCodeController::class, 'exportZip'])->name('qr.zip');
        Route::get('/nfc-urls/export-csv', [QrCodeController::class, 'exportNfcCsv'])->name('nfc.csv');
    });

// Espace Employé (verrouillé par rôle employee)
Route::prefix('employee')
    ->name('employee.')
    ->middleware(['auth', 'active', 'role:employee'])
    ->group(function () {
        Route::get('/profile', [MyProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [MyProfileController::class, 'update'])->name('profile.update');
    });
