<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VendorReportController;
use App\Http\Controllers\MaintenanceCenterAuth\LoginController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return auth()->check() ? redirect('/nova') : redirect('nova/dashboard');
});

Route::get('/test-vodafone', function () {
    return app(\App\Services\VodafoneSmsService::class)->testConnection();
});
Route::get('/MapForWinch', function () {
    return view('select_location_winch');
})->name('MapWinch');

Route::get('/MapForService', function () {
    return view('select_location_service');
})->name('MapService');

Route::get('/MapForMC', function () {
    return view('select_location_MC');
})->name('MapMC');





Route::get('/service/edit/{id}', [LocationController::class, 'editService'])->name('service.edit');
Route::post('/service/update/{id}', [LocationController::class, 'updateService'])->name('service.update');
Route::get('/winch/edit/{id}', [LocationController::class, 'editWinch'])->name('winch.edit');
Route::post('/winch/update/{id}', [LocationController::class, 'updateWinch'])->name('winch.update');
Route::post('/submit-location', [LocationController::class, 'store'])->name('submit.location');
Route::post('/submit-location.s', [LocationController::class, 'store_s'])->name('submit.location.s');
Route::post('/submit-location.mc', [LocationController::class, 'store_mc'])->name('submit.location.mc');

//Route::get('/print-barcode/{points}', [PrintController::class, 'printBarcode'])->name('print.barcode');
Route::get('/print-barcode/{id}', [PrintController::class, 'printBarcodeId'])->name('print.qrcode.single');
Route::get('/select-print', [PrintController::class, 'showBarcodeCategories'])->name('select.print');

Route::get('/print-qrcodes/{productId}', [PrintController::class, 'printQrCodesByPoints'])->name('print.qrcode.multiple');
Route::get('/print-qrcodes-batch/{batchId}', [PrintController::class, 'printQrCodesByBatch'])
    ->name('print.qrcode.batch');

Route::get('/vendor-orders-report/{vendor_id}', [VendorReportController::class, 'generatePdf'])->name('vendor.orders.report');
Route::get('/print-category-qrcodes/{category}', [PrintController::class, 'printCategoryQRCodes'])->name('print.category.qrcodes');
Route::get('/print/qrcode/category/{category}', [PrintController::class, 'print'])
    ->name('print.qrcode.category');



// Maintenance Center Routes
Route::prefix('maintenance')->name('maintenance.')->group(function () {
    Route::middleware('guest:maintenance')->group(function () {
        Route::get('login', [App\Http\Controllers\Maintenance\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [App\Http\Controllers\Maintenance\Auth\LoginController::class, 'login']);
    });

    Route::middleware('auth:maintenance')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Maintenance\DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [App\Http\Controllers\Maintenance\Auth\LoginController::class, 'logout'])->name('logout');
        Route::get('/time-slots', [App\Http\Controllers\Maintenance\DashboardController::class, 'indexTimeSlots'])->name('time_slots');
        Route::post('/time-slots', [App\Http\Controllers\Maintenance\DashboardController::class, 'store'])->name('time_slots.store');
        Route::put('/time-slots/{timeSlot}', [App\Http\Controllers\Maintenance\DashboardController::class, 'update'])->name('time_slots.update');
    });
    Route::delete('/time-slots/{timeSlot}', [App\Http\Controllers\Maintenance\DashboardController::class, 'destroy'])->name('time_slots.destroy');
});
