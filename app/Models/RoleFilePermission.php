<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleFilePermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'role_name', 'file_id', 'permission_code'
    ];

    public function file()
    {
        return $this->belongsTo(ModuleFile::class, 'file_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
