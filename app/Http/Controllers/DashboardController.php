<?php

namespace App\Http\Controllers;

use App\Http\Resources\FabricResource;
use App\Http\Resources\SupplierResource;
use App\Models\Fabric;
use App\Models\Supplier;
use App\Services\SupplierService;
use App\Services\FabricService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        
        $supplier= Supplier::with('addedBy', 'updatedBy')
            ->paginate($request->per_page ?? 5);
        $suppliers = SupplierResource::collection($supplier);

    
        $fabric = Fabric::with('addedBy', 'updatedBy', 'supplier')
            ->paginate($request->per_page ?? 5);
        $fabrics = FabricResource::collection($fabric);
        // dd($fabrics);
        $totalSupplier = $suppliers->total();
        $totalFabric = $fabrics->total();

        $fabricBalance = null;
        if ($fabrics->isNotEmpty()) {
            $fabricBalance = calculateFabricBalance($fabrics->first()->id);
        }

        return view('dashboard.index', compact(
            'suppliers',
            'fabrics',
            'totalSupplier',
            'totalFabric',
            'fabricBalance'
        ));
    }
}
