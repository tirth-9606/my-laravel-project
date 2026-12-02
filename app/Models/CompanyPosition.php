<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyPosition extends Model
{
    protected $fillable = ['company_id', 'title', 'vacancies', 'required_skills'];

    // Automatically include these calculated fields in JSON (@json($companies))
    protected $appends = ['selected_count', 'remaining_vacancies'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getSelectedCountAttribute(): int
    {
        return JobApplication::where('company_id', $this->company_id)
            ->where('position', $this->title)
            ->where('status', 'Selected')
            ->count();
    }

    public function getRemainingVacanciesAttribute(): int
    {
        return max(0, (int) $this->vacancies - $this->selected_count);
    }
}