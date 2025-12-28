<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'type',
        'amount',
        'material_type',
        'material_quantity',
        'notes',
        'status',
        'transaction_id',
        'payment_method',
        'admin_notes',
        'is_anonymous'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getDisplayNameAttribute()
    {
        if ($this->is_anonymous) {
            return 'متبرع كريم';
        }

        return $this->user->name;
    }

    public function getTypeLabelAttribute()
    {
        return $this->type == 'money' ? 'مالي' : 'عيني';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'قيد المراجعة',
            'approved' => 'مقبول',
            'rejected' => 'مرفوض',
            'completed' => 'مكتمل'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getFormattedAmountAttribute()
    {
        if ($this->type == 'money') {
            return number_format($this->amount, 2) . ' ريال';
        }

        return $this->material_quantity . ' ' . $this->material_type;
    }
}
