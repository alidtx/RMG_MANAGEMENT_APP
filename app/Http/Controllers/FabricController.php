<?php

namespace App\Http\Controllers;

use App\Models\Fabric;
use App\Http\Requests\StoreFabricRequest;
use App\Http\Resources\FabricResource;
use Illuminate\Http\Request;
use App\Services\FabricService;
use Picqer\Barcode\BarcodeGeneratorPNG;

class FabricController extends Controller
{
    public function index(Request $request)
    {
        $query = Fabric::with(['addedBy', 'updatedBy']);

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('fabric_no', 'like', "%{$request->search}%")
                    ->orWhere('composition', 'like', "%{$request->search}%")
                    ->orWhere('company_name', 'like', "%{$request->search}%");
            });
        }

        if ($request->has('company') && $request->company != '') {
            $query->where('company_name', 'like', "%{$request->company}%");
        }

        if ($request->has('fabric_no') && $request->fabric_no != '') {
            $query->where('fabric_no', 'like', "%{$request->fabric_no}%");
        }

        if ($request->has('composition') && $request->composition != '') {
            $query->where('composition', 'like', "%{$request->composition}%");
        }

        $fabrics = $query->latest()->paginate($request->per_page ?? 5);

        $activeTab = $request->input('active_tab', 'suppliers');

        if ($request->wantsJson()) {
            return FabricResource::collection($fabrics);
        }

        return view('dashboard.index', compact('fabrics', 'activeTab'));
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

        $updatedFabric = FabricService::updateFabric($request->validated(), $fabric);

        return response()->json([
            'success' => true,
            'message' => 'Fabric updated successfully.',
            'data'    => $updatedFabric
        ], 200);
    }


    public function fabricView($SupplierEyes)
    {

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




    public function downloadBarcode($id)
    {
        $fabric = Fabric::findOrFail($id);

        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($fabric->barcode, $generator::TYPE_CODE_128);

        return response($barcode)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="barcode-' . $fabric->barcode . '.png"');
    }
}
