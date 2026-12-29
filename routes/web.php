<?php

use App\Http\Controllers\AdminMasterController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OperatorReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'root'])->name('root');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/history', [OperatorReportController::class, 'index'])->name('history');
    Route::get('/reports/create', [OperatorReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [OperatorReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{workLog}/edit', [OperatorReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{workLog}', [OperatorReportController::class, 'update'])->name('reports.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports/{workLog}/edit', [AdminReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{workLog}', [AdminReportController::class, 'update'])->name('reports.update');
    Route::get('/export', [AdminReportController::class, 'export'])->name('export');
    Route::get('/backup', [AdminReportController::class, 'backup'])->name('backup');
    Route::get('/equipment', [AdminMasterController::class, 'equipmentIndex'])->name('equipment.index');
    Route::post('/equipment', [AdminMasterController::class, 'equipmentStore'])->name('equipment.store');
    Route::put('/equipment/{equipment}', [AdminMasterController::class, 'equipmentUpdate'])->name('equipment.update');
    Route::delete('/equipment/{equipment}', [AdminMasterController::class, 'equipmentDestroy'])->name('equipment.destroy');
    Route::get('/operators', [AdminMasterController::class, 'operatorIndex'])->name('operators.index');
    Route::post('/operators', [AdminMasterController::class, 'operatorStore'])->name('operators.store');
    Route::put('/operators/{operator}', [AdminMasterController::class, 'operatorUpdate'])->name('operators.update');
    Route::delete('/operators/{operator}', [AdminMasterController::class, 'operatorDestroy'])->name('operators.destroy');
    Route::get('/customer-projects', [AdminMasterController::class, 'customerProjectIndex'])->name('customer-projects.index');
    Route::post('/customer-projects', [AdminMasterController::class, 'customerProjectStore'])->name('customer-projects.store');
    Route::put('/customer-projects/{customerProject}', [AdminMasterController::class, 'customerProjectUpdate'])->name('customer-projects.update');
    Route::delete('/customer-projects/{customerProject}', [AdminMasterController::class, 'customerProjectDestroy'])->name('customer-projects.destroy');
});
