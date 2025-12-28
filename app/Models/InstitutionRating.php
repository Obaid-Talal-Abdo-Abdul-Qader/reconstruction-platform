<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionRating extends Model
{
    protected $fillable = ['user_id', 'institution_id', 'rating', 'comment', 'aspect', 'is_approved'];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(User::class, 'institution_id');
    }

    public function getAspectLabelAttribute()
    {
        $labels = [
            'transparency' => 'الشفافية',
            'efficiency' => 'الكفاءة',
            'communication' => 'التواصل',
            'overall' => 'التقييم العام'
        ];

        return $labels[$this->aspect] ?? $this->aspect;
    }
}
