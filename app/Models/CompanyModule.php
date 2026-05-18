<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'module_id', 'config', 'enabled', 'trial_start', 'trial_end', 'billing_required', 'price_cents'
    ];

    protected $casts = [
        'config' => 'array',
        'trial_start' => 'datetime',
        'trial_end' => 'datetime',
        'enabled' => 'boolean',
        'billing_required' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
