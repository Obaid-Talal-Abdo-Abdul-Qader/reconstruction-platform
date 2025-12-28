<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectReport extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'title',
        'content',
        'file_path',
        'type',
        'report_date',
        'is_public'
    ];

    protected $casts = [
        'report_date' => 'date',
        'is_public' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'monthly' => 'شهري',
            'quarterly' => 'ربع سنوي',
            'final' => 'نهائي'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset($this->file_path);
        }

        return null;
    }

    public function getFileExtensionAttribute()
    {
        if ($this->file_path) {
            return pathinfo($this->file_path, PATHINFO_EXTENSION);
        }

        return null;
    }
}
