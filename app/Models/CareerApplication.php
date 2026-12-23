<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_job_id',
        'full_name',
        'email',
        'gender',
        'phone_country_code',
        'phone_country_iso',
        'phone',
        'nationality',
        'nationality_code',
        'date_of_birth',
        'position',
        'experience',
        'experience_years',
        'experience_months',
        'current_salary',
        'expected_salary',
        'available_to_join_days',
        'current_location',
        'experience_details',
        'education_details',
        'skills',
        'current_company',
        'notice_period',
        'portfolio_url',
        'cover_letter',
        'resume_path',
        'additional_documents_path',
        'page_url',
        'monday_item_id',
        'monday_sync_status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function job()
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }
}
