<?php

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Faker\Factory as Faker;

class SupplierService
{
    public static function getPaginate($request, $perPage = 5)
    {
        $query = Supplier::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('company_name', 'like', '%' . $request->search . '%')
                ->orWhere('country', 'like', '%' . $request->search . '%')
                ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        return $query->latest()->paginate($perPage);
    }

    public static function create(array $data)
    {

        return Supplier::create([
            'company_name' => $data['company_name'],
            'code' => 'SUP' . strtoupper(uniqid()),
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'address' => $data['address'] ?? null,
            'representative_name' => $data['representative_name'] ?? null,
            'representative_phone' => $data['representative_phone'] ?? null,
            'representative_email' => $data['representative_email'] ?? null,
            'added_by' => Auth::user()->id ?? null,

        ]);
    }

    public static function Update(array $data, Supplier $supplier)
    {
        $supplier->update([
            'company_name' => $data['company_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'address' => $data['address'] ?? null,
            'representative_name' => $data['representative_name'] ?? null,
            'representative_phone' => $data['representative_phone'] ?? null,
            'representative_email' => $data['representative_email'] ?? null,
            'updated_by' => Auth::user()->id ?? null,

        ]);

        return $supplier;
    }

    public static function delete(Supplier $supplier)
    {
        return $supplier->delete();
    }
}
