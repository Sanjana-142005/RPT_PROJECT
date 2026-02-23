<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyRoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperAdmin\AdminController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Select company & role
Route::middleware('auth')->group(function () {
    Route::get('/select-company-role', [CompanyRoleController::class, 'selectCompanyRole'])
        ->name('select.company.role');
    Route::post('/select-company-role', [CompanyRoleController::class, 'setCompanyRole'])
        ->name('set.company.role');
});

// COMPANY DASHBOARD & ROUTES (use {company} prefix)
Route::prefix('{company}')
    ->middleware(['auth', 'company.role'])
    ->group(function () {

        // DASHBOARDS
        Route::get('/dashboard/admin', [DashboardController::class, 'admin_dashboard'])
            ->name('admin.dashboard_overview');

        Route::get('/dashboard/proposer', [DashboardController::class, 'proposer'])
            ->name('proposer.dashboard');

        Route::get('/dashboard/management', [DashboardController::class, 'management'])
            ->name('management.dashboard');

        Route::get('/dashboard/l1-approver', [DashboardController::class, 'l1_approver'])
            ->name('l1_approver.dashboard');

        Route::get('/dashboard/l2-approver', [DashboardController::class, 'l2_approver'])
            ->name('l2_approver.dashboard');
    });
// / SUPERADMIN DASHBOARD
Route::middleware('auth')->group(function () {
    Route::get('/superadmin/dashboard', [DashboardController::class, 'superadmin'])
        ->name('superadmin.dashboard');
});

// dashboard routes
Route::controller(DashboardController::class)->group(function () {
    Route::get('/dashboard/superadmin', 'superadmin')->name('superadmin.dashboard');
    Route::get('/dashboard/admin', 'admin')->name('admin.dashboard');
    Route::get('superadmin/dashboard-overview', 'superadmin_dashboard')->name('superadmin.dashboard_overview');
    // Route::get('admin/dashboard_overview', 'admin_dashboard')->name('admin.dashboard_overview');

});

// company routes
Route::controller(CompanyController::class)->prefix('company')->name('company.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::put('/update/{id}', 'update')->name('update');
    Route::get('/export', 'export')->name('export');
});

// admin routes
Route::controller(AdminController::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::get('/export', 'export')->name('export');

});

// users route

Route::prefix('{company}')
    ->middleware(['auth', 'checkCompany'])
    ->group(function () {

        Route::get('dashboard/admin', [DashboardController::class, 'admin_dashboard'])
            ->name('admin.dashboard_overview');

        // User routes
        Route::get('users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('users/store', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('users/{id}/update', [UserController::class, 'update'])
            ->name('users.update');

        Route::get('users/export', [UserController::class, 'export'])->name('users.export');
        Route::get('users/exporttemplate', [UserController::class, 'ExportTemplate'])->name('users.exportTemplate');
        Route::post('users/import', [UserController::class, 'import'])->name('users.import');
        Route::get('users/import-page', [UserController::class, 'showImportPage'])->name('users.importPage');

    });

Route::post('/set-context', [DashboardController::class, 'setContext'])
    ->name('set.context');

Route::get('/companies/{company}/roles', [DashboardController::class, 'getRoles'])->name('companies.roles');
Route::get('/users/check-email', [UserController::class, 'checkEmail'])->name('users.checkEmail');
