<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'modules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'title',
        'description',
        'default_permissions',
        'price_cents',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'default_permissions' => 'array', // Assumindo que é um JSON
        'price_cents' => 'integer',
    ];

    /**
     * Get the permissions for the module.
     */
    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    /**
     * Get the module records for the module.
     */
    public function moduleRecords()
    {
        return $this->hasMany(ModuleRecord::class);
    }

    /**
     * Get the transactions for the module.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}