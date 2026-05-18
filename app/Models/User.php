<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <- essencial

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens; // <- combine tudo aqui

    protected $table = 'users';

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'password_hash',
        'is_active',
        'is_admin',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_admin' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function permissions()
    {
       return $this->belongsToMany(Permission::class, 'user_permissions', 'user_id', 'permission_id')
                ->using(UserPermission::class)
                ->withPivot('id'); // <--    // <- Garante que created_at seja retornado
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
