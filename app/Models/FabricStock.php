<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'fabric_id',
        'transaction_type',
        'quantity',
        'roll_number',
        'lot_number',
        'remarks',
        'added_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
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

    // Accessors
    public function getTransactionTypeTextAttribute()
    {
        return $this->transaction_type === 'in' ? 'Stock In' : 'Stock Out';
    }
}