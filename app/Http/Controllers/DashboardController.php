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
        $totalSupplier=$suppliers->count();
        $totalFabric=$fabrics->count();

        $fabricBalance = null;
        if ($fabrics->isNotEmpty()) {
        $fabricBalance = calculateFabricBalance($fabrics->first()->id);
        }

        return view('dashboard.index', 
        compact('suppliers',
        'fabrics',
        'totalSupplier',
        'totalFabric',
        'fabricBalance'
         ));
    }



}