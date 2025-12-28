<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'type',
        'subject',
        'message',
        'status',
        'admin_notes',
        'assigned_to'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'complaint' => 'شكوى',
            'suggestion' => 'اقتراح',
            'inquiry' => 'استفسار'
        ];

        return $labels[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'قيد المراجعة',
            'in_progress' => 'قيد المعالجة',
            'resolved' => 'تم الحل',
            'closed' => 'مغلق'
        ];

        return $labels[$this->status] ?? $this->status;
    }
}
