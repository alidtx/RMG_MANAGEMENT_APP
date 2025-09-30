<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricBarcode extends Model
{
    use HasFactory;

    protected $fillable = [
        'fabric_id',
        'barcode',
        'barcode_image_path',
        'is_printed',
        'printed_at',
        'added_by',
    ];

    // Model Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->added_by = auth()->id();
            }
        });
    }

    // Relationships
    public function fabric()
    {
        return $this->belongsTo(Fabric::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    // Methods
    public function markAsPrinted()
    {
        $this->update([
            'is_printed' => true,
            'printed_at' => now(),
        ]);
    }
}