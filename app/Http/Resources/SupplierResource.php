<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplierResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'country'              => $this->country,
            'company_name'         => $this->company_name,
            'code'                 => $this->code,
            'email'                => $this->email,
            'phone'                => $this->phone,
            'address'              => $this->address,
            'representative_name'  => $this->representative_name,
            'representative_email' => $this->representative_email,
            'representative_phone' => $this->representative_phone,
            'added_by'             => $this->added_by,
            'updated_by'           => $this->updated_by,
            'created_at'           => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'           => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at'           => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
}
