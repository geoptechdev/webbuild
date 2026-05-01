<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BlogCategory;
use App\Models\JobApplication;

class Job extends Model
{
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'category_id',
        'company_name',
        'location',
        'job_type',
        'experience_level',
        'salary_range',
        'education_level',
        'application_deadline',
        'vacancies',
        'details',
        'tags',
        'company_website',
        'is_featured',
        'status',
        'slug',
        'source',
        'meta_description',
        'meta_tag',
        'photo',
        'views'
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }
}
