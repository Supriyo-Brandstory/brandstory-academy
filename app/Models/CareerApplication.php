<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone_country_code',
        'phone',
        'nationality',
        'position',
        'experience',
        'current_company',
        'notice_period',
        'portfolio_url',
        'cover_letter',
        'resume_path',
        'additional_documents_path',
        'page_url',
        'monday_item_id',
    ];
}
