<?php

namespace App\Http\Controllers;

use App\Http\Resources\FabricResource;
use App\Http\Resources\SupplierResource;
use App\Services\SupplierService;
use App\Services\FabricService;
use App\Models\Fabric;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $supplierPaginator = SupplierService::getPaginate($request);
        $suppliers = SupplierResource::collection($supplierPaginator);


        $fabricPaginator = FabricService::getPaginate($request);
        $fabrics = FabricResource::collection($fabricPaginator);
        $trashRecords=Fabric::onlyTrashed()->get();
        $totalSupplier = $supplierPaginator->total();
        $totalFabric = $fabricPaginator->total();

        $fabricBalance = null;
        if ($fabricPaginator->isNotEmpty()) {
            $fabricBalance = calculateFabricBalance($fabricPaginator->first()->id);
        }

        return view('dashboard.index', [
            'suppliers' => $suppliers,
            'fabrics' => $fabrics,
            'trashRecords'=> $trashRecords,
            'totalSupplier' => $totalSupplier,
            'totalFabric' => $totalFabric,
            'fabricBalance' => $fabricBalance,
            'supplierPaginator' => $supplierPaginator,
            'fabricPaginator' => $fabricPaginator,
        ]);
    }
}
