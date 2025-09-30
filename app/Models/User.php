<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'email_verified_at',
        'department',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function addedSuppliers()
    {
        return $this->hasMany(Supplier::class, 'added_by');
    }

    public function updatedSuppliers()
    {
        return $this->hasMany(Supplier::class, 'updated_by');
    }

    public function addedFabrics()
    {
        return $this->hasMany(Fabric::class, 'added_by');
    }

    public function updatedFabrics()
    {
        return $this->hasMany(Fabric::class, 'updated_by');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'added_by');
    }
}