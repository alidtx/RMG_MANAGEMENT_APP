<?php

namespace App\Services;

use App\Models\Fabric;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;

class FabricService
{
   public static function getPaginate($request, $perPage = 5)
{
    $query = Fabric::with(['supplier'])
        ->whereNull('deleted_at');   

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('fabric_no', 'like', "%$search%")
              ->orWhere('composition', 'like', "%$search%")
              ->orWhere('production_type', 'like', "%$search%")
              ->orWhereHas('supplier', function ($sq) use ($search) {
                  $sq->where('company_name', 'like', "%$search%");
              });
        });
    }

    return $query->latest()->paginate($perPage);
}

    public static function createFabric(array $data)
    {
        return Fabric::create([
            'supplier_id' => $data['supplier_id'],
            'fabric_no' => $data['fabric_no'],
            'composition' => $data['composition'] ?? null,
            'gsm' => $data['gsm'] ?? null,
            'qty' => $data['qty'] ?? 0,
            'cuttable_width' => $data['cuttable_width'] ?? null,
            'production_type' => $data['production_type'] ?? null,
            'construction' => $data['construction'] ?? null,
            'color_pantone_code' => $data['color_pantone_code'] ?? null,
            'weave_type' => $data['weave_type'] ?? null,
            'finish_type' => $data['finish_type'] ?? null,
            'dyeing_method' => $data['dyeing_method'] ?? null,
            'printing_method' => $data['printing_method'] ?? null,
            'lead_time' => $data['lead_time'] ?? null,
            'moq' => $data['moq'] ?? null,
            'shrinkage' => $data['shrinkage'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'fabric_selected_by' => $data['fabric_selected_by'] ?? null,
            'image_path' => $data['image_path'] ?? null,
            'added_by' => Auth::user()->id ?? null,
        ]);
    }

    public static function updateFabric(array $data, Fabric $fabric)
    {
        $fabric->update([
            'supplier_id' => $data['supplier_id'],
            'fabric_no' => $data['fabric_no'],
            'composition' => $data['composition'] ?? null,
            'gsm' => $data['gsm'] ?? null,
            'qty' => $data['qty'] ?? 0,
            'cuttable_width' => $data['cuttable_width'] ?? null,
            'production_type' => $data['production_type'] ?? null,
            'construction' => $data['construction'] ?? null,
            'color_pantone_code' => $data['color_pantone_code'] ?? null,
            'weave_type' => $data['weave_type'] ?? null,
            'finish_type' => $data['finish_type'] ?? null,
            'dyeing_method' => $data['dyeing_method'] ?? null,
            'printing_method' => $data['printing_method'] ?? null,
            'lead_time' => $data['lead_time'] ?? null,
            'moq' => $data['moq'] ?? null,
            'shrinkage' => $data['shrinkage'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'fabric_selected_by' => $data['fabric_selected_by'] ?? null,
            'image_path' => $data['image_path'] ?? null,
            'updated_by' => Auth::user()->id ?? null,
        ]);

        return $fabric;
    }

    public static function deleteFabric(Fabric $fabric)
    {
        return $fabric->delete();
    }
}
