<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\FabricController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('suppliers')->name('suppliers.')->group(function () {
      Route::get('/', [SupplierController::class, 'index'])->name('index');
      Route::post('store', [SupplierController::class, 'store'])->name('store');
      Route::get('{supplier}', [SupplierController::class, 'edit'])->name('edit');
      Route::put('{supplierUpdate}', [SupplierController::class, 'update'])->name('update');
      Route::delete('{supplierDelete}', [SupplierController::class, 'destroy'])->name('destroy');
      Route::get('{SupplierEyes}', [SupplierController::class, 'supplierView'])->name('supplierView');
   });

   Route::prefix('fabric')->name('fabric.')->group(function () {
      Route::get('/', [FabricController::class, 'index'])->name('index');
      Route::post('store', [FabricController::class, 'store'])->name('store');
      Route::get('{fabric}', [FabricController::class, 'edit'])->name('edit');
      Route::put('{fabricUpdate}', [FabricController::class, 'update'])->name('update');
      Route::delete('{fabricDelete}', [FabricController::class, 'destroy'])->name('destroy');
      Route::get('{fabricEyes}', [FabricController::class, 'fabricView'])->name('fabricView');
      Route::get('barcode/{fabric}', [FabricController::class, 'downloadBarcode'])->name('barcode');
   });


});

require __DIR__.'/auth.php';
