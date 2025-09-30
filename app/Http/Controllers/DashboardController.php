<?php

namespace App\Http\Controllers;

use App\Http\Resources\FabricResource;
use Illuminate\Http\Request;
use App\Http\Resources\SupplierResource;
use App\Models\Fabric;
use App\Services\SupplierService;
use App\Services\FabricService;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index(Request $request, ?Supplier $supplier = null, ?Fabric $fabric = null)
    {
         
        $suppliers = SupplierResource::collection(
            SupplierService::getPaginate($request)
        );

        $fabrics = FabricResource::collection(
            FabricService::getPaginate($request)
        );
        return view('dashboard.index', compact('suppliers','fabrics'));
    }



}
