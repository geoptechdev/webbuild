<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicAuditionApplication extends Model
{
    protected $table = 'music_audition_applications';

    protected $fillable = [
        'application_id',
        'full_name',
        'father_name',
        'mother_name',
        'date_of_birth',
        'age_years',
        'age_months',
        'age_days',
        'email',
        'mobile_number',
        'whatsapp_number',
        'audition_place',
        'singing_experience',
        'awards',
        'mother_tongue',
        'other_languages',
        'permanent_address',
        'correspondence_address',
        'registration_fee',
        'payment_status',
        'status',
        'terms_accepted'
    ];
}

