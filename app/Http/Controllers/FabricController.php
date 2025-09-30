<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use App\Http\Requests\StoreFabricRequest;
use App\Http\Resources\FabricResource;
use Illuminate\Http\Request;
use App\Services\FabricService;
class FabricController extends Controller
{
    public function index(Request $request)
    {      
        $query = Fabric::with(['addedBy', 'updatedBy', 'fabrics']);
        
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }
     
        if ($request->has('country') && $request->country != '') {
            $query->byCountry($request->country);
        }
        
        if ($request->has('company_name') && $request->company_name != '') {
            $query->where('company_name', 'like', "%{$request->company_name}%");
        }
        
        if ($request->has('representative_name') && $request->representative_name != '') {
            $query->where('representative_name', 'like', "%{$request->representative_name}%");
        }
        
        if ($request->has('start_date') && $request->start_date != '') {
            $query->byDate($request->start_date, $request->end_date ?? null);
        }
        
        $suppliers = $query->latest()->paginate($request->per_page ?? 15);
        
        if ($request->wantsJson()) {
            return FabricResource::collection($suppliers);
        }
        
        return view('suppliers.index', compact('suppliers'));
    }


    public function store(StoreFabricRequest $request)
    {       
            $supplier = FabricService::createFabric($request->validated());
            return response()->json([
            'message' => 'Supplier created successfully',
            'data' => $supplier
            ]);
    }


    public function edit(Fabric $fabric)
    {   
        return response()->json([
            'data' => $fabric
        ]);
    }

    public function update(StoreFabricRequest $request)
{   
    $fabric = Fabric::find($request->fabric_id);

    if (!$fabric) {
        return response()->json([
            'success' => false,
            'message' => 'Fabric not found.'
        ], 404);
    }

    $updatedFabric =FabricService::updateFabric($request->validated(), $fabric);

    return response()->json([
        'success' => true,
        'message' => 'Fabric updated successfully.',
        'data'    => $updatedFabric
    ], 200);
}


public function fabricView ($SupplierEyes) {
    
    $supplier = Fabric::find($SupplierEyes);
   
    return response()->json([
            'data' => $supplier
        ]);  
    
}


public function destroy($supplierDelete)
{
    $supplier = Fabric::find($supplierDelete);
    $supplier->delete();
    return response()->json([
        'success' => true,
        'message' => 'Supplier deleted successfully.'
    ], 200);
}
}
