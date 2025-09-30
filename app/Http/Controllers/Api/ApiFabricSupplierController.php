<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\FabricResource;
use App\Models\Supplier;
use App\Http\Resources\SupplierResource;
use App\Models\Fabric;
use Illuminate\Http\Request;

class ApiFabricSupplierController extends Controller
{
  public function SupplierList(Request $request) {

      $suppliers = Supplier::with('addedBy', 'updatedBy')

      ->paginate($request->per_page ?? 15);

       return SupplierResource::collection($suppliers);

  }

  public function FabricList(Request $request) {

   $fabrics = Fabric::with('addedBy', 'updatedBy','supplier')->paginate($request->per_page ??15);
   return FabricResource::collection($fabrics);

  }


}
