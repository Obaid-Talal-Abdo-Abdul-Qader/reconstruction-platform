<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'location',
        'latitude',
        'longitude',
        'start_date',
        'expected_end_date',
        'progress',
        'status',
        'institution_id',
        'funder',
        'executing_agency',
        'budget',
        'collected_amount',
        'features',
        'is_featured',
        'views'
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_end_date' => 'date',
        'progress' => 'integer',
        'budget' => 'decimal:2',
        'collected_amount' => 'decimal:2',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    // العلاقات
    public function institution()
    {
        return $this->belongsTo(User::class, 'institution_id');
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(ProjectImage::class)->where('is_main', true);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function approvedDonations()
    {
        return $this->hasMany(Donation::class)->where('status', 'approved');
    }

    public function volunteerRequests()
    {
        return $this->hasMany(VolunteerRequest::class);
    }

    public function approvedVolunteers()
    {
        return $this->hasMany(VolunteerRequest::class)->where('status', 'approved');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    public function allComments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reports()
    {
        return $this->hasMany(ProjectReport::class);
    }

    public function publicReports()
    {
        return $this->hasMany(ProjectReport::class)->where('is_public', true);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // التوابع
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?: 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->ratings()->count();
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status == 'completed') {
            return 0;
        }

        $now = now();
        $end = $this->expected_end_date;

        if ($now > $end) {
            return -$now->diffInDays($end);
        }

        return $now->diffInDays($end);
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'school' => 'مدرسة',
            'house' => 'بيت',
            'road' => 'طريق',
            'hospital' => 'مستشفى',
            'other' => 'أخرى'
        ];

        return $labels[$this->type] ?? $this->type;
    }
    // في App\Models\Project

    // العلاقات


    // النطاقات (Scopes)
    public function scopeWithType($query, $type)
    {
        return $query->where('project_type', $type);
    }

    public function scopeWithLocation($query, $location)
    {
        return $query->where(function ($q) use ($location) {
            $q->where('city', 'like', '%' . $location . '%')
                ->orWhere('address', 'like', '%' . $location . '%');
        });
    }

    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // الدوال المساعدة
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function canDonate()
    {
        return $this->status == 'active' && $this->approved_by_admin;
    }

    public function canVolunteer()
    {
        return $this->status == 'active' && $this->approved_by_admin;
    }
}
