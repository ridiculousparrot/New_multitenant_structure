<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'companies';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'cnpj',
        'entercode',
        'status',
        'billing_status',
        'price_monthly_cents',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // 'trial_ends_at' é uma coluna GENERATED ALWAYS AS, então geralmente é lida, não preenchida.
        // Se precisar acessá-la como Carbon, você pode declará-la aqui.
        'trial_ends_at' => 'datetime',
        'price_monthly_cents' => 'integer',
    ];

    /**
     * Get the users for the company.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the payments for the company.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the transactions for the company.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the module records for the company.
     */
    public function moduleRecords()
    {
        return $this->hasMany(ModuleRecord::class);
    }
}