<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BomController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\MaterialUsageController;
use App\Http\Controllers\ProductionResultController;
use App\Http\Controllers\ProductionReportController;
use App\Http\Controllers\ProductionCostController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DashboardController;

// Halaman utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Route untuk mengelola kategori
Route::resource('categories', CategoryController::class);

// Route satuan
Route::resource('units', UnitController::class);

Route::resource('raw-materials', RawMaterialController::class)->except(['show']);

Route::resource('products', ProductController::class)->except(['show']);

Route::resource('boms', BomController::class)->except(['show']);

Route::resource('work-orders', WorkOrderController::class)->except(['show']);

// Route untuk menyetujui Work Order
Route::post('/work-orders/{id}/approve', [WorkOrderController::class, 'approve'])
    ->name('work-orders.approve');

// Route untuk menolak Work Order
Route::post('/work-orders/{id}/reject', [WorkOrderController::class, 'reject'])
    ->name('work-orders.reject');

Route::resource('material-usages', MaterialUsageController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::resource('production-results', ProductionResultController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::post('/production-results/{id}/approve', [ProductionResultController::class, 'approve'])
    ->name('production-results.approve');

Route::post('/production-results/{id}/reject', [ProductionResultController::class, 'reject'])
    ->name('production-results.reject');

Route::get('/production-reports', [ProductionReportController::class, 'index'])
    ->name('production-reports.index');

Route::get('/production-reports/pdf', [ProductionReportController::class, 'exportPdf'])
    ->name('production-reports.pdf');

Route::resource('production-costs', ProductionCostController::class)
    ->only(['index', 'create', 'store']);

Route::resource('inventory', InventoryController::class)
    ->only(['index', 'create', 'store']);
