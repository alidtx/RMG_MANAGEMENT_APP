<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ApiFabricSupplierController;



Route::get('supplier', [ApiFabricSupplierController::class, 'SupplierList']);
Route::get('fabric', [ApiFabricSupplierController::class, 'FabricList']);



