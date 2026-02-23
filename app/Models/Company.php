<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['group_name', 'company_name','slug', 'corporate_id_number', 'is_listed', 'constitution_type', 'financial_year_end', 'status', 'consolidation_applicability'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

     public function getRouteKeyName()
    {
        return 'slug';
    }
}
