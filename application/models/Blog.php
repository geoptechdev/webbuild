<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs'; // Ensure correct table

    protected $fillable = [
        'title', 'slug', 'category_id', 'details', 'photo', 'source',
        'views', 'status', 'tags', 'meta_tag', 'meta_description',
        // Job specific fields
        'company_name', 'location', 'job_type', 'experience_level',
        'salary_range', 'education_level', 'application_deadline',
        'vacancies', 'is_featured', 'company_website'
    ];

    protected $casts = [
        'status' => 'integer', // IMPORTANT: Your code uses where('status', 1)
        'views' => 'integer',
        'vacancies' => 'integer',
        'is_featured' => 'boolean',
        'application_deadline' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Add this to avoid serialization issues
    protected $hidden = [
        'source', 'meta_tag', 'meta_description' // Hide sensitive/verbose fields
    ];

    // Scopes for job filtering
    public function scopeActive(Builder $query)
    {
        return $query->where('status', 1); // Your code uses 1 for active
    }

    public function scopeFeatured(Builder $query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeUpcomingDeadline(Builder $query)
    {
        return $query->where('application_deadline', '>=', now())
                    ->orWhereNull('application_deadline');
    }

    public function scopeWithVacancies(Builder $query)
    {
        return $query->where(function($q) {
            $q->where('vacancies', '>', 0)
              ->orWhereNull('vacancies');
        });
    }

    public function scopeOfType(Builder $query, $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeExperienceLevel(Builder $query, $level)
    {
        return $query->where('experience_level', $level);
    }

    public function scopeByCategory(Builder $query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch(Builder $query, $searchTerm)
    {
        return $query->where(function($q) use ($searchTerm) {
            $q->where('title', 'LIKE', '%'.$searchTerm.'%')
              ->orWhere('company_name', 'LIKE', '%'.$searchTerm.'%')
              ->orWhere('location', 'LIKE', '%'.$searchTerm.'%')
              ->orWhere('tags', 'LIKE', '%'.$searchTerm.'%');
        });
    }

    // Fix: Add scope for active jobs (status = 1)
    public function scopeWhereStatus(Builder $query, $status)
    {
        return $query->where('status', $status);
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

    // Accessors - FIXED: Use proper null checks
    public function getJobTypeLabelAttribute()
    {
        $labels = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'freelance' => 'Freelance',
            'internship' => 'Internship'
        ];

        return $labels[$this->job_type] ?? $this->job_type ?? 'Not Specified';
    }

    public function getExperienceLevelLabelAttribute()
    {
        $labels = [
            'entry' => 'Entry Level',
            'mid' => 'Mid Level',
            'senior' => 'Senior Level',
            'executive' => 'Executive'
        ];

        return $labels[$this->experience_level] ?? $this->experience_level ?? 'Not Specified';
    }

    // Add this accessor for your Flutter app
    public function getSalaryAttribute()
    {
        return $this->salary_range ?? ''; // Map salary_range to salary for Flutter
    }

    public function getTitleAttribute($value)
    {
        return $value ?? ''; // Ensure title is never null
    }

    public function getCompanyNameAttribute($value)
    {
        return $value ?? ''; // Ensure company_name is never null
    }

    public function getLocationAttribute($value)
    {
        return $value ?? ''; // Ensure location is never null
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views');
    }

    public function isActive()
    {
        return $this->status == 1; // Your code uses 1 for active
    }

    public function hasVacancies()
    {
        return $this->vacancies > 0;
    }

    public function isApplicationDeadlinePassed()
    {
        if (!$this->application_deadline) {
            return false;
        }
        return $this->application_deadline < now();
    }

    // Add this method to prevent serialization issues
    public function toArray()
    {
        $array = parent::toArray();

        // Ensure all values are JSON serializable
        foreach ($array as $key => $value) {
            if (is_object($value) && method_exists($value, '__toString')) {
                $array[$key] = (string) $value;
            } elseif (is_resource($value)) {
                $array[$key] = null;
            }
        }

        // Add computed attributes for API
        $array['salary'] = $this->salary; // Add salary field for Flutter
        $array['job_type_label'] = $this->job_type_label;
        $array['experience_level_label'] = $this->experience_level_label;

        return $array;
    }
}
