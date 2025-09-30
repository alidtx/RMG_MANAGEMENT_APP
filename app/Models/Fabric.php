<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fabric extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'fabric_no',
        'composition',
        'gsm',
        'qty',
        'cuttable_width',
        'production_type',
        'construction',
        'color_pantone_code',
        'weave_type',
        'finish_type',
        'dyeing_method',
        'printing_method',
        'lead_time',
        'moq',
        'shrinkage',
        'remarks',
        'fabric_selected_by',
        'image_path',
        'barcode',
        'added_by',
        'updated_by',
    ];

    protected $casts = [
        'gsm' => 'integer',
        'qty' => 'decimal:2',
        'cuttable_width' => 'decimal:2',
        'lead_time' => 'integer',
        'moq' => 'decimal:2',
        'shrinkage' => 'decimal:2',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Model Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->added_by = auth()->id();
            }
            // Generate barcode if not set
            if (empty($model->barcode)) {
                $model->barcode = 'FAB-' . uniqid() . '-' . time();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stocks()
    {
        return $this->hasMany(FabricStock::class);
    }

    public function barcodes()
    {
        return $this->hasMany(FabricBarcode::class);
    }

    public function notes()
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accessors & Mutators
    public function setFabricNoAttribute($value)
    {
        $this->attributes['fabric_no'] = strtoupper($value);
    }

    public function setCompositionAttribute($value)
    {
        $this->attributes['composition'] = ucwords(strtolower($value));
    }

    // public function getAvailableBalanceAttribute()
    // {
    //     return calculateFabricBalance($this->id);
    // }

    public function getStockInAttribute()
    {
        return $this->stocks()->where('transaction_type', 'in')->sum('quantity');
    }

    public function getStockOutAttribute()
    {
        return $this->stocks()->where('transaction_type', 'out')->sum('quantity');
    }

    // Scopes for filtering
    public function scopeSearch($query, $search)
    {
        return $query->where('fabric_no', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($q) use ($search) {
                        $q->where('company_name', 'like', "%{$search}%");
                    });
    }

    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function scopeByProductionType($query, $productionType)
    {
        return $query->where('production_type', $productionType);
    }

    public function scopeByComposition($query, $composition)
    {
        return $query->where('composition', 'like', "%{$composition}%");
    }
}