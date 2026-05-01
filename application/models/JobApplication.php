<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class JobApplication extends Model
// {
//     use HasFactory;

//     protected $table = 'job_applications';

//     protected $fillable = [
//         'job_id',
//         'applicant_name',
//         'applicant_email',
//         'applicant_phone',
//         'applicant_gender',
//         'gender',
//         'cover_letter',
//         'education_level',
//         'experience_level',
//         'current_location',
//         'expected_salary',
//         'skills',
//         'api_token',
//         'resume',
//         'status',
//         'application_date',
//         'notes',
//     ];

//     protected $casts = [
//         'application_date' => 'datetime',
//         'created_at' => 'datetime',
//         'updated_at' => 'datetime',
//     ];

//     public function job()
//     {
//         return $this->belongsTo(Blog::class, 'job_id');
//     }
// }



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $fillable = [
        'job_id',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'applicant_gender',
        'cover_letter',
        'gender',
        'education_level',
        'experience_level',
        'current_location',
        'expected_salary',
        'skills',
        'api_token',
        'resume',
        'status',
        'application_date',
        'notes'
    ];

    protected $casts = [
        'application_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationship
    public function job()
    {
        return $this->belongsTo(Blog::class, 'job_id');
    }

    // Accessors for consistent response
    public function getApplicationDateFormattedAttribute()
    {
        return $this->application_date
            ? $this->application_date->format('Y-m-d H:i:s')
            : null;
    }

    public function toArray()
    {
        $array = parent::toArray();

        // Add formatted date
        $array['application_date_formatted'] = $this->application_date_formatted;

        return $array;
    }
}
