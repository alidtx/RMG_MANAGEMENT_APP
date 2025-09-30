<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'content',
        'noteable_id',
        'noteable_type',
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

    // Polymorphic relationship
    public function noteable()
    {
        return $this->morphTo();
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}