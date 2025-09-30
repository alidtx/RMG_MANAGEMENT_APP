<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FabricResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'supplier_id' => $this->supplier_id,
            'supplier' => $this->whenLoaded('supplier', function () {
                return new SupplierResource($this->supplier);
            }),
            'fabric_no' => $this->fabric_no,
            'composition' => $this->composition,
            'gsm' => $this->gsm,
            'qty' => (float) $this->qty,
            'cuttable_width' => (float) $this->cuttable_width,
            'production_type' => $this->production_type,
            'construction' => $this->construction,
            'color_pantone_code' => $this->color_pantone_code,
            'weave_type' => $this->weave_type,
            'finish_type' => $this->finish_type,
            'dyeing_method' => $this->dyeing_method,
            'printing_method' => $this->printing_method,
            'lead_time' => $this->lead_time,
            'moq' => $this->moq ? (float) $this->moq : null,
            'shrinkage' => $this->shrinkage ? (float) $this->shrinkage : null,
            'remarks' => $this->remarks,
            'fabric_selected_by' => $this->fabric_selected_by,
            'image_path' => $this->image_path,
            'image_url' => $this->image_path ? asset('storage/' . $this->image_path) : null,
            'barcode' => $this->barcode,
            'added_by' => $this->added_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
            
            // Optional: Add computed relationships if needed
            'stocks_count' => $this->whenLoaded('stocks', function () {
                return $this->stocks->count();
            }),
        ];
    }
}