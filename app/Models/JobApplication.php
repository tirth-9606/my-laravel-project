<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_id', 'full_name', 'dob', 'gender', 'email', 'mobile',
        'city', 'address', 'qualification', 'passing_year', 'college',
        'percentage', 'position', 'experience', 'expected_salary',
        'skills', 'cover_letter', 'resume_path', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}