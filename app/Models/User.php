<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'mob_no', 'company_id',
        'department', 'user_type', 'role', 'created_by', 'status',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function companySlug()
    {
        if (! $this->company || empty($this->company->company_name)) {
            return null;
        }

        return Str::slug($this->company->company_name);
    }

    public function UserCompanies()
    {
        return $this->hasMany(UserCompany::class);
    }
}
