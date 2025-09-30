<?php

if (!function_exists('calculateFabricBalance')) {
    function calculateFabricBalance($fabricId)
    {
        $stockIn = \App\Models\FabricStock::where('fabric_id', $fabricId)
            ->where('transaction_type', 'in')
            ->sum('quantity');
            
        $stockOut = \App\Models\FabricStock::where('fabric_id', $fabricId)
            ->where('transaction_type', 'out')
            ->sum('quantity');
            
        return $stockIn - $stockOut;
    }
}

if (!function_exists('generateBarcodeNumber')) {
    function generateBarcodeNumber($prefix = 'FAB')
    {
        return $prefix . '-' . uniqid() . '-' . time();
    }
}