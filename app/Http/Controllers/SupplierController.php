<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Resources\SupplierResource;
use Illuminate\Http\Request;
use App\Services\SupplierService;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::with(['addedBy', 'updatedBy', 'fabrics']);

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

        $suppliers = $query->latest()->paginate($request->per_page ?? 5);

        if ($request->wantsJson()) {
            return SupplierResource::collection($suppliers);
        }

        return view('dashboard.index', compact('suppliers'));
    }


    public function store(StoreSupplierRequest $request)
    {

        $supplier = SupplierService::create($request->validated());
        return response()->json([
            'message' => 'Supplier created successfully',
            'data' => $supplier
        ]);
    }


    public function edit(Supplier $supplier)
    {
        return response()->json([
            'data' => $supplier
        ]);
    }

    public function update(StoreSupplierRequest $request)
    {
        $supplier = Supplier::find($request->supplier_id);

        if (!$supplier) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier not found.'
            ], 404);
        }

        $updatedSupplier = SupplierService::update($request->validated(), $supplier);

        return response()->json([
            'success' => true,
            'message' => 'Supplier updated successfully.',
            'data'    => $updatedSupplier
        ], 200);
    }


    public function supplierView($SupplierEyes)
    {

        $supplier = Supplier::find($SupplierEyes);

        return response()->json([
            'data' => $supplier
        ]);
    }


    public function destroy($supplierDelete)
    {
        $supplier = Supplier::find($supplierDelete);
        $supplier->delete();
        return response()->json([
            'success' => true,
            'message' => 'Supplier deleted successfully.'
        ], 200);
    }
}
