<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name', 'location', 'industry'];

    public function hrManager()
    {
        return $this->hasOne(User::class)->where('role', 'hr_manager');
    }

    public function positions()
    {
        return $this->hasMany(CompanyPosition::class);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}